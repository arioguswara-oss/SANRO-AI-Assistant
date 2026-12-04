<?php
defined('ABSPATH') || exit;
$dir=getenv('SANRO_QA97_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa97-')||!is_dir($dir))wp_die('Isolated QA required');
add_filter('pre_http_request',static function(){$GLOBALS['qa97_http_blocked']=($GLOBALS['qa97_http_blocked']??0)+1;return new WP_Error('qa97_http_denied','No network in audit fixtures');},PHP_INT_MAX);
add_filter('pre_wp_mail','__return_false',PHP_INT_MAX);
