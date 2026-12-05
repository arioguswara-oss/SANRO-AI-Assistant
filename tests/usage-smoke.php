<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Isolated synthetic test. No WordPress, network, real credential or database.
define('ABSPATH',__DIR__); function wp_salt($x){return 'synthetic';}
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
function get_transient($k){return $GLOBALS['trans'][$k]??false;} function set_transient($k,$v,$t){$GLOBALS['trans'][$k]=$v;} function delete_transient($k){unset($GLOBALS['trans'][$k]);}
class SANRO_AI_Actions {static function table(){return 'rate';}}
class SANRO_AI_OpenRouter {function __construct(private $m,private $k){} function test_connection(){ $GLOBALS['calls'][]=$this->m;return $this->m==='test/backup:free';}}
class DB {public $data=[];function prepare($q,...$v){return [$q,$v];} function query($x){[$q,$v]=$x; if(str_starts_with($q,'INSERT')){$this->data[$v[0]]??=0;return 1;} if(str_starts_with($q,'UPDATE')){if($this->data[$v[0]] >=$v[1])return 0;$this->data[$v[0]]++;return 1;}return false;}function get_var($x){return $this->data[$x[1][0]]??0;}}
$wpdb=new DB; $trans=[]; $calls=[];require __DIR__.'/../sanro-ai-assistant/includes/settings.php';require __DIR__.'/../sanro-ai-assistant/includes/usage.php';
function check($v,$s){if(!$v)throw new Exception($s);echo "PASS $s\n";}
$s=SANRO_AI_Settings::defaults();check(!$s['enabled']&&!$s['provider_test']&&!$s['ai_generate']&&!$s['ai_quota_verified'],'all new operational grants default OFF');
check(!SANRO_AI_Usage::free_model('test/paid'),'paid rejected');
check(SANRO_AI_Usage::models(['model'=>'test/a:free','fallback_model'=>'test/a:free'])===['test/a:free'],'duplicate fallback removed');
check(SANRO_AI_Usage::models(['ai_provider'=>'openrouter','ai_fallback'=>'openrouter-free','model'=>'test/a:free','fallback_model'=>'test/b:free'])===['test/a:free','test/b:free'],'explicit free model ordering retained');
check(SANRO_AI_Usage::run($s,'key')==='provider_denied'&&count($calls)===0,'disabled test cannot reserve or send');
check(SANRO_AI_Usage::reserve_period('day',2)&&SANRO_AI_Usage::reserve_period('day',2)&&!SANRO_AI_Usage::reserve_period('day',2),'old atomic per-period admission identity remains bounded');
check(SANRO_AI_Usage::count('day')===2&&SANRO_AI_Usage::count('month')===0,'legacy day/month counters stay independent');
check(SANRO_AI_Quota::bucket('day')===SANRO_AI_Usage::bucket('day'),'central quota reads exact legacy day key');
// Multi-counter transaction admission, last-slot concurrency and token reconciliation now use real WordPress/MySQL acceptance, not this former SQL approximation.
