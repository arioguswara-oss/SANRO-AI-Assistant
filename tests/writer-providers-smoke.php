<?php
require_once __DIR__.'/selector-quota-fixture.php';
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Network-free fixture: no credentials, no provider request.
define('ABSPATH',__DIR__);
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
$GLOBALS['admin']=true;$GLOBALS['budget']=true;$GLOBALS['reserved']=0;$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['responses']=[];
function current_user_can($cap){return $GLOBALS['admin'];}
function get_transient($key){return $GLOBALS['transients'][$key]??false;}
function set_transient($key,$v,$ttl){$GLOBALS['transients'][$key]=$v;}
function delete_transient($key){unset($GLOBALS['transients'][$key]);}
function wp_json_encode($v){return json_encode($v);}
function is_wp_error($v){return false;}
function wp_remote_retrieve_response_code($r){return $r['code']??0;}
function wp_remote_retrieve_body($r){return $r['body']??'';}
function synthetic_writer_transport($url,$args){$GLOBALS['calls'][]=[$url,$args];return array_shift($GLOBALS['responses'])??['code'=>429];}
final class SANRO_AI_Usage {static function circuit(string $id): string{return $id;}static function reserve(array $s): bool{$GLOBALS['reserved']++;return $GLOBALS['budget'];}}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';
require __DIR__.'/../sanro-ai-assistant/includes/writer-providers.php';
function check($ok,$name){if(!$ok)throw new Exception($name);echo "PASS $name\n";}
function reply($v){return ['code'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>$v],'finish_reason'=>'stop']]])];}
$s=['provider_test'=>true,'qa_provider_order'=>'writer_free'];
check(SANRO_AI_Writer_Providers::run($s)==='provider_denied'&&$GLOBALS['reserved']===0,'default gate');
define('SANRO_AI_CROSS_PROVIDER_QA',true);
foreach(['GROQ','CLOUDFLARE'] as $p){foreach(['QA','PRIVACY_VERIFIED','NO_COST_VERIFIED'] as $flag)define('SANRO_AI_'.$p.'_'.$flag,true);define('SANRO_AI_'.$p.'_KEY','fixture');define('SANRO_AI_'.$p.'_TRANSPORT','synthetic_writer_transport');}
define('SANRO_AI_CLOUDFLARE_ACCOUNT_ID',str_repeat('a',32));
$GLOBALS['admin']=false;check(SANRO_AI_Writer_Providers::run($s)==='provider_denied','non admin denied');$GLOBALS['admin']=true;
check(SANRO_AI_Writer_Providers::run(['provider_test'=>false,'qa_provider_order'=>'writer_free'])==='provider_denied','test switch denied');
check(count(SANRO_AI_Writer_Providers::preview($s))===2&&$GLOBALS['reserved']===0&&$GLOBALS['calls']===[],'preview no request or budget');
$GLOBALS['responses']=[['code'=>429],reply('2')];check(SANRO_AI_Writer_Providers::run($s)==='cloudflare_ok','bounded fallback');
check(count($GLOBALS['calls'])===2&&$GLOBALS['reserved']===2,'one reservation per attempt');
check($GLOBALS['calls'][0][0]==='https://api.groq.com/openai/v1/chat/completions'&&$GLOBALS['calls'][1][0]==='https://api.cloudflare.com/client/v4/accounts/'.str_repeat('a',32).'/ai/v1/chat/completions','fixed endpoints');
$b=json_decode($GLOBALS['calls'][0][1]['body'],true);check($b['model']==='openai/gpt-oss-20b'&&$b['max_completion_tokens']===128&&!isset($b['tools']),'bounded payload without tools');
check($b['reasoning_effort']==='low'&&$b['include_reasoning']===false&&!isset($b['reasoning_format']),'Groq low effort excludes reasoning without incompatible format');
check($GLOBALS['calls'][0][1]['sslverify']===true&&$GLOBALS['calls'][0][1]['redirection']===0,'TLS no redirect');
$GLOBALS['calls']=[];$GLOBALS['responses']=[reply('2')];check(SANRO_AI_Writer_Providers::run($s)==='cloudflare_ok'&&count($GLOBALS['calls'])===1,'circuit skips first provider');
$GLOBALS['transients']=[];$GLOBALS['calls']=[];$GLOBALS['responses']=[reply('0')];check(SANRO_AI_Writer_Providers::run($s)==='provider_failed'&&count($GLOBALS['calls'])===1,'abstention stops fallback');
$GLOBALS['transients']=[];$GLOBALS['budget']=false;$GLOBALS['calls']=[];check(SANRO_AI_Writer_Providers::run($s)==='provider_rate'&&$GLOBALS['calls']===[],'budget before request');$GLOBALS['budget']=true;
$GLOBALS['responses']=[reply('4'),reply('2')];check(SANRO_AI_Writer_Providers::run($s)==='cloudflare_ok'&&count($GLOBALS['calls'])===2,'invalid selection uses bounded fallback');
$GLOBALS['transients']=[];$GLOBALS['calls']=[];$GLOBALS['responses']=[['code'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>'2','tool_calls'=>[]],'finish_reason'=>'stop']]])],reply('2')];check(SANRO_AI_Writer_Providers::run($s)==='cloudflare_ok','tool calls rejected by shared parser');
check(!SANRO_AI_Writer_Providers::selected(['provider_test'=>true,'qa_provider_order'=>'openrouter']),'legacy route unaffected');
$GLOBALS['transients']=[];$GLOBALS['calls']=[];$GLOBALS['responses']=[reply('2')];
$multi=array_replace($s,['groq_model'=>'openai/gpt-oss-120b','groq_profile_model'=>'openai/gpt-oss-120b','ai_quota_verified'=>true,'groq_privacy_verified'=>true,'groq_no_cost_verified'=>true,'ai_account_rpm'=>30,'ai_account_rpd'=>1000,'ai_account_tpm'=>8000,'ai_account_tpd'=>200000]);
check(SANRO_AI_Writer_Providers::run($multi)==='groq_ok'&&count($GLOBALS['calls'])===1,'legacy Groq admin lane supports explicitly verified 120B without touching another provider');
check(json_decode($GLOBALS['calls'][0][1]['body'],true)['model']==='openai/gpt-oss-120b','legacy Groq payload follows selected model');
