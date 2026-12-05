<?php
require __DIR__.'/quota-policy-smoke.php';
function get_transient($key){return $GLOBALS['model_circuits'][$key]??false;}
$old=array_replace($s,['groq_model'=>'openai/gpt-oss-20b','ai_account_tpm'=>8000]);
$p=SANRO_AI_Quota::policy($old);assert_quota(SANRO_AI_Groq_Models::allowed($old)&&$p['day']===800,'legacy verified 20B profile remains effective without upgrade mutation');
$new=array_replace($old,['groq_model'=>'openai/gpt-oss-120b']);assert_quota(!SANRO_AI_Groq_Models::allowed($new)&&SANRO_AI_Quota::policy($new)['day']===3,'20B verification cannot authorize 120B or expand its quota');
$new['groq_profile_model']='pending';assert_quota(!SANRO_AI_Groq_Models::allowed($new),'model change pending profile is fail closed');
$new['groq_profile_model']='openai/gpt-oss-120b';assert_quota(SANRO_AI_Groq_Models::allowed($new)&&SANRO_AI_Quota::policy($new)===$p,'explicitly verified 120B uses same shared local resource policy');
$new['ai_account_tpm']=4000;assert_quota(SANRO_AI_Quota::policy($new)['token-minute']===4000,'120B effective token ceiling follows verified organization cap');
$new['ai_quota_verified']=false;assert_quota(!SANRO_AI_Groq_Models::allowed($new),'unverified 120B cannot make even a legacy-budget request');
foreach(['unknown/model','openai/gpt-oss-120b:free','OPENAI/GPT-OSS-120B',[],null] as $bad){assert_quota(!SANRO_AI_Groq_Models::valid($bad),'exact allowlist rejects unsupported model shape');}
foreach(array_keys(SANRO_AI_Groq_Models::MODELS) as $model){$GLOBALS['model_circuits']=['ai-circuit:'.hash_hmac('sha256','groq:'.$model,'synthetic-only')=>1];$key=SANRO_AI_Usage::circuit('groq:'.$model);$GLOBALS['model_circuits']=[$key=>1];assert_quota(SANRO_AI_Groq_Models::blocked(),'either model circuit pauses the shared organization lane');}
assert_quota(SANRO_AI_Quota::bucket('day')===SANRO_AI_Usage::bucket('day')&&SANRO_AI_Quota::bucket('month')===SANRO_AI_Usage::bucket('month'),'model support retains existing day/month bucket identities');
