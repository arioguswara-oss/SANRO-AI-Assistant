<?php
// Existing isolated runtime only. Private recovery data never becomes repository evidence.
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';global $wpdb;
if(!str_starts_with($dir,'/tmp/sanro-qa108-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$usage=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuits=static function()use($wpdb){return $wpdb->get_results("SELECT option_name,option_value FROM {$wpdb->options} WHERE option_name LIKE '%sanro_ai_circuit_%' ORDER BY option_name",ARRAY_A);};
$vault=static function(){ $out=[];foreach(['groq','openrouter','gemini','openai'] as $p)$out[$p]=get_option('sanro_ai_credential_v1_'.$p,null);return $out;};
$checks=[];$error=null;$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
try{
 $check(WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny remains unchanged');
 if($phase==='baseline'){
  $check(SANRO_AI_Schema::verify(),'reuse existing schema');
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'vault'=>$vault(),'results'=>get_option('sanro_ai_connection_results_v1',null),'usage'=>$usage(),'circuits'=>$circuits(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'theme'=>get_stylesheet()]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.12-dev','RC2 baseline package loaded for before capture');
  $f=['users'=>[],'pages'=>[]];$save('fixtures',$f);
  foreach(['administrator','subscriber'] as $role){
   $pass=bin2hex(random_bytes(24));$login='qa108_'.$role.'_'.bin2hex(random_bytes(5));
   $id=wp_insert_user(['user_login'=>$login,'user_pass'=>$pass,'user_email'=>$login.'@example.test','role'=>$role]);
   $check(is_int($id)&&$id>0,'synthetic '.$role.' created');$f['users'][]=$id;$f[$role]=['id'=>$id,'login'=>$login,'password'=>$pass];$save('fixtures',$f);
  }
  for($i=1;$i<=14;$i++){
   $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Panduan Toko Sintetis '.$i,'post_content'=>'Panduan sintetis untuk pengujian antarmuka Sandra.']);$f['pages'][]=$id;$save('fixtures',$f);
  }
  $faq=[];$quick=[];for($i=1;$i<=7;$i++){ $faq[]='Pertanyaan toko '.$i.'|Jawaban sintetis toko '.$i.'.';if($i<=4)$quick[]='Bantuan '.$i.'|faq|Pertanyaan toko '.$i; }
  $s=array_replace(SANRO_AI_Settings::defaults(),['name'=>'Sandra Kaoscetak.id','greeting'=>'Halo! Saya Sandra, asisten Kaoscetak.id.','side'=>'left','color'=>'#1a1a1a','avatar'=>4242,'enabled'=>false,'ai_public_qa'=>false,'phone'=>'6281234567890','wa_message'=>'Pesan sintetis QA saja.','faq'=>implode("\n",$faq),'kb_pages'=>implode(',',$f['pages']),'quick_actions'=>implode("\n",$quick),'provider_test'=>false,'groq_privacy_verified'=>true,'groq_no_cost_verified'=>true]);
  update_option(SANRO_AI_Settings::OPTION,$s);
  foreach(['groq','openrouter','gemini','openai'] as $p)$check(SANRO_AI_Credential_Vault::save($p,'synthetic-qa108-'.$p.'-not-a-real-key'),'synthetic encrypted '.$p.' credential seeded');
  delete_option('sanro_ai_connection_results_v1');$save('preupgrade',['settings'=>get_option(SANRO_AI_Settings::OPTION),'vault'=>$vault()]);
 }elseif($phase==='candidate'){
  $check(SANRO_AI_VERSION==='0.11.13-dev','RC3 packaged candidate loaded');$p=$read('preupgrade');
  $check(get_option(SANRO_AI_Settings::OPTION)===$p['settings'],'upgrade retains complete Sandra settings byte-for-byte');
  $check($vault()===$p['vault'],'upgrade retains credential ciphertext byte-for-byte');
  $check(count(SANRO_AI_Settings::faqs())===7&&count(SANRO_AI_Knowledge::public_page_ids())===14&&count(SANRO_AI_Experience::quick(SANRO_AI_Settings::get()))===4,'7 FAQ / 14 real public KB / 4 actions available');
  $latest=get_option(SANRO_AI_Settings::OPTION);$latest['legacy_extension']=['keep'=>'unchanged'];
  $m=SANRO_AI_Admin_UI::merge($latest,'whatsapp',['phone'=>'081234567890','wa_message'=>'QA scope test','enabled'=>'1','groq_no_cost_verified'=>'0','faq'=>'injected']);
  $check($m['phone']==='6281234567890'&&$m['faq']===$latest['faq']&&$m['enabled']===false&&$m['groq_no_cost_verified']===true,'section allowlist rejects unrelated fields and validates phone');
  SANRO_AI_Settings::persist_section($m);$check(get_option(SANRO_AI_Settings::OPTION)===$m,'registered WordPress sanitizer preserves scoped merge and unknown legacy values');
  $stale=['name'=>'Sandra QA save'];$new=SANRO_AI_Admin_UI::merge(get_option(SANRO_AI_Settings::OPTION),'appearance',$stale);SANRO_AI_Settings::persist_section($new);
  $check(get_option(SANRO_AI_Settings::OPTION)['wa_message']==='QA scope test','stale appearance submission retains latest independently saved WhatsApp');
  $m=SANRO_AI_Admin_UI::merge($new,'ai',['ai_provider'=>'groq','ai_fallback'=>'none']);$check($m['provider_test']===false&&$m['groq_privacy_verified']===true,'absent checkbox only affects submitted section');
  try{SANRO_AI_Admin_UI::merge($m,'appearance',['name'=>['malformed']]);$valid=false;}catch(InvalidArgumentException $e){$valid=true;}$check($valid,'malformed scalar input rejected');
  $s=SANRO_AI_Settings::get();$check(!SANRO_AI_Admin_UI::connected('groq',$s),'stored credential is not a successful connection');
  $f=$read('fixtures');wp_set_current_user($f['administrator']['id']);$_SERVER['HTTPS']='on';
  $calls=0;$ok=SANRO_AI_Groq_Knowledge::admin_test('synthetic-qa108-groq-not-a-real-key',static function()use(&$calls){$calls++;return ['response'=>['code'=>200],'body'=>'{"choices":[{"message":{"role":"assistant","content":"2"},"finish_reason":"stop"}]}'];});
  $check(!$ok&&$calls===0,'synthetic adapter refuses disabled test gate without transport');
  $s['provider_test']=true;SANRO_AI_Settings::persist_section($s);
  $ok=SANRO_AI_Groq_Knowledge::admin_test('synthetic-qa108-groq-not-a-real-key',static function($url,$args)use(&$calls){$calls++;if($url!==SANRO_AI_Groq_Knowledge::ENDPOINT||$args['sslverify']!==true||$args['redirection']!==0)throw new RuntimeException('transport guard');return ['response'=>['code'=>200],'body'=>'{"choices":[{"message":{"role":"assistant","content":"2"},"finish_reason":"stop"}]}'];});
  $check($ok&&$calls===1,'Groq existing adapter accepts exactly one in-memory synthetic response with TLS and endpoint constraints');
  $check(SANRO_AI_Standalone::test_provider('groq',$s)==='outbound','explicit Groq test gives actionable outbound denial before rate/budget/transport');
  $s['openrouter_privacy_verified']=true;$s['openrouter_no_cost_verified']=true;$s['model']='fixture/model:free';
  $check(SANRO_AI_Standalone::test_provider('openrouter',$s)==='outbound','OpenRouter explicitly tested independently of selected Groq');
  $s['groq_privacy_verified']=false;$check(SANRO_AI_Standalone::test_provider('groq',$s)==='privacy','privacy denial identifies missing confirmation');
  $s['groq_privacy_verified']=true;$s['groq_no_cost_verified']=false;$check(SANRO_AI_Standalone::test_provider('groq',$s)==='cost','no-cost denial identifies missing confirmation');
  // Actual handlers must reject authorization/nonces before mutations or budget use.
  add_filter('wp_die_handler',static fn()=>static function(){throw new RuntimeException('denied');});
  $before=get_option(SANRO_AI_Settings::OPTION);$vbefore=$vault();
  foreach(['subscriber','nonce','http'] as $case){
   wp_set_current_user($case==='subscriber'?$f['subscriber']['id']:$f['administrator']['id']);$_SERVER['HTTPS']=$case==='http'?'off':'on';
   $_POST=['section'=>'appearance','settings'=>['name'=>'MUST NOT SAVE'],'_wpnonce'=>'invalid'];$_REQUEST=$_POST;
   try{SANRO_AI_Admin_UI::save();$denied=false;}catch(RuntimeException $e){$denied=true;}
   $check($denied&&get_option(SANRO_AI_Settings::OPTION)===$before&&$vault()===$vbefore,'section save denies '.$case.' before state change');
  }
  wp_set_current_user($f['administrator']['id']);$_SERVER['HTTPS']='on';
  $_POST=['provider'=>'groq','_wpnonce'=>wp_create_nonce('sanro_ai_connection_test_openrouter')];$_REQUEST=$_POST;
  try{SANRO_AI_Standalone::connection_test();$denied=false;}catch(RuntimeException $e){$denied=true;}$check($denied,'provider-specific nonce cannot authorize another provider');
  SANRO_AI_Settings::persist_section($p['settings']);
  $b=$read('baseline');$check($usage()===$b['usage']&&$circuits()===$b['circuits'],'all real provider budgets and circuits unchanged by targeted runtime tests');
  $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),'public inference remains OFF');
 }elseif($phase==='rollback'){
  $check(SANRO_AI_VERSION==='0.11.12-dev','package rollback to RC2 works');$p=$read('preupgrade');
  $s=SANRO_AI_Settings::get();$check($s['name']==='Sandra Kaoscetak.id'&&count(SANRO_AI_Settings::faqs())===7&&count(SANRO_AI_Knowledge::public_page_ids())===14&&count(SANRO_AI_Experience::quick($s))===4&&SANRO_AI_Settings::whatsapp()!=='','RC2 reads preserved RC3 settings and native content after package rollback');
  $check($vault()===$p['vault'],'package rollback retains ciphertext');
  update_option(SANRO_AI_Settings::OPTION,$p['settings']);$check(get_option(SANRO_AI_Settings::OPTION)===$p['settings'],'targeted settings snapshot rollback works without whole database restore');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');$f=is_file($dir.'/fixtures.json')?$read('fixtures'):[];
  foreach($f['pages']??[] as $id)wp_delete_post($id,true);
  require_once ABSPATH.'wp-admin/includes/user.php';foreach($f['users']??[] as $id)wp_delete_user($id);
  if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else update_option(SANRO_AI_Settings::OPTION,$b['settings']);
  foreach($b['vault'] as $p=>$v){$name='sanro_ai_credential_v1_'.$p;if($v===null)delete_option($name);else update_option($name,$v,false);}
  if($b['results']===null)delete_option('sanro_ai_connection_results_v1');else update_option('sanro_ai_connection_results_v1',$b['results'],false);
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'cleanup does not reset or refund real budgets/circuits');
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version']&&SANRO_AI_Schema::verify(),'original QA package and schema restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&$vault()===$b['vault']&&get_option('sanro_ai_connection_results_v1',null)===$b['results'],'settings / vault ciphertext / connection records restored exactly');
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'real budgets and circuits retained exactly');
  $check(wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos']&&get_stylesheet()===$b['theme'],'cron HPOS and theme unchanged');
  $f=$read('fixtures');foreach($f['users'] as $id)$check(!get_user_by('id',$id),'synthetic user removed');foreach($f['pages'] as $id)$check(get_post($id)===null,'synthetic KB page removed');
 }else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='Targeted QA phase failed: '.get_class($e);file_put_contents($dir.'/runtime-error.log',$e->getMessage()."\n".$e->getTraceAsString());}
$save('report-'.$phase,['cycle'=>108,'phase'=>$phase,'checks'=>$checks,'error'=>$error,'provider_requests'=>0,'usage'=>$usage()]);
if($error)WP_CLI::error('Targeted QA failed; sanitized checks and private diagnostics retained');
