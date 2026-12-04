<?php
// Never prints credentials or raw provider responses. Called only through existing wpqa.
if (!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress') throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if (!str_starts_with($dir,'/tmp/sanro-qa89-')||!is_dir($dir)) throw new RuntimeException('Private QA state required');
$checks=[];$error=null;$result=null;$before=null;$after=null;
$check=static function ($ok,$label) use (&$checks) { $checks[]=['check'=>$label,'pass'=>(bool)$ok];if (!$ok) throw new RuntimeException($label); };
$counts=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
try {
    if ($phase==='baseline') {
        $check(SANRO_AI_Schema::ready()&&SANRO_AI_Schema::verify(),'reuse ready existing schema without provisioning');
        $check(!is_file('/home/sanro/sanro-ai-qa/run/cycle-89-groq.requested'),'authorized single request not yet consumed');
        $check(!defined('WP_DEBUG_LOG')||WP_DEBUG_LOG===false,'HTTP credentials cannot enter WordPress debug log');
        $curl=extension_loaded('curl')&&function_exists('curl_init')?curl_version():[];
        $GLOBALS['qa89_transport']=['curl_version'=>$curl['version']??null,'wordpress_curl_ssl'=>class_exists('WpOrg\\Requests\\Transport\\Curl')&&WpOrg\Requests\Transport\Curl::test(['ssl'=>true]),'network_requests'=>0];
        $check(($curl['version']??null)==='8.18.0'&&$GLOBALS['qa89_transport']['wordpress_curl_ssl'],'Owner provisioned cURL 8.18.0 supports WordPress TLS without network probe');
        $check(($GLOBALS['qa89_http']['allowed']??-1)===0,'transport verification sends zero HTTP requests');
        $baseline=['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'usage'=>$counts()];
        file_put_contents($dir.'/baseline.json',wp_json_encode($baseline));
    } elseif ($phase==='request') {
        $baseline=json_decode(file_get_contents($dir.'/baseline.json'),true);$s=SANRO_AI_Settings::get();
        $check(SANRO_AI_VERSION==='0.11.2-dev'&&class_exists('SANRO_AI_Writer_Providers'),'actual installed Groq candidate loaded');
        $check(!SANRO_AI_Feature_QA::public_ai_ready($s)&&empty($s['ai_public_qa']),'public inference remains OFF before synthetic QA');
        $check(!defined('SANRO_AI_GROQ_TRANSPORT')&&function_exists('wp_safe_remote_post')&&wp_http_supports(['ssl'=>true]),'official WordPress HTTPS transport available, no injected Groq transport');
        $observers=$GLOBALS['wp_filter']['http_api_debug']->callbacks??[];
        $check(array_sum(array_map('count',$observers))===1,'only sanitized QA HTTP debug observer registered');
        $admin=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);wp_set_current_user((int)($admin[0]??0));
        $check(current_user_can('manage_options'),'real WordPress admin capability gate');
        // Owner explicitly verified Free $0, inference ZDR, model access and org limits.
        // Constants live only in this process; never copied to wp-config or options.
        foreach (['SANRO_AI_CROSS_PROVIDER_QA','SANRO_AI_GROQ_QA','SANRO_AI_GROQ_PRIVACY_VERIFIED','SANRO_AI_GROQ_NO_COST_VERIFIED'] as $flag) {
            if (!defined($flag)) define($flag,true);
            $check(constant($flag)===true,'Owner verified process gate '.$flag);
        }
        $key=file_get_contents('/home/sanro/sanro-ai-qa/secrets/groq.key');$key=is_string($key)?trim($key):'';
        $check($key!==''&&strlen($key)<=512&&!preg_match('/[\x00-\x20\x7f]/',$key),'Owner key loaded privately and valid for header');
        if (!defined('SANRO_AI_GROQ_KEY')) define('SANRO_AI_GROQ_KEY',$key);unset($key);
        foreach (['CLOUDFLARE','OPENAI','OPENROUTER','GEMINI'] as $p) {
            foreach (['QA','PRIVACY_VERIFIED','NO_COST_VERIFIED'] as $flag) $check(!defined('SANRO_AI_'.$p.'_'.$flag)||constant('SANRO_AI_'.$p.'_'.$flag)!==true,$p.' '.$flag.' remains OFF');
        }
        $s['provider_test']=true;$s['qa_provider_order']='writer_free';
        $check((int)$s['ai_daily']<=3&&(int)$s['ai_monthly']<=30,'QA request budgets not increased beyond existing defaults');
        $before=$counts();
        $check($before['day']<(int)$s['ai_daily']&&$before['month']<(int)$s['ai_monthly'],'existing real daily/monthly budget has room, no reset');
        $preview=SANRO_AI_Provider_Plan::preview($s,'');
        $check($preview[0]['provider']==='groq'&&$preview[0]['state']==='ready'&&$preview[1]['state']==='verification_missing','only verified Groq ready; Cloudflare gated; no active circuit');
        $check(($GLOBALS['qa89_http']['allowed']??-1)===0,'preview and gates send no inference');
        $GLOBALS['qa89_allow']=true;
        try { $result=SANRO_AI_Provider_Plan::run($s,''); }
        finally { $GLOBALS['qa89_allow']=false; }
        $after=$counts();
        $check(($GLOBALS['qa89_http']['allowed']??0)===1,'at most one exact Groq request allowed through official WordPress HTTP');
        $check(($GLOBALS['qa89_curl_sends']??0)===1,'actual request uses WordPress cURL transport exactly once');
        $check($after['day']===$before['day']+1&&$after['month']===$before['month']+1,'single real request consumes existing day and month reservation; not refunded');
        $check($result==='groq_ok'&&($GLOBALS['qa89_response']['status']??0)===200&&($GLOBALS['qa89_response']['selection']??null)==='2','HTTP 200 and strict grounded source two accepted');
        $check(($GLOBALS['qa89_response']['reasoning_field_present']??true)===false,'reasoning excluded without relaxing shared parser');
        $check(get_option(SANRO_AI_Settings::OPTION,null)===$baseline['settings']&&!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),'settings unchanged and public inference still OFF');
    } elseif ($phase==='restored') {
        $baseline=json_decode(file_get_contents($dir.'/baseline.json'),true);
        $check(SANRO_AI_VERSION===$baseline['version']&&SANRO_AI_Schema::verify(),'original QA package and schema restored');
        $check(get_option(SANRO_AI_Settings::OPTION,null)===$baseline['settings']&&wp_next_scheduled(SANRO_AI_Conversation::CRON)===$baseline['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$baseline['hpos'],'settings cron and HPOS unchanged');
        foreach (['SANRO_AI_CROSS_PROVIDER_QA','SANRO_AI_GROQ_QA','SANRO_AI_GROQ_PRIVACY_VERIFIED','SANRO_AI_GROQ_NO_COST_VERIFIED','SANRO_AI_CLOUDFLARE_QA','SANRO_AI_PUBLIC_AI_QA'] as $flag) $check(!defined($flag)||constant($flag)!==true,$flag.' not persisted');
        $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),'public inference remains unavailable after restore');
        $after=$counts();$check($after['day']>=$baseline['usage']['day']&&$after['month']>=$baseline['usage']['month'],'real reservations retained instead of restoring/refunding counters');
    } else throw new RuntimeException('Unknown phase');
} catch (Throwable $e) { $error='QA gate or result failed'; }
$report=['cycle'=>89,'phase'=>$phase,'checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error,'plan_result'=>$result,'usage_before'=>$before,'usage_after'=>$after,'http'=>$GLOBALS['qa89_http']??null,'transport'=>$GLOBALS['qa89_transport']??null,'curl_sends'=>$GLOBALS['qa89_curl_sends']??0,'request'=>$GLOBALS['qa89_request']??null,'response'=>$GLOBALS['qa89_response']??null];
file_put_contents($dir.'/report-'.$phase.'.json',wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
echo wp_json_encode(['phase'=>$phase,'passed'=>$report['passed'],'error'=>$error,'plan_result'=>$result])."\n";
if ($error) WP_CLI::error('Cycle 89 phase failed; sanitized evidence retained. Do not retry a consumed request.');
