<?php
define('ABSPATH',__DIR__);require __DIR__.'/../sanro-ai-assistant/includes/retrieval.php';require __DIR__.'/../sanro-ai-assistant/includes/grounding.php';require __DIR__.'/../sanro-ai-assistant/includes/response.php';
function check($x,$s){if(!$x)throw new Exception($s);echo "PASS $s\n";}
$a=['title'=>'Panduan ukuran kaos','answer'=>'Jawaban sumber A','source'=>'https://example.test/a'];$b=['title'=>'Panduan ukuran hoodie','answer'=>'Jawaban sumber B','source'=>'https://example.test/b'];$sources=[$a,$b];
check(SANRO_AI_Response::resolve('tolong ukuran kaos',$sources)===$a,'unique native match');
check(SANRO_AI_Response::resolve('cuaca Jakarta',$sources)===null,'outside scope');
check(SANRO_AI_Response::resolve('kaos',$sources)===null,'single word uncertain');
check(SANRO_AI_Response::resolve('ukuran kaos presiden',$sources)===null,'unmatched token rejected');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources)===null,'ambiguous native abstains');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'2')===$b,'grounded source selection');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'2 plus invented answer')===null,'model text rejected');
check(SANRO_AI_Response::resolve('panduan ukuran',$sources,static fn($t,$l)=>'3')===null,'invalid source rejected');
