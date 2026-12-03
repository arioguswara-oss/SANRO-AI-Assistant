<?php
// Run only with the existing isolated wpqa runtime; never load in a web request.
if (!defined('WP_CLI') || !WP_CLI || DB_NAME !== 'sanro_ai_qa' || realpath(ABSPATH) !== '/home/sanro/sanro-ai-qa/wordpress') {
    throw new RuntimeException('Isolated QA runtime required');
}
$out = $args[0] ?? '';
if (!is_dir($out)) throw new RuntimeException('Evidence directory required');
if (($args[1]??'')==='verify') {
    global $wpdb;
    $sync=wc_get_container()->get(\Automattic\WooCommerce\Internal\DataStores\Orders\DataSynchronizer::class);
    $files=[];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__).'/sanro-ai-assistant',FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->isFile()) { $relative=substr($file->getPathname(),strlen(dirname(__DIR__).'/sanro-ai-assistant/')); $files[$relative]=hash_file('sha256',$file->getPathname())===hash_file('sha256',dirname(SANRO_AI_FILE).'/'.$relative); }
    }
    $checks=[
        'HPOS restored ON'=>get_option('woocommerce_custom_orders_table_enabled')==='yes',
        'schema and indexes ready'=>SANRO_AI_Schema::ready()&&SANRO_AI_Schema::verify(),
        'cron remains scheduled'=>(bool)wp_next_scheduled(SANRO_AI_Conversation::CRON),
        'no migration lease'=>!get_option('sanro_ai_schema_lock'),
        'no synthetic users'=>(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users} WHERE user_login LIKE 'qa84-%'")===0,
        'no synthetic products or pages'=>(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_title LIKE 'QA84 %'")===0,
        'no synthetic HPOS orders'=>(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wc_orders WHERE billing_email LIKE '%@example.test' AND (billing_email LIKE 'qa84-%' OR billing_email LIKE 'foreign-%' OR billing_email LIKE 'changed-%')")===0,
        'no pending HPOS synchronization'=>$sync->get_current_orders_pending_sync_count()===0,
        'guest QA flag remains off'=>!SANRO_AI_Feature_QA::enabled('SANRO_AI_GUEST_QA'),
        'login QA flag remains off'=>!SANRO_AI_Feature_QA::enabled('SANRO_AI_LOGIN_QA'),
        'public inference remains off'=>!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),
        'persistent mail block works'=>wp_mail('qa84-verify@example.test','Synthetic blocked probe','No delivery')===false,
        'installed plugin bytes match checkout'=>!in_array(false,$files,true),
    ];
    $report=['cycle'=>84,'method'=>'Independent wpqa process after fixture cleanup','checks'=>$checks,'installed_files_compared'=>count($files),'passed'=>count(array_filter($checks))];
    file_put_contents($out.'/cycle-84-restoration.json',wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
    echo wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
    if (in_array(false,$checks,true)) WP_CLI::error('Post-run restoration failed');
    return;
}
$checks = []; $http = 0; $mail = 0; $code = ''; $mail_ok = true;
$check = function ($ok, $label) use (&$checks) { $checks[] = ['check'=>$label,'pass'=>(bool)$ok]; if (!$ok) throw new RuntimeException($label); };
add_filter('pre_http_request', function () use (&$http) { $http++; return new WP_Error('qa_blocked','All HTTP blocked'); }, PHP_INT_MAX);
// Override the existing false short circuit only to capture synthetic messages in memory.
// Returning a boolean always prevents PHPMailer from running.
add_filter('pre_wp_mail', function ($pre, $atts) use (&$mail,&$code,&$mail_ok) {
    if (!str_ends_with((string)$atts['to'], '@example.test')) return false;
    $mail++; preg_match('/Kode verifikasi: ([0-9]{6})/', $atts['message'], $m); $code=$m[1]??'';
    return $mail_ok;
}, PHP_INT_MAX, 2);
global $wpdb;
$saved = [];
foreach ([SANRO_AI_Settings::OPTION,SANRO_AI_Schema::OPTION,'woocommerce_custom_orders_table_enabled','woocommerce_custom_orders_table_data_sync_enabled'] as $key) {
    $saved[$key] = get_option($key, null);
}
$rates = $wpdb->get_col('SELECT digest FROM '.SANRO_AI_Actions::table());
$posts=[]; $users=[]; $orders=[]; $error=null; $widget='';
$uid=get_current_user_id(); $https=$_SERVER['HTTPS']??null;
$baseline=['wp'=>get_bloginfo('version'),'woo'=>WC_VERSION,'plugin'=>SANRO_AI_VERSION,'schema'=>SANRO_AI_Schema::verify(),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'cron_scheduled'=>(bool)wp_next_scheduled(SANRO_AI_Conversation::CRON)];
$req = function ($path,$body,$nonce='') { $r=new WP_REST_Request('POST','/sanro-ai/v1/'.$path); $r->set_header('Content-Type','application/json'); if ($nonce) $r->set_header('X-WP-Nonce',$nonce); $r->set_body(wp_json_encode($body)); return apply_filters('rest_post_dispatch',rest_do_request($r),rest_get_server(),$r); };
try {
    $check($baseline['schema'] && $baseline['cron_scheduled'], 'reuse ready schema and scheduled cron');
    $admin=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']); wp_set_current_user((int)$admin[0]);
    $check(SANRO_AI_Schema::migrate(), 'idempotent real dbDelta baseline');
    update_option(SANRO_AI_Schema::OPTION,0);
    $check(!SANRO_AI_Schema::ready() && is_wp_error(SANRO_AI_Customer_Session::gate(new WP_REST_Request())), 'unready schema denies login access');
    $check(SANRO_AI_Schema::migrate() && SANRO_AI_Schema::verify(), 'upgrade marker zero to current with actual dbDelta');
    $table=SANRO_AI_Customer::table(); $wpdb->query("ALTER TABLE `$table` DROP INDEX expires");
    $check(!SANRO_AI_Schema::verify(), 'detect missing expiry index despite ready marker');
    $check(SANRO_AI_Schema::migrate() && SANRO_AI_Schema::verify(), 'repair missing index under installer lease');
    update_option(SANRO_AI_Schema::OPTION, SANRO_AI_Schema::VERSION+1);
    $check(!SANRO_AI_Schema::migrate() && (int)get_option(SANRO_AI_Schema::OPTION)===SANRO_AI_Schema::VERSION+1, 'future version downgrade refused');
    update_option(SANRO_AI_Schema::OPTION,SANRO_AI_Schema::VERSION);
    $check(!get_option('sanro_ai_schema_lock'), 'migration lease released');
    $page=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'QA84 Kebijakan sintetis','post_content'=>'QA84 Kebijakan sintetis berlaku selama tujuh hari.']); $posts[]=$page;
    $private=wp_insert_post(['post_type'=>'page','post_status'=>'private','post_title'=>'QA84 Rahasia','post_content'=>'QA84 rahasia internal.']); $posts[]=$private;
    update_option(SANRO_AI_Settings::OPTION,array_replace(SANRO_AI_Settings::defaults(),['enabled'=>true,'faq'=>'Jam sintetis?|Buka pukul sembilan sintetis.','kb_pages'=>"$page,$private",'ai_public_qa'=>false,'provider_test'=>false]));
    $p=new WC_Product_Simple(); $p->set_name('QA84 Katalog sintetis'); $p->set_status('publish'); $p->set_regular_price('84000'); $p->set_stock_status('instock'); $posts[]=$p->save();
    $hidden=new WC_Product_Simple(); $hidden->set_name('QA84 Katalog rahasia'); $hidden->set_status('publish'); $hidden->set_catalog_visibility('hidden'); $hidden->set_regular_price('1'); $posts[]=$hidden->save();
    $variable=new WC_Product_Variable(); $variable->set_name('QA84 Variasi sintetis'); $variable->set_status('publish'); $attr=new WC_Product_Attribute(); $attr->set_name('Ukuran'); $attr->set_options(['M']); $attr->set_visible(true); $attr->set_variation(true); $variable->set_attributes([$attr]); $posts[]=$variable->save();
    $v=new WC_Product_Variation(); $v->set_parent_id($variable->get_id()); $v->set_attributes(['ukuran'=>'M']); $v->set_regular_price('85000'); $v->set_stock_status('outofstock'); $posts[]=$v->save(); WC_Product_Variable::sync($variable->get_id());
    wp_set_current_user(0); $_SERVER['REMOTE_ADDR']='192.0.2.84';
    $r=$req('catalog',['query'=>'QA84 Katalog']); $data=$r->get_data();
    $check($r->get_status()===200 && count($data['products'])===1 && $data['products'][0]['product_id']===$p->get_id() && $data['products'][0]['price_type']==='woocommerce' && $data['products'][0]['stock']==='instock', 'REST catalog native price stock and hidden exclusion');
    $r=$req('catalog',['query'=>'QA84 Variasi']); $d=$r->get_data()['products'][0]??[];
    $check(count($d['variations']??[])===1 && $d['variations'][0]['stock']==='outofstock' && in_array('M',$d['variations'][0]['attributes'],true), 'REST native variation attributes price and stock');
    $r=$req('knowledge',['query'=>'QA84 Kebijakan sintetis']); $d=$r->get_data();
    $check($r->get_status()===200 && str_contains($d['answer']??'','tujuh hari') && $d['source']===get_permalink($page), 'REST approved KB grounded answer');
    $check(SANRO_AI_Knowledge::answer('QA84 Rahasia')['answer']===null, 'private KB excluded');
    $check(SANRO_AI_Knowledge::answer('informasi yang tidak ada')['answer']===null, 'unknown KB abstains');
    $check(str_contains($r->get_headers()['Cache-Control']??'', 'no-store'), 'REST response private no-store');
    $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()) && is_wp_error(SANRO_AI_Customer::gate()), 'provider and guest defaults closed on HTTP');
    define('SANRO_AI_GUEST_QA',true); define('SANRO_AI_LOGIN_QA',true);
    // Process-only TLS signal tests application gates, not actual HTTPS/cookie transport.
    $_SERVER['HTTPS']='on';
    foreach (['yes','no'] as $mode) {
        $sync=wc_get_container()->get(\Automattic\WooCommerce\Internal\DataStores\Orders\DataSynchronizer::class);
        if ($orders) $sync->process_batch(array_column($orders,0));
        update_option('woocommerce_custom_orders_table_data_sync_enabled','no');
        update_option('woocommerce_custom_orders_table_enabled',$mode);
        $check(\Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled()===($mode==='yes'), "HPOS $mode actual selected storage");
        $tag=bin2hex(random_bytes(5)); $email="qa84-$tag@example.test";
        $user=wp_insert_user(['user_login'=>'qa84-'.$tag,'user_pass'=>wp_generate_password(32),'user_email'=>$email,'role'=>'customer']); $users[]=$user;
        $o=wc_create_order(['customer_id'=>$user,'status'=>'processing']); $o->set_billing_email($email); $o->save(); $orders[]=[$o->get_id(),$mode];
        $other=wc_create_order(['customer_id'=>0,'status'=>'pending']); $other->set_billing_email('foreign-'.$tag.'@example.test'); $other->save(); $orders[]=[$other->get_id(),$mode];
        $store=$o->get_data_store()->get_current_class_name();
        $check($mode==='yes'?str_contains($store,'OrdersTableDataStore'):str_contains($store,'WC_Order_Data_Store_CPT'), "HPOS $mode actual Woo CRUD storage class");
        wp_set_current_user($user); $nonce=wp_create_nonce('wp_rest');
        $r=$req('order/owned',['order_id'=>(string)$o->get_id()],$nonce);
        $check($r->get_status()===200 && $r->get_data()['order_id']===$o->get_id(), "HPOS $mode logged-in own order");
        $check($req('order/owned',['order_id'=>(string)$other->get_id()],$nonce)->get_status()===403, "HPOS $mode foreign order denied");
        $check($req('order/owned',['order_id'=>(string)$o->get_id()],'invalid')->get_status()===403, "HPOS $mode invalid nonce denied");
        $r=$req('orders/owned',[],$nonce); $check(count($r->get_data()['orders']??[])===1, "HPOS $mode recent list scoped to owner");
        wp_set_current_user(0);
        $check($req('order/owned',['order_id'=>(string)$o->get_id()],$nonce)->get_status()===403, "HPOS $mode logged-out access denied");
        $_SERVER['REMOTE_ADDR']='192.0.2.'.($mode==='yes'?85:86);
        $r=$req('order/start',['order_id'=>(string)$o->get_id(),'identifier'=>$email]); $token=$r->get_data()['challenge']??''; $otp=$code;
        $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE challenge=%s",SANRO_AI_Customer::digest('challenge',$token)),ARRAY_A);
        $check($r->get_status()===200 && strlen($otp)===6 && $row && $row['proof']!==$otp && $row['billing']!==$email, "HPOS $mode synthetic OTP captured and only HMAC persisted");
        $r=$req('order/verify',['challenge'=>$token,'otp'=>$otp]);
        $check($r->get_status()===200 && $r->get_data()['order_id']===$o->get_id(), "HPOS $mode OTP verified through actual SQL");
        $check($req('order/verify',['challenge'=>$token,'otp'=>$otp])->get_status()===403, "HPOS $mode OTP replay denied");
        $before=$mail; $r=$req('order/start',['order_id'=>(string)$other->get_id(),'identifier'=>$email]);
        $check($r->get_status()===200 && isset($r->get_data()['challenge']) && $mail===$before, "HPOS $mode wrong identifier generic no mail");
        $seed=function ($expires,$attempts=0) use ($wpdb,$table,$o,$email) { $t=bin2hex(random_bytes(32)); $wpdb->insert($table,['challenge'=>SANRO_AI_Customer::digest('challenge',$t),'proof'=>SANRO_AI_Customer::digest('otp',$t.':123456'),'billing'=>SANRO_AI_Customer::digest('billing',$email),'order_id'=>$o->get_id(),'expires'=>$expires,'attempts'=>$attempts]); return $t; };
        $t=$seed(time()-1); $check($req('order/verify',['challenge'=>$t,'otp'=>'123456'])->get_status()===403, "HPOS $mode expired OTP denied");
        $t=$seed(time()+300,5); $check($req('order/verify',['challenge'=>$t,'otp'=>'123456'])->get_status()===403, "HPOS $mode attempt cap denied");
        $t=$seed(time()+300); $o->set_billing_email('changed-'.$tag.'@example.test'); $o->save();
        $check($req('order/verify',['challenge'=>$t,'otp'=>'123456'])->get_status()===403, "HPOS $mode billing change invalidates OTP");
        $o->set_billing_email($email); $o->save(); $mail_ok=false;
        $r=$req('order/start',['order_id'=>(string)$o->get_id(),'identifier'=>$email]); $t=$r->get_data()['challenge'];
        $check(!$wpdb->get_var($wpdb->prepare("SELECT challenge FROM $table WHERE challenge=%s",SANRO_AI_Customer::digest('challenge',$t))), "HPOS $mode blocked-mail failure removes challenge"); $mail_ok=true;
    }
    $_SERVER['HTTPS']='off'; wp_set_current_user(0);
    $check(is_wp_error(SANRO_AI_Customer::gate()) && is_wp_error(SANRO_AI_Customer_Session::gate(new WP_REST_Request())), 'HTTP denies guest and login even with process QA flags');
    SANRO_AI_Widget::assets(); ob_start(); SANRO_AI_Widget::render(); $markup=ob_get_clean();
    $scripts=wp_scripts(); $config=$scripts->get_data('sanro-ai-widget','data');
    $widget='<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'.file_get_contents(dirname(SANRO_AI_FILE).'/assets/widget.css').'</style><body><main><h1>Cycle 84 synthetic QA</h1></main>'.$markup.'<script>'.$config.'</script><script>'.file_get_contents(dirname(SANRO_AI_FILE).'/assets/widget.js').'</script></body></html>';
    file_put_contents($out.'/cycle-84-widget.html',$widget);
    $check(str_contains($markup,'sanro-ai-widget') && !str_contains($markup,'sa-ai-consent') && !str_contains($markup,'class="sa-order"'), 'actual WP widget render with provider and HTTP customer controls closed');
    $check($http===0,'zero HTTP requests attempted during acceptance');
} catch (Throwable $e) { $error=get_class($e).': '.$e->getMessage(); }
finally {
    $sync=wc_get_container()->get(\Automattic\WooCommerce\Internal\DataStores\Orders\DataSynchronizer::class);
    if ($orders) $sync->process_batch(array_column($orders,0));
    foreach (array_reverse($orders) as [$id,$mode]) { $o=wc_get_order($id); if ($o) $o->delete(true); $wpdb->delete(SANRO_AI_Customer::table(),['order_id'=>$id]); }
    if ($orders) $sync->process_batch(array_column($orders,0));
    foreach (array_reverse($posts) as $id) wp_delete_post($id,true);
    require_once ABSPATH.'wp-admin/includes/user.php'; foreach ($users as $id) if (is_int($id)) wp_delete_user($id);
    foreach ($saved as $key=>$value) { if ($value===null) delete_option($key); else update_option($key,$value); }
    $now=$wpdb->get_col('SELECT digest FROM '.SANRO_AI_Actions::table()); foreach (array_diff($now,$rates) as $digest) $wpdb->delete(SANRO_AI_Actions::table(),['digest'=>$digest]);
    wp_set_current_user($uid); if ($https===null) unset($_SERVER['HTTPS']); else $_SERVER['HTTPS']=$https;
}
$report=['cycle'=>84,'baseline'=>$baseline,'checks'=>$checks,'passed'=>count(array_filter($checks,fn($c)=>$c['pass'])),'error'=>$error,'safety'=>['http_attempts_blocked'=>$http,'synthetic_mail_intercepted'=>$mail,'real_mail_sent'=>0,'qa_flags_persisted'=>false],'restored'=>['hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'settings'=>get_option(SANRO_AI_Settings::OPTION,null)===$saved[SANRO_AI_Settings::OPTION],'schema'=>SANRO_AI_Schema::verify(),'schema_marker'=>get_option(SANRO_AI_Schema::OPTION),'cron_scheduled'=>(bool)wp_next_scheduled(SANRO_AI_Conversation::CRON)]];
file_put_contents($out.'/cycle-84-runtime.json',wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
echo wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
if ($error) WP_CLI::error($error);
