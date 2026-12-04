<?php
define('ABSPATH',__DIR__);require __DIR__.'/../sanro-ai-assistant/includes/sizing.php';
$rules=json_decode(file_get_contents(__DIR__.'/fixtures/sizing-reviewed.json'),true);$html=file_get_contents(__DIR__.'/fixtures/sizing-source.html');
$settings=['size_source'=>0,'size_rules'=>'','size_hash'=>''];$ids=[11];$posts=[11=>(object)['post_status'=>'publish','post_password'=>'','post_content'=>$html]];
class SANRO_AI_Settings {static function get(){return $GLOBALS['settings'];}}
class SANRO_AI_Knowledge {static function public_page_ids(){return $GLOBALS['ids'];}}
function get_post($id){return $GLOBALS['posts'][$id]??null;}function get_permalink($id){return 'https://store.example/guide/'.$id;}
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
check(SANRO_AI_Sizing::import($html)==$rules,'synthetic source format imports reviewed chart/calculator data exactly');
foreach(['Tinggi170cm berat73kg','TB170 BB73','tinggi saya 170 cm berat saya 73 kg','170cm 73kg fit standar','tinggi170,5cm berat73,5kg'] as $q){$r=SANRO_AI_Sizing::answer($q,[]);check(str_contains($r['answer'],'XL, lebar pakaian rata 54 cm dan panjang 74 cm')&&str_contains($r['answer'],'estimasi')&&$r['source']==='https://store.example/guide/11','official XL estimate, assumption and provenance for '.$q);}
$r=SANRO_AI_Sizing::answer('kaos reguler',[]);check(str_contains($r['answer'],'tinggi'),'product-only turn asks one missing field');$r=SANRO_AI_Sizing::answer('170cm 73kg',$r['context']);check(str_contains($r['answer'],'XL'),'height/weight follow-up uses validated kind hint');
$r=SANRO_AI_Sizing::answer('longgar',$r['context']);check(str_contains($r['answer'],'fit longgar')&&$r['context']['fit']==='loose','fit-only follow-up recomputes from local hints');
$r=SANRO_AI_Sizing::answer('TB180 BB75',[]);check(str_contains($r['answer'],'XL'),'height score follows approved constants');$r=SANRO_AI_Sizing::answer('longgar',$r['context']);check(str_contains($r['answer'],'2XL'),'loose adjustment crosses an official threshold');
foreach(['hoodie','sweater','kaos anak','kaos oversize','kaos lengan panjang'] as $kind){$r=SANRO_AI_Sizing::answer($kind.' tinggi170cm berat73kg',[]);check(str_contains($r['answer'],'tidak berlaku')&&!str_contains($r['answer'],'Estimasi kaos reguler'),'regular formula excluded for '.$kind);}
$r=SANRO_AI_Sizing::answer('hoodie ukuran L',[]);check(str_contains($r['answer'],'56 cm, panjang 70 cm, lengan 61 cm'),'hoodie explicit size uses its own table');
$r=SANRO_AI_Sizing::answer('kaos anak ukuran XS',[]);check(str_contains($r['answer'],'28 cm, panjang 34 cm'),'kids explicit size uses kids chart');
$r=SANRO_AI_Sizing::answer('kaos reguler lebar54cm panjang74cm',[]);check(str_contains($r['answer'],'tercantum sebagai XL'),'explicit garment measurements match chart without body-fit guarantee');
$r=SANRO_AI_Sizing::answer('kaos reguler lingkar dada108cm',[]);check(str_contains($r['answer'],'bukan lingkar dada tubuh'),'flat garment width never treated as body circumference');
foreach(['TB170 BB300','tinggi1.70m berat73kg','TB-170 BB73','-170cm 73kg','TB170 BB73lb','TB170 TB180 BB73','TB170 BB73 BB75'] as $q){$r=SANRO_AI_Sizing::answer($q,[]);check(!str_contains($r['answer'],'Estimasi kaos reguler'),'invalid/out-of-range/ambiguous units never recommend: '.$q);}
check(SANRO_AI_Sizing::answer('bahan kaos',[])===null&&SANRO_AI_Sizing::answer('panduan ukuran',[])===null,'general official KB queries stay in KB/AI routing');
$r=SANRO_AI_Sizing::answer('celana tinggi170cm berat73kg',[]);check(!str_contains($r['answer'],'Estimasi kaos reguler'),'unknown product type cannot receive regular formula');
check(SANRO_AI_Sizing::context(['kind'=>'regular','height'=>'170','weight'=>INF,'fit'=>'hack','order_id'=>1])===['kind'=>'regular'],'context rejects numeric strings, nonfinite values, extra authorization and invalid enum');
$settings=['size_source'=>11,'size_rules'=>json_encode($rules),'size_hash'=>''];$settings=SANRO_AI_Sizing::configuration($settings);check(SANRO_AI_Sizing::source()['rules']===$rules,'administrator structured data is validated and pinned');
$posts[11]->post_content.=' changed';check(SANRO_AI_Sizing::source()===null,'manual rule pin rejects changed/stale source');$posts[11]->post_content=$html;
$ids=[];check(SANRO_AI_Sizing::source()===null,'unapproved source cannot supply sizing');$ids=[11];$settings=['size_source'=>0,'size_rules'=>'','size_hash'=>''];
$posts[12]=clone $posts[11];$ids=[11,12];check(SANRO_AI_Sizing::source()===null,'multiple compatible guides require administrator selection');$ids=[11];
$posts[11]->post_password='protected';check(SANRO_AI_Sizing::source()===null,'password-protected source denied');$posts[11]->post_password='';
$bad=$rules;$bad['calculator']['bands'][0]['size']='UNVERIFIED';check(SANRO_AI_Sizing::validate($bad)===null,'calculator label must exist in validated chart');
$bad=$rules;$bad['calculator']['height_factor']=INF;check(SANRO_AI_Sizing::validate($bad)===null,'nonfinite algorithm constants denied');
$bad=$rules;$bad['charts']['regular']['XL']['width']=0;check(SANRO_AI_Sizing::validate($bad)===null,'invalid garment dimensions denied');
$bad=SANRO_AI_Sizing::import(str_replace("if (score < 50)","score = 999; if (score < 50)",$html));check($bad!==null&&!isset($bad['calculator']),'unrecognized score mutation cannot become executable algorithm');
$posts[11]->post_content='No recognized data';$r=SANRO_AI_Sizing::answer('TB170 BB73',[]);check(str_contains($r['answer'],'belum tersedia')&&!str_contains($r['answer'],'XL'),'missing source fails safely');

check(SANRO_AI_Sizing::answer('cuaca mars TB170 BB73',[])===null,'unrelated intent with measurements stays outside sizing');
check(SANRO_AI_Sizing::import(str_replace('Lebar Dada','Lingkar Tubuh',$html))===null,'unknown measurement column semantics fail closed');
