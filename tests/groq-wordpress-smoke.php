<?php
require_once __DIR__.'/selector-quota-fixture.php';
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// No network: the WordPress HTTP helper below is a deterministic fixture.
define('ABSPATH',__DIR__);
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
$GLOBALS['admin']=true;$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['budget']=true;$GLOBALS['reservations']=0;$GLOBALS['response']=null;
class WP_Error {}
function current_user_can($cap){return $GLOBALS['admin'];}
function get_transient($key){return $GLOBALS['transients'][$key]??false;}
function set_transient($key,$value,$ttl){$GLOBALS['transients'][$key]=$value;$GLOBALS['ttl']=$ttl;}
function delete_transient($key){unset($GLOBALS['transients'][$key]);}
function wp_json_encode($value){return json_encode($value);}
function is_wp_error($value){return $value instanceof WP_Error;}
function wp_remote_retrieve_response_code($response){return $response['code']??0;}
function wp_remote_retrieve_body($response){return $response['body']??'';}
function wp_safe_remote_post($url,$args){$GLOBALS['calls'][]=[$url,$args];return $GLOBALS['response'];}
final class SANRO_AI_Usage {
    static function circuit($id){return $id;}
    static function reserve($s){$GLOBALS['reservations']++;return $GLOBALS['budget'];}
}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
require __DIR__.'/../sanro-ai-assistant/includes/writer-providers.php';
require __DIR__.'/../sanro-ai-assistant/includes/provider-plan.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
function reply($text='2',$changes=[]){return ['code'=>200,'body'=>json_encode(['choices'=>[array_replace_recursive(['index'=>0,'message'=>['role'=>'assistant','content'=>$text],'finish_reason'=>'stop'],$changes)]])];}
function reset_case($response){$GLOBALS['response']=$response;$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['budget']=true;$GLOBALS['reservations']=0;}
$s=['provider_test'=>true,'qa_provider_order'=>'writer_free','ai_daily'=>3,'ai_monthly'=>30];
check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied'&&$GLOBALS['calls']===[],'cross-provider default OFF prevents official transport');
define('SANRO_AI_CROSS_PROVIDER_QA',true);
check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied','provider QA missing denies');
define('SANRO_AI_GROQ_QA',true);
check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied','privacy evidence missing denies');
define('SANRO_AI_GROQ_PRIVACY_VERIFIED',true);
check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied','cost evidence missing denies');
define('SANRO_AI_GROQ_NO_COST_VERIFIED',true);
check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied','key missing denies without budget');
define('SANRO_AI_GROQ_KEY','synthetic-fixture-key');
$GLOBALS['admin']=false;check(SANRO_AI_Provider_Plan::run($s,'')==='provider_denied','non-admin cannot use real HTTP default');$GLOBALS['admin']=true;
$preview=SANRO_AI_Provider_Plan::preview($s,'');
check($preview[0]['state']==='ready'&&$preview[1]['state']==='verification_missing'&&$GLOBALS['calls']===[]&&$GLOBALS['reservations']===0,'preview defaults only verified Groq ready and never sends or reserves');
reset_case(reply());check(SANRO_AI_Provider_Plan::run($s,'')==='groq_ok'&&count($GLOBALS['calls'])===1&&$GLOBALS['reservations']===1,'official WP helper selected without injected transport');
[$url,$args]=$GLOBALS['calls'][0];$body=json_decode($args['body'],true);$data=json_decode($body['messages'][1]['content'],true);
check($url==='https://api.groq.com/openai/v1/chat/completions'&&$args['sslverify']===true&&$args['redirection']===0&&$args['timeout']===8&&$args['limit_response_size']===65536,'fixed HTTPS endpoint and unchanged response timeout redirect bounds');
check($body['model']==='openai/gpt-oss-20b'&&$body['max_completion_tokens']===128&&$body['reasoning_effort']==='low'&&$body['include_reasoning']===false&&!isset($body['reasoning_format'])&&!isset($body['tools']),'fixed bounded Groq reasoning request');
check($data===['matched_terms'=>['synthetic','size'],'approved_titles'=>['Synthetic Shipping','Synthetic Size Guide']],'only fixed synthetic vocabulary and approved titles leave server');
check(!defined('SANRO_AI_GROQ_TRANSPORT')&&!defined('SANRO_AI_PUBLIC_AI_QA')&&!defined('SANRO_AI_CLOUDFLARE_QA'),'no public or Cloudflare gate enabled by Groq default');
foreach ([new WP_Error,['code'=>403],['code'=>429],['code'=>500],['code'=>200,'body'=>'not json'],reply('4'),reply('1'),reply('2 additional answer'),reply('2',['finish_reason'=>'length']),reply('2',['message'=>['reasoning'=>'private thoughts']]),reply('2',['message'=>['tool_calls'=>[]]]),reply('2',['message'=>['refusal'=>'denied']])] as $bad) {
    reset_case($bad);check(SANRO_AI_Provider_Plan::run($s,'')==='provider_failed'&&count($GLOBALS['calls'])===1,'malformed refused wrong selection or transport failure fails closed without unverified fallback');
    check($GLOBALS['ttl']===300&&SANRO_AI_Provider_Plan::run($s,'')==='provider_denied'&&count($GLOBALS['calls'])===1&&$GLOBALS['reservations']===1,'five-minute circuit skips transport and budget on subsequent run');
}
reset_case(reply('0'));check(SANRO_AI_Provider_Plan::run($s,'')==='provider_failed'&&count($GLOBALS['calls'])===1,'explicit abstention never triggers fallback');
reset_case(reply());$GLOBALS['budget']=false;check(SANRO_AI_Provider_Plan::run($s,'')==='provider_rate'&&$GLOBALS['calls']===[],'existing budget denies before official HTTP');
reset_case(reply());check(!SANRO_AI_Writer_Providers::selected(['provider_test'=>true,'qa_provider_order'=>'openrouter']),'legacy/public selection does not route Groq');
