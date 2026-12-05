<?php
define('ABSPATH',__DIR__);
$admin=true;$ssl=true;$block=false;$circuit=false;$rate=true;$budget=true;$rate_calls=0;$reservations=0;$calls=[];$failure=false;
function current_user_can($cap){return $GLOBALS['admin']&&$cap==='manage_options';}function is_ssl(){return $GLOBALS['ssl'];}
function get_current_user_id(){return 23;}function get_transient($k){return $GLOBALS['circuit'];}function set_transient($k,$v,$t){$GLOBALS['circuit']=true;}
class WP_Http{function block_request($url){$GLOBALS['last_url']=$url;return $GLOBALS['block'];}}
class SANRO_AI_Credential_Vault{static function get($p){return $GLOBALS['keys'][$p]??'';}}
class SANRO_AI_Input{static function credential($key){return is_string($key)&&$key!=='';}}
class SANRO_AI_Actions{static function rate(...$args){$GLOBALS['rate_calls']++;return $GLOBALS['rate'];}}
class SANRO_AI_Usage{static function circuit($m){return $m;}static function reserve($s){$GLOBALS['reservations']++;return $GLOBALS['budget'];}static function free_model($m){return is_string($m)&&str_ends_with($m,':free');}}
class SANRO_AI_Groq_Knowledge{const MODEL='openai/gpt-oss-20b';const ENDPOINT='https://api.groq.com/openai/v1/chat/completions';static function admin_test($key){$GLOBALS['calls'][]=['groq',$key];return !$GLOBALS['failure'];}}
class SANRO_AI_OpenRouter{private $key;function __construct($model,$key){$this->key=$key;}function test_connection(){$GLOBALS['calls'][]=['openrouter',$this->key];return !$GLOBALS['failure'];}}
require __DIR__.'/../sanro-ai-assistant/includes/standalone.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$s=['ai_provider'=>'groq','provider_test'=>true,'ai_public_qa'=>false,'groq_model'=>SANRO_AI_Groq_Knowledge::MODEL,'model'=>'synthetic/model:free','groq_privacy_verified'=>true,'groq_no_cost_verified'=>true,'openrouter_privacy_verified'=>true,'openrouter_no_cost_verified'=>true];$keys=['groq'=>'synthetic-groq','openrouter'=>'synthetic-openrouter'];
foreach(['disabled'=>['provider_test'=>false],'privacy'=>['groq_privacy_verified'=>false],'cost'=>['groq_no_cost_verified'=>false],'model'=>['groq_model'=>'other']] as $reason=>$change){check(SANRO_AI_Standalone::test_provider('groq',array_replace($s,$change))===$reason,'readable denial '.$reason);}
check(SANRO_AI_Standalone::synthetic_configuration_status('groq',array_replace($s,['ai_public_qa'=>true]))==='synthetic_pass','local configuration simulation is independent of public gate and explicit about zero HTTP');check($calls===[]&&$reservations===0&&$rate_calls===0,'synthetic configuration check never uses network, request quota or rate counter');
$old=$keys['groq'];$keys['groq']='';check(SANRO_AI_Standalone::test_provider('groq',$s)==='credential','missing credential denial');$keys['groq']=$old;
$admin=false;check(SANRO_AI_Standalone::test_provider('groq',$s)==='provider','provider helper requires administrator');$admin=true;$ssl=false;check(SANRO_AI_Standalone::test_provider('groq',$s)==='provider','provider helper requires HTTPS');$ssl=true;
check(SANRO_AI_Standalone::test_provider('openai',$s)==='provider','legacy adapter cannot use unsupported test');
$circuit=true;check(SANRO_AI_Standalone::test_provider('groq',$s)==='circuit','circuit refusal before accounting');$circuit=false;$block=true;check(SANRO_AI_Standalone::test_provider('groq',$s)==='outbound','outbound refusal before accounting');$block=false;
check(SANRO_AI_Standalone::test_provider('groq',array_replace($s,['ai_public_qa'=>true]))==='passed','synthetic Test Connection remains available when public AI is active');
check($rate_calls===1&&$reservations===1&&count($calls)===1,'public activation does not block or add an extra Test Connection step');$rate_calls=0;$reservations=0;$calls=[];
check($rate_calls===0&&$reservations===0&&$calls===[],'all preflight refusals never reserve budget or invoke transport');
$rate=false;check(SANRO_AI_Standalone::test_provider('groq',$s)==='rate'&&$reservations===0,'rate refusal never reserves provider budget');$rate=true;$budget=false;check(SANRO_AI_Standalone::test_provider('groq',$s)==='budget'&&$calls===[],'exhausted budget never invokes transport');$budget=true;
check(SANRO_AI_Standalone::test_provider('openrouter',$s)==='passed'&&$calls===[['openrouter','synthetic-openrouter']],'explicit OpenRouter uses its own key and adapter despite selected Groq');
check(SANRO_AI_Standalone::test_provider('groq',$s)==='passed'&&count($calls)===2&&$calls[1]===['groq','synthetic-groq'],'explicit Groq invokes its own adapter exactly once');
$failure=true;check(SANRO_AI_Standalone::test_provider('groq',$s)==='failed'&&count($calls)===3&&$circuit===true,'failure trips circuit without retry');
