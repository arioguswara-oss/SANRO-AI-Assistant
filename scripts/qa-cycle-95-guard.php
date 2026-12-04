<?php
defined('ABSPATH') || exit;
$dir=getenv('SANRO_QA95_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa95-')||!is_dir($dir))wp_die('Isolated QA required');
add_filter('pre_http_request',static function(){ $GLOBALS['qa95_http_blocked']=($GLOBALS['qa95_http_blocked']??0)+1;return new WP_Error('qa95_http_denied','No network in audit fixtures');},PHP_INT_MAX);
add_filter('pre_wp_mail',static function($pre,$atts){
    $synthetic=($atts['to']??'')==='cycle95@example.test'&&($atts['subject']??'')==='Kode verifikasi pesanan'&&preg_match('/Kode verifikasi: ([0-9]{6})/',$atts['message']??'',$match);
    if($synthetic)$GLOBALS['qa95_otp']=$match[1];
    $GLOBALS['qa95_mail_short_circuits']=($GLOBALS['qa95_mail_short_circuits']??0)+1;
    return (bool)$synthetic; // Both booleans short-circuit PHPMailer; never send real email.
},PHP_INT_MAX,2);
