<?php
// Isolated admin asset gate test; no WordPress runtime or filesystem writes.
define('ABSPATH',__DIR__);define('SANRO_AI_FILE','/plugin/sanro-ai-assistant.php');define('SANRO_AI_VERSION','0.9.2-dev');
$GLOBALS['can_manage']=false;$GLOBALS['enqueued']=[];
function current_user_can($cap){return $cap==='manage_options'&&$GLOBALS['can_manage'];}
function wp_unslash($value){return $value;}
function sanitize_key($value){return preg_replace('/[^a-z0-9_\-]/','',strtolower($value));}
function plugins_url($path,$plugin){return 'https://shop.example/plugins/sanro-ai-assistant/'.$path;}
function wp_enqueue_style(...$args){$GLOBALS['enqueued'][]=['style',$args];}
function wp_enqueue_script(...$args){$GLOBALS['enqueued'][]=['script',$args];}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$_GET=['page'=>'sanro-ai-settings'];SANRO_AI_Settings::admin_assets();check($GLOBALS['enqueued']===[],'non-admin cannot enqueue preview assets');
$GLOBALS['can_manage']=true;$_GET=['page'=>'dashboard'];SANRO_AI_Settings::admin_assets();check($GLOBALS['enqueued']===[],'unrelated admin page does not load preview assets');
$_GET=['page'=>['sanro-ai-settings']];SANRO_AI_Settings::admin_assets();check($GLOBALS['enqueued']===[],'malformed page query safely ignored');
$_GET=['page'=>'sanro-ai-settings'];SANRO_AI_Settings::admin_assets();
check(count($GLOBALS['enqueued'])===2&&$GLOBALS['enqueued'][0][0]==='style'&&$GLOBALS['enqueued'][1][0]==='script','preview assets load on settings page');
check($GLOBALS['enqueued'][1][1][3]==='0.9.2-dev'&&$GLOBALS['enqueued'][1][1][4]===true,'preview script is cache-versioned and deferred to footer');
