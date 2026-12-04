<?php
// Read-only local license identity fixture; no activation, terms, or network.
define('ABSPATH',__DIR__);$GLOBALS['home']='https://SHOP.Example:443/store/';
function home_url($path='/'){return $GLOBALS['home'];}function wp_parse_url($url){return parse_url($url);}function current_user_can($cap){return $cap==='manage_options';}function wp_die($message){throw new Exception($message);}function esc_html($value){return htmlspecialchars((string)$value,ENT_QUOTES);}
require __DIR__.'/../sanro-ai-assistant/includes/license.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
check(SANRO_AI_License::site()==='shop.example/store','local identity normalizes host casing, default HTTPS port and trailing slash');
$GLOBALS['home']='http://shop.example:80/store';check(SANRO_AI_License::site()==='shop.example/store','default HTTP port maps to the same local site identity');
$GLOBALS['home']='https://shop.example:8443/store/';check(SANRO_AI_License::site()==='shop.example:8443/store','non-default port remains part of site identity');
$GLOBALS['home']='https://user:secret@shop.example/store/';check(SANRO_AI_License::site()==='','credential-bearing site URL is rejected');
$GLOBALS['home']='https://shop.example/store/?site=other';check(SANRO_AI_License::site()==='','query-bearing site URL is rejected');
$GLOBALS['home']='https://shop.example/store/';ob_start();SANRO_AI_License::page();$page=ob_get_clean();check(str_contains($page,'Satu lisensi per website')&&str_contains($page,'belum disetujui'),'commercial policy and issuance remain explicitly pending');

final class SyntheticLicense implements SANRO_AI_License_Adapter {public $result=[];public int $calls=0;function verify(string $site): array {$this->calls++;if($this->result instanceof Throwable)throw $this->result;return $this->result;}}
$adapter=new SyntheticLicense();check(SANRO_AI_License::inspect($adapter)===['status'=>'pending_owner']&&$adapter->calls===0,'license adapter inspection defaults off without server calls');
define('SANRO_AI_LICENSE_QA',true);$adapter->result=['status'=>'valid','site'=>'shop.example/store','expires_at'=>time()+600];check(SANRO_AI_License::inspect($adapter)['status']==='valid','explicit QA inspects a trusted adapter result bound to this website');
$adapter->result['site']='foreign.example';check(SANRO_AI_License::inspect($adapter)===['status'=>'site_mismatch'],'foreign-site license response rejected');$adapter->result['site']='shop.example/store';$adapter->result['expires_at']=time()-1;check(SANRO_AI_License::inspect($adapter)===['status'=>'expired'],'expired adapter result rejected');
$adapter->result=['status'=>'valid','site'=>'shop.example/store','expires_at'=>time()+600,'token'=>'secret'];check(SANRO_AI_License::inspect($adapter)===['status'=>'unavailable'],'unexpected license payload is never exposed');
$adapter->result=new RuntimeException('synthetic secret');check(SANRO_AI_License::inspect($adapter)===['status'=>'unavailable'],'adapter outage fails closed without exception detail');
$GLOBALS['home']='file://shop.example/store';check(SANRO_AI_License::site()==='','non-web website identity rejected');

// Ephemeral in-memory issuer for the offline protocol fixture, never persisted or logged.
$key=openssl_pkey_new(['private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA]);
$public=openssl_pkey_get_details($key)['key'];
$data=['version'=>1,'site'=>'shop.example/store','expires_at'=>time()+600];
$sign=static function($payload)use($key){openssl_sign($payload,$signature,$key,OPENSSL_ALGO_SHA256);return base64_encode($signature);};
$payload=json_encode($data,JSON_UNESCAPED_SLASHES);$signature=$sign($payload);
$GLOBALS['home']='https://shop.example/store/';
$offline=new SANRO_AI_Offline_License($payload,$signature,$public);
check(SANRO_AI_License::inspect($offline)['status']==='valid','offline signed candidate verifies pinned RSA public key site and expiry');
check($offline->verify('foreign.example')===['status'=>'invalid'],'signed license remains site bound');
check((new SANRO_AI_Offline_License($payload.' ', $signature,$public))->verify($data['site'])===['status'=>'invalid'],'tampered signed bytes rejected');
$other=openssl_pkey_new(['private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA]);
check((new SANRO_AI_Offline_License($payload,$signature,openssl_pkey_get_details($other)['key']))->verify($data['site'])===['status'=>'invalid'],'untrusted signer rejected');
foreach([array_replace($data,['expires_at'=>time()-1]),array_replace($data,['expires_at'=>'9999999999']),array_replace($data,['version'=>2]),$data+['token'=>'synthetic-secret']] as $bad){$raw=json_encode($bad,JSON_UNESCAPED_SLASHES);check((new SANRO_AI_Offline_License($raw,$sign($raw),$public))->verify($data['site'])===['status'=>'invalid'],'signed malformed expired or unknown protocol fields rejected');}
foreach(['{bad',str_repeat('x',2049),str_replace('"version":1','"version":1,"version":1',$payload),json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)] as $raw){check((new SANRO_AI_Offline_License($raw,$sign($raw),$public))->verify($data['site'])===['status'=>'invalid'],'signed invalid oversized duplicate or noncanonical payload rejected');}
foreach(['bad===',str_repeat('x',1401)] as $sig){check((new SANRO_AI_Offline_License($payload,$sig,$public))->verify($data['site'])===['status'=>'invalid'],'invalid bounded base64 signature rejected');}
check((new SANRO_AI_Offline_License($payload,$signature,'invalid-public-key'))->verify($data['site'])===['status'=>'invalid'],'invalid pinned public key fails closed');
$weak=openssl_pkey_new(['private_key_bits'=>1024,'private_key_type'=>OPENSSL_KEYTYPE_RSA]);openssl_sign($payload,$weak_signature,$weak,OPENSSL_ALGO_SHA256);
check((new SANRO_AI_Offline_License($payload,base64_encode($weak_signature),openssl_pkey_get_details($weak)['key']))->verify($data['site'])===['status'=>'invalid'],'weak RSA key rejected');
