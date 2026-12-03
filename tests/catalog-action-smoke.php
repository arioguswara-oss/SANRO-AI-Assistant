<?php
// Synthetic Woo product query; no WooCommerce runtime or customer data.
define('ABSPATH',__DIR__);
$GLOBALS['query_args']=null;$GLOBALS['query_ids']=[1,2,3,4];$GLOBALS['products']=[
    1=>['visibility'=>'visible','name'=>'<strong>Classic &amp; premium shirt</strong>','stock'=>'instock'],
    2=>['visibility'=>'search','name'=>'Search-only item','stock'=>'outofstock'],
    3=>['visibility'=>'catalog','name'=>'Catalog-only item','stock'=>'instock'],
    4=>['visibility'=>'visible','name'=>'External permalink item','stock'=>'instock'],
];
function wc_get_product_visibility_term_ids(){return ['exclude-from-search'=>10,'exclude-from-catalog'=>20];}
function wc_get_product($id){return isset($GLOBALS['products'][$id])?new ProductFixture($id):null;}
function get_post_field($field,$id){return '';}
function home_url($path){return 'https://shop.example'.$path;}
function wp_parse_url($url){return parse_url($url);}
function wp_strip_all_tags($v){return strip_tags($v);}
function sanitize_text_field($v){return trim(preg_replace('/[\r\n\t ]+/',' ',$v));}
function wp_trim_words($v,$words,$more='...'){$parts=preg_split('/\s+/',$v);return count($parts)>$words?implode(' ',array_slice($parts,0,$words)).$more:$v;}
function esc_url_raw($v){return filter_var($v,FILTER_VALIDATE_URL)?$v:'';}
class WP_Query {public $posts;function __construct($args){$GLOBALS['query_args']=$args;$this->posts=$GLOBALS['query_ids'];}}
class WP_Error {function __construct(public $code='',public $message='',public $data=[]){} }
class SANRO_AI_Metrics {static function record($name){$GLOBALS['metric']=$name;}}
class ProductFixture {
    function __construct(private $id){}function get_status(){return 'publish';}function get_catalog_visibility(){return $GLOBALS['products'][$this->id]['visibility'];}
    function get_post_status(){return 'publish';}function get_id(){return $this->id;}function get_name(){return $GLOBALS['products'][$this->id]['name'];}
    function get_stock_status(){return $GLOBALS['products'][$this->id]['stock'];}function get_permalink(){return $this->id===4?'https://external.example/p/4':'https://shop.example/p/'.$this->id;}
    function get_price_html(){return '<span class="price">&lt;Rp 20.000&gt;</span>';}function is_type($type){return false;}
}
require __DIR__.'/../sanro-ai-assistant/includes/input.php';require __DIR__.'/../sanro-ai-assistant/includes/catalog.php';require __DIR__.'/../sanro-ai-assistant/includes/actions.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$result=SANRO_AI_Actions::products('shirt');
check(array_column($result['products'],'product_id')===[1,2,4],'search includes visible and search-only products; excludes catalog-only products');
check($GLOBALS['query_args']['posts_per_page']===5&&$GLOBALS['query_args']['fields']==='ids'&&$GLOBALS['query_args']['no_found_rows']===true,'native product query remains bounded and ID-only');
check($GLOBALS['query_args']['tax_query'][0]['terms']===[10],'search excludes only the WooCommerce exclude-from-search visibility term');
check($result['products'][0]['name']==='Classic & premium shirt'&&$result['products'][0]['price']==='<Rp 20.000>','product labels return bounded plain text');
check($result['products'][1]['stock']==='outofstock'&&$result['products'][1]['url']==='https://shop.example/p/2','stock and same-site permalink retained');
check($result['products'][2]['url']==='','external permalink is not exposed as a storefront product URL');
check(SANRO_AI_Catalog::stock('custom_status')==='unknown','unknown stock status is normalized');
$before=$GLOBALS['query_args'];check(SANRO_AI_Actions::products('   ') instanceof WP_Error&&$GLOBALS['query_args']===$before,'input empty after sanitization is denied before an empty WooCommerce query');
check(SANRO_AI_Actions::products(str_repeat('x',161)) instanceof WP_Error&&$GLOBALS['query_args']===$before,'overlong native catalog query is denied before WooCommerce search');
