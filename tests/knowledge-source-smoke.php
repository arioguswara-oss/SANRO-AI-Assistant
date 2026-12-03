<?php
// Synthetic approved-page fixtures; no WordPress runtime or database.
define('ABSPATH',__DIR__);
$GLOBALS['settings']=['kb_pages'=>''];$GLOBALS['approved']=[];$GLOBALS['posts']=[];$GLOBALS['query']=null;$GLOBALS['bad_permalink']=false;
final class SANRO_AI_Settings {static function get(): array {return $GLOBALS['settings'];}static function faqs(): array {return [];}}
final class SANRO_AI_Knowledge_URL {static function approved(): array {return $GLOBALS['approved'];}}
function absint($value){return abs((int)$value);}
function get_posts($query){$GLOBALS['query']=$query;if(($query['fields']??'')==='ids')return array_values(array_map(static fn($p)=>(int)$p->ID,array_filter($GLOBALS['posts'],static fn($p)=>($p->post_type??'')==='page'&&($p->post_status??'')==='publish'&&($p->post_password??'')==='')));return $GLOBALS['posts'];}
function strip_shortcodes($content){return preg_replace('/\[[^]]*\]/','',$content);}
function wp_strip_all_tags($content,$remove_breaks=false){return strip_tags($content);}
function wp_trim_words($text,$count,$more){return $text;}
function get_permalink($id){return $GLOBALS['bad_permalink']?'https://external.example/page-'.$id:'https://shop.example/page-'.$id;}
final class SANRO_AI_Catalog {static function public_url($url){return is_string($url)&&str_starts_with($url,'https://shop.example/')?$url:'';}}
require __DIR__.'/../sanro-ai-assistant/includes/retrieval.php';require __DIR__.'/../sanro-ai-assistant/includes/grounding.php';require __DIR__.'/../sanro-ai-assistant/includes/response.php';
require __DIR__.'/../sanro-ai-assistant/includes/knowledge.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
check(SANRO_AI_Knowledge::sources()===[]&&$GLOBALS['query']===null,'empty allowlist does not query all posts');
$GLOBALS['settings']['kb_pages']='2,2,3';$GLOBALS['approved']=[3,4,2];
$GLOBALS['posts']=[
    (object)['ID'=>2,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_title'=>'Approved first','post_content'=>'<p>First [shortcode] approved source.</p>'],
    (object)['ID'=>3,'post_type'=>'page','post_status'=>'private','post_password'=>'','post_title'=>'Private page','post_content'=>'Private source.'],
    (object)['ID'=>4,'post_type'=>'attachment','post_status'=>'publish','post_password'=>'','post_title'=>'Attachment','post_content'=>'Not a page.'],
    (object)['ID'=>5,'post_type'=>'page','post_status'=>'publish','post_password'=>'locked','post_title'=>'Password page','post_content'=>'Locked source.'],
];
$sources=SANRO_AI_Knowledge::sources();
check($GLOBALS['query']['post__in']===[2,3,4]&&$GLOBALS['query']['orderby']==='post__in','deduplicated IDs queried in allowlist order');
check($GLOBALS['query']['posts_per_page']===3&&$GLOBALS['query']['no_found_rows']===true&&$GLOBALS['query']['has_password']===false,'bounded query skips unnecessary count and password pages');
check(count($sources)===1&&$sources[0]['title']==='Approved first'&&$sources[0]['source']==='https://shop.example/page-2','only public approved page becomes a source');
check($sources[0]['answer']==='First approved source.','shortcodes and markup stripped from excerpt');
$GLOBALS['settings']['kb_pages']='9';$GLOBALS['approved']=[];$GLOBALS['posts']=[(object)['ID'=>9,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_title'=>'Panduan ukuran','post_content'=>str_repeat('Keterangan umum tanpa rincian. ',80).' Ukuran hoodie berdasarkan lingkar dada tersedia pada tabel.']];
$long=SANRO_AI_Knowledge::sources('hoodie lingkar dada');
check(str_contains($long[0]['search_text'],'Ukuran hoodie berdasarkan lingkar dada')&&str_contains($long[0]['answer'],'Ukuran hoodie berdasarkan lingkar dada'),'bounded full-page search selects a relevant passage beyond the first one hundred words');
$GLOBALS['posts'][0]->post_content='Opening text has no query terms. '.str_repeat('Another unrelated sentence. ',110).' The elusive detail mentions cobalt velvet lining.';
check(SANRO_AI_Knowledge::sources('cobalt velvet lining')===[],'query match beyond bounded sentence scan abstains instead of returning an unrelated opening passage');
$GLOBALS['posts'][0]->post_title='Panduan ukuran';
check(count(SANRO_AI_Knowledge::sources('Panduan ukuran'))===1,'exact page-title request retains a bounded page preview even when title words are absent from its body');
$GLOBALS['posts'][0]->post_content=str_repeat('Keterangan umum tanpa rincian. ',80).' Ukuran hoodie berdasarkan lingkar dada tersedia pada tabel.';
$resolved=SANRO_AI_Response::resolve('hoodie lingkar dada',$long);
check(is_array($resolved)&&!isset($resolved['search_text'])&&str_contains($resolved['answer'],'Ukuran hoodie berdasarkan lingkar dada'),'retrieval response exposes only its relevant answer, not the internal search context');
$GLOBALS['posts'][0]->post_content=str_repeat('a',11999).'😀 informasi setelah batas byte.';$boundary=SANRO_AI_Knowledge::sources();
check(strlen($boundary[0]['search_text'])<=12000&&preg_match('//u',$boundary[0]['search_text'])===1,'source byte bound does not split a multibyte character');
$GLOBALS['posts'][0]->ID=10;$GLOBALS['posts'][0]->post_content='Public content.';$GLOBALS['settings']['kb_pages']='10';$GLOBALS['bad_permalink']=true;
check(SANRO_AI_Knowledge::sources()===[],'filtered permalink outside the storefront origin is rejected as a public source');
$GLOBALS['bad_permalink']=false;check(SANRO_AI_Knowledge::public_page_ids()===[10],'readiness counts pages with a usable same-origin permalink');
$GLOBALS['bad_permalink']=true;check(SANRO_AI_Knowledge::public_page_ids()===[],'readiness excludes public pages with a filtered external permalink');
$GLOBALS['settings']['kb_pages']=implode(',',range(1,80));$GLOBALS['approved']=range(31,60);$GLOBALS['posts']=[];
SANRO_AI_Knowledge::sources();check(count($GLOBALS['query']['post__in'])===60&&$GLOBALS['query']['posts_per_page']===60,'approved page limit remains 60');
check(SANRO_AI_Knowledge::public_page_ids()===[]&&$GLOBALS['query']['fields']==='ids'&&$GLOBALS['query']['has_password']===false,'readiness query exposes only published unprotected pages and requests IDs only');
