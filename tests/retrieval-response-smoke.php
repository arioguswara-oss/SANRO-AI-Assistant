<?php
define('ABSPATH',__DIR__);require __DIR__.'/../sanro-ai-assistant/includes/retrieval.php';require __DIR__.'/../sanro-ai-assistant/includes/grounding.php';require __DIR__.'/../sanro-ai-assistant/includes/response.php';
function check($x,$s){if(!$x)throw new Exception($s);echo "PASS $s\n";}
$a=['title'=>'Panduan ukuran kaos','answer'=>'Jawaban sumber A','source'=>'https://example.test/a'];$b=['title'=>'Panduan ukuran hoodie','answer'=>'Jawaban sumber B','source'=>'https://example.test/b'];$c=['title'=>'Bahan kain','answer'=>'Katun combed cocok untuk kaos harian','source'=>'https://example.test/c'];$sources=[$a,$b,$c];
check(SANRO_AI_Response::resolve('tolong ukuran kaos',$sources)===$a,'unique native match');
check(SANRO_AI_Response::resolve('katun kaos',[$c])===$c,'approved page excerpt keyword match');
check(SANRO_AI_Retrieval::tokens('pengiriman café gratis')===['pengiriman','café','gratis'],'knowledge tokens preserve UTF-8 letters');
$accented=['title'=>'Promo café lokal','answer'=>'Promo café lokal tersedia','source'=>'https://example.test/accent'];
check(SANRO_AI_Response::resolve('promo café',[$accented])===$accented,'accented query retrieves approved content');
check(SANRO_AI_Response::resolve('katun sepatu',[$c])===null,'unmatched excerpt term rejected');
check(SANRO_AI_Response::resolve('cuaca Jakarta',$sources)===null,'outside scope');
check(SANRO_AI_Response::resolve('kaos',$sources)===null,'single word uncertain');
check(SANRO_AI_Response::resolve('ukuran kaos presiden',$sources)===null,'unmatched token rejected');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources)===null,'ambiguous native abstains');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'2')===$b,'grounded source selection');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'2 plus invented answer')===null,'model text rejected');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'3')===null,'invalid source rejected');
check(SANRO_AI_Response::resolve('sumber jawaban',[$a,$b])===null,'ambiguous excerpt matches abstain');
$early=['title'=>'Catatan umum','answer'=>'Promo pengiriman tersedia untuk pesanan tertentu','source'=>'https://example.test/early'];
$relevant=['title'=>'Promo pengiriman gratis','answer'=>'Promo pengiriman gratis tersedia untuk pesanan tertentu','source'=>'https://example.test/relevant'];
check(SANRO_AI_Response::resolve('promo pengiriman',[$early,$relevant])===$relevant,'unique title relevance selects grounded source independent of input order');
$alsoRelevant=['title'=>'Promo pengiriman reguler','answer'=>'Promo pengiriman reguler tersedia untuk pesanan tertentu','source'=>'https://example.test/also'];
check(SANRO_AI_Response::resolve('promo pengiriman',[$relevant,$alsoRelevant])===null,'equal title relevance remains ambiguous');
