<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// OpenAI-compatible adapter fixture; injected transport is synthetic and performs no network request.
define('ABSPATH',__DIR__);define('SANRO_AI_OPENAI_QA',true);define('SANRO_AI_OPENAI_NO_COST_VERIFIED',true);define('SANRO_AI_OPENAI_PRIVACY_VERIFIED',true);
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
final class SANRO_AI_Grounding {
    static function fixture(): array {return ['question'=>'Which synthetic store offers pickup?','sources'=>[
        ['answer'=>'Synthetic store A offers delivery.'],['answer'=>'Synthetic store B offers pickup.'],['answer'=>'Synthetic store C is closed.']
    ]];}
    static function select(string $text,array $sources): ?array {return preg_match('/\A[1-3]\z/D',$text)?($sources[(int)$text-1]??null):null;}
}
class WP_Error {}
function current_user_can($cap){return $cap==='manage_options';}
function wp_json_encode($v){return json_encode($v);}
function is_wp_error($v){return $v instanceof WP_Error;}
function wp_remote_retrieve_response_code($v){return $v['status'];}
function wp_remote_retrieve_body($v){return $v['body'];}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop']]]);$requests=[];$transport=static function($url,$args)use(&$requests,&$responseBody){$requests[]=[$url,$args];return ['status'=>200,'body'=>$responseBody];};
$adapter=new SANRO_AI_OpenAI_Compatible('synthetic-model','synthetic-key',$transport);
check($adapter->test_connection(),'synthetic OpenAI-compatible grounded selection accepted');
[$url,$args]=$requests[0];$body=json_decode($args['body'],true);
check($url==='https://api.openai.com/v1/chat/completions','fixed OpenAI endpoint');
check($args['timeout']===8&&$args['redirection']===0&&$args['sslverify']===true&&$args['limit_response_size']===65536,'bounded verified transport options');
check($body['model']==='synthetic-model'&&$body['max_tokens']===16&&$body['temperature']===0,'bounded compatible request payload');
check(str_contains($body['messages'][0]['content'],'Synthetic store')&&!str_contains($body['messages'][0]['content'],'customer'),'synthetic fixture only');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop'],['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop']]]);
check(!$adapter->test_connection(),'multiple provider choices rejected');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','refusal'=>'unsafe'],'finish_reason'=>'stop']]]);
check(!$adapter->test_connection(),'provider refusal rejected');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'length']]]);
check(!$adapter->test_connection(),'truncated provider result rejected');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','tool_calls'=>[['id'=>'synthetic']]],'finish_reason'=>'stop']]]);
check(!$adapter->test_connection(),'tool-call response rejected by the same strict parser');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'user','content'=>'2'],'finish_reason'=>'stop']]]);
check(!$adapter->test_connection(),'non-assistant provider result rejected');
$responseBody=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>str_repeat('2',129)],'finish_reason'=>'stop']]]);
check(!$adapter->test_connection(),'oversized provider selection rejected');
$before=count($requests);$noTransport=new SANRO_AI_OpenAI_Compatible('synthetic-model','synthetic-key');
check(!$noTransport->test_connection()&&count($requests)===$before,'no default transport and no external request');
$freeText=static function(){return ['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'The answer is pickup'],'finish_reason'=>'stop']]])];};
check(!(new SANRO_AI_OpenAI_Compatible('synthetic-model','synthetic-key',$freeText))->test_connection(),'ungrounded free text rejected');
check(!(new SANRO_AI_OpenAI_Compatible('synthetic-model',"bad\nkey",$transport))->test_connection(),'malformed credential rejected');
check(SANRO_AI_OpenAI_Compatible::request_body('invalid model',SANRO_AI_Grounding::fixture())===null,'invalid model rejected');
