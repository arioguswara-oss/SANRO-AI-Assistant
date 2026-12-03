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
