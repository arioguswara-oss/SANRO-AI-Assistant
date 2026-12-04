<?php
// WP-CLI phases; all credentials/challenges stay in the private run directory.
if (!defined('WP_CLI') || !WP_CLI || DB_NAME !== 'sanro_ai_qa' || realpath(ABSPATH) !== '/home/sanro/sanro-ai-qa/wordpress') throw new RuntimeException('Existing isolated QA required');
$dir = $args[0] ?? ''; $phase = $args[1] ?? '';
if (!str_starts_with($dir, '/tmp/sanro-qa85-') || !is_dir($dir)) throw new RuntimeException('Private QA state required');
global $wpdb;
$read = static fn($name) => json_decode(file_get_contents($dir.'/'.$name.'.json'), true);
$save = static fn($name,$data) => file_put_contents($dir.'/'.$name.'.json', wp_json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$checks=[];
$check = static function ($ok,$label) use (&$checks) { $checks[]=['check'=>$label,'pass'=>(bool)$ok]; if (!$ok) throw new RuntimeException($label); };
$request = static function ($body) { $r=new WP_REST_Request('POST'); $r->set_header('Content-Type','application/json'); $r->set_body(wp_json_encode($body)); return $r; };
$admin=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
try {
    if ($phase === 'config') {
        $check(SANRO_AI_VERSION==='0.11.0-dev' && SANRO_AI_Schema::verify(), 'reuse exact Cycle 84 source and ready schema');
        $check(count_users()['total_users']===1 && (int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wc_orders")===0, 'QA contains only its administrator and no existing orders');
        $save('db', ['user'=>DB_USER,'password'=>DB_PASSWORD,'host'=>DB_HOST,'name'=>DB_NAME]);
        $save('baseline', ['version'=>SANRO_AI_VERSION,'schema'=>get_option(SANRO_AI_Schema::OPTION),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'theme'=>get_stylesheet(),'tables'=>$wpdb->get_col('SHOW TABLES'),'cache'=>(bool)wp_using_ext_object_cache(),'admin'=>(int)$admin[0]]);
    } elseif ($phase === 'fixtures') {
        $password=bin2hex(random_bytes(24)); $user=wp_insert_user(['user_login'=>'qa85-customer','user_pass'=>$password,'user_email'=>'cycle85@example.test','role'=>'customer']);
        $check(is_int($user), 'synthetic browser customer created');
        $order=wc_create_order(['customer_id'=>$user,'status'=>'processing']); $order->set_billing_email('cycle85@example.test'); $order->save();
        $foreign=wc_create_order(['customer_id'=>0,'status'=>'pending']); $foreign->set_billing_email('qa85-foreign@example.test'); $foreign->save();
        $page=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Kebijakan sintetis','post_content'=>'Kebijakan sintetis berlaku selama tujuh hari.']);
        $product=new WC_Product_Simple(); $product->set_name('Produk sintetis'); $product->set_status('publish'); $product->set_regular_price('85000'); $product->save();
        update_option(SANRO_AI_Settings::OPTION,array_replace(SANRO_AI_Settings::defaults(),['enabled'=>true,'faq'=>'Jam sintetis?|Buka pukul sembilan.','kb_pages'=>(string)$page,'conversation_qa'=>true,'review_days'=>2]));
        $save('fixtures',['user'=>$user,'login'=>'qa85-customer','password'=>$password,'order'=>$order->get_id(),'foreign'=>$foreign->get_id(),'page'=>$page,'product'=>$product->get_id()]);
        wp_set_current_user((int)$admin[0]);
        $check(SANRO_AI_Schema::ready() && (bool)wp_next_scheduled(SANRO_AI_Conversation::CRON), 'fixtures preserve schema and cron');
    } elseif ($phase === 'prepare-races') {
        $f=$read('fixtures'); $token=bin2hex(random_bytes(32)); $otp='123456';
        $wpdb->insert(SANRO_AI_Customer::table(),['challenge'=>SANRO_AI_Customer::digest('challenge',$token),'proof'=>SANRO_AI_Customer::digest('otp',$token.':'.$otp),'billing'=>SANRO_AI_Customer::digest('billing','cycle85@example.test'),'order_id'=>$f['order'],'expires'=>time()+300,'attempts'=>0]);
        foreach (['day','month'] as $period) { [$key]=SANRO_AI_Usage::bucket($period); $wpdb->delete(SANRO_AI_Actions::table(),['digest'=>$key]); }
        $save('races',['token'=>$token,'otp'=>$otp,'order'=>$f['order'],'shipment'=>['awb'=>'QA85SYNTHETIC','carrier'=>'synthetic'],'bucket'=>'qa85-'.bin2hex(random_bytes(8))]);
        $check(true,'fresh synthetic race inputs prepared without transport');
    } elseif ($phase === 'candidate-baseline') {
        $check(SANRO_AI_VERSION==='0.11.0-dev','Cycle 86 starts from restored Cycle 85 runtime');
        update_option('qa86_upgrade_sentinel','synthetic-before-upgrade',false);
    } elseif ($phase === 'candidate') {
        wp_set_current_user((int)$admin[0]); SANRO_AI_Schema::setup();
        $check(SANRO_AI_VERSION==='0.11.1-dev' && SANRO_AI_Schema::verify(),'corrected candidate activates and schema verifies');
        $check(get_option('qa86_upgrade_sentinel')==='synthetic-before-upgrade','corrected package preserves existing database data');
        update_option('qa86_upgrade_sentinel','synthetic-after-upgrade',false);
    } elseif ($phase === 'worker') {
        $race=$args[2]; $worker=$args[3]; $r=$read('races'); wp_set_current_user((int)$admin[0]);
        define('SANRO_AI_TRACKING_QA',true); define('SANRO_AI_TRACKING_DAILY_BUDGET',100); define('SANRO_AI_TRACKING_MONTHLY_BUDGET',200);
        $key=SANRO_AI_Tracking_Cache::key($r['order'],$r['shipment']);
        if ($race==='hold') $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,0)','sanro_track_'.substr($key,0,48)));
        file_put_contents($dir.'/ready-'.$race.'-'.$worker, 'ready');
        $end=microtime(true)+45; while (!is_file($dir.'/start-'.$race) && microtime(true)<$end) usleep(10000);
        if (!is_file($dir.'/start-'.$race)) throw new RuntimeException('Barrier timeout');
        if ($race==='otp') {
            $_SERVER['REMOTE_ADDR']='192.0.2.185'; $result=SANRO_AI_Customer::verify($request(['challenge'=>$r['token'],'otp'=>$r['otp']]));
            $ok=is_array($result)&&($result['order_id']??null)===$r['order'];
        } elseif ($race==='tracking' || $race==='denied') {
            $lease=SANRO_AI_Tracking_Cache::acquire($r['order'],$r['shipment']); $ok=$lease!==null;
            if ($lease) $save('lease',$lease);
        } elseif ($race==='rate') $ok=SANRO_AI_Actions::rate($r['bucket'],'synthetic',3,3600);
        elseif ($race==='month-rate') $ok=SANRO_AI_Actions::rate_month($r['bucket'].'-month','synthetic',2);
        elseif ($race==='budget') $ok=SANRO_AI_Usage::reserve_period('day',3);
        elseif ($race==='monthly') $ok=SANRO_AI_Usage::reserve_period('month',2);
        elseif ($race==='hold') { $ok=(string)$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)','sanro_track_'.substr($key,0,48)))==='1'; }
        else throw new RuntimeException('Unknown worker');
        $save('worker-'.$race.'-'.$worker,['allowed'=>$ok,'connection'=>(int)$wpdb->get_var('SELECT CONNECTION_ID()')]); return;
    } elseif ($phase === 'fencing') {
        wp_set_current_user((int)$admin[0]); $r=$read('races'); $lease=$read('lease'); $key=$lease['key'];
        $check(SANRO_AI_Tracking_Cache::store($lease,['status'=>'in_transit','events'=>[]]), 'winning lease stores under actual SQL advisory lock');
        $foreign=['key'=>$key,'lease'=>bin2hex(random_bytes(16)).':'.(time()+30)];
        $check(!SANRO_AI_Tracking_Cache::store($foreign,['status'=>'delivered','events'=>[]]), 'foreign unexpired writer fenced by direct SQL lease read');
        $replacement=bin2hex(random_bytes(16)).':'.(time()+30); update_option(SANRO_AI_Tracking_Cache::lock_name($key),$replacement);
        $check(!SANRO_AI_Tracking_Cache::store($lease,['status'=>'delivered','events'=>[]]), 'replaced writer cannot overwrite live successor');
        $new=['key'=>$key,'lease'=>$replacement];
        $check(SANRO_AI_Tracking_Cache::store($new,['status'=>'delivered','events'=>[]]), 'successor stores terminal delivery');
        delete_transient(SANRO_AI_Tracking_Cache::cache_name($key));
        $check(SANRO_AI_Tracking_Cache::cached($key)['status']==='delivered', 'terminal marker survives ordinary cache deletion across DB-backed transients');
        $check(!SANRO_AI_Tracking_Cache::release($key,$lease['lease']) && SANRO_AI_Tracking_Cache::release($key,$replacement), 'old release cannot delete successor lease');
        $check(SANRO_AI_Usage::count('day')===3 && SANRO_AI_Usage::count('month')===2, 'day and month budgets remain exactly capped after concurrent reservations');
    } elseif ($phase === 'retention') {
        define('SANRO_AI_CONVERSATION_QA',true); $_SERVER['HTTPS']='on'; $_SERVER['REMOTE_ADDR']='192.0.2.186';
        $check(!SANRO_AI_Conversation::record('Pertanyaan umum?', ['answer'=>'Jawaban sintetis'], false), 'no review persistence without per-turn consent');
        $check(!SANRO_AI_Conversation::record('email cycle85@example.test', ['answer'=>'Jawaban sintetis'], true), 'PII-shaped question refused before persistence');
        $check(SANRO_AI_Conversation::record('Pertanyaan umum?', ['answer'=>'Jawaban sintetis'], true), 'consented safe question persists in real DB');
        $table=SANRO_AI_Conversation::table(); $now=time();
        $wpdb->insert($table,['created'=>$now-3*86400,'expires'=>$now+86400,'question'=>'Catatan lama','answer'=>'Sintetis']);
        $wpdb->insert($table,['created'=>$now,'expires'=>$now-1,'question'=>'Catatan kedaluwarsa','answer'=>'Sintetis']);
        update_option(SANRO_AI_Review::OPTION,[['id'=>str_repeat('a',32),'question'=>'Review lama','created'=>$now-3*86400],['id'=>str_repeat('b',32),'question'=>'Review baru','created'=>$now]]);
        $otp=SANRO_AI_Customer::table(); $rate=SANRO_AI_Actions::table(); $digest=str_repeat('e',64);
        $wpdb->replace($otp,['challenge'=>$digest,'proof'=>$digest,'billing'=>$digest,'order_id'=>1,'expires'=>$now-1,'attempts'=>0]);
        $wpdb->replace($rate,['digest'=>$digest,'expires'=>$now-1,'attempts'=>1]);
        do_action(SANRO_AI_Conversation::CRON);
        $check((int)$wpdb->get_var("SELECT COUNT(*) FROM $table WHERE question IN ('Catatan lama','Catatan kedaluwarsa')")===0, 'scheduled cleanup removes expired and over-retention conversation rows');
        $check(!$wpdb->get_var($wpdb->prepare("SELECT challenge FROM $otp WHERE challenge=%s",$digest)) && !$wpdb->get_var($wpdb->prepare("SELECT digest FROM $rate WHERE digest=%s",$digest)), 'scheduled cleanup removes expired OTP and rate rows');
        $check(count(SANRO_AI_Review::rows())===1, 'scheduled cleanup removes old manual review only');
        $wpdb->insert($table,['created'=>$now-2*86400,'expires'=>$now+86400,'question'=>'Retensi dipersingkat','answer'=>'Sintetis']);
        $s=SANRO_AI_Settings::get(); $s['review_days']=1; update_option(SANRO_AI_Settings::OPTION,$s);
        $check((int)$wpdb->get_var("SELECT COUNT(*) FROM $table WHERE question='Retensi dipersingkat'")===0, 'retention reduction purges immediately without waiting for cron');
        $s['review_days']=0; update_option(SANRO_AI_Settings::OPTION,$s);
        $check((int)$wpdb->get_var("SELECT COUNT(*) FROM $table")===0 && SANRO_AI_Review::rows()===[], 'zero retention purges conversations and manual review immediately');
        $check(!SANRO_AI_Conversation::record('Pertanyaan umum?', ['answer'=>'Jawaban sintetis'], true), 'zero retention prevents further writes');
        $save('cache',['persistent'=>(bool)wp_using_ext_object_cache(),'dropin'=>is_file(WP_CONTENT_DIR.'/object-cache.php')]);
    } elseif ($phase === 'cache-write') {
        wp_cache_set('qa85-probe','synthetic','qa85',60); $check(wp_cache_get('qa85-probe','qa85')==='synthetic', 'same-process object cache works');
    } elseif ($phase === 'cache-read') {
        $check(wp_cache_get('qa85-probe','qa85')===false, 'no persistent object-cache service/drop-in available across processes');
    } elseif ($phase === 'upgrade-seed') {
        wp_set_current_user((int)$admin[0]); SANRO_AI_Schema::setup();
        $check(SANRO_AI_VERSION==='0.10.57-dev' && SANRO_AI_Schema::ready(), 'previous 0.10.57 package activates on isolated QA');
        update_option('qa85_rollback_sentinel',['version'=>'previous','value'=>'synthetic-before-upgrade'],false);
        $save('upgrade',['cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'schema'=>get_option(SANRO_AI_Schema::OPTION)]);
    } elseif ($phase === 'upgrade-check') {
        wp_set_current_user((int)$admin[0]); SANRO_AI_Schema::setup();
        $check(SANRO_AI_VERSION==='0.11.0-dev' && SANRO_AI_Schema::verify(), 'current package upgrade verifies real schema');
        $check(get_option('qa85_rollback_sentinel')['value']==='synthetic-before-upgrade', 'upgrade preserves pre-upgrade DB data');
        $check((bool)wp_next_scheduled(SANRO_AI_Conversation::CRON), 'upgrade schedules cleanup cron');
        update_option('qa85_rollback_sentinel',['version'=>'current','value'=>'synthetic-after-upgrade'],false);
    } elseif ($phase === 'rollback-check') {
        $check(SANRO_AI_VERSION==='0.10.57-dev', 'matched previous package restored');
        $check(get_option('qa85_rollback_sentinel')['value']==='synthetic-before-upgrade', 'full previous DB snapshot restored, post-upgrade mutation removed');
        $check(SANRO_AI_Schema::ready() && (bool)wp_next_scheduled(SANRO_AI_Conversation::CRON), 'matched rollback schema and cron restored');
    } elseif ($phase === 'restore-check') {
        $b=$read('baseline');
        $check(SANRO_AI_VERSION===$b['version'] && SANRO_AI_Schema::verify(), 'original current package and schema restored');
        $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings'] && get_option('woocommerce_custom_orders_table_enabled')===$b['hpos'], 'original settings and HPOS restored');
        $check(wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron'], 'original cron timestamp restored exactly');
        $check(count_users()['total_users']===1 && !get_user_by('login','qa85-customer') && !get_option('qa85_rollback_sentinel'), 'all synthetic customer and upgrade data removed by matched snapshot');
        $check(!SANRO_AI_Feature_QA::enabled('SANRO_AI_GUEST_QA') && !SANRO_AI_Feature_QA::enabled('SANRO_AI_LOGIN_QA') && !SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()), 'default customer/provider gates retained');
        $check(wp_mail('cycle85@example.test','Blocked restoration probe','No delivery')===false, 'mail remains blocked');
        $check(!$wpdb->last_error, 'no final database error');
    } else throw new RuntimeException('Unknown phase');
    $save('report-'.$phase,['phase'=>$phase,'checks'=>$checks,'passed'=>count($checks),'error'=>null]); echo "PASS $phase ".count($checks)." checks\n";
} catch (Throwable $e) { $save('report-'.$phase,['phase'=>$phase,'checks'=>$checks,'error'=>get_class($e).': '.$e->getMessage()]); WP_CLI::error($e->getMessage()); }
