<?php
define('ABSPATH',__DIR__);
$GLOBALS['variation_products']=[];
function wc_get_product($id){return $GLOBALS['variation_products'][$id]??null;}
function wp_strip_all_tags($value){return strip_tags($value);}
function sanitize_text_field($value){return trim($value);}function wp_trim_words($value,$count,$more){return $value;}
function wc_attribute_label($attribute,$product){return ['pa_size'=>'Size','pa_color'=>'Color','custom'=>'Material'][$attribute]??$attribute;}
function get_term_by($field,$value,$taxonomy){$terms=['pa_size'=>['m'=>'Medium'],'pa_color'=>['navy'=>'Navy blue']];return isset($terms[$taxonomy][$value])?(object)['name'=>$terms[$taxonomy][$value]]:false;}
$GLOBALS['children']=[];$GLOBALS['query_args']=null;
function get_posts($args){$GLOBALS['query_args']=$args;return array_slice($GLOBALS['children'],0,$args['posts_per_page']);}
final class VariationProduct {
    function __construct(private int $id,private int $parent=0,private string $status='publish',private bool $visible=true){}
    function get_status(){return $this->status;}
    function get_parent_id(){return $this->parent;}
    function variation_is_visible(){return $this->visible;}
    function get_variation_attributes(){return ['attribute_pa_size'=>'m','attribute_pa_color'=>'navy','attribute_custom'=>'Cotton / linen'];}
    function get_price_html(){return '$10';}
    function get_stock_status(){return 'instock';}
}
require __DIR__.'/../sanro-ai-assistant/includes/catalog.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$parent=new class {
    function get_id(){return 10;}
    function is_type($type){return $type==='variable';}
};
$GLOBALS['children']=array_merge([21,22,23],range(100,130));
$GLOBALS['variation_products'][21]=new VariationProduct(21,10);
$GLOBALS['variation_products'][22]=new VariationProduct(22,10,'draft');
$GLOBALS['variation_products'][23]=new VariationProduct(23,99);
foreach(range(100,130) as $id)$GLOBALS['variation_products'][$id]=new VariationProduct($id,10);
$items=SANRO_AI_Catalog::variations($parent);
check(count($items)===18,'only published visible variations with matching parent are returned from the bounded query');
check($GLOBALS['query_args']['post_type']==='product_variation'&&$GLOBALS['query_args']['post_status']==='publish'&&$GLOBALS['query_args']['posts_per_page']===20&&$GLOBALS['query_args']['no_found_rows']===true,'database query is bounded to 20 published variations');
check($items[0]['attributes']===['Size'=>'Medium','Color'=>'Navy blue','Material'=>'Cotton / linen']&&$items[0]['stock']==='instock','variation attributes use bounded Woo display labels and public term names');
check(SANRO_AI_Catalog::variations(new class {function is_type($type){return false;}})===[],'non-variable product has no variations');
