<?php
define('ABSPATH',__DIR__);
class SANRO_AI_Settings {static function get(){return $GLOBALS['settings'];}}
class SANRO_AI_Usage {static function models($s){return ['test/a:free','test/b:free'];}static function circuit($m){return $m;}static function reserve($s){$GLOBALS['reserved']++;return $GLOBALS['budget'];}}
class OrderFixture {function get_meta($k,$single){return $GLOBALS['meta'][$k]??null;}}
final class SANRO_AI_Grounding {static function select(string $text,array $sources): ?array{return $sources[(int)$text-1]??null;}}
function is_ssl(){return true;}function get_transient($k){return false;}function set_transient($k,$v,$ttl){}function wp_json_encode($v){return json_encode($v);}function is_wp_error($v){return false;}function wp_remote_retrieve_response_code($v){return $v['status'];}function wp_remote_retrieve_body($v){return $v['body'];}function wp_safe_remote_post($url,$args){$GLOBALS['calls'][]=json_decode($args['body'],true);return array_shift($GLOBALS['responses']);}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
require __DIR__.'/../sanro-ai-assistant/includes/feature-qa.php';
function check($x,$s){if(!$x)throw new Exception($s);echo "PASS $s\n";}
$s=['enabled'=>true,'ai_public_qa'=>true,'shipment_verified'=>true,'shipment_awb'=>'_test_awb','shipment_carrier'=>'_test_courier'];$settings=$s;$meta=['_test_awb'=>'ABC123456','_test_courier'=>'Synthetic Courier'];$order=new OrderFixture();$calls=[];$reserved=0;$budget=true;$responses=[];
check(SANRO_AI_Feature_QA::shipment($order)===null,'shipping default off');check(SANRO_AI_Feature_QA::ranker($s)===null,'AI default off');
check(SANRO_AI_Feature_QA::meta_key('_billing_phone','awb')==='','billing key rejected');check(SANRO_AI_Feature_QA::meta_key('_tracking_email','awb')==='','sensitive tracking key rejected');
define('SANRO_AI_SHIPMENT_QA',true);define('SANRO_AI_PUBLIC_AI_QA',true);define('SANRO_AI_OPENROUTER_KEY','synthetic');
check(!SANRO_AI_Feature_QA::public_ai_ready($s)&&SANRO_AI_Feature_QA::ranker($s)===null,'public AI remains locked until privacy and zero-cost verification gates are set');
define('SANRO_AI_OPENROUTER_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENROUTER_NO_COST_VERIFIED',true);
$GLOBALS['public_ready']=SANRO_AI_Feature_QA::public_ai_ready($s);check($GLOBALS['public_ready'],'public AI readiness requires the full explicit verified gate');
check(SANRO_AI_Feature_QA::shipment($order)===['awb'=>'ABC123456','carrier'=>'Synthetic Courier','status'=>null],'mapped shipment no inferred status');$settings['shipment_verified']=false;check(SANRO_AI_Feature_QA::shipment($order)===null,'unverified mapping denied');$settings=$s;$meta['_test_awb']=['unexpected'];check(SANRO_AI_Feature_QA::shipment($order)===null,'non scalar rejected');$meta['_test_awb']='ABC123456';
$rank=SANRO_AI_Feature_QA::ranker($s);check(is_callable($rank),'double opt-in gate');check($rank(['ukuran','123456'],['Panduan Ukuran Kaos','Panduan Ukuran Hoodie'])===null&&count($calls)===0,'numeric term denied');check($rank(['panduan','ukuran'],['Email buyer@example.test','Panduan Ukuran Hoodie'])===null&&count($calls)===0,'unsafe title denied');
$ok=fn($v)=>['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>$v],'finish_reason'=>'stop']]])];
$validResponse=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop']]]);
check(SANRO_AI_Feature_QA::response_index($validResponse,2)==='2','ranker accepts one completed assistant index');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop'],['message'=>['role'=>'assistant','content'=>'1'],'finish_reason'=>'stop']]]),2)===null,'ranker rejects multiple choices');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','refusal'=>'blocked'],'finish_reason'=>'stop']]]),2)===null,'ranker rejects refusal');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'length']]]),2)===null,'ranker rejects truncated output');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'user','content'=>'2'],'finish_reason'=>'stop']]]),2)===null,'ranker rejects non-assistant output');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>str_repeat('2',129)],'finish_reason'=>'stop']]]),2)===null,'ranker rejects oversized output');
check(SANRO_AI_Feature_QA::response_index(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','tool_calls'=>[['id'=>'synthetic']]],'finish_reason'=>'stop']]]),2)===null,'ranker shares tool-call rejection with provider adapters');
$responses=[$ok('0')];check($rank(['panduan','ukuran'],['Panduan Ukuran Kaos','Panduan Ukuran Hoodie'])===null&&count($calls)===1,'abstention no retry');check($calls[0]['provider']['max_price']['prompt']===0&&$calls[0]['provider']['zdr']===true&&$calls[0]['provider']['data_collection']==='deny','privacy and zero price request guard');check($calls[0]['model']==='test/a:free'&&$calls[0]['max_tokens']===16&&$calls[0]['temperature']===0&&str_contains($calls[0]['messages'][1]['content'],'matched_terms')&&str_contains($calls[0]['messages'][1]['content'],'Panduan Ukuran Hoodie')&&!str_contains($calls[0]['messages'][1]['content'],'question'),'shared router sends only matched terms and approved titles with bounded generation');
$responses=[['status'=>503,'body'=>''],$ok('2')];check($rank(['panduan','ukuran'],['Panduan Ukuran Kaos','Panduan Ukuran Hoodie'])==='2'&&count($calls)===3,'bounded free fallback');$budget=false;check($rank(['panduan','ukuran'],['Panduan Ukuran Kaos','Panduan Ukuran Hoodie'])===null&&count($calls)===3,'budget denies request');
