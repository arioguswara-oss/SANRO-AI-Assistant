<?php
// Candidate visual fixtures only; no provider credentials or inference.
if (!defined('WP_CLI')||!WP_CLI||DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress') throw new RuntimeException('Existing isolated QA required');
$dir=$args[0]??'';$phase=$args[1]??'';
if (!str_starts_with($dir,'/tmp/sanro-qa92-')||!is_dir($dir)) throw new RuntimeException('Private QA state required');
$save=static fn($n,$v)=>file_put_contents($dir.'/'.$n.'.json',wp_json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
$read=static fn($n)=>json_decode(file_get_contents($dir.'/'.$n.'.json'),true);
$counts=static fn()=>['day'=>SANRO_AI_Usage::count('day'),'month'=>SANRO_AI_Usage::count('month')];
$checks=[];$error=null;
$check=static function($ok,$label)use(&$checks){$checks[]=['check'=>$label,'pass'=>(bool)$ok];if(!$ok)throw new RuntimeException($label);};
try {
    $check(defined('WP_HTTP_BLOCK_EXTERNAL')&&WP_HTTP_BLOCK_EXTERNAL===true&&!defined('WP_ACCESSIBLE_HOSTS'),'external deny remains active; no outbound exception');
    $check(!SANRO_AI_Feature_QA::public_ai_ready(SANRO_AI_Settings::get()),'public inference OFF');
    if($phase==='baseline') {
        $check(SANRO_AI_Schema::verify(),'existing schema reused');
        $save('baseline',['version'=>SANRO_AI_VERSION,'settings'=>get_option(SANRO_AI_Settings::OPTION,null),'blogname'=>get_option('blogname'),'currency'=>get_option('woocommerce_currency'),'cron'=>wp_next_scheduled(SANRO_AI_Conversation::CRON),'hpos'=>get_option('woocommerce_custom_orders_table_enabled'),'usage'=>$counts(),'theme'=>get_stylesheet()]);
    } elseif($phase==='fixtures') {
        $check(SANRO_AI_VERSION==='0.11.3-dev','actual V0.11.2 candidate installed');
        $f=['posts'=>[],'products'=>[],'orders'=>[]];$save('fixtures',$f);
        $page=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Kaoscetak.id — UAT sintetis','post_content'=>'<p>Preview buyer Sandra. Seluruh contoh produk, harga, ukuran dan pesanan pada halaman QA ini bersifat sintetis.</p><p>Buka bantuan di kiri bawah untuk melihat FAQ, panduan ukuran, katalog, dan cek pesanan.</p>']);
        $check(is_int($page)&&$page>0,'synthetic buyer page created');$f['posts'][]=$page;$f['page']=$page;$save('fixtures',$f);
        $kb=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Panduan ukuran sintetis','post_content'=>'Contoh ukuran sintetis: ukuran M memiliki lebar 50 cm dan panjang 70 cm. Ini bukan ukuran produk aktual.']);
        $check(is_int($kb)&&$kb>0,'synthetic approved size guide created');$f['posts'][]=$kb;$save('fixtures',$f);
        $product=new WC_Product_Simple();$product->set_name('Kaos Basic — contoh sintetis');$product->set_status('publish');$product->set_regular_price('85000');$product->set_stock_status('instock');$product->save();$f['products'][]=$product->get_id();$save('fixtures',$f);
        $order=wc_create_order(['customer_id'=>0,'status'=>'processing']);$order->set_billing_email('cycle92@example.test');$order->add_product($product,1);$order->calculate_totals();$order->save();$f['orders'][]=$order->get_id();$f['order']=$order->get_id();$save('fixtures',$f);
        $s=SANRO_AI_Settings::get();
        $s=array_replace($s,['enabled'=>true,'name'=>'Sandra Kaoscetak.id','greeting'=>'Halo! Saya Sandra, asisten Kaoscetak.id. Ada yang bisa saya bantu?','side'=>'left','size'=>50,'radius'=>14,'offset'=>15,'mobile_offset'=>15,'mobile_side_offset'=>15,'color'=>'#1a1a1a','avatar'=>0,'phone'=>'6280000000000','wa_message'=>'Contoh UAT sintetis. Jangan kirim pesan.','faq'=>'Bagaimana cara pesan?|Contoh sintetis: pilih produk, tentukan ukuran, lalu lanjutkan checkout. Hubungi WhatsApp CS untuk bantuan.','kb_pages'=>(string)$kb,'quick_actions'=>'Panduan ukuran|question|Panduan ukuran sintetis','show_faq_buttons'=>true,'visibility'=>'all','ai_public_qa'=>false,'provider_test'=>false,'conversation_qa'=>false,'review_days'=>0]);
        update_option(SANRO_AI_Settings::OPTION,SANRO_AI_Settings::clean($s));update_option('blogname','Kaoscetak.id — QA visual');update_option('woocommerce_currency','IDR');
        $check(SANRO_AI_Settings::get()['name']==='Sandra Kaoscetak.id'&&SANRO_AI_Settings::whatsapp()!=='','native Sandra settings and synthetic header WhatsApp configured');
        $save('preset',['version'=>SANRO_AI_VERSION,'name'=>'Sandra Kaoscetak.id','side'=>'left','size'=>50,'radius'=>14,'offset'=>15,'mobile_offset'=>15,'mobile_side_offset'=>15,'color'=>'#1a1a1a','avatar'=>'native default; approved custom asset unavailable','whatsapp'=>'synthetic destination, no real contact','public_inference'=>false,'theme'=>get_stylesheet()]);
    } elseif($phase==='cleanup') {
        $b=$read('baseline');$f=is_file($dir.'/fixtures.json')?$read('fixtures'):[];
        foreach($f['orders']??[] as $id){$o=wc_get_order($id);if($o)$o->delete(true);global $wpdb;$wpdb->delete(SANRO_AI_Customer::table(),['order_id'=>$id]);}
        foreach($f['products']??[] as $id){$p=wc_get_product($id);if($p)$p->delete(true);}
        foreach($f['posts']??[] as $id)wp_delete_post($id,true);
        if($b['settings']===null)delete_option(SANRO_AI_Settings::OPTION);else update_option(SANRO_AI_Settings::OPTION,$b['settings']);
        update_option('blogname',$b['blogname']);update_option('woocommerce_currency',$b['currency']);
        $check($counts()===$b['usage'],'provider day/month budgets unchanged; no reset');
        $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&get_option('blogname')===$b['blogname']&&get_option('woocommerce_currency')===$b['currency'],'visual settings site title and currency restored');
    } elseif($phase==='restored') {
        $b=$read('baseline');$check(SANRO_AI_VERSION===$b['version']&&SANRO_AI_Schema::verify(),'original QA package and schema restored');
        $check(get_option(SANRO_AI_Settings::OPTION,null)===$b['settings']&&get_option('woocommerce_custom_orders_table_enabled')===$b['hpos']&&wp_next_scheduled(SANRO_AI_Conversation::CRON)===$b['cron'],'settings HPOS and cron unchanged');
        $check($counts()===$b['usage'],'provider budgets retained exactly');
        $check(!SANRO_AI_Feature_QA::enabled('SANRO_AI_GUEST_QA'),'guest fixture gate not persisted');
        $f=$read('fixtures');$removed=true;
        foreach(array_merge($f['posts']??[],$f['products']??[]) as $id)$removed=$removed&&get_post($id)===null;
        foreach($f['orders']??[] as $id)$removed=$removed&&!wc_get_order($id);
        $check($removed,'all run-owned synthetic pages products and orders removed');
    } else throw new RuntimeException('Unknown phase');
}catch(Throwable $e){$error='Visual QA phase failed';}
$save('report-'.$phase,['cycle'=>92,'phase'=>$phase,'checks'=>$checks,'passed'=>count(array_filter($checks,static fn($c)=>$c['pass'])),'error'=>$error]);
if($error)WP_CLI::error('Visual QA failed; private state retained');
