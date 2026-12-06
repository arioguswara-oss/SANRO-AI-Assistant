<?php
// Settings input fixture for the bounded Knowledge Base page picker.
define('ABSPATH',__DIR__);
$GLOBALS['options']=[];
function get_option($key,$default=[]){return $GLOBALS['options'][$key]??$default;}
function update_option($key,$value,$autoload=null){$GLOBALS['options'][$key]=$value;return true;}
class SANRO_AI_Experience {static function defaults(){return [];}static function clean($v){return [];}}
class SANRO_AI_Usage {static function free_model($v){return false;}}
class SANRO_AI_Gemini {static function valid_model($v){return false;}}
class SANRO_AI_Feature_QA {static function meta_key($v,$kind){return '';}}
class SANRO_AI_Tracking_Link {static function host($v){return '';}}
function sanitize_text_field($v){return trim((string)$v);}function sanitize_textarea_field($v){return trim((string)$v);}
function sanitize_hex_color($v){return preg_match('/\A#[a-f0-9]{6}\z/i',(string)$v)?$v:null;}function absint($v){return abs((int)$v);}
require __DIR__.'/../sanro-ai-assistant/includes/knowledge.php';
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$values=array_map('strval',array_merge([12,12,0,-9],range(20,60)));
$clean=SANRO_AI_Settings::clean(['kb_pages'=>$values]);
$ids=SANRO_AI_Knowledge::ids($clean['kb_pages']);
check($ids===array_slice(array_values(array_unique(array_filter(array_map('absint',$values)))),0,30),'page-picker array values are deduplicated and capped at 30');
$legacy=SANRO_AI_Settings::clean(['kb_pages'=>'12, 14,12']);
check($legacy['kb_pages']==='12,14','legacy comma-separated page IDs remain supported');
$mobile=SANRO_AI_Settings::clean(['mobile_side_offset'=>200]);check($mobile['mobile_side_offset']===80,'mobile side offset is capped at safe maximum');
$mobile=SANRO_AI_Settings::clean(['mobile_side_offset'=>0]);check($mobile['mobile_side_offset']===8,'mobile side offset clamps to safe minimum');
$defaults=SANRO_AI_Settings::clean([]);check(!$defaults['ai_claim_verifier']&&!$defaults['ai_claim_verifier_contract_approved'],'claim verifier and contract approval default off');
$submitted=SANRO_AI_Settings::clean(['ai_claim_verifier'=>'1','ai_claim_verifier_contract_approved'=>'1']);
check($submitted['ai_claim_verifier']&&$submitted['ai_claim_verifier_contract_approved'],'settings sanitizer retains explicitly checked verifier controls');
update_option(SANRO_AI_Settings::OPTION,$submitted,false);$reloaded=SANRO_AI_Settings::get();
check($reloaded['ai_claim_verifier']&&$reloaded['ai_claim_verifier_contract_approved'],'verifier controls survive settings save and reload');
check(!SANRO_AI_Intelligence::verifier_authorized($reloaded),'verifier remains unauthorized without outbound query-sharing approval');
$reloaded['ai_query_sharing_approved']=true;check(SANRO_AI_Intelligence::verifier_authorized($reloaded),'verifier authorization requires and accepts both saved administrator controls plus existing outbound approval');
$reloaded['ai_claim_verifier_contract_approved']=false;check(!SANRO_AI_Intelligence::verifier_authorized($reloaded),'verifier contract approval is independently required');
$reloaded['ai_claim_verifier_contract_approved']=true;$reloaded['ai_claim_verifier']=false;check(!SANRO_AI_Intelligence::verifier_authorized($reloaded),'verifier activation is independently required');
