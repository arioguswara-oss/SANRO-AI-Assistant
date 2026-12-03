<?php
define('ABSPATH',__DIR__);
function wc_get_product($id){return $id===1||$id===2||$id===3?new P($id):null;}
function get_post_field($f,$id){return $id===3?'secret':'';}
function get_woocommerce_currency(){return 'IDR';}
function sanro_studio_public_editor_config($id){return $id===1?['valid'=>true,'pricing'=>['table'=>['M'=>[100,200,300,400]]]]:['valid'=>false];}
function sanro_studio_minimum_configured_price($c){return 100;}
function sanro_studio_catalog_status($id){return $id===2?'active':'inactive';}
function sanro_studio_profile_unit_price($p,$s,$f,$b){return isset($p['table'][$s])?['valid'=>true,'currency'=>'IDR','unit_price'=>100]:['valid'=>false];}
function wp_strip_all_tags($value){return strip_tags($value);}function sanitize_text_field($value){return trim($value);}function wp_trim_words($value,$count,$more){return $value;}
class P{function __construct(private $id){}function get_id(){return $this->id;}function get_status(){return 'publish';}function get_catalog_visibility(){return 'visible';}function is_purchasable(){return true;}function is_type($t){return false;}}
require __DIR__.'/../sanro-ai-assistant/includes/catalog.php';
function check($x,$s){if(!$x)throw new Exception($s);echo "PASS $s\n";}
check(SANRO_AI_Catalog::price(wc_get_product(1))['price_type']==='studio_estimate','Studio price');
check(preg_match('//u',SANRO_AI_Catalog::display_text(str_repeat('a',4095).'😀 trailing'))===1&&SANRO_AI_Catalog::display_text(str_repeat('a',4095).'😀 trailing')===str_repeat('a',4095),'catalog byte bound never emits a partial UTF-8 character');
check(SANRO_AI_Catalog::price(wc_get_product(2))['price_type']==='studio_unavailable','active invalid no fallback');
check(SANRO_AI_Catalog::estimate(1,'M','A5',null,3)['total']===300,'native quote total');
check(SANRO_AI_Catalog::estimate(1,'M','A0',null,3)===null,'invalid category');
check(SANRO_AI_Catalog::estimate(1,'X','A5',null,3)===null,'invalid size');
check(SANRO_AI_Catalog::estimate(1,'M',null,null,3)===null,'empty sides');
check(SANRO_AI_Catalog::estimate(1,'M','A5',null,1000)===null,'quantity limit');
check(SANRO_AI_Catalog::public_product(3)===null,'password protected');
check(SANRO_AI_Catalog::estimate(2,'M','A5',null,3)===null,'invalid config');
