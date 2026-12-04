<?php
// Read-only local policy diagnosis. No credentials, HTTP calls or budget/circuit writes.
if (!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress') throw new RuntimeException('Existing isolated QA required');
$attempts=0;
add_filter('pre_http_request',static function () use (&$attempts) { $attempts++;return new WP_Error('qa89_diagnostic_denied','No network in diagnosis'); },PHP_INT_MAX);
$http=new WP_Http();
$report=[
    'cycle'=>89,
    'diagnostic'=>'read-only policy evaluation, not a second request',
    'curl_version'=>curl_version()['version']??null,
    'wordpress_curl_ssl'=>WpOrg\Requests\Transport\Curl::test(['ssl'=>true]),
    'wp_http_block_external'=>defined('WP_HTTP_BLOCK_EXTERNAL')&&WP_HTTP_BLOCK_EXTERNAL===true,
    'wp_accessible_hosts_defined'=>defined('WP_ACCESSIBLE_HOSTS'),
    'groq_blocked_by_local_policy'=>$http->block_request('https://api.groq.com/openai/v1/chat/completions'),
    'usage'=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')],
    'groq_failure_circuit_active'=>(bool)get_transient(SANRO_AI_Usage::circuit('groq:openai/gpt-oss-20b')),
    'cycle88_marker_retained'=>is_file('/home/sanro/sanro-ai-qa/run/cycle-88-groq.requested'),
    'cycle89_marker_retained'=>is_file('/home/sanro/sanro-ai-qa/run/cycle-89-groq.requested'),
    'public_inference_ready'=>SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),
    'network_requests'=>$attempts,
    'configuration_changed'=>false,
];
echo wp_json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
