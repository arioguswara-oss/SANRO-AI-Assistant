<?php
// Deterministic readiness helper test; no WordPress runtime.
define('ABSPATH',__DIR__);
$GLOBALS['settings']=['kb_pages'=>'2,3,2'];$GLOBALS['approved']=[3,4,3];$GLOBALS['faq']=['A | Jawaban A','B | Jawaban B'];$GLOBALS['whatsapp']='';
final class SANRO_AI_Settings {static function get(): array {return $GLOBALS['settings'];}static function faqs(): array {return array_map(static fn($v)=>['q'=>$v],$GLOBALS['faq']);}static function whatsapp(): string {return $GLOBALS['whatsapp'];}}
final class SANRO_AI_Knowledge {static function ids($v): array {return array_values(array_unique(array_map('intval',explode(',',(string)$v))));}static function public_page_ids(): array {return [3,4];}static function sources(): array {return [['title'=>'Halaman toko','source'=>'https://shop.example/panduan','answer'=>'Cuplikan sintetis','search_text'=>'internal context']];}}
final class SANRO_AI_Knowledge_URL {static function approved(): array {return $GLOBALS['approved'];}}
require __DIR__.'/../sanro-ai-assistant/includes/dashboard.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$r=SANRO_AI_Dashboard::readiness();
check($r['whatsapp']===false,'missing WhatsApp is reported');
check($r['faq_count']===2,'manual FAQ count reported');
check($r['approved_kb_pages']===2,'published public KB pages counted independently of stale configured IDs');
check($r['configured_kb_pages']===3,'configured page count is separate from public page readiness');
$preview=SANRO_AI_Dashboard::source_previews();check($preview===[['title'=>'Halaman toko','source'=>'https://shop.example/panduan','excerpt'=>'Cuplikan sintetis']],'admin KB preview exposes only display fields, not internal search context');
$GLOBALS['whatsapp']='https://wa.me/6281234567890';
check(SANRO_AI_Dashboard::readiness()['whatsapp']===true,'configured WhatsApp is ready');
