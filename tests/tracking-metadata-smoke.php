<?php
// Synthetic order metadata only; no WooCommerce database or customer data.
define('ABSPATH',__DIR__);
final class SANRO_AI_Settings {static function get(): array {return $GLOBALS['settings'];}}
final class ShipmentFixture {function get_meta($key,$single){return $GLOBALS['meta'][$key]??null;}}
function wp_parse_url($url){return parse_url($url);}
require __DIR__.'/../sanro-ai-assistant/includes/feature-qa.php';
require __DIR__.'/../sanro-ai-assistant/includes/tracking-link.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
define('SANRO_AI_SHIPMENT_QA',true);
$GLOBALS['settings']=['shipment_verified'=>true,'shipment_awb'=>'_tracking_awb','shipment_carrier'=>'_shipping_carrier','shipment_url_key'=>'_tracking_url','shipment_url_host'=>'track.example.com'];
$GLOBALS['meta']=['_tracking_awb'=>'ABC123456','_shipping_carrier'=>'Synthetic Courier','_tracking_url'=>'https://track.example.com/ABC123456'];
$order=new ShipmentFixture();
$shipment=SANRO_AI_Feature_QA::shipment($order);
check($shipment['awb']==='ABC123456'&&$shipment['carrier']==='Synthetic Courier','verified metadata read');
check($shipment['tracking_url']==='https://track.example.com/ABC123456','exact approved HTTPS host link');
check($shipment['status']===null,'carrier status is not inferred');
$GLOBALS['meta']['_tracking_url']='https://evil.example/ABC123456';
check(!isset(SANRO_AI_Feature_QA::shipment($order)['tracking_url']),'off-host URL omitted');
$GLOBALS['settings']['shipment_url_key']=$GLOBALS['settings']['shipment_awb'];
$GLOBALS['meta']['_tracking_url']='https://track.example.com/ABC123456';
check(!isset(SANRO_AI_Feature_QA::shipment($order)['tracking_url']),'tracking key cannot reuse AWB metadata');
