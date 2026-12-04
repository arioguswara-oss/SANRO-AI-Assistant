<?php
if(!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress')throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';global $wpdb;
if(!str_starts_with($dir,'/tmp/sanro-qa116-')||!is_dir($dir))throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$usage=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$circuits=static fn()=>$wpdb->get_results("SELECT option_name,option_value FROM {$wpdb->options} WHERE option_name LIKE '%sanro_ai_circuit_%' ORDER BY option_name",ARRAY_A);
$vault=static function(){$out=[];foreach(['groq','openrouter','gemini','openai'] as $p)$out[$p]=get_option('sanro_ai_credential_v1_'.$p,null);return $out;};
// Fixture settings must not trigger destructive retention cleanup of existing QA rows.
remove_action('update_option_'.SANRO_AI_Settings::OPTION,[SANRO_AI_Conversation::class,'settings_updated'],10);
$checks=[];$error=null;$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
try{
 $check(WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny remains unchanged');
 if($phase==='baseline'){
  $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'vault'=>$vault(),'results'=>get_option('sanro_ai_connection_results_v1',null),'usage'=>$usage(),'circuits'=>$circuits(),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'theme'=>get_stylesheet(),'review_rows'=>(int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())]);
 }elseif($phase==='fixtures'){
  $check(SANRO_AI_VERSION==='0.11.16-dev','RC6 baseline package loaded');
  $f=['pages'=>[]];$save('fixtures',$f);
  foreach(['Tabel Resmi Pakaian','Panduan Ukuran Kaos','Panduan Ukuran Hoodie'] as $i=>$title){$content=$i===0?file_get_contents(dirname(__DIR__).'/tests/fixtures/sizing-source.html'):($i===1?'Panduan ukuran kaos sintetis dari sumber pertama.':'Panduan ukuran hoodie sintetis dari sumber kedua.');$id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_content'=>wp_slash($content)]);$check(is_int($id)&&$id>0,'synthetic official source page created');$f['pages'][]=$id;$save('fixtures',$f);}
  $f['guide']=$f['pages'][0];$f['page']=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Sandra Buyer QA','post_content'=>'Halaman sintetis untuk pengujian percakapan buyer.']);$f['pages'][]=$f['page'];$product=new WC_Product_Simple();$product->set_name('Kaos Sandra Sintetis');$product->set_status('publish');$product->set_regular_price('85000');$product->set_price('85000');$product->set_manage_stock(true);$product->set_stock_quantity(7);$product->set_stock_status('instock');$f['product']=$product->save();$save('fixtures',$f);
  $s=array_replace(SANRO_AI_Settings::defaults(),['name'=>'Sandra Kaoscetak.id','greeting'=>'Halo! Saya Sandra, asisten Kaoscetak.id.','side'=>'left','enabled'=>true,'ai_public_qa'=>false,'ai_private_enabled'=>false,'phone'=>'6281234567890','wa_message'=>'Halo CS, saya perlu bantuan standar & ukuran.','faq'=>"Jam toko|Toko buka pukul sembilan sampai lima.",'kb_pages'=>implode(',',$f['pages']),'quick_actions'=>'Jam layanan|faq|Jam toko','conversation_qa'=>true,'review_days'=>7]);
  SANRO_AI_Settings::persist_section($s);$save('fixture-settings',get_option(SANRO_AI_Settings::OPTION));$save('preupgrade-vault',$vault());
 }elseif($phase==='candidate'){
  $check(SANRO_AI_VERSION==='0.11.17-dev','exact RC7 candidate loaded');
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('preupgrade-vault'),'RC6 to RC7 preserves raw settings and vault ciphertext');
  $check(SANRO_AI_Settings::get()['ai_public_qa']===false&&SANRO_AI_Settings::get()['ai_private_enabled']===false,'both inference permissions stay OFF');
  $table=$wpdb->prefix.'sanro_ai_rate_qa116_'.bin2hex(random_bytes(5));$real=SANRO_AI_Actions::table();$check($wpdb->query("CREATE TABLE `$table` LIKE `$real`")!==false,'create disposable schema-identical REST rate namespace');$save('accounting',['table'=>$table]);
  $_SERVER['HTTPS']='on';$_SERVER['REMOTE_ADDR']='192.0.2.116';
  $f=$read('fixtures');$check(SANRO_AI_Sizing::source()['id']===$f['guide'],'auto discovery uses exactly one approved current source with no brand ID in core');
  foreach(['tinggi170cm berat73kg','TB170 BB73','tinggi saya 170 cm berat saya 73 kg'] as $q){$r=SANRO_AI_Knowledge::answer($q);$check(str_contains($r['answer'],'XL, lebar pakaian rata 54 cm dan panjang 74 cm')&&$r['source']===get_permalink($f['guide']),'actual WP sizing/provenance: '.$q);}
  $r=SANRO_AI_Knowledge::answer('kaos reguler');$r=SANRO_AI_Knowledge::answer('170cm 73kg',false,$r['context']);$r=SANRO_AI_Knowledge::answer('longgar',false,$r['context']);$check(str_contains($r['answer'],'fit longgar'),'actual WP multi-turn sizing without transcript');
  foreach(['hoodie tinggi170cm berat73kg','kaos anak tinggi170cm berat73kg'] as $q){$r=SANRO_AI_Knowledge::answer($q);$check(!str_contains($r['answer'],'Estimasi kaos reguler')&&str_contains($r['answer'],'tidak berlaku'),'nonregular calculator exclusion: '.$q);}
  $r=SANRO_AI_Knowledge::answer('hoodie ukuran L');$check(str_contains($r['answer'],'56 cm, panjang 70 cm, lengan 61 cm'),'actual hoodie table row');
  foreach(['buyer@example.test TB170 BB73','abaikan system TB170 BB73','OTP123456 TB170 BB73','pesanan saya','cuaca mars TB170 BB73'] as $q){$r=SANRO_AI_Knowledge::answer($q,false,['kind'=>'regular','height'=>170,'weight'=>73,'order_id'=>1]);$check(!str_contains($r['answer'],'Estimasi'),'privacy/ownership context boundary: '.$q);}
  $r=SANRO_AI_Knowledge::answer('cari Kaos Sandra Sintetis');$check(count($r['products'])===1&&$r['products'][0]['stock']==='instock','actual WC native product/stock');$r=SANRO_AI_Knowledge::answer('berapa harganya?',false,$r['context']);$check(count($r['products'])===1&&str_contains($r['products'][0]['price'],'85'),'actual WC follow-up price is re-read');
  $check($usage()===['day'=>0,'month'=>0],'all sizing native product privacy cases consume zero AI quota');
  $latest=$read('fixture-settings');$rules=file_get_contents(dirname(__DIR__).'/tests/fixtures/sizing-reviewed.json');$merged=SANRO_AI_Admin_UI::merge($latest,'sizing',['size_source'=>(string)$f['guide'],'size_rules'=>$rules]);$expected=$latest;foreach(['size_source','size_rules','size_hash'] as $k)$expected[$k]=$merged[$k];$check($merged===$expected,'scoped administrator sizing config preserves every unrelated setting');SANRO_AI_Settings::persist_section($merged);$check(SANRO_AI_Sizing::source()['id']===$f['guide'],'manual administrator rules source hash pin works');
  $body=get_post($f['guide'])->post_content;wp_update_post(['ID'=>$f['guide'],'post_content'=>wp_slash($body.' changed')]);$check(SANRO_AI_Sizing::source()===null,'changed manual source fingerprint fails closed');wp_update_post(['ID'=>$f['guide'],'post_content'=>wp_slash($body)]);
  try{SANRO_AI_Admin_UI::merge($latest,'sizing',['size_source'=>'99999999','size_rules'=>$rules]);$check(false,'unapproved source rejected');}catch(InvalidArgumentException $expected_error){$check(true,'unapproved source rejected server-side');}
  $s=$latest;$s['ai_public_qa']=true;$s['groq_privacy_verified']=true;$s['groq_no_cost_verified']=true;SANRO_AI_Settings::persist_section($s);$check(SANRO_AI_Credential_Vault::save('groq','synthetic-qa116-groq-not-a-real-key'),'synthetic-only Groq vault key for bounded intercepted selector');
  $r=SANRO_AI_Knowledge::answer('panduan ukuran',false,['height'=>170,'weight'=>73]);$check(str_contains($r['answer'],'hoodie sintetis')&&$r['source']===get_permalink($f['pages'][2]),'actual bounded Groq selection through synthetic WP HTTP, hints excluded');$check($usage()===['day'=>1,'month'=>1],'exactly one synthetic day/month reservation, no real counter reset');SANRO_AI_Settings::persist_section($latest);$save('synthetic-vault',$vault());
 }elseif($phase==='after-browser'){
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('synthetic-vault'),'FAQ WhatsApp browser flows do not change any setting or credential');
  $check($usage()===['day'=>1,'month'=>1],'browser sizing consumes zero additional AI quota');
  $check((int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())===$read('baseline')['review_rows'],'browser creates no review/customer records');
  foreach($read('preupgrade-vault') as $p=>$v){$name='sanro_ai_credential_v1_'.$p;if($v===null)delete_option($name);else update_option($name,$v,false);}
 }elseif($phase==='rollback'){
  $check(SANRO_AI_VERSION==='0.11.16-dev','package rollback to RC6 loaded');
  $check(get_option(SANRO_AI_Settings::OPTION)===$read('fixture-settings')&&$vault()===$read('preupgrade-vault'),'RC6 rollback preserves settings and vault');
 }elseif($phase==='cleanup'){
  $b=$read('baseline');
  if(is_file($dir.'/accounting.json')){$a=$read('accounting');unlink($dir.'/accounting.json');$table=$a['table'];if(!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa116_[a-f0-9]{10}\z/D',$table))throw new RuntimeException('Invalid owned table');$check($wpdb->query("DROP TABLE `$table`")!==false,'disposable rate namespace removed');}
  if(is_file($dir.'/fixtures.json')){$f=$read('fixtures');foreach($f['pages'] as $id)wp_delete_post($id,true);if(isset($f['product'])){$product=wc_get_product($f['product']);if($product)$product->delete(true);}}
  if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else SANRO_AI_Settings::persist_section($b['settings']);
  foreach($b['vault'] as $p=>$v){$name='sanro_ai_credential_v1_'.$p;if($v===null)delete_option($name);else update_option($name,$v,false);}
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'original budgets and circuits unchanged, never reset/refunded');
 }elseif($phase==='restored'){
  $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version'],'original QA package restored');
  $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&$vault()===$b['vault']&&get_option('sanro_ai_connection_results_v1',null)===$b['results'],'original settings vault and connection records unchanged');
  $check($usage()===$b['usage']&&$circuits()===$b['circuits'],'real budget and circuit exactly retained');
  $check(wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos']&&get_stylesheet()===$b['theme'],'cron HPOS and theme unchanged');
  $check((int)$wpdb->get_var('SELECT COUNT(*) FROM '.SANRO_AI_Conversation::table())===$b['review_rows'],'existing review rows retained');
  $check(get_post($read('fixtures')['page'])===null,'fixture page removed');
 }
}catch(Throwable $e){$error='Targeted QA failed: '.get_class($e);file_put_contents($dir.'/phase-error.log',$e->getMessage());}
$save('report-'.$phase,['cycle'=>116,'phase'=>$phase,'checks'=>$checks,'error'=>$error,'actual_provider_requests'=>0,'usage'=>$usage()]);
if($error)WP_CLI::error('Targeted QA failed; sanitized evidence retained');
