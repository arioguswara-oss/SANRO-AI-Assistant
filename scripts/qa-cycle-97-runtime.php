<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if(!str_starts_with($dir,'/tmp/sanro-qa97-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$counts=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuit=static function(){$name=SANRO_AI_Usage::circuit('groq:openai/gpt-oss-20b');return ['value'=>get_option('_transient_'.$name,false),'timeout'=>get_option('_transient_timeout_'.$name,false)];};
$checks=[];$error=null;$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
try{
 $check(defined('WP_HTTP_BLOCK_EXTERNAL')&&WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny policy unchanged');
 $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get())&&!defined('SANRO_AI_PUBLIC_GROQ_QA'),'public inference OFF');
 if($phase==='baseline'){
  $check(SANRO_AI_Schema::verify(),'reuse ready existing schema');
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'usage'=>$counts(),'circuit'=>$circuit(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled')]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.8-dev'&&SANRO_AI_Schema::verify(),'final standards formatting candidate loaded and schema unchanged');
  foreach(['Actions','Customer','Conversation','Schema','Tracking_Cache','Tracking_Engine','Widget','Settings','Icons'] as $name)$check(class_exists('SANRO_AI_'.$name),'formatted class loads: '.$name);
  $b=$read('baseline');$s=array_replace(SANRO_AI_Settings::get(),['enabled'=>true,'provider_test'=>false,'ai_public_qa'=>false,'faq'=>'Jam toko Cycle97|Jawaban FAQ sintetis Cycle97.']);update_option(SANRO_AI_Settings::OPTION,$s);
  $_SERVER['HTTPS']='on';$_SERVER['REMOTE_ADDR']='192.0.2.97';wp_set_current_user(0);
  $r=new WP_REST_Request('POST','/sanro-ai/v1/knowledge');$r->set_header('Content-Type','application/json');$r->set_body(wp_json_encode(['query'=>'Jam toko Cycle97','ai_consent'=>false]));$response=rest_do_request($r);
  $check($response->get_status()===200&&($response->get_data()['answer']??null)==='Jawaban FAQ sintetis Cycle97.','final package in-process REST/native smoke passes with synthetic FAQ');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'final candidate leaves provider counters and circuit unchanged');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else update_option(SANRO_AI_Settings::OPTION,$b['settings']);
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'provider budgets and circuit preserved');
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version']&&SANRO_AI_Schema::verify(),'original QA package/schema restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos'],'settings cron HPOS restored');
  $check($counts()===$b['usage']&&$circuit()===$b['circuit'],'provider budget and circuit not reset');
 }else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='standards formatting candidate phase failed';}
$save('report-'.$phase,['cycle'=>97,'phase'=>$phase,'checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error,'usage'=>$counts(),'actual_provider_requests'=>0,'http_attempts_blocked'=>$GLOBALS['qa97_http_blocked']??0,'scope'=>'minimal in-process load/native smoke; prior functional/concurrency evidence reused with executable-token identity']);
if($error)WP_CLI::error('Sanitized SQL candidate failure; private recovery state retained');
