<?php
define('ABSPATH',__DIR__);
$GLOBALS['stored']=[];
function get_option($key,$default){return $GLOBALS['stored'];}
function sanitize_text_field($value){return trim(strip_tags(preg_replace('/[\r\n\t]+/',' ',(string)$value)));}
function sanitize_textarea_field($value){return sanitize_text_field($value);}
function sanitize_hex_color($value){return $value;}
function absint($value){return abs((int)$value);}
final class SANRO_AI_Experience {static function defaults(): array {return []; } static function clean(array $value): array {return [];}}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$GLOBALS['stored']=['phone'=>'6281234567890?redirect=https://evil.test','wa_message'=>'Help'];
check(SANRO_AI_Settings::whatsapp()==='','malformed stored phone does not create a handover URL');
$GLOBALS['stored']=['phone'=>'+62 812-3456-7890','wa_message'=>"Need help\n<script>alert(1)</script>"];
$url=SANRO_AI_Settings::whatsapp();
check(str_starts_with($url,'https://wa.me/6281234567890?text='),'valid stored phone is canonicalized at URL creation');
check(!str_contains($url,'<script>')&&!str_contains($url,"\n")&&!str_contains($url,"\r"),'stored message is sanitized again at URL creation');
check(str_contains($url,rawurlencode('Need help')),'handover message is URL encoded');
