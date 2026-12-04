<?php
// Exercise the actual shipment selector, adapter and link validator with synthetic orders.
define( 'ABSPATH', __DIR__ );
$mode = $argv[1] ?? 'supported';
if ( $mode !== 'absent' ) { define( 'AW_SHIPPING_VERSION', $mode === 'unsupported' ? '9.4.0' : '9.3.0' ); }
if ( $mode !== 'disabled' ) { define( 'SANRO_AI_SHIPMENT_QA', true ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function home_url( $path ) { return 'https://shop.example.com' . $path; }
function get_current_user_id() { return $GLOBALS['uid']; }
final class SANRO_AI_Settings { public static function get(): array { return $GLOBALS['settings']; } }
final class OrderFixture {
	public $meta = array();
	public $reads = 0;
	public $url = 'https://shop.example.com/my-account/view-order/42/';
	public function get_meta( $key, $single ) { ++$this->reads; return $this->meta[$key] ?? ''; }
	public function get_customer_id() { return 7; }
	public function get_view_order_url() { return $this->url; }
}
require __DIR__ . '/../sanro-ai-assistant/includes/feature-qa.php';
require __DIR__ . '/../sanro-ai-assistant/includes/tracking-link.php';
function check( $ok, $label ) { if ( ! $ok ) { throw new Exception( $label ); } echo "PASS $label\n"; }
$o = new OrderFixture();
$uid = 0;
$settings = array( 'shipment_verified' => true, 'shipment_awb' => '', 'shipment_carrier' => '' );
$base = array( '_woocommerce_agenwebsite_tracking_number' => 'ABC123456', '_woocommerce_agenwebsite_tracking_courier' => 'jnt', '_aw_fulfillment_tracking_number' => 'ABC123456', '_aw_fulfillment_courier' => 'jnt', '_aw_fulfillment_tracking_status' => 'IN TRANSIT' );
$o->meta = $base;
$read = fn() => SANRO_AI_Feature_QA::shipment( $o );
if ( $mode !== 'supported' ) { check( $read() === null && $o->reads === 0, 'automatic selector denied: ' . $mode ); exit; }
check( $read()['awb'] === 'ABC123456' && $read()['carrier'] === 'jnt' && $read()['status'] === 'in_transit', 'automatic vendor selection, stored state' );
check( ! isset( $read()['tracking_url'] ), 'guest no invented courier URL' );
$uid = 7; check( $read()['tracking_url'] === $o->url, 'owner native tracking page through real validator' );
$uid = 8; check( ! isset( $read()['tracking_url'] ), 'foreign native URL omitted' );
$uid = 7; $o->url = 'https://shop.example.com/view-order/42/?key=private'; check( ! isset( $read()['tracking_url'] ), 'order key URL denied' );
$o->url = 'https://foreign.example.com/view-order/42/'; check( ! isset( $read()['tracking_url'] ), 'foreign host denied' );
$uid = 0; $settings['shipment_url_key'] = '_tracking_url'; $settings['shipment_url_host'] = 'track.example.com';
$o->meta['_tracking_url'] = 'https://track.example.com/ABC123456'; check( $read()['tracking_url'] === $o->meta['_tracking_url'], 'approved metadata link' );
$o->meta['_tracking_url'] = 'https://track.example.com@evil.example.com/ABC123456'; check( ! isset( $read()['tracking_url'] ), 'host deception denied' );
$o->meta = $base; $o->meta['_woocommerce_agenwebsite_tracking_courier'] = 'jne'; $o->meta['_aw_fulfillment_courier'] = 'jne'; check( $read()['tracking_url'] === 'https://www.jne.co.id/tracking-package', 'JNE direct source link' );
$o->meta['_woocommerce_agenwebsite_tracking_courier'] = 'pos'; $o->meta['_aw_fulfillment_courier'] = 'pos'; check( $read()['tracking_url'] === 'https://www.posindonesia.co.id/id/tracking/ABC123456', 'POS direct source link' );
$o->meta = $base; $o->meta['_woocommerce_agenwebsite_tracking_number'] = ''; check( $read()['awb'] === 'ABC123456', 'fulfillment pair fallback' );
$o->meta = $base; $o->meta['_woocommerce_agenwebsite_tracking_number'] = 'NEW123456'; check( $read()['status'] === null, 'conflicting AWB no stale status' );
$o->meta = $base; $o->meta['_aw_fulfillment_tracking_status'] = 'COMPLETED'; check( $read()['status'] === 'delivered', 'explicit carrier completed' );
$o->meta['_aw_fulfillment_manual_awb'] = 'yes'; check( $read()['status'] === null, 'manual resi no stale status' );
$o->meta = $base; $o->meta['_aw_fulfillment_untrackable'] = 'yes'; check( $read() === array( 'awb' => 'ABC123456', 'carrier' => 'jnt', 'status' => null ), 'untrackable resi only' );
$o->meta = $base; $settings['shipment_verified'] = false; $o->reads = 0; check( $read() === null && $o->reads === 0, 'admin verification required' );
$settings['shipment_verified'] = true; $settings['shipment_awb'] = '_tracking_awb'; check( $read() === null && $o->reads === 0, 'incomplete custom mapping does not auto-select' );
$settings['shipment_carrier'] = '_shipping_carrier'; $o->meta = array( '_tracking_awb' => 'GEN123456', '_shipping_carrier' => 'Generic' ); check( $read() === array( 'awb' => 'GEN123456', 'carrier' => 'Generic', 'status' => null ), 'standalone generic mapping preserved' );
$settings['shipment_awb'] = SANRO_AI_AgenWebsite_Tracking::AWB; $settings['shipment_carrier'] = SANRO_AI_AgenWebsite_Tracking::CARRIER; $o->meta = $base; check( $read()['awb'] === 'ABC123456', 'explicit vendor mapping retained' );
$o->meta = array(); check( $read() === null, 'missing resi omitted' );
