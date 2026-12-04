<?php
defined('ABSPATH') || exit;
$dir=getenv('SANRO_QA102_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa102-')||!is_dir($dir))wp_die('Isolated QA required');
add_filter('pre_http_request',static function(){ $GLOBALS['qa102_http_blocked']=($GLOBALS['qa102_http_blocked']??0)+1;return new WP_Error('qa102_http_denied','No network in audit fixtures');},PHP_INT_MAX);
add_filter('pre_wp_mail',static function($pre,$atts){
    $synthetic=($atts['to']??'')==='cycle102@example.test'&&($atts['subject']??'')==='Kode verifikasi pesanan'&&preg_match('/Kode verifikasi: ([0-9]{6})/',$atts['message']??'',$match);
    if($synthetic)$GLOBALS['qa102_otp']=$match[1];
    $GLOBALS['qa102_mail_short_circuits']=($GLOBALS['qa102_mail_short_circuits']??0)+1;
    return (bool)$synthetic; // Both booleans short-circuit PHPMailer; never send real email.
},PHP_INT_MAX,2);
