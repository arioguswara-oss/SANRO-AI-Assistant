<?php
defined('ABSPATH')||exit;
$state=getenv('SANRO_QA114_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($state)||!str_starts_with($state,'/tmp/sanro-qa114-')||!is_dir($state))wp_die('Isolated QA required');
// Render the existing separate review consent only within isolated synthetic QA.
define('SANRO_AI_CONVERSATION_QA',true);
add_filter('query',static function($sql)use($state){
 global $wpdb;$p=$state.'/accounting.json';if(!is_file($p))return $sql;
 $v=json_decode(file_get_contents($p),true);$table=$v['table']??'';
 if(!is_string($table)||!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa114_[a-f0-9]{10}\z/D',$table))wp_die('Invalid fixture accounting');
 return preg_replace('/(?<![a-zA-Z0-9_])'.preg_quote($wpdb->prefix.'sanro_ai_rate','/').'(?![a-zA-Z0-9_])/',$table,$sql);
});
add_filter('pre_http_request',static function()use($state){file_put_contents($state.'/safety.jsonl',"{\"event\":\"http_blocked\"}\n",FILE_APPEND|LOCK_EX);return new WP_Error('qa114_no_network','All real outbound blocked');},PHP_INT_MAX,3);
add_filter('pre_wp_mail',static function()use($state){file_put_contents($state.'/safety.jsonl',"{\"event\":\"mail_blocked\"}\n",FILE_APPEND|LOCK_EX);return false;},PHP_INT_MAX);
