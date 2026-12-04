<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';global $wpdb;
if(!str_starts_with($dir,'/tmp/sanro-qa114-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$usage=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuits=static fn()=>$wpdb->get_results("SELECT option_name,option_value FROM {$wpdb->options} WHERE option_name LIKE '%sanro_ai_circuit_%' ORDER BY option_name",ARRAY_A);
$vault=static function(){$out=[];foreach(['groq','openrouter','gemini','openai'] as $p)$out[$p]=get_option('sanro_ai_credential_v1_'.$p,null);return $out;};
// Fixture settings must not trigger destructive retention cleanup of existing QA rows.
remove_action('update_option_'.SANRO_AI_Settings::OPTION,[SANRO_AI_Conversation::class,'settings_updated'],10);
$checks=[];$error=null;$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
try{
 $check(WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny remains unchanged');
 if($phase==='baseline'){
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'vault'=>$vault(),'results'=>get_option('sanro_ai_connection_results_v1',null),'usage'=>$usage(),'circuits'=>$circuits(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'theme'=>get_stylesheet(),'review_rows'=>(int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.15-dev','RC5 baseline package loaded');
  $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Sandra fixture QA114','post_content'=>'Halaman sintetis untuk pengujian widget.']);$save('fixtures',['page'=>$id]);$check(is_int($id)&&$id>0,'synthetic buyer page created');
  $s=array_replace(SANRO_AI_Settings::defaults(),['name'=>'Sandra Kaoscetak.id','greeting'=>'Halo! Saya Sandra, asisten Kaoscetak.id.','side'=>'left','enabled'=>true,'ai_public_qa'=>false,'ai_private_enabled'=>false,'phone'=>'6281234567890','wa_message'=>'Halo CS, saya perlu bantuan standar & ukuran.','faq'=>"Jam toko|Toko buka pukul sembilan sampai lima.\nPanduan ukuran|Gunakan panduan ukuran resmi toko.",'quick_actions'=>'Jam layanan|faq|Jam toko','conversation_qa'=>true,'review_days'=>7]);
  SANRO_AI_Settings::persist_section($s);$save('fixture-settings',get_option(SANRO_AI_Settings::OPTION));$save('preupgrade-vault',$vault());
 }elseif($phase==='candidate'){
  $check(SANRO_AI_VERSION==='0.11.16-dev','exact RC6 candidate loaded');
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('preupgrade-vault'),'RC5 to RC6 preserves raw settings and vault ciphertext');
  $check(SANRO_AI_Settings::get()['ai_public_qa']===false&&SANRO_AI_Settings::get()['ai_private_enabled']===false,'both inference permissions stay OFF');
  $table=$wpdb->prefix.'sanro_ai_rate_qa114_'.bin2hex(random_bytes(5));$real=SANRO_AI_Actions::table();$check($wpdb->query("CREATE TABLE `$table` LIKE `$real`")!==false,'create disposable schema-identical REST rate namespace');$save('accounting',['table'=>$table]);
 }elseif($phase==='after-browser'){
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('preupgrade-vault'),'FAQ WhatsApp browser flows do not change any setting or credential');
  $check($usage()===['day'=>0,'month'=>0],'browser consumes zero synthetic AI quota');
  $check((int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())===$read('baseline')['review_rows'],'browser creates no review/customer records');
 }elseif($phase==='rollback'){
  $check(SANRO_AI_VERSION==='0.11.15-dev','package rollback to RC5 loaded');
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('preupgrade-vault'),'RC5 rollback preserves settings and vault');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');
  if(is_file($dir.'/accounting.json')){$a=$read('accounting');unlink($dir.'/accounting.json');$table=$a['table'];if(!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa114_[a-f0-9]{10}\z/D',$table))throw new RuntimeException('Invalid owned table');$check($wpdb->query("DROP TABLE `$table`")!==false,'disposable rate namespace removed');}
  if(is_file($dir.'/fixtures.json'))wp_delete_post($read('fixtures')['page'],true);
  if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else SANRO_AI_Settings::persist_section($b['settings']);
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'original budgets and circuits unchanged, never reset/refunded');
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version'],'original QA package restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&$vault()===$b['vault']&&get_option('sanro_ai_connection_results_v1',null)===$b['results'],'original settings vault and connection records unchanged');
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'real budget and circuit exactly retained');
  $check(wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos']&&get_stylesheet()===$b['theme'],'cron HPOS and theme unchanged');
  $check((int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())===$b['review_rows'],'existing review rows retained');
  $check(get_post($read('fixtures')['page'])===null,'fixture page removed');
 }
}catch(Throwable $e){$error='Targeted QA failed: '.get_class($e);file_put_contents($dir.'/phase-error.log',$e->getMessage());}
$save('report-'.$phase,['cycle'=>114,'phase'=>$phase,'checks'=>$checks,'error'=>$error,'actual_provider_requests'=>0,'usage'=>$usage()]);
if($error)WP_CLI::error('Targeted QA failed; sanitized evidence retained');
