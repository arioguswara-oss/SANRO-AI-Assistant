<?php
/** Real MySQL resource-specific admissions. Synthetic limits only; no provider transport or settings write. */
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=getenv('SANRO_QA119_STATE');if(!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa119-final-')||is_file($dir.'/accounting.json'))throw new RuntimeException('Unique private namespace required');
global $wpdb;$table=$wpdb->prefix.'sanro_ai_rate_qa119_'.bin2hex(random_bytes(5));$real=SANRO_AI_Actions::table();$checks=[];
$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
$check($wpdb->query("CREATE TABLE `$table` LIKE `$real`")!==false,'create disposable transactional counter table');file_put_contents($dir.'/accounting.json',wp_json_encode(['table'=>$table]));
try{
 $_SERVER['REMOTE_ADDR']='192.0.2.119';$s=array_replace(SANRO_AI_Settings::get(),['ai_provider'=>'groq','ai_quota_verified'=>true,'groq_privacy_verified'=>true,'groq_no_cost_verified'=>true,'ai_rpm'=>20,'ai_daily'=>800,'ai_monthly'=>24000,'ai_tpm'=>6000,'ai_tpd'=>160000,'ai_account_rpm'=>30,'ai_account_rpd'=>1000,'ai_account_tpm'=>8000,'ai_account_tpd'=>200000]);
 $check(SANRO_AI_Usage::reserve($s),'first conservative token reservation admitted');
 $check(!SANRO_AI_Usage::reserve($s),'token minute guard alone rejects second request despite available request/day/month slots');
 $check(SANRO_AI_Usage::count('day')===1&&SANRO_AI_Usage::count('month')===1&&SANRO_AI_Quota::count('token-day')===5500,'token-minute rejection rolls back all other attempted counters');
 // Deliberately larger synthetic ceilings isolate each resource; no real quota assumption or provider request.
 $wide=array_replace($s,['ai_tpm'=>200000,'ai_tpd'=>500000,'ai_account_tpm'=>200000,'ai_account_tpd'=>500000]);
 $check(!SANRO_AI_Usage::reserve(array_replace($wide,['ai_tpd'=>6000])),'token day guard alone rejects insufficient remaining token envelope');
 $check(!SANRO_AI_Usage::reserve(array_replace($wide,['ai_rpm'=>1])),'request minute guard alone rejects consumed slot');
 $check(!SANRO_AI_Usage::reserve(array_replace($wide,['ai_daily'=>1])),'daily request guard alone rejects consumed slot');
 $check(!SANRO_AI_Usage::reserve(array_replace($wide,['ai_monthly'=>1])),'monthly request guard alone rejects consumed slot');
 $check(SANRO_AI_Usage::count('day')===1&&SANRO_AI_Usage::count('month')===1&&SANRO_AI_Quota::count('token-day')===5500,'all resource denials retain exact original admitted accounting');
 for($i=0;$i<9;$i++)$check(SANRO_AI_Usage::reserve($wide),'synthetic peer admission '.($i+2));
 $check(!SANRO_AI_Usage::reserve($wide),'per-peer anti-spam limit rejects eleventh request while global quota remains');
 $_SERVER['REMOTE_ADDR']='192.0.2.120';for($i=0;$i<10;$i++)$check(SANRO_AI_Usage::reserve($wide),'synthetic second peer admission '.($i+1));
 $_SERVER['REMOTE_ADDR']='192.0.2.121';$check(!SANRO_AI_Usage::reserve($wide),'global request-minute limit rejects twenty-first slot across peers');
 $check(SANRO_AI_Usage::count('day')===20&&SANRO_AI_Usage::count('month')===20&&SANRO_AI_Quota::count('token-day')===110000,'shared admitted counts and unreconciled token estimates remain exact');
}finally{
 unlink($dir.'/accounting.json');$check($wpdb->query("DROP TABLE `$table`")!==false,'disposable quota table removed without modifying real counters');
 file_put_contents($dir.'/quota-limits.json',wp_json_encode(['checks'=>$checks,'actual_provider_requests'=>0,'settings_written'=>false,'counter_reset'=>false],JSON_PRETTY_PRINT)."\n");
}
