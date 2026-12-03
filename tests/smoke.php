<?php
// Isolated unit smoke test; no WordPress installation, network or real customer data.
define('ABSPATH',__DIR__.'/');
class WP_Error {}
function get_current_user_id(){return 7;}
function wc_get_order($id){return $id===1?new WC_Order(7):new WC_Order(8);}
class WC_Order {
    private int $uid;
    function __construct(int $uid){$this->uid=$uid;}
    function get_type(){return 'shop_order';}
    function get_customer_id(){return $this->uid;}
    function get_status(){return 'completed';}
    function get_date_paid(){return true;}
    function is_paid(){return true;}
    function get_id(){return 1;}
}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
require __DIR__.'/../sanro-ai-assistant/includes/actions.php';
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
function verify($ok,$label){if(!$ok){fwrite(STDERR,"FAIL $label\n");exit(1);}echo "PASS $label\n";}
verify(SANRO_AI_Settings::phone('081234567890')==='6281234567890','phone 08');
verify(SANRO_AI_Settings::phone('+62 812-3456-7890')==='6281234567890','phone +62');
verify(SANRO_AI_Settings::phone('invalid')==='','phone invalid');
verify(SANRO_AI_Settings::defaults()['enabled']===false,'widget off');
verify(SANRO_AI_Actions::registry()['order_status']['public']===false,'order internal');
verify(SANRO_AI_Actions::owned_order(2) instanceof WP_Error,'foreign order denied');
$s=SANRO_AI_Actions::owned_order(1);
verify($s['payment_status']==='payment_recorded'&&$s['shipment']===null,'owned snapshot without invented shipment');
verify(!(new SANRO_AI_OpenRouter('vendor/paid','synthetic'))->test_connection(),'paid model rejected');
