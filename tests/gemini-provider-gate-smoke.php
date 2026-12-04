<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Gate fixture: free-QA opt-in alone must not permit Gemini network transport.
define('ABSPATH',__DIR__);define('SANRO_AI_GEMINI_FREE_QA',true);
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
final class SANRO_AI_Grounding {static function fixture(){return ['question'=>'synthetic?','sources'=>[['answer'=>'A'],['answer'=>'B'],['answer'=>'C']]];}}
function current_user_can($cap){return true;}function wp_safe_remote_post($url,$args){$GLOBALS['calls'][]=$url;return null;}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';require __DIR__.'/../sanro-ai-assistant/includes/gemini.php';
$GLOBALS['calls']=[];$provider=new SANRO_AI_Gemini('gemini-test','synthetic-key');
if($provider->test_connection()||$GLOBALS['calls'])throw new Exception('Gemini was not denied before transport without zero-cost verification.');
echo "PASS Gemini is blocked before transport until explicit zero-cost verification\n";
