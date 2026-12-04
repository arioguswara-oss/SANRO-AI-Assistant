<?php
// Real nonce handler, synthetic headers/cookie state and intercepted JSON responses.
define('ABSPATH',__DIR__);define('SANRO_AI_LOGIN_QA',true);$logged=true;$tls=true;
class JsonReply95 extends RuntimeException{function __construct(public bool $ok,public int $status=200){parent::__construct('synthetic JSON boundary');}}
function nocache_headers(){}function is_ssl(){return $GLOBALS['tls'];}function is_user_logged_in(){return $GLOBALS['logged'];}
function wp_unslash($v){return stripslashes($v);}function wp_parse_url($v){return parse_url($v);}function home_url($v){return 'https://shop.example/store/';}
function wp_create_nonce($v){return 'synthetic-nonce';}function wp_send_json_error($v,$status=200){throw new JsonReply95(false,$status);}function wp_send_json_success($v){throw new JsonReply95(true);}
class SANRO_AI_Settings{static function get(){return ['enabled'=>true];}}
require __DIR__.'/../sanro-ai-assistant/includes/knowledge-url.php';require __DIR__.'/../sanro-ai-assistant/includes/customer-session.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function run95(){try{SANRO_AI_Customer_Session::nonce();}catch(JsonReply95 $r){return $r;}}
$_SERVER['REQUEST_METHOD']='POST';
foreach(['','https://shop.example','https://SHOP.EXAMPLE:443'] as $origin){$_SERVER['HTTP_ORIGIN']=$origin;check(run95()->ok,'same origin or absent Origin allows authenticated TLS nonce');}
foreach([[],123,str_repeat('x',2049),'null','https://shop.example\\',"https://shop.example\n",'https://evil.example','http://shop.example','https://shop.example:444','https://user@shop.example','https://shop.example/','https://shop.example?x=1','https://shop.example#fragment'] as $origin){$_SERVER['HTTP_ORIGIN']=$origin;$r=run95();check(!$r->ok&&$r->status===403,'malformed or foreign Origin fails closed without type error');}
$_SERVER['HTTP_ORIGIN']='https://shop.example';
foreach(['GET',[],null] as $method){$_SERVER['REQUEST_METHOD']=$method;check(!run95()->ok,'non-POST method cannot mint nonce');}
$_SERVER['REQUEST_METHOD']='POST';$logged=false;check(!run95()->ok,'unauthenticated client cannot mint nonce');$logged=true;$tls=false;check(!run95()->ok,'non-TLS client cannot mint nonce');
