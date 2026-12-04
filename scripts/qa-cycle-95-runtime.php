<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if(!str_starts_with($dir,'/tmp/sanro-qa95-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$counts=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuit=static function(){ $name=SANRO_AI_Usage::circuit('groq:openai/gpt-oss-20b');return ['value'=>get_option('_transient_'.$name,false),'timeout'=>get_option('_transient_timeout_'.$name,false)];};
$checks=[];$error=null;$fixture_calls=0;$owned=['pages'=>[],'orders'=>[],'users'=>[],'challenges'=>[]];
$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
$request=static function($route,array $body){$r=new WP_REST_Request('POST','/sanro-ai/v1/'.$route);$r->set_header('Content-Type','application/json');$r->set_body(wp_json_encode($body));return $r;};
try{
 $check(defined('WP_HTTP_BLOCK_EXTERNAL')&&WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny policy unchanged');
 $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get())&&!defined('SANRO_AI_PUBLIC_GROQ_QA'),'public inference and Groq public gate OFF');
 if($phase==='baseline'){
  $check(SANRO_AI_Schema::verify(),'reuse ready existing schema');
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'usage'=>$counts(),'circuit'=>$circuit(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled')]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.6-dev','latest packaged candidate loaded');$save('owned',$owned);
  $_SERVER['HTTPS']='on';$_SERVER['REQUEST_METHOD']='POST';$_SERVER['REMOTE_ADDR']='192.0.2.95';
  $check(SANRO_AI_Input::peer()==='192.0.2.95','real WordPress peer validator accepts synthetic IPv4');
  $_SERVER['REMOTE_ADDR']='2001:0db8:0:0:0:0:0:95';$check(SANRO_AI_Input::peer()==='2001:db8::95','real WordPress canonical IPv6 peer');
  foreach([[],str_repeat('x',46),'127\\.0.0.1'] as $bad){$_SERVER['REMOTE_ADDR']=$bad;$_SERVER['HTTP_X_FORWARDED_FOR']='203.0.113.1';$check(SANRO_AI_Input::peer()==='unknown','malformed peer cannot create a forwarded-header rate identity');}
  $_SERVER['REMOTE_ADDR']='192.0.2.95';unset($_SERVER['HTTP_X_FORWARDED_FOR']);
  foreach(["synthetic\tkey",str_repeat('x',513),[],null,'é'] as $key)$check(!SANRO_AI_Input::credential($key),'real runtime refuses malformed synthetic credential');
  $uid=wp_insert_user(['user_login'=>'qa95_'.bin2hex(random_bytes(6)),'user_pass'=>bin2hex(random_bytes(32)),'user_email'=>'cycle95@example.test','role'=>'customer']);$check(is_int($uid)&&$uid>0,'run-owned synthetic customer created');$owned['users'][]=$uid;$save('owned',$owned);
  foreach(['Kaos','Hoodie'] as $name){$id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_author'=>$uid,'post_title'=>'Panduan Ukuran '.$name,'post_content'=>'Panduan ukuran '.$name.' sintetis dari sumber QA.']);$check(is_int($id)&&$id>0,'run-owned approved KB page created');$owned['pages'][]=$id;$save('owned',$owned);}
  foreach([$uid,0] as $owner){$order=wc_create_order(['customer_id'=>$owner]);$check($order instanceof WC_Order,'synthetic order created');$owned['orders'][]=$order->get_id();$save('owned',$owned);$order->set_billing_email('cycle95@example.test');$order->set_billing_phone('6280000000095');$order->update_meta_data('_sanro_qa95_owned',basename($dir));$order->save();}
  $s=array_replace(SANRO_AI_Settings::get(),['enabled'=>true,'provider_test'=>false,'ai_public_qa'=>false,'faq'=>'Jam toko|Jam sintetis sembilan sampai lima.','kb_pages'=>implode(',',$owned['pages']),'phone'=>'6280000000000']);update_option(SANRO_AI_Settings::OPTION,$s);
  wp_set_current_user(0);
  foreach([['Jam toko','Jam sintetis sembilan sampai lima.'],['Panduan Ukuran Kaos',null]] as [$q,$expected]){$response=rest_do_request($request('knowledge',['query'=>$q,'ai_consent'=>false]));$data=$response->get_data();$check($response->get_status()===200&&is_string($data['answer']??null)&&($expected===null||$data['answer']===$expected),'actual in-process REST returns deterministic native source');}
  $response=rest_do_request($request('knowledge',['query'=>'panduan ukuran','ai_consent'=>true]));$check($response->get_status()===200&&$response->get_data()['answer']===null,'public REST cannot infer while public gates OFF');
  $response=rest_do_request(new WP_REST_Request('GET','/sanro-ai/v1/knowledge'));$check($response->get_status()===404,'knowledge route rejects GET');
  foreach(['SANRO_AI_LOGIN_QA','SANRO_AI_GUEST_QA'] as $flag)define($flag,true);
  wp_set_current_user($uid);$nonce=wp_create_nonce('wp_rest');$r=$request('order/owned',['order_id'=>(string)$owned['orders'][0]]);$r->set_header('X-WP-Nonce',$nonce);
  $check(SANRO_AI_Customer_Session::gate($r)===true&&!is_wp_error(SANRO_AI_Customer_Session::lookup($r)),'actual candidate session nonce permits owned synthetic order');
  $foreign=$request('order/owned',['order_id'=>(string)$owned['orders'][1]]);$foreign->set_header('X-WP-Nonce',$nonce);$check(is_wp_error(SANRO_AI_Customer_Session::lookup($foreign)),'foreign synthetic order denied');
  $r->set_header('X-WP-Nonce','synthetic-invalid');$check(is_wp_error(SANRO_AI_Customer_Session::gate($r)),'invalid session nonce denied');wp_set_current_user(0);$r->set_header('X-WP-Nonce',$nonce);$check(is_wp_error(SANRO_AI_Customer_Session::gate($r)),'logged-out session denied');
  $check(SANRO_AI_Customer::gate()===true,'guest OTP remains behind QA/TLS/schema gates');
  $start=SANRO_AI_Customer::start($request('order/start',['order_id'=>(string)$owned['orders'][0],'identifier'=>'cycle95@example.test']));
  $check(is_array($start)&&isset($start['challenge'])&&is_string($GLOBALS['qa95_otp']??null),'synthetic OTP captured in memory with mail transport short-circuited');
  $owned['challenges'][]=SANRO_AI_Customer::digest('challenge',$start['challenge']);$save('owned',$owned);
  $verify=$request('order/verify',['challenge'=>$start['challenge'],'otp'=>$GLOBALS['qa95_otp']]);$check(!is_wp_error(SANRO_AI_Customer::verify($verify)),'actual candidate OTP consumes once and returns synthetic snapshot');$check(is_wp_error(SANRO_AI_Customer::verify($verify)),'actual candidate OTP replay denied');unset($GLOBALS['qa95_otp']);
  foreach(['SANRO_AI_GROQ_KB_QA','SANRO_AI_GROQ_QA','SANRO_AI_GROQ_PRIVACY_VERIFIED','SANRO_AI_GROQ_NO_COST_VERIFIED'] as $flag)define($flag,true);
  $admin=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);wp_set_current_user((int)($admin[0]??0));$qa=$s;$qa['provider_test']=true;
  $transport=static function()use(&$fixture_calls){$fixture_calls++;return ['response'=>['code'=>200],'body'=>'{"choices":[{"message":{"role":"assistant","content":"2"},"finish_reason":"stop"}]}'];};
  $engine=new SANRO_AI_Groq_Knowledge($qa,'synthetic-fixture-key',$transport);$before=$counts();
  $check($before['day']>=3,'existing exhausted QA daily budget reused without reset');
  $result=$engine->answer('panduan ukuran',true);$check($result['answer']===null&&$fixture_calls===0,'real safety chain denies before synthetic transport with exhausted cap');
  $check($engine->answer('email qa@example.test panduan ukuran',true)['answer']===null&&$fixture_calls===0,'private synthetic question never reaches provider transport');
  $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get())&&$counts()===$before,'public OFF and real usage unchanged after candidate checks');
 }elseif($phase==='smoke'){
  $save('owned',$owned);$check(SANRO_AI_VERSION==='0.11.6-dev','final whitespace-clean ZIP loaded');
  $check(class_exists('SANRO_AI_Groq_Knowledge')&&!SANRO_AI_Input::credential("synthetic\tkey"),'final provider and credential boundary load');
  $_SERVER['REMOTE_ADDR']='2001:0db8:0:0:0:0:0:95';$check(SANRO_AI_Input::peer()==='2001:db8::95','final canonical peer code load');
  $b=$read('baseline');$check($counts()===$b['usage']&&$circuit()===$b['circuit'],'final load retains budget and circuit');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');$owned=is_file($dir.'/owned.json')?$read('owned'):$owned;
  foreach($owned['challenges'] as $challenge){global $wpdb;$wpdb->delete(SANRO_AI_Customer::table(),['challenge'=>$challenge],['%s']);}
  foreach($owned['orders'] as $id){$order=wc_get_order($id);if($order)$order->delete(true);}
  foreach($owned['pages'] as $id)wp_delete_post($id,true);
  require_once ABSPATH.'wp-admin/includes/user.php';foreach($owned['users'] as $id)wp_delete_user($id);
  if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else update_option(SANRO_AI_Settings::OPTION,$b['settings']);
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'real provider budgets and circuit retained exactly');
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version']&&SANRO_AI_Schema::verify(),'original QA package and schema restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos'],'settings cron and HPOS restored');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'real provider budget and circuit not reset or refunded');
  $check(!defined('SANRO_AI_GROQ_KB_QA')&&!defined('SANRO_AI_LOGIN_QA')&&!defined('SANRO_AI_GUEST_QA'),'process-only fixture gates not persisted');
  $owned=$read('owned');foreach($owned['pages'] as $id)$check(get_post($id)===null,'owned synthetic KB removed');foreach($owned['orders'] as $id)$check(!wc_get_order($id),'owned synthetic order removed');foreach($owned['users'] as $id)$check(!get_user_by('id',$id),'owned synthetic customer removed');
 }else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='Runtime audit fixture phase failed';}
$save('report-'.$phase,['cycle'=>95,'phase'=>$phase,'checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error,'fixture_transport_calls'=>$fixture_calls,'usage'=>$counts(),'http_attempts_blocked'=>$GLOBALS['qa95_http_blocked']??0,'mail_short_circuits'=>$GLOBALS['qa95_mail_short_circuits']??0,'actual_provider_requests'=>0,'scope'=>'in-process existing WordPress candidate checks; no new HTTP listener or real provider transport']);
if($error)WP_CLI::error('Sanitized runtime audit fixture failure; private recovery state retained');
