<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Synthetic provider adapter test; no credentials, network or customer data.
define('ABSPATH',__DIR__);define('SANRO_AI_OPENROUTER_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENROUTER_NO_COST_VERIFIED',true);
function get_option($name,$default=false){return $default;}
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
require_once __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function current_user_can($cap){return true;}
final class SANRO_AI_Grounding {
    static function fixture(): array {return ['question'=>'Which fictional shop offers pickup?','sources'=>[
        ['answer'=>'Synthetic shop A offers delivery only.'],
        ['answer'=>'Synthetic shop B offers pickup.'],
        ['answer'=>'Synthetic shop C is closed.']
    ]];}
    static function select(string $text,array $sources): ?array {
        if (!preg_match('/\A[1-3]\z/D',trim($text))) return null;
        return $sources[(int)trim($text)-1]??null;
    }
}
class WP_Error {}
function wp_json_encode($v){return json_encode($v);}
function wp_remote_retrieve_response_code($v){return $v['status'];}
function wp_remote_retrieve_body($v){return $v['body'];}
function is_wp_error($v){return $v instanceof WP_Error;}
function wp_safe_remote_post($url,$args){$GLOBALS['requests'][]=[$url,$args];return $GLOBALS['response'];}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$requests=[];$response=['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop']]])];
$provider=new SANRO_AI_OpenRouter('vendor/model:free','synthetic-key');
check($provider->test_connection(),'synthetic source selection accepted');
[$url,$args]=$requests[0];$body=json_decode($args['body'],true);
check($url==='https://openrouter.ai/api/v1/chat/completions','fixed provider endpoint');
check($args['timeout']===12&&$args['redirection']===0&&$args['sslverify']===true&&$args['limit_response_size']===65536,'bounded verified HTTP request');
check($body['model']==='vendor/model:free'&&$body['max_tokens']===32&&$body['temperature']===0,'bounded synthetic request');
check($body['provider']['allow_fallbacks']===false&&$body['provider']['max_price']===['prompt'=>0,'completion'=>0],'zero-price and no provider fallback request');
check($body['provider']['data_collection']==='deny'&&$body['provider']['zdr']===true&&$body['provider']['require_parameters']===true,'privacy and constrained-parameter request');
check(str_contains($body['messages'][0]['content'],'Synthetic shop')&&!str_contains($body['messages'][0]['content'],'customer'),'only fixed synthetic source fixture sent');
$sources=SANRO_AI_Grounding::fixture()['sources'];$valid=json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop']]]);
check(SANRO_AI_OpenRouter::response_selection($valid,$sources)===$sources[1],'one completed assistant response selects a grounded source');
check(SANRO_AI_OpenRouter::response_selection(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop'],['message'=>['role'=>'assistant','content'=>'1'],'finish_reason'=>'stop']]]),$sources)===null,'multiple OpenRouter choices rejected');
check(SANRO_AI_OpenRouter::response_selection(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','refusal'=>'blocked'],'finish_reason'=>'stop']]]),$sources)===null,'OpenRouter refusal rejected');
check(SANRO_AI_OpenRouter::response_selection(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'length']]]),$sources)===null,'truncated OpenRouter result rejected');
check(SANRO_AI_OpenRouter::response_selection(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','tool_calls'=>[['id'=>'synthetic']]],'finish_reason'=>'stop']]]),$sources)===null,'unexpected tool-call payload rejected by shared parser');
check(SANRO_AI_OpenRouter::response_selection(json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2'],'finish_reason'=>'stop','sanro_unrecognized'=>'value']]]),$sources)===null,'unknown choice fields fail closed');
$before=count($requests);$response=['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'invented answer'],'finish_reason'=>'stop']]])];
check(!(new SANRO_AI_OpenRouter('vendor/model:free','synthetic-key'))->test_connection()&&count($requests)===$before+1,'free text answer rejected');
$before=count($requests);check(!(new SANRO_AI_OpenRouter('vendor/model','synthetic-key'))->test_connection()&&count($requests)===$before,'paid model rejected before request');
check(!(new SANRO_AI_OpenRouter('vendor/model:free',"bad\nkey"))->test_connection()&&count($requests)===$before,'invalid credential rejected before request');
