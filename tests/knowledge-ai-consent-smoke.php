<?php
// Knowledge ranking consent fixture; all page and provider data is synthetic.
define('ABSPATH',__DIR__);$GLOBALS['ranker_calls']=0;
function absint($v){return abs((int)$v);}function get_option($k,$d=[]){return $d;}
function get_posts($args){return [(object)['ID'=>1,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_content'=>'Panduan ukuran kaos sintetis','post_title'=>'Panduan ukuran kaos'],(object)['ID'=>2,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_content'=>'Panduan ukuran hoodie sintetis','post_title'=>'Panduan ukuran hoodie']];}
function strip_shortcodes($v){return $v;}function wp_strip_all_tags($v,$b=false){return strip_tags($v);}function wp_trim_words($v,$n,$more='...'){return $v;}function get_permalink($id){return 'https://shop.example/page/'.$id;}function sanitize_text_field($v){return $v;}
class SANRO_AI_Settings {static function get(){return ['kb_pages'=>'1,2'];}static function faqs(){return [];}}
class SANRO_AI_Knowledge_URL {static function approved(){return [];}}
class SANRO_AI_Catalog {static function public_url($url){return str_starts_with((string)$url,'https://shop.example/')?$url:'';}}
class SANRO_AI_Feature_QA {static function ranker($s){$GLOBALS['ranker_calls']++;return static function(){return '2';};}}
class SANRO_AI_Metrics {static function record($event){}}
require __DIR__.'/../sanro-ai-assistant/includes/retrieval.php';require __DIR__.'/../sanro-ai-assistant/includes/grounding.php';require __DIR__.'/../sanro-ai-assistant/includes/response.php';require __DIR__.'/../sanro-ai-assistant/includes/knowledge.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$without=SANRO_AI_Knowledge::answer('panduan ukuran',false);
check($without['answer']===null&&$GLOBALS['ranker_calls']===0,'KB source selection does not call the AI ranker without explicit per-request consent');
$with=SANRO_AI_Knowledge::answer('panduan ukuran',true);
check($with['title']==='Panduan ukuran hoodie'&&$GLOBALS['ranker_calls']===1,'consented ambiguity may use the grounded source-only ranker');
