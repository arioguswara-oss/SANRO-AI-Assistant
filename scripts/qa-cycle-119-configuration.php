<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$before=serialize(get_option(SANRO_AI_Settings::OPTION));$checks=[];
$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
$s=array_replace(SANRO_AI_Settings::get(),['ai_provider'=>'groq','groq_privacy_verified'=>true,'groq_no_cost_verified'=>true,'ai_daily'=>3,'ai_monthly'=>30,'ai_quota_verified'=>false,'legacy_unknown'=>'preserve','faq'=>'FAQ|Jawaban','phone'=>'6281234567890']);
$input=['ai_quota_verified'=>'1','ai_account_rpm'=>'30','ai_account_rpd'=>'1000','ai_account_tpm'=>'8000','ai_account_tpd'=>'200000','apply_preset'=>'1'];
$r=SANRO_AI_Admin_UI::merge($s,'quota',$input);$p=SANRO_AI_Quota::policy($r);$check($p['day']===800&&$p['month']===24000&&$p['minute']===20&&$p['token-minute']===6000&&$p['token-day']===160000,'explicit verified preset produces operational limits without persistent writes');
foreach($s as $k=>$v){if(!in_array($k,SANRO_AI_Admin_UI::sections()['quota'],true))$check($r[$k]===$v,'quota merge preserves unrelated setting '.$k);}
foreach(['ai_account_rpm'=>['','abc','19'],'ai_account_rpd'=>['0'],'ai_account_tpm'=>['5999'],'ai_account_tpd'=>['159999']] as $key=>$values){foreach($values as $bad){try{SANRO_AI_Admin_UI::merge($s,'quota',array_replace($input,[$key=>$bad]));$check(false,'invalid account cap rejected');}catch(InvalidArgumentException $e){$check(str_contains($e->getMessage(),$key),'specific account-column diagnosis '.$key);}}}
try{SANRO_AI_Admin_UI::merge($s,'quota',['ai_daily'=>'one']);$check(false,'reject malformed daily limit');}catch(InvalidArgumentException $e){$check(str_contains($e->getMessage(),'ai_daily'),'malformed local daily cap receives field-specific error');}
$unverified=SANRO_AI_Admin_UI::merge($s,'quota',['ai_daily'=>'800','ai_monthly'=>'24000']);$p=SANRO_AI_Quota::policy($unverified);$check($p['day']===3&&$p['month']===30,'saving numbers alone cannot authorize an operational quota increase');
$check(serialize(get_option(SANRO_AI_Settings::OPTION))===$before,'pure configuration acceptance preserves real settings byte for byte');
echo wp_json_encode(['checks'=>$checks,'actual_provider_requests'=>0,'settings_written'=>false,'counter_reset'=>false],JSON_PRETTY_PRINT);
