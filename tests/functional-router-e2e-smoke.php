<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Real KB/response/router/provider classes, synthetic WordPress data and transport only.
define('ABSPATH',__DIR__);$calls=[];$reserved=0;$budget=true;$responses=[];$circuits=[];$tls=true;
function absint($v){return abs((int)$v);}function sanitize_text_field($v){return trim(strip_tags($v));}
function get_posts($args){return [(object)['ID'=>1,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_content'=>'Panduan ukuran kaos sintetis.','post_title'=>'Panduan Ukuran Kaos'],(object)['ID'=>2,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_content'=>'Panduan ukuran hoodie sintetis.','post_title'=>'Panduan Ukuran Hoodie']];}
function strip_shortcodes($v){return $v;}function wp_strip_all_tags($v,$b=false){return strip_tags($v);}function wp_trim_words($v,$n,$more='...'){return $v;}function get_permalink($id){return 'https://shop.example/page/'.$id;}
function is_ssl(){return $GLOBALS['tls'];}function wp_json_encode($v){return json_encode($v);}function get_transient($k){return $GLOBALS['circuits'][$k]??false;}function set_transient($k,$v,$ttl){$GLOBALS['circuits'][$k]=$v;}
function is_wp_error($v){return $v instanceof WP_Error;}function wp_remote_retrieve_response_code($v){return $v['status'];}function wp_remote_retrieve_body($v){return $v['body'];}
function wp_safe_remote_post($url,$args){$GLOBALS['calls'][]=[$url,json_decode($args['body'],true)];$next=array_shift($GLOBALS['responses']);if($next instanceof Throwable)throw $next;return $next;}
class WP_Error {}
class SANRO_AI_Settings {static function get(){return ['kb_pages'=>'1,2','enabled'=>true,'ai_public_qa'=>true];}static function faqs(){return [['q'=>'Jam toko','a'=>'Jawaban FAQ sintetis']];}}
class SANRO_AI_Knowledge_URL {static function approved(){return [];}}
class SANRO_AI_Catalog {static function public_url($v){return str_starts_with($v,'https://shop.example/')?$v:'';}}
class SANRO_AI_Usage {static function models($s){return ['test/first:free','test/second:free'];}static function reserve($s){$GLOBALS['reserved']++;return $GLOBALS['budget'];}static function circuit($m){return $m;}}
class SANRO_AI_Metrics {static function record($e){}}class SANRO_AI_Conversation {static function record(...$args){return false;}}
foreach(['input','providers','router','grounding','retrieval','response','feature-qa','knowledge'] as $name) require __DIR__.'/../sanro-ai-assistant/includes/'.$name.'.php';
function check($v,$s){if(!$v)throw new Exception($s);echo "PASS $s\n";}
class Req {function __construct(private $consent){}function get_json_params(){return ['query'=>'panduan ukuran','ai_consent'=>$this->consent];}}
$ok=fn($n)=>['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>$n],'finish_reason'=>'stop']]])];
check(SANRO_AI_Knowledge::lookup(new Req(true))['answer']===null&&$calls===[],'full KB request defaults to no public provider');
define('SANRO_AI_PUBLIC_AI_QA',true);define('SANRO_AI_OPENROUTER_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENROUTER_NO_COST_VERIFIED',true);define('SANRO_AI_OPENROUTER_KEY','synthetic-only');
check(SANRO_AI_Knowledge::lookup(new Req('true'))['answer']===null&&$reserved===0,'REST string consent cannot authorize the router');
check(SANRO_AI_Knowledge::answer('Jam toko',true)['answer']==='Jawaban FAQ sintetis'&&$calls===[],'exact FAQ completes without provider');
$responses=[$ok('2')];$answer=SANRO_AI_Knowledge::lookup(new Req(true));
check(str_contains($answer['answer'],'Panduan ukuran hoodie sintetis.')&&$answer['source']==='https://shop.example/page/2'&&!isset($answer['search_text']),'consented KB request completes through response engine router and synthetic provider with original grounded text');
$payload=$calls[0][1];$input=json_decode($payload['messages'][1]['content'],true);
check(array_keys($input)===['matched_terms','approved_titles']&&!str_contains(json_encode($input),'sintetis.')&&$payload['provider']['max_price']['prompt']===0,'provider receives only matched public vocabulary and titles with zero-price constraint');
$calls=[];$circuits=[];$responses=[new RuntimeException('synthetic secret failure'),$ok('1')];$before=$reserved;
check(SANRO_AI_Knowledge::lookup(new Req(true))['source']==='https://shop.example/page/1'&&count($calls)===2&&$reserved===$before+2&&isset($circuits['test/first:free']),'exception opens circuit and uses one reserved fallback');
$calls=[];$circuits=[];$responses=[$ok('0'),$ok('2')];check(SANRO_AI_Knowledge::lookup(new Req(true))['answer']===null&&count($calls)===1,'explicit abstention completes without retry');
$calls=[];$circuits=[];$budget=false;check(SANRO_AI_Knowledge::lookup(new Req(true))['answer']===null&&$calls===[],'budget denial prevents provider transport end to end');
$budget=true;$tls=false;$before=$reserved;check(SANRO_AI_Knowledge::lookup(new Req(true))['answer']===null&&$reserved===$before,'TLS gate blocks complete response path');
$router=new SANRO_AI_Router([['id'=>'fixture','select'=>fn()=> '1']],fn()=>true,fn()=>false,fn()=>null);
foreach(['enabled','privacy','no_cost','consent'] as $missing){$gates=array_fill_keys(['enabled','privacy','no_cost','consent'],true);unset($gates[$missing]);check($router->select(['panduan','ukuran'],['Panduan Kaos','Panduan Hoodie'],$gates)===null,'router denies missing '.$missing.' gate');}

define('SANRO_AI_OPENAI_QA',true);define('SANRO_AI_OPENAI_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENAI_NO_COST_VERIFIED',true);
function current_user_can($cap){return true;}
$compatible_requests=[];$synthetic_transport=function($url,$args)use(&$compatible_requests,$ok){$compatible_requests[]=[$url,json_decode($args['body'],true)];return $ok('2');};
$adapter=new SANRO_AI_OpenAI_Compatible('synthetic-model','synthetic-only',$synthetic_transport);
$router=new SANRO_AI_Router([['id'=>'openai:synthetic-model','select'=>[$adapter,'rank_source']]],fn()=>true,fn()=>false,fn()=>null);
$gates=array_fill_keys(['enabled','privacy','no_cost','consent'],true);
$answer=SANRO_AI_Response::answer('panduan ukuran',[],SANRO_AI_Knowledge::sources('panduan ukuran'),$router->ranker($gates));
check($answer['source']==='https://shop.example/page/2'&&count($compatible_requests)===1,'OpenAI-compatible injected synthetic adapter completes the same grounded router response path');
check($compatible_requests[0][0]===SANRO_AI_OpenAI_Compatible::ENDPOINT&&$compatible_requests[0][1]['max_tokens']===16,'compatible source-selection QA retains fixed endpoint and bounded request');
