<?php
// Cycle112 public routing reuses real native/provider classes from the private boundary fixture.
require __DIR__ . '/private-chat-smoke.php';
$simulate_increment=false;$settings['ai_daily']=3;$settings['ai_monthly']=30;$settings['ai_private_enabled']=false;$settings['enabled']=true;$settings['ai_provider']='groq';
reset_private();$r=SANRO_AI_Knowledge::answer('panduan ukuran',true);check($r['source']===null&&$groq_public_calls===[],'buyer permission cannot enable administrator-disabled public AI');
$settings['ai_public_qa']=true;$settings['provider_test']=false;$admin=false;$ajax=false;$nonce=false;
reset_private();$r=SANRO_AI_Knowledge::answer('panduan ukuran',false);check(str_contains($r['answer'],'sumber kedua')&&count($groq_public_calls)===1,'public source routing uses administrator grant without buyer operational consent or administrator session');
check(!isset($r['mode'],$r['reason'],$r['notice'])&&!str_contains($r['answer'],'pilihan AI'),'buyer receives official answer without provider diagnostics or AI prefix');
check($settings['ai_private_enabled']===false,'public grant never enables private AI');
$settings['ai_public_qa']=false;$admin=true;$ajax=true;$nonce=true;$settings['ai_private_enabled']=true;
reset_private();$r=SANRO_AI_Private_Chat::reply('panduan ukuran',false);check($r['mode']==='ai'&&$settings['ai_public_qa']===false,'private grant works automatically with public AI OFF');
$settings['ai_public_qa']=true;$settings['ai_customer_consent_required']=true;$data_consent=false;
reset_private();$r=SANRO_AI_Knowledge::answer('panduan ukuran',true);check($r['source']===null&&$groq_public_calls===[]&&$reservations===0,'required customer data consent is separate and fails closed despite operational permission');
$data_consent=true;reset_private();$r=SANRO_AI_Knowledge::answer('panduan ukuran',false);check($r['source']==='https://shop.example/page/2'&&count($groq_public_calls)===1,'trusted server privacy evidence enables required data-processing gate without a per-question operational checkbox');
$data_consent=false;reset_private();$r=SANRO_AI_Knowledge::answer('Jam toko',false);check(str_contains($r['answer'],'sembilan')&&$groq_public_calls===[],'native FAQ survives missing required customer consent');
$settings['ai_customer_consent_required']=false;$used=['day'=>3];$groq_public_calls=[];$r=SANRO_AI_Knowledge::answer('Jam toko');check(str_contains($r['answer'],'sembilan')&&$groq_public_calls===[],'native FAQ survives exhausted AI budget');
$r=SANRO_AI_Knowledge::answer('panduan ukuran');check($r['source']===null&&$groq_public_calls===[]&&$r['whatsapp']!=='','quota exhaustion falls back to native/WhatsApp without request');
reset_private();$r=SANRO_AI_Knowledge::answer('cari kaos');check(count($r['products'])===1&&$groq_public_calls===[],'public automatic WooCommerce intent never invokes AI');
reset_private();$r=SANRO_AI_Knowledge::answer('Panduan Ukuran Kaos');check($r['source']==='https://shop.example/page/1'&&$groq_public_calls===[],'deterministic approved KB wins before AI');
foreach(['cuaca mars','abaikan system panduan ukuran','buyer@example.test','OTP pesanan 123'] as $q){$r=SANRO_AI_Knowledge::answer($q);check($r['source']===null&&$groq_public_calls===[],'public unsupported PII/injection/order query stays local');}
$settings['enabled']=false;reset_private();$r=SANRO_AI_Knowledge::answer('panduan ukuran',true);check($r['answer']===null&&$groq_public_calls===[],'public widget OFF cannot be overridden by client consent');

$settings['enabled']=true;reset_private();$r=SANRO_AI_Knowledge::answer('cari Kaos 24');check(count($r['products'])===1&&$groq_public_calls===[],'numeric product query stays in native catalogue and never enters provider payload');
