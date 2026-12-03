<?php
// Manual review retention gate; no WP runtime or database.
define('ABSPATH',__DIR__);$GLOBALS['settings']=['review_days'=>0];$GLOBALS['updates']=0;
function current_user_can($cap){return $cap==='manage_options';}function check_admin_referer($action){}function get_option($key,$default=[]){return $default;}
function update_option(...$args){$GLOBALS['updates']++;}function wp_die($message){throw new RuntimeException($message);}
final class SANRO_AI_Settings {static function get(){return $GLOBALS['settings'];}}
final class SANRO_AI_Conversation {static function days($s){return max(0,min(90,(int)($s['review_days']??0)));}}
final class SANRO_AI_Experience {static function review_active($rows,$days,$now){return $days>0?$rows:[];}}
require __DIR__.'/../sanro-ai-assistant/includes/review.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
check(!SANRO_AI_Review::can_add(),'manual review intake disabled at zero retention');
$_POST=['question'=>'Pertanyaan umum','confirm_public'=>'1'];$blocked=false;
try{SANRO_AI_Review::save();}catch(RuntimeException $e){$blocked=str_contains($e->getMessage(),'retensi')||str_contains($e->getMessage(),'Retensi');}
check($blocked&&$GLOBALS['updates']===0,'server rejects manual record storage at zero retention');
$GLOBALS['settings']['review_days']=7;check(SANRO_AI_Review::can_add(),'manual review intake can be enabled with positive retention');
