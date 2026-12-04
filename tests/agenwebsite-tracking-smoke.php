<?php
// Synthetic metadata only. No WordPress, vendor API, or customer data.
define( 'ABSPATH', __DIR__ );
function get_current_user_id(){return $GLOBALS['uid'];}
function home_url($path){return 'https://shop.example.com'.$path;}
function wp_parse_url($url,$component=-1){return parse_url($url,$component);}
final class SANRO_AI_Tracking_Link {
	static function metadata($order,$settings){return null;}
	static function url($url,$host){return parse_url($url,PHP_URL_SCHEME)==='https'&&parse_url($url,PHP_URL_HOST)===$host?$url:null;}
}
final class OrderFixture {
	public $meta = array();
	public $owner = 7;
	public $url = 'https://shop.example.com/my-account/view-order/42/';
	function get_meta($key,$single){return $this->meta[$key]??'';}
	function get_customer_id(){return $this->owner;}
	function get_view_order_url(){return $this->url;}
}
require __DIR__.'/../sanro-ai-assistant/includes/agenwebsite-tracking.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$o=new OrderFixture();$uid=0;
$base=['_woocommerce_agenwebsite_tracking_number'=>'ABC123456','_woocommerce_agenwebsite_tracking_courier'=>'jne','_aw_fulfillment_tracking_number'=>'ABC123456','_aw_fulfillment_courier'=>'jne','_aw_fulfillment_tracking_status'=>'IN TRANSIT'];
$read=fn()=>SANRO_AI_AgenWebsite_Tracking::read($o,[]);
check($read()===null,'missing metadata');
$o->meta=$base;$v=$read();check($v['awb']==='ABC123456'&&$v['carrier']==='jne'&&$v['status']==='in_transit','native matching pair and stored status');
check($v['tracking_url']==='https://www.jne.co.id/tracking-package','JNE source URL');
$o->meta['_woocommerce_agenwebsite_tracking_number']='';check($read()['awb']==='ABC123456','fulfillment fallback');
$o->meta=$base;$o->meta['_woocommerce_agenwebsite_tracking_number']='NEW123456';check($read()['status']===null,'conflicting AWB suppresses cached status');
$o->meta=$base;$o->meta['_aw_fulfillment_courier']='pos';check($read()['status']===null,'conflicting carrier suppresses status');
$o->meta=$base;$o->meta['_aw_fulfillment_manual_awb']='yes';check($read()['status']===null,'manual AWB conservative stale-status guard');
$o->meta=$base;$o->meta['_aw_fulfillment_untrackable']='yes';check($read()===['awb'=>'ABC123456','carrier'=>'jne','status'=>null],'untrackable courier returns resi only');
$o->meta=$base;$o->meta['_aw_fulfillment_tracking_status']='UNKNOWN TEXT';check($read()['status']===null,'unknown vendor state omitted');
$o->meta=$base;$o->meta['_aw_fulfillment_tracking_status']='COMPLETED';check($read()['status']==='delivered','vendor tracking completed only');
$o->meta=$base;$o->meta['_woocommerce_agenwebsite_tracking_courier']='pos';$o->meta['_aw_fulfillment_courier']='pos';check($read()['tracking_url']==='https://www.posindonesia.co.id/id/tracking/ABC123456','POS source URL');
$o->meta=$base;$o->meta['_woocommerce_agenwebsite_tracking_courier']='jnt';$o->meta['_aw_fulfillment_courier']='jnt';check(!isset($read()['tracking_url']),'guest unknown direct link omitted');
$uid=8;check(!isset($read()['tracking_url']),'foreign user order URL omitted');
$uid=7;check($read()['tracking_url']===$o->url,'owner native order link');
$o->url='https://shop.example.com/view-order/42/?key=secret';check(!isset($read()['tracking_url']),'order key link omitted');
$o->url='https://other.example.com/view-order/42/';check(!isset($read()['tracking_url']),'cross origin link omitted');
$o->meta=$base;$o->meta['_woocommerce_agenwebsite_tracking_number']=['ABC123456'];check($read()===null,'malformed AWB rejected');
