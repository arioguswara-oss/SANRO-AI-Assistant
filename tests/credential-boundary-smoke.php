<?php
// Fully enabled synthetic admin gates, but no real key, SQL mutation or network.
define('ABSPATH',__DIR__);$calls=0;$sql=0;
function current_user_can($cap){return true;}function is_ssl(){return true;}
function wp_safe_remote_post(...$args){$GLOBALS['calls']++;throw new RuntimeException('Unexpected synthetic transport');}
function fixture_transport95(...$args){$GLOBALS['calls']++;throw new RuntimeException('Unexpected injected transport');}
function get_transient($key){return false;}
foreach(['SANRO_AI_PUBLIC_AI_QA','SANRO_AI_OPENAI_QA','SANRO_AI_GEMINI_FREE_QA','SANRO_AI_CROSS_PROVIDER_QA','SANRO_AI_GROQ_QA','SANRO_AI_PUBLIC_GROQ_QA'] as $gate)define($gate,true);
foreach(['OPENROUTER','OPENAI','GEMINI','GROQ'] as $provider){define('SANRO_AI_'.$provider.'_PRIVACY_VERIFIED',true);define('SANRO_AI_'.$provider.'_NO_COST_VERIFIED',true);define('SANRO_AI_'.$provider.'_KEY',['invalid-synthetic-type']);}
define('SANRO_AI_OPENAI_TRANSPORT','fixture_transport95');
class SANRO_AI_Actions{static function table(){return 'synthetic_rate';}}
class DB{function query(...$args){$GLOBALS['sql']++;throw new RuntimeException('Invalid key must not reach SQL reservation');}function prepare(...$args){return $args;}}
$wpdb=new DB;
foreach(['input','providers','usage','feature-qa','gemini','provider-plan','writer-providers','groq-knowledge'] as $name)require __DIR__.'/../sanro-ai-assistant/includes/'.$name.'.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$s=['enabled'=>true,'provider_test'=>true,'ai_public_qa'=>true,'ai_daily'=>3,'ai_monthly'=>30,'model'=>'test/model:free','fallback_model'=>'','openai_model'=>'test-model','gemini_model'=>'gemini-test'];
check(!SANRO_AI_Feature_QA::public_ai_ready($s),'non-string Groq constant cannot enable public readiness');
check(!SANRO_AI_Provider_Plan::openai_ready($s)&&!SANRO_AI_Gemini::admin_ready($s),'non-string constants cannot enable other admin providers');
foreach(['','bad key',"bad\tkey","bad\0key",'é',str_repeat('x',513)] as $key){
 check((new SANRO_AI_OpenRouter('test/model:free',$key))->rank_source(['size','guide'],['Size Guide','Size Chart'])===null,'OpenRouter credential rejected before ranking transport');
 check(!(new SANRO_AI_OpenRouter('test/model:free',$key))->test_connection(),'OpenRouter credential rejected before synthetic admin transport');
 check(!(new SANRO_AI_Gemini('gemini-test',$key))->test_connection(),'Gemini credential rejected before synthetic admin transport');
 $adapter=new SANRO_AI_OpenAI_Compatible('test-model',$key,'fixture_transport95');
 check(!$adapter->test_connection()&&$adapter->rank_source(['size','guide'],['Size Guide','Size Chart'])===null,'compatible credential rejected before injected transport');
 check(SANRO_AI_Usage::run($s,$key)==='provider_denied','invalid credential denied before usage reservation');
 check(SANRO_AI_Provider_Plan::run($s,$key)==='provider_denied','invalid credential denied before provider-plan reservation');
}
$s['qa_provider_order']='writer_free';check(SANRO_AI_Writer_Providers::run($s)==='provider_denied'&&$calls===0&&$sql===0,'writer non-string credential denied without budget or HTTP');
check($calls===0&&$sql===0,'all invalid credential cases produce zero synthetic HTTP and SQL calls');
