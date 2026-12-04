<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if(!str_starts_with($dir,'/tmp/sanro-qa102-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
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
  $check(SANRO_AI_VERSION==='0.11.11-dev','latest packaged candidate loaded');$save('owned',$owned);
  $_SERVER['HTTPS']='on';$_SERVER['REQUEST_METHOD']='POST';$_SERVER['REMOTE_ADDR']='192.0.2.102';
  $check(!defined('AW_SHIPPING_VERSION'),'vendor plugin not installed in fixture runtime');
  foreach(['SANRO_AI_SHIPMENT_QA','SANRO_AI_LOGIN_QA','SANRO_AI_GUEST_QA'] as $flag) {
   $check(!defined($flag),'fixture gate not persisted: '.$flag);
   define($flag,true);
  }
  define('AW_SHIPPING_VERSION','9.3.0'); // Simulate only the source-verified vendor version; no vendor activation.
  $uid=wp_insert_user(['user_login'=>'qa102_'.bin2hex(random_bytes(6)),'user_pass'=>bin2hex(random_bytes(32)),'user_email'=>'cycle102@example.test','role'=>'customer']);
  $check(is_int($uid)&&$uid>0,'run-owned synthetic customer created');$owned['users'][]=$uid;$save('owned',$owned);
  foreach([[$uid,'jne','QA102JNE123'],[0,'jnt','QA102JNT123']] as [$owner,$carrier,$awb]){
   $order=wc_create_order(['customer_id'=>$owner]);
   $check($order instanceof WC_Order,'synthetic WooCommerce order created');
   $owned['orders'][]=$order->get_id();$save('owned',$owned);
   $order->set_billing_email('cycle102@example.test');
   $order->update_meta_data('_sanro_qa102_owned',basename($dir));
   foreach(['_woocommerce_agenwebsite_tracking_number'=>$awb,'_woocommerce_agenwebsite_tracking_courier'=>$carrier,'_aw_fulfillment_tracking_number'=>$awb,'_aw_fulfillment_courier'=>$carrier,'_aw_fulfillment_tracking_status'=>'IN TRANSIT'] as $key=>$value)$order->update_meta_data($key,$value);
   $order->save();
  }
  $s=array_replace(SANRO_AI_Settings::get(),['enabled'=>true,'provider_test'=>false,'ai_public_qa'=>false,'shipment_verified'=>true,'shipment_awb'=>'','shipment_carrier'=>'','shipment_url_key'=>'','shipment_url_host'=>'','faq'=>'Jam toko Cycle102|Jawaban FAQ sintetis Cycle102.']);update_option(SANRO_AI_Settings::OPTION,$s);
  wp_set_current_user(0);
  $response=rest_do_request($request('knowledge',['query'=>'Jam toko Cycle102','ai_consent'=>false]));
  $check($response->get_status()===200&&($response->get_data()['answer']??null)==='Jawaban FAQ sintetis Cycle102.','deterministic native FAQ with public AI OFF');
  wp_set_current_user($uid);$nonce=wp_create_nonce('wp_rest');
  $r=$request('order/owned',['order_id'=>(string)$owned['orders'][0]]);$r->set_header('X-WP-Nonce',$nonce);
  $check(SANRO_AI_Customer_Session::gate($r)===true,'valid synthetic owner session');
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA102JNE123'&&($snapshot['shipment']['carrier']??null)==='jne'&&($snapshot['shipment']['status']??null)==='in_transit','owner snapshot reads persisted WooCommerce vendor metadata');
  $check(($snapshot['shipment']['tracking_url']??null)==='https://www.jne.co.id/tracking-package','owner verified JNE link');
  $foreign=$request('order/owned',['order_id'=>(string)$owned['orders'][1]]);$foreign->set_header('X-WP-Nonce',$nonce);
  $check(is_wp_error(SANRO_AI_Customer_Session::lookup($foreign)),'foreign order denied');
  $order=wc_get_order($owned['orders'][0]);$order->update_meta_data('_aw_fulfillment_tracking_number','DIFFERENT102');$order->save();
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA102JNE123'&&array_key_exists('status',$snapshot['shipment'])&&$snapshot['shipment']['status']===null,'conflicting stored resi cannot disclose stale tracking status');
  $order->delete_meta_data('_woocommerce_agenwebsite_tracking_number');$order->delete_meta_data('_aw_fulfillment_tracking_number');$order->save();
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&array_key_exists('shipment',$snapshot)&&$snapshot['shipment']===null,'missing resi omitted from verified snapshot');
  wp_set_current_user(0);
  $check(is_wp_error(SANRO_AI_Customer_Session::gate($r)),'logged-out owner route denied');
  $check(SANRO_AI_Customer::gate()===true,'guest OTP behind existing gates');
  $start=SANRO_AI_Customer::start($request('order/start',['order_id'=>(string)$owned['orders'][1],'identifier'=>'cycle102@example.test']));
  $check(is_array($start)&&isset($start['challenge'])&&is_string($GLOBALS['qa102_otp']??null),'synthetic OTP intercepted in memory only');
  $owned['challenges'][]=SANRO_AI_Customer::digest('challenge',$start['challenge']);$save('owned',$owned);
  $verify=$request('order/verify',['challenge'=>$start['challenge'],'otp'=>$GLOBALS['qa102_otp']]);
  $snapshot=SANRO_AI_Customer::verify($verify);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA102JNT123'&&($snapshot['shipment']['carrier']??null)==='jnt'&&($snapshot['shipment']['status']??null)==='in_transit','verified guest receives actual WC metadata snapshot');
  $check(!isset($snapshot['shipment']['tracking_url']),'guest unsupported direct link omitted');
  $check(is_wp_error(SANRO_AI_Customer::verify($verify)),'OTP replay denied');unset($GLOBALS['qa102_otp']);
  $s['shipment_verified']=false;update_option(SANRO_AI_Settings::OPTION,$s);
  $check(SANRO_AI_Feature_QA::shipment(wc_get_order($owned['orders'][1]))===null,'admin opt-out stops shipment read');
  $b=$read('baseline');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'provider counters and circuit unchanged');
  $check(($GLOBALS['qa102_http_blocked']??0)===0,'no outgoing HTTP attempted by candidate');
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
  $check(!defined('SANRO_AI_SHIPMENT_QA')&&!defined('AW_SHIPPING_VERSION')&&!defined('SANRO_AI_LOGIN_QA')&&!defined('SANRO_AI_GUEST_QA'),'process-only fixture gates not persisted');
  $owned=$read('owned');foreach($owned['pages'] as $id)$check(get_post($id)===null,'owned synthetic KB removed');foreach($owned['orders'] as $id)$check(!wc_get_order($id),'owned synthetic order removed');foreach($owned['users'] as $id)$check(!get_user_by('id',$id),'owned synthetic customer removed');
 }else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='Native tracking fixture phase failed';}
$save('report-'.$phase,['cycle'=>102,'phase'=>$phase,'checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error,'fixture_transport_calls'=>$fixture_calls,'usage'=>$counts(),'http_attempts_blocked'=>$GLOBALS['qa102_http_blocked']??0,'mail_short_circuits'=>$GLOBALS['qa102_mail_short_circuits']??0,'actual_provider_requests'=>0,'scope'=>'Actual isolated WordPress/WooCommerce CRUD and ownership fixtures; simulated vendor version, no vendor runtime or provider transport']);
if($error)WP_CLI::error('Sanitized runtime audit fixture failure; private recovery state retained');
