<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if(!str_starts_with($dir,'/tmp/sanro-qa106-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$counts=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuit=static function(){ $name=SANRO_AI_Usage::circuit('groq:openai/gpt-oss-20b');return ['value'=>get_option('_transient_'.$name,false),'timeout'=>get_option('_transient_timeout_'.$name,false)];};
$functional=static function(){ $s=(array)get_option(SANRO_AI_Settings::OPTION,[]);return ['name'=>$s['name']??'','greeting'=>$s['greeting']??'','side'=>$s['side']??'','color'=>$s['color']??'','avatar'=>(int)($s['avatar']??0),'widget_enabled'=>(bool)($s['enabled']??false),'faq'=>count(SANRO_AI_Settings::faqs()),'kb'=>count(SANRO_AI_Knowledge::ids($s['kb_pages']??'')),'quick_actions'=>count(SANRO_AI_Experience::quick($s)),'whatsapp'=>SANRO_AI_Settings::whatsapp()!== ''];};
global $wpdb;
$checks=[];$error=null;$fixture_calls=0;$owned=['pages'=>[],'orders'=>[],'users'=>[],'challenges'=>[]];
$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
$request=static function($route,array $body){$r=new WP_REST_Request('POST','/sanro-ai/v1/'.$route);$r->set_header('Content-Type','application/json');$r->set_body(wp_json_encode($body));return $r;};
try{
 $check(defined('WP_HTTP_BLOCK_EXTERNAL')&&WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny policy unchanged');
 $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get())&&!defined('SANRO_AI_PUBLIC_GROQ_QA'),'public inference and Groq public gate OFF');
 if($phase==='baseline'){
  $check(SANRO_AI_Schema::verify(),'reuse ready existing schema');
  $originalSettings=get_option(SANRO_AI_Settings::OPTION,null);$originalFunctional=$functional();$faqLines=[];$actions=[];for($i=1;$i<=7;$i++){$faqLines[]='Pilot FAQ '.$i.'|Jawaban sintetis '.$i; if($i<=4)$actions[]='Pilot action '.$i.'|faq|Pilot FAQ '.$i;}
  update_option(SANRO_AI_Settings::OPTION,['name'=>'Sandra Kaoscetak.id','greeting'=>'Halo, ini fixture Sandra.','side'=>'left','color'=>'#1a1a1a','avatar'=>4242,'enabled'=>false,'phone'=>'6281234567890','wa_message'=>'Synthetic pilot only','faq'=>implode("\n",$faqLines),'kb_pages'=>implode(',',range(1001,1014)),'quick_actions'=>implode("\n",$actions)]);
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>$originalSettings,'functional'=>$functional(),'original_functional'=>$originalFunctional,'usage'=>$counts(),'circuit'=>$circuit(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled')]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.12-dev','latest packaged candidate loaded');$save('owned',$owned);
  $check($functional()===$read('baseline')['functional'],'Sandra identity, locked appearance, 14 KB IDs, 7 FAQ, 4 actions and WhatsApp preserved by upgrade');
  $_SERVER['HTTPS']='on';$_SERVER['REQUEST_METHOD']='POST';$_SERVER['REMOTE_ADDR']='192.0.2.102';
  $check(!defined('AW_SHIPPING_VERSION'),'vendor plugin not installed in fixture runtime');
  foreach(['SANRO_AI_SHIPMENT_QA','SANRO_AI_LOGIN_QA','SANRO_AI_GUEST_QA'] as $flag) {
   $check(!defined($flag),'fixture gate not persisted: '.$flag);
   define($flag,true);
  }
  define('AW_SHIPPING_VERSION','9.3.0'); // Simulate only the source-verified vendor version; no vendor activation.
  $admin=wp_insert_user(['user_login'=>'qa106_admin_'.bin2hex(random_bytes(5)),'user_pass'=>bin2hex(random_bytes(32)),'user_email'=>'admin106@example.test','role'=>'administrator']);$owned['users'][]=$admin;$save('owned',$owned);
  $uid=wp_insert_user(['user_login'=>'qa106_'.bin2hex(random_bytes(6)),'user_pass'=>bin2hex(random_bytes(32)),'user_email'=>'cycle106@example.test','role'=>'customer']);
  $check(is_int($uid)&&$uid>0,'run-owned synthetic customer created');$owned['users'][]=$uid;$save('owned',$owned);
  foreach([[$uid,'jne','QA106JNE123'],[0,'jnt','QA106JNT123']] as [$owner,$carrier,$awb]){
   $order=wc_create_order(['customer_id'=>$owner]);
   $check($order instanceof WC_Order,'synthetic WooCommerce order created');
   $owned['orders'][]=$order->get_id();$save('owned',$owned);
   $order->set_billing_email('cycle106@example.test');$order->set_total(12345);$order->set_payment_method('synthetic-qa');$order->set_status('processing');
   $order->update_meta_data('_sanro_qa106_owned',basename($dir));
   foreach(['_woocommerce_agenwebsite_tracking_number'=>$awb,'_woocommerce_agenwebsite_tracking_courier'=>$carrier,'_aw_fulfillment_tracking_number'=>$awb,'_aw_fulfillment_courier'=>$carrier,'_aw_fulfillment_tracking_status'=>'IN TRANSIT'] as $key=>$value)$order->update_meta_data($key,$value);
   $order->save();
  }
  $product=new WC_Product_Simple();$product->set_name('Cycle106 Synthetic T-Shirt');$product->set_status('publish');$product->set_catalog_visibility('visible');$product->set_regular_price('12345');$product->set_price('12345');$product->set_manage_stock(true);$product->set_stock_quantity(7);$product->set_stock_status('instock');$product_id=$product->save();$owned['products'][]=$product_id;$save('owned',$owned);
  $s=array_replace(SANRO_AI_Settings::get(),['enabled'=>true,'provider_test'=>false,'ai_public_qa'=>false,'guest_verification'=>true,'order_lookup'=>true,'shipment_verified'=>true,'shipment_awb'=>'','shipment_carrier'=>'','shipment_url_key'=>'','shipment_url_host'=>'','faq'=>'Jam toko Cycle106|Jawaban FAQ sintetis Cycle106.']);update_option(SANRO_AI_Settings::OPTION,$s);
  wp_set_current_user(0);
  $response=rest_do_request($request('knowledge',['query'=>'Jam toko Cycle106','ai_consent'=>false]));
  $check($response->get_status()===200&&($response->get_data()['answer']??null)==='Jawaban FAQ sintetis Cycle106.','deterministic native FAQ with public AI OFF');
  $p=SANRO_AI_Catalog::public_product((int)$product_id);$check($p instanceof WC_Product&&$p->get_price()==='12345'&&$p->get_stock_status()==='instock'&&(int)$p->get_stock_quantity()===7,'synthetic product price and stock remain authoritative native catalog values');
  $paid=wc_get_order($owned['orders'][0]);$check($paid&&$paid->get_status()==='processing'&&$paid->is_paid()&&$paid->get_payment_method()==='synthetic-qa','synthetic payment and order status read without payment request');
  $vaultProvider='';foreach(['openai','gemini','openrouter','groq'] as $candidate){if(get_option(SANRO_AI_Credential_Vault::PREFIX.$candidate,null)===null){$vaultProvider=$candidate;break;}}
  $check($vaultProvider!=='','isolated empty credential slot selected for reversible vault test');$save('vault-test',['provider'=>$vaultProvider,'option'=>'sanro_ai_credential_v1_'.$vaultProvider]);$fake='Cycle106SyntheticCredentialNotARealKey';
  $check(SANRO_AI_Credential_Vault::save($vaultProvider,$fake),'encrypted credential persists through WordPress option API');$cipher=SANRO_AI_Credential_Vault::stored($vaultProvider);$auto=$wpdb->get_var($wpdb->prepare("SELECT autoload FROM {$wpdb->options} WHERE option_name=%s",SANRO_AI_Credential_Vault::PREFIX.$vaultProvider));
  $check($cipher!==$fake&&str_starts_with($cipher,'v1:')&&SANRO_AI_Credential_Vault::get($vaultProvider)===$fake,'credential is encrypted, provider-bound and decrypts only server-side');$check(in_array($auto,['no','off','auto-off'],true),'credential option has a WordPress non-autoload value (observed '.(is_string($auto)?preg_replace('/[^a-z-]/','',$auto):'missing').')');
  $rawSettings=(string)wp_json_encode(get_option(SANRO_AI_Settings::OPTION,[]));$check(!str_contains($rawSettings,$fake)&&!str_contains(wp_json_encode(SANRO_AI_Credential_Vault::status()),$fake),'credential absent from settings and status surface');
  wp_set_current_user($admin);ob_start();SANRO_AI_Settings::page();$settingsHtml=ob_get_clean();$check(!str_contains($settingsHtml,$fake)&&str_contains($settingsHtml,'credential tersimpan terenkripsi (masked)'),'dashboard masks credential and never renders its value');
  ob_start();SANRO_AI_Standalone::pilot_page();$pilotHtml=ob_get_clean();$check(str_contains($pilotHtml,'Private Pilot')&&str_contains($pilotHtml,'sanro_ai_private_pilot')&&!str_contains($pilotHtml,$fake),'private pilot dashboard carries admin nonce and no credential');
  wp_set_current_user(0);
  wp_set_current_user($uid);$nonce=wp_create_nonce('wp_rest');
  $r=$request('order/owned',['order_id'=>(string)$owned['orders'][0]]);$r->set_header('X-WP-Nonce',$nonce);
  $check(SANRO_AI_Customer_Session::gate($r)===true,'valid synthetic owner session');
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA106JNE123'&&($snapshot['shipment']['carrier']??null)==='jne'&&($snapshot['shipment']['status']??null)==='in_transit','owner snapshot reads persisted WooCommerce vendor metadata');
  $check(($snapshot['shipment']['tracking_url']??null)==='https://www.jne.co.id/tracking-package','owner verified JNE link');
  $foreign=$request('order/owned',['order_id'=>(string)$owned['orders'][1]]);$foreign->set_header('X-WP-Nonce',$nonce);
  $check(is_wp_error(SANRO_AI_Customer_Session::lookup($foreign)),'foreign order denied');
  $order=wc_get_order($owned['orders'][0]);$order->update_meta_data('_aw_fulfillment_tracking_number','DIFFERENT102');$order->save();
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA106JNE123'&&array_key_exists('status',$snapshot['shipment'])&&$snapshot['shipment']['status']===null,'conflicting stored resi cannot disclose stale tracking status');
  $order->delete_meta_data('_woocommerce_agenwebsite_tracking_number');$order->delete_meta_data('_aw_fulfillment_tracking_number');$order->save();
  $snapshot=SANRO_AI_Customer_Session::lookup($r);
  $check(is_array($snapshot)&&array_key_exists('shipment',$snapshot)&&$snapshot['shipment']===null,'missing resi omitted from verified snapshot');
  wp_set_current_user(0);
  $check(is_wp_error(SANRO_AI_Customer_Session::gate($r)),'logged-out owner route denied');
  $check(SANRO_AI_Customer::gate()===true,'guest OTP behind existing gates');
  $start=SANRO_AI_Customer::start($request('order/start',['order_id'=>(string)$owned['orders'][1],'identifier'=>'cycle106@example.test']));
  $check(is_array($start)&&isset($start['challenge'])&&is_string($GLOBALS['qa106_otp']??null),'synthetic OTP intercepted in memory only');
  $owned['challenges'][]=SANRO_AI_Customer::digest('challenge',$start['challenge']);$save('owned',$owned);
  $verify=$request('order/verify',['challenge'=>$start['challenge'],'otp'=>$GLOBALS['qa106_otp']]);
  $snapshot=SANRO_AI_Customer::verify($verify);
  $check(is_array($snapshot)&&($snapshot['shipment']['awb']??null)==='QA106JNT123'&&($snapshot['shipment']['carrier']??null)==='jnt'&&($snapshot['shipment']['status']??null)==='in_transit','verified guest receives actual WC metadata snapshot');
  $check(!isset($snapshot['shipment']['tracking_url']),'guest unsupported direct link omitted');
  $check(is_wp_error(SANRO_AI_Customer::verify($verify)),'OTP replay denied');unset($GLOBALS['qa106_otp']);
  $s['shipment_verified']=false;update_option(SANRO_AI_Settings::OPTION,$s);
  $check(SANRO_AI_Feature_QA::shipment(wc_get_order($owned['orders'][1]))===null,'admin opt-out stops shipment read');
  $b=$read('baseline');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'provider counters and circuit unchanged');
  $check(($GLOBALS['qa106_http_blocked']??0)===0,'no outgoing HTTP attempted by candidate');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');$owned=is_file($dir.'/owned.json')?$read('owned'):$owned;
  foreach($owned['challenges'] as $challenge){global $wpdb;$wpdb->delete(SANRO_AI_Customer::table(),['challenge'=>$challenge],['%s']);}
  foreach($owned['orders'] as $id){$order=wc_get_order($id);if($order)$order->delete(true);}
  foreach($owned['pages'] as $id)wp_delete_post($id,true);
  require_once ABSPATH.'wp-admin/includes/user.php';foreach($owned['users'] as $id)wp_delete_user($id);
  if(isset($owned['products']))foreach($owned['products'] as $id){$product=wc_get_product($id);if($product)$product->delete(true);}
  if(is_file($dir.'/vault-test.json')){$v=$read('vault-test');delete_option(SANRO_AI_Credential_Vault::PREFIX.$v['provider']);}
  if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else update_option(SANRO_AI_Settings::OPTION,$b['settings']);
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'real provider budgets and circuit retained exactly');
  if(is_file($dir.'/vault-test.json')){$v=$read('vault-test');$check(get_option($v['option'],null)===null,'temporary synthetic credential removed byte cleanly');}
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version']&&SANRO_AI_Schema::verify(),'original QA package and schema restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&$functional()===$b['original_functional']&&wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos'],'original QA settings, cron and HPOS restored');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'real provider budget and circuit not reset or refunded');
  $check(!defined('SANRO_AI_SHIPMENT_QA')&&!defined('AW_SHIPPING_VERSION')&&!defined('SANRO_AI_LOGIN_QA')&&!defined('SANRO_AI_GUEST_QA'),'process-only fixture gates not persisted');
  $owned=$read('owned');foreach($owned['pages'] as $id)$check(get_post($id)===null,'owned synthetic KB removed');foreach($owned['orders'] as $id)$check(!wc_get_order($id),'owned synthetic order removed');foreach($owned['users'] as $id)$check(!get_user_by('id',$id),'owned synthetic user removed');foreach($owned['products']??[] as $id)$check(!wc_get_product($id),'owned synthetic product removed');
 }else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='Native synthetic runtime fixture phase failed';}
$save('report-'.$phase,['cycle'=>106,'phase'=>$phase,'runtime_revision'=>'acceptance-1','checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error,'fixture_transport_calls'=>$fixture_calls,'usage'=>$counts(),'http_attempts_blocked'=>$GLOBALS['qa106_http_blocked']??0,'mail_short_circuits'=>$GLOBALS['qa106_mail_short_circuits']??0,'actual_provider_requests'=>0,'scope'=>'Actual isolated WordPress/WooCommerce CRUD, encrypted synthetic vault option, product/payment/ownership fixtures; simulated vendor version, no vendor runtime or provider transport']);
if($error)WP_CLI::error('Sanitized runtime audit fixture failure; private recovery state retained');
