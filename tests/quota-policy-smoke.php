<?php
define('ABSPATH',__DIR__);function wp_salt($v){return 'synthetic-only';}
function wp_json_encode($v){return json_encode($v);}
require __DIR__.'/../sanro-ai-assistant/includes/quota.php';require __DIR__.'/../sanro-ai-assistant/includes/usage.php';
function assert_quota($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$s=['ai_provider'=>'groq','ai_daily'=>800,'ai_monthly'=>24000,'ai_rpm'=>20,'ai_tpm'=>6000,'ai_tpd'=>160000,'ai_account_rpm'=>30,'ai_account_rpd'=>1000,'ai_account_tpm'=>8000,'ai_account_tpd'=>200000,'groq_privacy_verified'=>true,'groq_no_cost_verified'=>true];
$p=SANRO_AI_Quota::policy($s);assert_quota($p['day']===3&&$p['month']===30,'upgrade/unverified settings cannot expand legacy request limits');
$s['ai_quota_verified']=true;$p=SANRO_AI_Quota::policy($s);assert_quota($p['minute']===20&&$p['day']===800&&$p['month']===24000&&$p['token-minute']===6000&&$p['token-day']===160000,'explicit verified policy admits documented operational preset');
$s['ai_account_tpm']=4000;assert_quota(SANRO_AI_Quota::policy($s)['token-minute']===4000,'effective token policy cannot exceed verified account');
foreach(['openrouter','gemini','openai','cloudflare',''] as $provider){$v=$s;$v['ai_provider']=$provider;$p=SANRO_AI_Quota::policy($v);assert_quota($p['day']===3&&$p['month']===30,'Groq entitlement never leaks to '.$provider);}
foreach(['groq_privacy_verified','groq_no_cost_verified','ai_quota_verified'] as $k){$v=$s;$v[$k]=false;assert_quota(SANRO_AI_Quota::policy($v)['day']===3,'missing '.$k.' retains old safe profile');}
assert_quota(SANRO_AI_Quota::bucket('day')===SANRO_AI_Usage::bucket('day')&&SANRO_AI_Quota::bucket('month')===SANRO_AI_Usage::bucket('month'),'central policy preserves legacy HMAC day/month accounting identities');
assert_quota(SANRO_AI_Quota::ENVELOPE>768+512,'input and completion/reasoning envelope reserved before HTTP');
$api=['model'=>'openai/gpt-oss-120b','messages'=>[['role'=>'system','content'=>'synthetic'],['role'=>'user','content'=>'approved facts']],'max_completion_tokens'=>768];$apiJson=wp_json_encode($api);
assert_quota(SANRO_AI_Quota::payload_envelope($api)===SANRO_AI_Quota::body_envelope($apiJson)&&SANRO_AI_Quota::body_envelope($apiJson)===strlen($apiJson)+768+512,'final serialized request and atomic token reservation share one exact envelope calculation');
assert_quota(SANRO_AI_Quota::body_envelope('{"max_completion_tokens":"768"}')===null,'malformed completion limit fails closed before reservation');

function wp_remote_retrieve_header($r,$k){return $r[$k]??'';}
assert_quota(SANRO_AI_Quota::pause(['retry-after'=>'900','x-ratelimit-reset-requests'=>'2m59.56s'])===900,'429 uses the longer retry-after rather than a shorter reset header');
assert_quota(SANRO_AI_Quota::pause(['x-ratelimit-reset-requests'=>'1h2m3.5s'])===3724,'documented duration reset headers round conservatively');
assert_quota(SANRO_AI_Quota::pause(['retry-after'=>'bad','x-ratelimit-reset-tokens'=>'7.66s'])===300,'malformed/short reset keeps conservative circuit minimum');
