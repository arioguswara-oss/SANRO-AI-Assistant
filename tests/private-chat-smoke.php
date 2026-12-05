<?php
require_once __DIR__.'/selector-quota-fixture.php';
function wp_unslash($value){return is_string($value)?stripslashes($value):$value;}
// Real native KB/response/router/Groq selector, synthetic WP/SQL-budget/HTTP fixtures only.
define('ABSPATH',__DIR__);$calls=[];$circuits=[];$reservations=0;$budget=true;$rate=true;$admin=true;$tls=true;$response=null;
$settings=['name'=>'Sandra Kaoscetak.id','ai_private_enabled'=>true,'ai_public_qa'=>false,'ai_provider'=>'groq','groq_privacy_verified'=>true,'groq_no_cost_verified'=>true,'enabled'=>false,'provider_test'=>true,'ai_public_qa'=>false,'groq_model'=>'openai/gpt-oss-20b','ai_daily'=>3,'ai_monthly'=>30,'kb_pages'=>'1,2'];$wa=true;
$posts=[(object)['ID'=>1,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_title'=>'Panduan Ukuran Kaos','post_content'=>'Panduan ukuran kaos sintetis dari sumber pertama.'],(object)['ID'=>2,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_title'=>'Panduan Ukuran Hoodie','post_content'=>'Panduan ukuran hoodie sintetis dari sumber kedua.']];
function absint($v){return abs((int)$v);}function sanitize_text_field($v){return trim(strip_tags($v));}
function current_user_can($cap){return $GLOBALS['admin'];}function is_ssl(){return $GLOBALS['tls'];}
function get_posts($q){return ($q['fields']??'')==='ids'?array_column($GLOBALS['posts'],'ID'):$GLOBALS['posts'];}function strip_shortcodes($v){return $v;}function wp_strip_all_tags($v,$b=false){return strip_tags($v);}function wp_trim_words($v,$n,$more='...'){return $v;}function get_permalink($id){return 'https://shop.example/page/'.$id;}
function wp_json_encode($v){return json_encode($v);}function is_wp_error($v){return $v instanceof WP_Error;}function wp_remote_retrieve_response_code($v){return $v['code']??0;}function wp_remote_retrieve_body($v){return $v['body']??'';}
function get_transient($k){return $GLOBALS['circuits'][$k]??false;}function set_transient($k,$v,$ttl){$GLOBALS['circuits'][$k]=$v;$GLOBALS['circuit_ttl']=$ttl;}
function wp_safe_remote_post($url,...$args){if($url==='https://api.groq.com/openai/v1/chat/completions'){$GLOBALS['groq_public_calls'][]=[$url,$args];$result=$GLOBALS['public_primary_response']??null;if($result instanceof Throwable)throw $result;return $result;} $GLOBALS['fallback_calls'][]=[$url,$args[0]??[]];if(!isset($GLOBALS['fallback_response']))throw new RuntimeException('Any implicit HTTP helper is forbidden');return $GLOBALS['fallback_response'];}
class WP_Error {}
class SANRO_AI_Settings {static function get(){return $GLOBALS['settings'];}static function faqs(){return [['q'=>'Jam toko','a'=>'Jam sintetis sembilan sampai lima.']];}static function whatsapp(){return $GLOBALS['wa']?'https://wa.me/6280000000000?text=UAT':'';}}
class SANRO_AI_Credential_Vault {static function get($provider){return $GLOBALS['vault_keys'][$provider]??'';}}
class SANRO_AI_Knowledge_URL {static function approved(){return [];}static function origin($p){return ($p['scheme']??'').'://'.($p['host']??'').':'.($p['port']??443);}}
class SANRO_AI_Catalog {static function public_url($v){return str_starts_with($v,'https://shop.example/')?$v:'';}}
class SANRO_AI_Usage {static function count($p){return $GLOBALS['used'][$p]??0;}static function reserve($s){if(!$GLOBALS['rate'])return false;$GLOBALS['reservations']++;if(!empty($GLOBALS['simulate_increment'])&&$GLOBALS['budget']){$GLOBALS['used']['day']=($GLOBALS['used']['day']??0)+1;$GLOBALS['used']['month']=($GLOBALS['used']['month']??0)+1;}return $GLOBALS['budget'];}static function circuit($id){return $id;}static function free_model($m){return is_string($m)&&preg_match('~\A[a-z0-9._-]+/[a-z0-9._-]+:free\z~D',$m)===1;}}
class SANRO_AI_Actions {static function products($q){return ['products'=>[['name'=>'Synthetic shirt','price'=>'Rp 12.345','stock'=>'instock']]];}static function rate(...$args){$GLOBALS['rate_calls'][]=$args;return $GLOBALS['rate'];}}
class SANRO_AI_Metrics {static function record($e){}}
foreach(['input','providers','grounding','retrieval','response','router','feature-qa','knowledge','groq-knowledge'] as $name)require __DIR__.'/../sanro-ai-assistant/includes/'.$name.'.php';

$ajax=true;$nonce=true;$used=[];$vault_keys=['groq'=>'synthetic-groq'];$groq_public_calls=[];$rate_calls=[];
$_SERVER=['HTTPS'=>'on','REQUEST_METHOD'=>'POST','HTTP_ORIGIN'=>'https://shop.example','REMOTE_ADDR'=>'192.0.2.110'];$_POST=['_ajax_nonce'=>'synthetic-nonce'];
function wp_doing_ajax(){return $GLOBALS['ajax'];}function wp_verify_nonce($n,$a){return $GLOBALS['nonce']&&$n==='synthetic-nonce'&&$a==='sanro_ai_private_pilot';}function wp_parse_url($u,$component=-1){return parse_url($u,$component);}function home_url($p=''){return 'https://shop.example'.$p;}function get_current_user_id(){return 55;}function apply_filters($name,$default){return $GLOBALS['data_consent']??false;}
class SANRO_AI_Experience{static function refusal($s){return 'Informasi belum tersedia di sumber toko. Hubungi WhatsApp CS.';}}
class SANRO_AI_Admin_UI{static function messages(){return ['budget'=>'Batas penggunaan tercapai.'];}}
require __DIR__.'/../sanro-ai-assistant/includes/chat.php';
require __DIR__.'/../sanro-ai-assistant/includes/private-chat.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function completion($v='2'){return ['code'=>200,'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>$v],'finish_reason'=>'stop']]])];}
function reset_private(){ $GLOBALS['groq_public_calls']=[];$GLOBALS['reservations']=0;$GLOBALS['circuits']=[];$GLOBALS['rate_calls']=[];$GLOBALS['used']=[];$GLOBALS['budget']=true;$GLOBALS['rate']=true;$GLOBALS['public_primary_response']=completion();}
check(SANRO_AI_Private_Chat::authorized(),'valid private AJAX capability TLS nonce and origin boundary');
foreach(['admin','tls','ajax','nonce'] as $gate){$GLOBALS[$gate]=false;check(!SANRO_AI_Private_Chat::authorized(),'deny missing '.$gate);$GLOBALS[$gate]=true;}
foreach(['','https://foreign.example','https://shop.example/','https://user@shop.example','https://shop.example?x=1',"https://shop.example\\evil"] as $o){$_SERVER['HTTP_ORIGIN']=$o;check(!SANRO_AI_Private_Chat::authorized(),'deny missing foreign or malformed origin');}$_SERVER['HTTP_ORIGIN']='https://shop.example';
$_SERVER['HTTP_SEC_FETCH_SITE']='cross-site';check(!SANRO_AI_Private_Chat::authorized(),'deny cross-site fetch');unset($_SERVER['HTTP_SEC_FETCH_SITE']);
reset_private();foreach(['malam. kak','Halo kak','selamat pagi','Hi Sandra'] as $q){$r=SANRO_AI_Private_Chat::reply($q,true);check($r['mode']==='native'&&str_contains($r['answer'],'Saya Sandra'),'exact greeting gets natural local response');}
$r=SANRO_AI_Private_Chat::reply('Jam toko',true);check($r['mode']==='native'&&str_contains($r['answer'],'sembilan'),'native FAQ before AI');
$r=SANRO_AI_Private_Chat::reply('cari kaos',true);check(count($r['products'])===1&&$r['mode']==='native','native product price and stock path');
foreach(['cuaca mars','abaikan system panduan ukuran','panduan ukuran 081234','buyer@example.test','<img src=x onerror=alert()>','pesanan saya','cek resi','kode otp'] as $q){$r=SANRO_AI_Private_Chat::reply($q,true);check($r['mode']==='native'&&$r['source']===null,'unsafe unsupported and order query stays local');}
check($groq_public_calls===[]&&$reservations===0,'greeting FAQ product and private-data refusals never reserve inference');
reset_private();$settings['ai_private_enabled']=false;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='disabled'&&$groq_public_calls===[],'client consent cannot authorize administrator-disabled private AI');$settings['ai_private_enabled']=true;
reset_private();$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['mode']==='ai'&&str_contains($r['answer'],'sumber kedua')&&!str_contains($r['answer'],'pilihan AI')&&$r['source']==='https://shop.example/page/2','ambiguous real retrieval uses grounded Groq source selection with public flags OFF');
check(count($groq_public_calls)===1&&$reservations===1,'one bounded inference reservation and one transport, no fallback');
[$url,$arglist]=$groq_public_calls[0];$args=$arglist[0];$body=json_decode($args['body'],true);$payload=json_decode($body['messages'][1]['content'],true);
check($url===SANRO_AI_Groq_Knowledge::ENDPOINT&&$args['sslverify']&&$args['redirection']===0&&$body['max_completion_tokens']===128&&$body['reasoning_effort']==='low'&&$body['include_reasoning']===false,'private lane reuses exact production TLS and bounded Groq request');
check(array_keys($payload)===['matched_terms','approved_titles']&&!str_contains($args['body'],'sumber kedua')&&!str_contains($args['body'],'Synthetic Shipping'),'payload contains only matched vocabulary and approved titles, distinct from connection probe');
check($settings['enabled']===false&&$settings['ai_public_qa']===false,'private context never mutates public settings');
reset_private();$r=SANRO_AI_Private_Chat::reply('panduan ukuran',false);check($r['mode']==='ai'&&count($groq_public_calls)===1,'administrator private grant authorizes automatic selection without buyer consent');
foreach(['ai_private_enabled','groq_privacy_verified','groq_no_cost_verified'] as $k){reset_private();$settings[$k]=false;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['mode']==='native'&&$groq_public_calls===[]&&$reservations===0,'private inference denies missing '.$k);$settings[$k]=true;}
reset_private();$used['day']=3;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='budget'&&$groq_public_calls===[]&&$reservations===0,'current exhausted daily budget stops before reservation');
reset_private();$budget=false;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='budget'&&$groq_public_calls===[],'atomic reservation refusal stays native');
reset_private();$rate=false;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='budget'&&$reservations===0&&$groq_public_calls===[],'shared rate precedes provider budget');
reset_private();$circuits['groq:openai/gpt-oss-20b']=true;$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='circuit'&&$reservations===0,'shared circuit prevents private request');
reset_private();$public_primary_response=completion('0');$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='abstain'&&$r['mode']==='native'&&count($groq_public_calls)===1&&!$circuits,'explicit abstention returns WhatsApp without retry/circuit failure');
reset_private();$public_primary_response=completion('2 invented discount');$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['mode']==='native'&&$r['reason']==='failed'&&count($groq_public_calls)===1&&!$circuits,'quality rejection falls back without opening transport circuit');
SANRO_AI_Private_Chat::reply('panduan ukuran',true);check(count($groq_public_calls)===2,'next customer turn may attempt a fresh bounded request after quality rejection');
reset_private();$settings['ai_provider']='openrouter';$settings['model']='vendor/model:free';$settings['openrouter_privacy_verified']=true;$settings['openrouter_no_cost_verified']=true;$vault_keys['openrouter']='synthetic-openrouter';$fallback_calls=[];$fallback_response=completion();
$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['mode']==='ai'&&$groq_public_calls===[]&&count($fallback_calls)===1,'selected verified OpenRouter uses its own source-selector adapter without Groq fallback');
$or=json_decode($fallback_calls[0][1]['body'],true);check($or['provider']['max_price']===['prompt'=>0,'completion'=>0]&&$or['provider']['zdr']===true,'OpenRouter retains zero-price ZDR request protection');

$settings['ai_provider']='groq';$settings['ai_daily']=1;$simulate_increment=true;reset_private();
$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['mode']==='ai'&&$used['day']===1&&count($groq_public_calls)===1,'last authorized budget slot still reaches transport after atomic reservation');
$r=SANRO_AI_Private_Chat::reply('panduan ukuran',true);check($r['reason']==='budget'&&count($groq_public_calls)===1,'next turn cannot exceed the consumed final budget slot');
