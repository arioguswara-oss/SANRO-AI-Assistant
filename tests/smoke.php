<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Isolated unit smoke test; no WordPress installation, network or real customer data.
define('ABSPATH',__DIR__.'/');
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
class WP_Error {}
function is_email($v){return filter_var($v,FILTER_VALIDATE_EMAIL);}
function absint($v){return abs((int)$v);}
function sanitize_hex_color($v){return is_string($v)&&preg_match('/\A#(?:[a-f0-9]{3}|[a-f0-9]{6})\z/i',$v)?$v:'';}
function get_current_user_id(){return 7;}
function get_option($name,$default=false){return $default;}
function wc_get_order($id){return $id===1?new WC_Order(7):new WC_Order(8);}
function wc_get_orders($args){$GLOBALS['owned_order_query']=$args;return [new WC_Order(7),new WC_Order(8)];}
class WC_Order {
    private int $uid;
    function __construct(int $uid){$this->uid=$uid;}
    function get_type(){return 'shop_order';}
    function get_customer_id(){return $this->uid;}
    function get_status(){return 'completed';}
    function get_date_paid(){return true;}
    function get_total_refunded(){return '0.00';}
    function is_paid(){return true;}
    function get_id(){return 1;}
}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
require __DIR__.'/../sanro-ai-assistant/includes/actions.php';
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
require __DIR__.'/../sanro-ai-assistant/includes/customer.php';
require __DIR__.'/../sanro-ai-assistant/includes/knowledge.php';
function verify($ok,$label){if(!$ok){fwrite(STDERR,"FAIL $label\n");exit(1);}echo "PASS $label\n";}
verify(SANRO_AI_Settings::phone('081234567890')==='6281234567890','phone 08');
verify(SANRO_AI_Settings::phone('+62 812-3456-7890')==='6281234567890','phone +62');
verify(SANRO_AI_Settings::phone('invalid')==='','phone invalid');
verify(SANRO_AI_Settings::foreground('#1a1a1a')==='#ffffff','dark widget color uses white accessible foreground');
verify(SANRO_AI_Settings::foreground('#fff')==='#000000'&&SANRO_AI_Settings::foreground('#777')==='#000000','light and midtone widget colors use black foreground');
verify(SANRO_AI_Settings::foreground('invalid')==='#ffffff','invalid color uses safe foreground fallback');
verify(SANRO_AI_Settings::defaults()['enabled']===false,'widget off');
verify(SANRO_AI_Actions::registry()['order_status']['public']===false,'order internal');
verify(SANRO_AI_Actions::owned_order(2) instanceof WP_Error,'foreign order denied');
$s=SANRO_AI_Actions::owned_order(1);
verify($s['payment_status']==='payment_recorded'&&$s['shipment']===null,'owned snapshot without invented shipment');
verify(SANRO_AI_Actions::owned_recent_orders()===['orders'=>[['order_id'=>1,'order_status'=>'completed','payment_status'=>'payment_recorded']]],'recent-order discovery returns only orders owned by the current customer');
verify($GLOBALS['owned_order_query']['customer_id']===7&&$GLOBALS['owned_order_query']['limit']===5&&$GLOBALS['owned_order_query']['return']==='objects','recent-order query is customer-filtered and capped at five WooCommerce objects');
verify(SANRO_AI_Actions::order_status('processing')==='processing'&&SANRO_AI_Actions::order_status('internal_review')==='unavailable','unknown WooCommerce order statuses are not exposed');
$partial=new class {
    function get_id(){return 9;}function get_status(){return 'processing';}function get_total_refunded(){return '25.00';}
    function get_date_paid(){return true;}function is_paid(){return true;}
};
verify(SANRO_AI_Actions::snapshot($partial)['payment_status']==='partially_refunded','positive native refund amount maps to partial-refund status without exposing amount');
verify(!(new SANRO_AI_OpenRouter('vendor/paid','synthetic'))->test_connection(),'paid model rejected');
verify(!SANRO_AI_Customer::enabled(),'guest QA off by default');
verify(SANRO_AI_Customer::matches('081234567890','buyer@example.test','+6281234567890'),'billing phone normalized');
verify(SANRO_AI_Customer::matches('BUYER@example.test','buyer@example.test','081234567890'),'billing email normalized');
verify(!SANRO_AI_Customer::matches('other@example.test','buyer@example.test','081234567890'),'wrong identifier denied');
verify(!SANRO_AI_Customer::matches('','',''),'empty identifier denied');
verify(SANRO_AI_Knowledge::ids('4, 4, 7, 0')===[4,7],'KB allowlist');
verify(SANRO_AI_Knowledge::matches('Panduan Ukuran','Panduan Ukuran Kaos'),'KB title match');
verify(!SANRO_AI_Knowledge::matches('cuaca','Panduan Ukuran Kaos'),'unrelated query denied');
