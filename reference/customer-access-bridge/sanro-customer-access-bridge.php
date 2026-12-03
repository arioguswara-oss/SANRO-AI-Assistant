<?php
/**
 * Plugin Name: SANRO Customer Access Bridge
 * Description: Disabled-by-default, single-customer pilot for scoped WooCommerce order-status access. No checkout or Studio changes.
 * Version: 0.1.4-reference
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 * Author: SANRO
 */
defined('ABSPATH') || exit;

final class SANRO_CAB {
    const OPTION = 'sanro_cab_pilot_v1';
    const NS = 'sanro-customer/v1';
    const DIAG = 'sanro_cab_diagnostic_v1';
    // Fixed event labels only; no request body, token, IP, user or order data.
    static function diagnostic($event) {
        $allowed=['grant_issued','grant_issue_failed','pilot_disabled','https_required','rate_denied','json_invalid','grant_missing','unexpected_fields','extra_fields_ignored','grant_format_invalid','grant_unavailable','grant_consumed_elsewhere','ownership_denied','order_status_ok'];
        if (!in_array($event,$allowed,true)) return;
        $items=get_option(self::DIAG,[]);
        if (!is_array($items)) $items=[];
        $now=time();
        $items=array_values(array_filter($items,static function($row) use ($now){return is_array($row) && isset($row['time'],$row['event']) && $row['time']>=$now-86400;}));
        $items[]=['time'=>$now,'event'=>$event];
        update_option(self::DIAG,array_slice($items,-20),false);
    }
    // Portable reference: set explicitly in wp-config.php for an owner-only pilot.
    static function owner_order() { return defined('SANRO_CAB_PILOT_ORDER_ID') ? absint(SANRO_CAB_PILOT_ORDER_ID) : 0; }
    const TTL = 180;
    const RATE_WINDOW = 60;
    const RATE_MAX = 12;

    static function table() { global $wpdb; return $wpdb->prefix . 'sanro_cab_grants'; }
    static function install() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table = self::table(); $charset = $wpdb->get_charset_collate();
        dbDelta("CREATE TABLE $table (
            digest char(64) NOT NULL,
            kind varchar(12) NOT NULL,
            user_id bigint(20) unsigned NOT NULL DEFAULT 0,
            order_id bigint(20) unsigned NOT NULL DEFAULT 0,
            expires bigint(20) unsigned NOT NULL,
            attempts int(10) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (digest),
            KEY expires (expires),
            KEY user_id (user_id)
        ) $charset;");
        add_option(self::OPTION, ['enabled'=>false,'user_id'=>0,'order_id'=>0,'owner_test'=>false], '', false);
    }
    static function deactivate() {
        global $wpdb;
        update_option(self::OPTION, ['enabled'=>false,'user_id'=>0,'order_id'=>0,'owner_test'=>false], false);
        $wpdb->query('DELETE FROM ' . self::table());
        delete_option(self::DIAG);
    }
    static function config() {
        $v=get_option(self::OPTION, []);
        return ['enabled'=>!empty($v['enabled']) && !empty($v['owner_test']), 'user_id'=>absint($v['user_id']??0), 'order_id'=>absint($v['order_id']??0), 'owner_test'=>!empty($v['owner_test'])];
    }
    static function pilot_order($uid, $oid) {
        $cfg=self::config();
        if (!$cfg['enabled'] || !$uid || !$oid || $cfg['user_id']!==$uid || $cfg['order_id']!==$oid || !function_exists('wc_get_order')) return null;
        return self::eligible_order($uid,$oid,$cfg['owner_test']);
    }
    static function eligible_order($uid,$oid,$owner_test) {
        if (!$uid || !$oid || !function_exists('wc_get_order')) return null;
        $user=get_userdata($uid);
        if (!$user) return null;
        $admin=user_can($uid,'manage_options');
        if ($owner_test) {
            if (!$admin || $oid!==self::owner_order()) return null;
        } else return null;
        $order=wc_get_order($oid);
        if (!$order || !is_a($order,'WC_Order') || $order->get_type()!=='shop_order') return null;
        $customer=(int)$order->get_customer_id();
        if ($customer===$uid) return $order;
        // Explicit admin-only owner pilot; a guest order must match the admin's account email.
        // Never override ownership of an order linked to a different account.
        if ($owner_test && $customer===0) {
            $email=trim((string)$user->user_email);
            $billing=trim((string)$order->get_billing_email());
            if (is_email($email) && is_email($billing) && strcasecmp($email,$billing)===0) return $order;
        }
        return null;
    }
    static function token_valid($token) { return is_string($token) && preg_match('/\A[a-f0-9]{64}\z/D',$token)===1; }
    static function digest($kind,$token) { return hash_hmac('sha256',$kind.':'.$token,wp_salt('auth')); }
    static function rate($bucket,$subject,$max=self::RATE_MAX) {
        global $wpdb;
        $now=time(); $window=intdiv($now,self::RATE_WINDOW);
        $digest=self::digest('rate',$bucket.':'.$subject.':'.$window); $table=self::table();
        // Do not trust X-Forwarded-For from a caller. Shared proxy addresses may share a limit.
        $ok=$wpdb->query($wpdb->prepare("INSERT INTO $table (digest,kind,user_id,order_id,expires,attempts) VALUES (%s,'rate',0,0,%d,1) ON DUPLICATE KEY UPDATE attempts=attempts+1",$digest,($window+2)*self::RATE_WINDOW));
        if ($ok===false) return false;
        $count=$wpdb->get_var($wpdb->prepare("SELECT attempts FROM $table WHERE digest=%s AND kind='rate'",$digest));
        return $count!==null && (int)$count<=$max;
    }
    static function ip() { return (string)($_SERVER['REMOTE_ADDR']??'unknown'); }
    static function mint($kind,$uid,$oid) {
        global $wpdb;
        if ($kind!=='grant' || !self::pilot_order($uid,$oid)) return null;
        $token=bin2hex(random_bytes(32));
        $result=$wpdb->insert(self::table(),['digest'=>self::digest($kind,$token),'kind'=>$kind,'user_id'=>$uid,'order_id'=>$oid,'expires'=>time()+self::TTL,'attempts'=>0],['%s','%s','%d','%d','%d','%d']);
        self::diagnostic($result===1?'grant_issued':'grant_issue_failed');
        return $result===1?$token:null;
    }
    static function consume($kind,$token) {
        global $wpdb;
        if (!self::token_valid($token)) return null;
        $hash=self::digest($kind,$token); $table=self::table(); $now=time();
        $row=$wpdb->get_row($wpdb->prepare("SELECT user_id,order_id,expires FROM $table WHERE digest=%s AND kind=%s AND expires>%d",$hash,$kind,$now),ARRAY_A);
        if (!$row) { self::diagnostic('grant_unavailable'); return null; }
        // Atomic delete: a concurrent/replayed request can never win twice.
        $n=$wpdb->query($wpdb->prepare("DELETE FROM $table WHERE digest=%s AND kind=%s AND expires>%d",$hash,$kind,$now));
        if ($n!==1) { self::diagnostic('grant_consumed_elsewhere'); return null; }
        $uid=(int)$row['user_id']; $oid=(int)$row['order_id'];
        if (!self::pilot_order($uid,$oid)) { self::diagnostic('ownership_denied'); return null; }
        return ['uid'=>$uid,'oid'=>$oid,'expires'=>(int)$row['expires']];
    }
    static function cleanup() {
        global $wpdb;
        $wpdb->query($wpdb->prepare('DELETE FROM '.self::table().' WHERE expires<=%d LIMIT 500',time()));
    }
    static function revoke($uid) { global $wpdb; if ($uid) $wpdb->delete(self::table(),['user_id'=>(int)$uid],['%d']); }
    static function revoke_all() { global $wpdb; $wpdb->query("DELETE FROM ".self::table()." WHERE kind IN ('grant','access')"); }
    static function deny($code=403) { return new WP_Error('sanro_cab_denied','Access unavailable.', ['status'=>$code]); }
    static function gate($bucket) {
        if (!is_ssl()) { self::diagnostic('https_required'); return self::deny(); }
        if (!self::config()['enabled']) { self::diagnostic('pilot_disabled'); return self::deny(); }
        if (!self::rate($bucket,self::ip())) { self::diagnostic('rate_denied'); return self::deny(429); }
        self::cleanup(); return true;
    }
    static function routes() {
        register_rest_route(self::NS,'/exchange',['methods'=>'POST','callback'=>[self::class,'exchange'],'permission_callback'=>static function(){return self::gate('exchange');}]);
    }
    static function exchange($req) {
        $body=$req->get_json_params();
        // Never accept codes in query strings, URL paths or WordPress credentials.
        if (!is_array($body)) { self::diagnostic('json_invalid'); return self::deny(); }
        if (!array_key_exists('grant_code',$body)) { self::diagnostic('grant_missing'); return self::deny(); }
        // Aksita may append metadata. Only the grant determines authorization and order scope.
        // Never read, merge, log or use additional fields for lookup or permissions.
        if (array_keys($body)!==['grant_code']) self::diagnostic('extra_fields_ignored');
        if (!self::token_valid($body['grant_code'])) { self::diagnostic('grant_format_invalid'); return self::deny(); }
        $scope=self::consume('grant',$body['grant_code']);
        if (!$scope) return self::deny();
        if (!self::rate('exchange-user',(string)$scope['uid'],6)) { self::diagnostic('rate_denied'); return self::deny(429); }
        $order=self::pilot_order($scope['uid'],$scope['oid']);
        if (!$order) { self::diagnostic('ownership_denied'); return self::deny(); }
        $snapshot=self::snapshot($order);
        self::diagnostic('order_status_ok');
        return rest_ensure_response($snapshot);
    }
    static function snapshot($order) {
        $status=(string)$order->get_status();
        $payment=$status==='refunded'?'refunded':($order->get_date_paid()?'payment_recorded':($order->is_paid()?'paid_status_only':'not_marked_paid'));
        // No generic metadata, order notes, address, email, customer ID or payment credentials.
        // The vendor's storage/API contract must be verified before a tracking adapter is implemented.
        return ['order_id'=>(int)$order->get_id(),'order_status'=>$status,'payment_status'=>$payment,
            'production_status'=>null,'shipment'=>['tracking_number'=>null,'carrier'=>null,'status'=>null,'source'=>'not_verified'],
            'account_url'=>wc_get_page_permalink('myaccount')];
    }
    static function cache_headers($response,$server,$request) {
        if (strpos($request->get_route(),'/'.self::NS.'/')===0 && is_object($response) && method_exists($response,'header')) {
            $response->header('Cache-Control','private, no-store, max-age=0');
            $response->header('Pragma','no-cache');
            $response->header('Referrer-Policy','no-referrer');
        }
        return $response;
    }
    static function access_url() { return admin_url('admin-post.php?action=sanro_cab_access'); }
    static function account_link() {
        $cfg=self::config();
        if (self::pilot_order((int)get_current_user_id(),$cfg['order_id'])) echo '<p><a href="'.esc_url(self::access_url()).'">SANRO Pilot: Izin baca status pesanan</a></p>';
    }
    static function page($body,$status=200) {
        nocache_headers(); header('Cache-Control: private, no-store, max-age=0'); header('Referrer-Policy: no-referrer');
        header("Content-Security-Policy: default-src 'none'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
        status_header($status); header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SANRO Pilot</title><main><h1>Izin baca status pesanan</h1>'.$body.'</main></html>'; exit;
    }
    static function access() {
        if (!is_ssl() || !self::config()['enabled']) self::page('<p>Pilot tidak tersedia.</p>',403);
        if (!is_user_logged_in()) self::page('<p>Masuk melalui <a href="'.esc_url(wc_get_page_permalink('myaccount')).'">Akun Saya</a> menggunakan akun administrator pemilik pesanan yang diizinkan, kemudian buka kembali tautan pilot.</p>',401);
        $cfg=self::config(); $uid=(int)get_current_user_id(); $oid=$cfg['order_id'];
        if (!self::pilot_order($uid,$oid)) self::page('<p>Akses tidak tersedia.</p>',403);
        if (($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
            if (!isset($_POST['_wpnonce']) || !is_string($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])),'sanro_cab_issue')) self::page('<p>Permintaan tidak valid.</p>',403);
            if (!self::rate('issue-user',(string)$uid,3) || !self::rate('issue-ip',self::ip(),6)) self::page('<p>Terlalu banyak permintaan.</p>',429);
            self::cleanup(); self::revoke($uid);
            $code=self::mint('grant',$uid,$oid);
            if (!$code) self::page('<p>Izin belum dapat dibuat.</p>',503);
            self::page('<p>Kode pilot sekali pakai, berlaku 3 menit dan hanya untuk satu pesanan:</p><p><code>'.esc_html($code).'</code></p><p>Masukkan kode ini pada Test Request grant_code di Aksita untuk membaca status pesanan. Tidak perlu menyalin token kedua. Kode ini bukan password atau OTP login.</p>');
        }
        self::page('<p>Pilot hanya membaca status pesanan #'.esc_html((string)$oid).' milik akun ini. Tidak mengubah pesanan. Izin berlaku 3 menit dan sekali pakai. Jangan lanjutkan jika tidak menyetujui penggunaan data untuk pengujian.</p><form method="post" action="'.esc_url(self::access_url()).'">'.wp_nonce_field('sanro_cab_issue','_wpnonce',true,false).'<button type="submit">Setujui dan buat kode pilot</button></form>');
    }
    static function admin_menu() { add_options_page('SANRO Customer Bridge','SANRO Customer Bridge','manage_options','sanro-cab',[self::class,'settings']); }
    static function settings() {
        if (!current_user_can('manage_options')) wp_die('Forbidden',403);
        $cfg=self::config();
        $uid=(int)get_current_user_id(); $oid=self::owner_order();
        $eligible=(bool)self::eligible_order($uid,$oid,true);
        echo '<div class="wrap"><h1>SANRO Customer Access Bridge — Owner Pilot</h1><p>Akses pelanggan umum: OFF. Pilot khusus administrator pemilik pesanan pilot yang dikonfigurasi. Token hanya membaca satu pesanan, bukan token login WordPress.</p><p>Validasi kepemilikan akun saat ini: <strong>'.($eligible?'PASS':'BLOCKED').'</strong></p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        wp_nonce_field('sanro_cab_save');
        echo '<input type="hidden" name="action" value="sanro_cab_save"><p><label><input type="checkbox" name="enabled" value="1" '.checked($cfg['enabled'] && $cfg['user_id']===$uid,true,false).'> Aktifkan pilot pesanan pilot yang dikonfigurasi (saya pemilik pesanan)</label></p>';
        submit_button('Simpan / cabut izin lama'); echo '</form><p>Link akses: <a href="'.esc_url(self::access_url()).'">Buat kode pilot Sandra</a></p><p>Resi AgenWebsite belum terverifikasi.</p>';
        echo '<h2>Diagnostic Log V0.1.4</h2><p>Maksimal 20 kejadian dalam 24 jam terakhir. Waktu UTC. Tidak menyimpan kode izin atau isi request.</p>';
        $events=get_option(self::DIAG,[]);
        echo '<table class="widefat striped"><thead><tr><th>Waktu UTC</th><th>Hasil</th></tr></thead><tbody>';
        foreach (array_reverse(is_array($events)?$events:[]) as $event) {
            if (!is_array($event) || !isset($event['time'],$event['event']) || $event['time']<time()-86400) continue;
            echo '<tr><td>'.esc_html(gmdate('Y-m-d H:i:s',(int)$event['time'])).'</td><td>'.esc_html((string)$event['event']).'</td></tr>';
        }
        echo '</tbody></table></div>';
    }
    static function save() {
        if (!current_user_can('manage_options')) wp_die('Forbidden',403);
        check_admin_referer('sanro_cab_save');
        $on=isset($_POST['enabled']) && $_POST['enabled']==='1';
        $uid=(int)get_current_user_id(); $oid=self::owner_order();
        if ($on && !self::eligible_order($uid,$oid,true)) wp_die('Kepemilikan pesanan pilot yang dikonfigurasi tidak cocok dengan akun ini. Pilot tidak diaktifkan.');
        self::revoke_all();
        update_option(self::OPTION,['enabled'=>$on,'user_id'=>$on?$uid:0,'order_id'=>$on?$oid:0,'owner_test'=>$on],false);
        wp_safe_redirect(admin_url('options-general.php?page=sanro-cab')); exit;
    }
}
register_activation_hook(__FILE__,[SANRO_CAB::class,'install']);
register_deactivation_hook(__FILE__,[SANRO_CAB::class,'deactivate']);
add_action('before_woocommerce_init',static function(){ if(class_exists('Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true); });
add_action('rest_api_init',[SANRO_CAB::class,'routes']);
add_filter('rest_post_dispatch',[SANRO_CAB::class,'cache_headers'],10,3);
add_action('admin_menu',[SANRO_CAB::class,'admin_menu']);
add_action('admin_post_sanro_cab_save',[SANRO_CAB::class,'save']);
add_action('admin_post_sanro_cab_access',[SANRO_CAB::class,'access']);
add_action('admin_post_nopriv_sanro_cab_access',[SANRO_CAB::class,'access']);
add_action('woocommerce_account_dashboard',[SANRO_CAB::class,'account_link']);
add_action('wp_logout',[SANRO_CAB::class,'revoke']);
