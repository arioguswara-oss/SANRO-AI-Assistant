<?php
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// This fixture intentionally never configures privacy or no-cost verification.
define('ABSPATH',__DIR__);define('SANRO_AI_OPENAI_QA',true);define('SANRO_AI_GEMINI_FREE_QA',true);
function get_option($name,$default=false){return $default;}
require_once __DIR__.'/../sanro-ai-assistant/includes/input.php';
require_once __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function current_user_can($cap){return true;}function wp_safe_remote_post(...$args){throw new Exception('Transport must stay unreachable');}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';require __DIR__.'/../sanro-ai-assistant/includes/gemini.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$transport=fn()=>throw new Exception('Injected transport must stay unreachable');
check(!(new SANRO_AI_OpenRouter('test/model:free','synthetic'))->test_connection(),'OpenRouter synthetic admin test defaults off without verified privacy and cost');
check(!(new SANRO_AI_OpenAI_Compatible('test-model','synthetic',$transport))->test_connection(),'OpenAI-compatible synthetic transport defaults off without verified privacy and cost');
check(!(new SANRO_AI_Gemini('gemini-test','synthetic'))->test_connection(),'Gemini synthetic test defaults off without verified privacy and cost');
