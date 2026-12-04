<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Synthetic router plan test; provider adapters are stubs and never use network.
define('ABSPATH',__DIR__);define('SANRO_AI_OPENROUTER_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENROUTER_NO_COST_VERIFIED',true);
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
define('SANRO_AI_GEMINI_FREE_QA',true);
define('SANRO_AI_CROSS_PROVIDER_QA',true);
define('SANRO_AI_GEMINI_KEY','synthetic-gemini-key');
define('SANRO_AI_GEMINI_NO_COST_VERIFIED',true);
define('SANRO_AI_OPENAI_QA',true);define('SANRO_AI_OPENAI_NO_COST_VERIFIED',true);define('SANRO_AI_OPENAI_PRIVACY_VERIFIED',true);define('SANRO_AI_OPENAI_KEY','synthetic-openai-key');define('SANRO_AI_OPENAI_TRANSPORT','synthetic_openai_transport');
function synthetic_openai_transport($url,$args){return null;}
$GLOBALS['admin']=false;$GLOBALS['budget']=true;$GLOBALS['outcomes']=[];$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['reserved']=0;
function get_option($key,$default=false){return $GLOBALS['options'][$key]??$default;}
function update_option($key,$value,$autoload=null){$GLOBALS['options'][$key]=$value;return true;}
function current_user_can($cap){return $GLOBALS['admin'];}
function get_transient($key){return $GLOBALS['transients'][$key]??false;}
function set_transient($key,$value,$ttl){$GLOBALS['transients'][$key]=$value;}
function delete_transient($key){unset($GLOBALS['transients'][$key]);}
final class SANRO_AI_Usage {
    static function free_model($m): bool {return is_string($m)&&preg_match('~\A[a-z0-9._-]+/[a-z0-9._-]+:free\z~D',$m)===1;}
    static function models(array $s): array {$out=[];foreach(['model','fallback_model'] as $k)if(self::free_model($s[$k]??null))$out[]=$s[$k];return array_values(array_unique($out));}
    static function circuit(string $m): string {return 'circuit:'.$m;}
    static function reserve(array $s): bool {$GLOBALS['reserved']++;return $GLOBALS['budget'];}
}
final class SANRO_AI_OpenRouter {
    function __construct(private string $model,private string $key){}
    function test_connection(): bool {$GLOBALS['calls'][]='openrouter:'.$this->model;return (bool)array_shift($GLOBALS['outcomes']);}
}
final class SANRO_AI_Gemini {
    function __construct(private string $model,private string $key){}
    static function valid_model(string $m): bool {return preg_match('/\Agemini-[a-z0-9][a-z0-9.-]{1,80}\z/D',$m)===1;}
    static function eligible(string $m,string $k): bool {return defined('SANRO_AI_GEMINI_FREE_QA')&&SANRO_AI_GEMINI_FREE_QA===true&&defined('SANRO_AI_GEMINI_NO_COST_VERIFIED')&&SANRO_AI_GEMINI_NO_COST_VERIFIED===true&&current_user_can('manage_options')&&self::valid_model($m)&&$k!=='';}
    static function test_ready(array $s,string $k): bool {return !empty($s['provider_test'])&&self::eligible((string)($s['gemini_model']??''),$k);}
    static function admin_ready(array $s): bool {return defined('SANRO_AI_GEMINI_KEY')&&self::test_ready($s,(string)SANRO_AI_GEMINI_KEY);}
    function test_connection(): bool {$GLOBALS['calls'][]='gemini:'.$this->model;return (bool)array_shift($GLOBALS['outcomes']);}
}
final class SANRO_AI_OpenAI_Compatible {
    function __construct(private string $model,private string $key,private $transport){}
    function test_connection(): bool {$GLOBALS['calls'][]='openai:'.$this->model;return (bool)array_shift($GLOBALS['outcomes']);}
}
require __DIR__.'/../sanro-ai-assistant/includes/provider-plan.php';
require __DIR__.'/../sanro-ai-assistant/includes/actions.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$settings=['provider_test'=>false,'model'=>'vendor/main:free','fallback_model'=>'vendor/backup:free','gemini_model'=>'gemini-test','qa_provider_order'=>'openrouter','ai_daily'=>3,'ai_monthly'=>10];
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='provider_denied'&&$GLOBALS['calls']===[],'provider test gate denies requests');
$settings['provider_test']=true;
check(SANRO_AI_Provider_Plan::run($settings,'')==='provider_denied'&&$GLOBALS['calls']===[],'missing key denies requests');
$reservation_count=$GLOBALS['reserved'];$preview=SANRO_AI_Provider_Plan::preview($settings,'');check(count($preview)===2&&$preview[0]['state']==='key_missing'&&$preview[1]['state']==='key_missing'&&$GLOBALS['calls']===[]&&$GLOBALS['reserved']===$reservation_count,'read-only route preview identifies missing keys without request or reservation');
$preview=SANRO_AI_Provider_Plan::preview($settings,'synthetic-key');check($preview[0]['state']==='ready'&&$preview[0]['provider']==='openrouter'&&$GLOBALS['reserved']===$reservation_count,'configured preview shows ready route without consuming budget');
$GLOBALS['outcomes']=[false,true];
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='provider_ok','primary failure uses one configured free fallback');
check($GLOBALS['calls']===['openrouter:vendor/main:free','openrouter:vendor/backup:free']&&$GLOBALS['reserved']===2,'bounded two calls and two reservations');
$GLOBALS['calls']=[];$GLOBALS['outcomes']=[true];
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='provider_ok'&&$GLOBALS['calls']===['openrouter:vendor/backup:free'],'open circuit skipped on next run');
$GLOBALS['transients']=[];$GLOBALS['calls']=[];$GLOBALS['budget']=false;$GLOBALS['outcomes']=[true,true];$reservations_before=$GLOBALS['reserved'];$budget_result=SANRO_AI_Provider_Plan::run($settings,'synthetic-key');
check($budget_result==='provider_rate'&&$GLOBALS['calls']===[]&&$GLOBALS['reserved']===$reservations_before+1,'budget denial stops before provider and fallback');
$GLOBALS['budget']=true;$GLOBALS['admin']=false;$settings['qa_provider_order']='openrouter_gemini';$GLOBALS['outcomes']=[true,true];$GLOBALS['calls']=[];
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='provider_ok'&&$GLOBALS['calls']===['openrouter:vendor/main:free'],'Gemini excluded without admin authorization');
$GLOBALS['admin']=true;$GLOBALS['outcomes']=[false,true];$GLOBALS['calls']=[];
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='gemini_ok'&&$GLOBALS['calls']===['openrouter:vendor/main:free','gemini:gemini-test'],'cross-provider fallback is explicit and bounded');
check(SANRO_AI_Gemini::admin_ready($settings),'Gemini admin readiness reflects both explicit verification gates');
$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['outcomes']=[false,true];$settings['qa_provider_order']='openrouter_openai';$settings['openai_model']='synthetic-model';
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='openai_ok'&&$GLOBALS['calls']===['openrouter:vendor/main:free','openai:synthetic-model'],'OpenAI-compatible QA follows only explicit bounded fallback plan');
check(SANRO_AI_Provider_Plan::openai_ready($settings),'admin readiness reflects all configured OpenAI-compatible QA gates');
$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['outcomes']=[true];$settings['qa_provider_order']='openrouter';
check(SANRO_AI_Provider_Plan::run($settings,'synthetic-key')==='provider_ok'&&$GLOBALS['calls']===['openrouter:vendor/main:free'],'OpenAI-compatible provider excluded by default');
$settings['openai_model']='bad model';check(!SANRO_AI_Provider_Plan::openai_ready($settings),'invalid model remains visibly not ready');$settings['openai_model']='synthetic-model';
$GLOBALS['calls']=[];$GLOBALS['transients']=[];$GLOBALS['admin']=false;$settings['qa_provider_order']='openrouter_openai';$GLOBALS['outcomes']=[true];
check(SANRO_AI_Provider_Plan::run($settings,'')==='provider_denied'&&$GLOBALS['calls']===[],'OpenAI-compatible route denied without admin capability');
check(!SANRO_AI_Provider_Plan::openai_ready($settings),'admin readiness remains off without admin capability');
$GLOBALS['options']=[];SANRO_AI_Actions::diagnostic('openai_ok');
check(($GLOBALS['options']['sanro_ai_diag'][0]['event']??'')==='openai_ok','OpenAI-compatible success is retained in bounded admin diagnostics');
