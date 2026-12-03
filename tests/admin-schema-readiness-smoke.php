<?php
// Schema-readiness guard fixture; no WordPress runtime or DB connection.
define('ABSPATH',__DIR__);$GLOBALS['schema_ready']=false;$GLOBALS['queries']=0;
function wp_salt($scheme){return 'synthetic-salt';}
final class SANRO_AI_Schema {static function ready(){return $GLOBALS['schema_ready'];}}
final class SANRO_AI_Settings {static function get(){return ['metrics_enabled'=>true,'ai_daily'=>3,'ai_monthly'=>30];}}
final class SANRO_AI_Actions {static function table(){return 'wp_sanro_ai_rate';}}
final class DB {function prepare($query,...$args){return [$query,$args];}function query($query){$GLOBALS['queries']++;return 1;}function get_var($query){$GLOBALS['queries']++;return 4;}}
$wpdb=new DB();
require __DIR__.'/../sanro-ai-assistant/includes/usage.php';require __DIR__.'/../sanro-ai-assistant/includes/metrics.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
check(SANRO_AI_Usage::count('day')===0&&SANRO_AI_Metrics::report()===array_fill_keys(SANRO_AI_Metrics::EVENTS,0),'unready schema returns safe zero usage and metric values');
SANRO_AI_Metrics::record('faq_hit');check($GLOBALS['queries']===0,'unready schema performs no SQL reads or writes');
$GLOBALS['schema_ready']=true;
check(SANRO_AI_Usage::count('day')===4&&SANRO_AI_Metrics::report()['faq_hit']===4,'ready schema exposes bounded aggregate count queries');
SANRO_AI_Metrics::record('faq_hit');check($GLOBALS['queries']>2,'ready schema records enabled aggregate metrics');
