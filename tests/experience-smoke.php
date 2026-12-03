<?php
define('ABSPATH',__DIR__);
function absint($v){return abs((int)$v);} function home_url($p){return 'https://shop.example'.$p;} function wp_parse_url($v){return parse_url($v);} function sanitize_text_field($v){return trim(strip_tags($v));} function sanitize_textarea_field($v){return trim(strip_tags($v));}
class SANRO_AI_Settings {static function faqs(){return [['q'=>'Jam operasional?','a'=>'Buka pukul sembilan.']];}}
require __DIR__.'/../sanro-ai-assistant/includes/knowledge.php';require __DIR__.'/../sanro-ai-assistant/includes/knowledge-url.php';require __DIR__.'/../sanro-ai-assistant/includes/experience.php';
function check($x,$s){if(!$x)throw new Exception($s);echo "PASS $s\n";}
$d=SANRO_AI_Experience::defaults();check($d['visibility']==='all'&&$d['review_days']===0,'defaults no retention policy');
$s=SANRO_AI_Experience::clean(['visibility'=>'selected','visible_pages'=>'3,5,3','language'=>'en','tone'=>'formal','review_days'=>100,'show_faq_buttons'=>1]);
check($s['visible_pages']==='3,5','dedup pages');check(SANRO_AI_Experience::page_allowed($s,3),'selected page allowed');check(!SANRO_AI_Experience::page_allowed($s,4)&&!SANRO_AI_Experience::page_allowed($s,0),'other page denied');check($s['review_days']===90,'retention bounded');check(SANRO_AI_Experience::label($s,'Kirim','Send')==='Send','English label');check(str_contains(SANRO_AI_Experience::refusal($s),'We apologize'),'formal fallback');check(SANRO_AI_Experience::refusal(['refusal'=>'Custom'])==='Custom','custom refusal');
$s['quick_actions']="FAQ | faq | jam operasional?\nUnknown FAQ | faq | Kebijakan refund\nSize | question | Panduan ukuran\nShop | link | https://shop.example/custom/\nExternal | link | https://evil.example/\nUnsafe | link | javascript:alert(1)\nCredentials | link | https://user@shop.example/\nQuery | link | https://shop.example/?x=1\nWrong | execute | foo\nFragment | link | https://shop.example/#x";
$q=SANRO_AI_Experience::quick($s);check(count($q)===3,'only approved FAQ, question, and same-origin link actions');check($q[0]['type']==='faq'&&$q[0]['value']==='Jam operasional?'&&$q[1]['type']==='question'&&$q[2]['type']==='link','quick action schema and FAQ canonicalization');
$s['quick_actions']=implode("\n",array_fill(0,12,'Q | question | Panduan ukuran'));check(count(SANRO_AI_Experience::quick($s))===8,'quick action cap');
$r=[['created'=>100],['created'=>100000]];check(SANRO_AI_Experience::review_active($r,0,100000)===$r,'manual retention');check(SANRO_AI_Experience::review_active($r,1,100000)===[$r[1]],'expired row removed');
check(SANRO_AI_Experience::clean(['language'=>'other','tone'=>'other','visibility'=>'other'])['language']==='id','invalid locale rejected');
