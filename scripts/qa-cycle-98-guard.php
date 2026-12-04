<?php
defined('ABSPATH') || exit;
$dir=getenv('SANRO_QA98_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa98-')||!is_dir($dir))wp_die('Isolated QA required');
add_filter('pre_http_request',static function(){$GLOBALS['qa98_http_blocked']=($GLOBALS['qa98_http_blocked']??0)+1;return new WP_Error('qa98_http_denied','No network in audit fixtures');},PHP_INT_MAX);
add_filter('pre_wp_mail','__return_false',PHP_INT_MAX);
