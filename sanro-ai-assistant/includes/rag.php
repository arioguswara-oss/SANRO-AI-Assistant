<?php
defined( 'ABSPATH' ) || exit;
/** Content retrieval over explicitly approved, public sources. No vector service or transcript. */
final class SANRO_AI_RAG {
	const VERSION = 3;
	const AUTO_IDS = 'sanro_ai_auto_ids_v1';
	const SITEMAP_CRON = 'sanro_ai_sitemap_discovery';
	public static function invalidate( int $id ): void { delete_transient( 'sanro_ai_rag_' . $id ); self::membership($id); }
	public static function deleted( int $id ): void { delete_transient( 'sanro_ai_rag_' . $id );$ids=get_transient(self::AUTO_IDS);if(is_array($ids)){set_transient(self::AUTO_IDS,array_values(array_diff(array_map('absint',$ids),array($id))),6*HOUR_IN_SECONDS);} }
	public static function selected_types(): array { $types=SANRO_AI_Settings::get()['kb_auto_types']??array();return is_array($types)?array_values(array_intersect(array('page','post','product'),$types)):array(); }
	public static function eligible( $post ): bool {
		if(!$post||!in_array($post->post_type??'',self::selected_types(),true)||($post->post_status??'')!=='publish'||($post->post_password??'')!==''){return false;}
		$path=strtolower((string)wp_parse_url(get_permalink($post->ID),PHP_URL_PATH));
		if(preg_match('~/(?:cart|checkout|my-account|order-pay|order-received|view-order)(?:/|$)~',$path)){return false;}
		if(preg_match('/\b(?:order|pesanan|resi|tracking)\s*(?:#|no\.?|nomor|id)\s*[a-z0-9-]+|\b(?:alamat|email|telepon)\s+(?:pelanggan|penerima)|\b(?:bukti\s+bayar|kode\s+otp|nomor\s+resi)\b/iu',(string)$post->post_title.' '.(string)$post->post_content)){return false;}
		if(($post->post_type??'')==='product'&&(!function_exists('wc_get_product')||!($product=wc_get_product((int)$post->ID))||!$product->is_visible())){return false;}
		return SANRO_AI_Catalog::public_url(get_permalink($post->ID))!=='';
	}
	public static function discover_ids(array $types): array {
		$types=array_values(array_intersect(array('page','post','product'),$types));if(!$types){return array();}
		// Page through the selected public types. This keeps memory bounded without imposing
		// an overall Knowledge Base URL/source limit.
		$ids=array();$urls=array();$offset=0;$batch=200;
		do{$posts=get_posts(array('post_type'=>$types,'post_status'=>'publish','posts_per_page'=>$batch,'offset'=>$offset,'fields'=>'all','has_password'=>false,'no_found_rows'=>true,'suppress_filters'=>true,'update_post_meta_cache'=>false,'update_post_term_cache'=>false));
			foreach((array)$posts as $post){if(!self::eligible($post)){continue;}$id=(int)$post->ID;$url=function_exists('wp_get_canonical_url')?wp_get_canonical_url($id):get_permalink($id);$url=SANRO_AI_Catalog::public_url($url?:get_permalink($id));if($url!==''&&!isset($urls[$url])){$urls[$url]=true;$ids[]=$id;}}
			$offset+=count((array)$posts);
		}while(count((array)$posts)===$batch);
		return $ids;
	}
	public static function auto_ids(): array {
		$types=self::selected_types();if(!$types){return array();}$ids=get_transient(self::AUTO_IDS);if(!is_array($ids)){$ids=self::discover_ids($types);set_transient(self::AUTO_IDS,$ids,6*HOUR_IN_SECONDS);}return array_values(array_filter(array_map('absint',$ids)));
	}
	private static function membership(int $id): void {
		$ids=get_transient(self::AUTO_IDS);if(!is_array($ids)){return;}$post=get_post($id);$ids=array_values(array_diff(array_map('absint',$ids),array($id)));if(self::eligible($post)){$ids[]=$id;}set_transient(self::AUTO_IDS,array_values(array_unique($ids)),6*HOUR_IN_SECONDS);
	}
	public static function settings_updated($old,$new): void {
		$before=is_array($old['kb_auto_types']??null)?$old['kb_auto_types']:array();$after=is_array($new['kb_auto_types']??null)?$new['kb_auto_types']:array();if($before!==$after){delete_transient(self::AUTO_IDS);if($after&&!wp_next_scheduled(self::SITEMAP_CRON)){wp_schedule_single_event(time()+30,self::SITEMAP_CRON);}}
	}
	private static function sitemap_xml(string $body): ?array {
		if(strlen($body)>262144||preg_match('/<!\s*(?:DOCTYPE|ENTITY)/i',$body)){return null;}
		if(!preg_match('/<([a-z0-9_:.-]*(?:sitemapindex|urlset))\b/i',$body,$root)){return null;}
		preg_match_all('~<(?:(?:[a-z0-9_-]+):)?loc\b[^>]*>\s*([^<]{1,2048})\s*</(?:(?:[a-z0-9_-]+):)?loc\s*>~i',$body,$matches);
		$locations=array();foreach($matches[1]??array() as $loc){$value=html_entity_decode(trim($loc),ENT_QUOTES|ENT_XML1,'UTF-8');if(preg_match('//u',$value)&&strlen($value)<=2048){$locations[]=$value;}}
		return array('root'=>strtolower($root[1]),'locations'=>$locations);
	}
	/** One-shot same-origin sitemap assist after an administrator changes approved content types. */
	public static function sitemap_discovery(): void {
		$types=self::selected_types();if(!$types||!function_exists('wp_safe_remote_get')){return;}
		$home=wp_parse_url(home_url('/'));$host=strtolower((string)($home['host']??''));$scheme=strtolower((string)($home['scheme']??''));$port=(int)($home['port']??443);if($host===''||$scheme!=='https'){return;}
		$same_origin=static function($url)use($host,$port){$p=wp_parse_url($url);return strtolower((string)($p['host']??''))===$host&&strtolower((string)($p['scheme']??''))==='https'&&(int)($p['port']??443)===$port;};
		$fetch=static function(string $url)use($same_origin){if(!$same_origin($url)){return null;}$r=wp_safe_remote_get($url,array('timeout'=>3,'redirection'=>0,'sslverify'=>true,'limit_response_size'=>262144,'headers'=>array('Accept'=>'application/xml,text/xml')));if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200){return null;}return self::sitemap_xml((string)wp_remote_retrieve_body($r));};
		$indexes=array(home_url('/wp-sitemap.xml'),home_url('/sitemap_index.xml'));$maps=array();
		foreach($indexes as $index_url){$doc=$fetch($index_url);if(!$doc){continue;}if(strpos($doc['root'],'sitemapindex')===false){$maps[]=$index_url;continue;}foreach($doc['locations'] as $url){$path=strtolower((string)wp_parse_url($url,PHP_URL_PATH));if(preg_match('~(?:wp-sitemap-posts-(?:post|page|product)-\d+|(?:post|page|product)-sitemap\d*)\.xml$~',$path)){$maps[]=$url;if(count($maps)>=12){break;}}}if(count($maps)>=12){break;}}
		$ids=self::auto_ids();$seen=array_flip($ids);$urls=array();$fetched=0;
		foreach(array_slice(array_values(array_unique($maps)),0,12) as $map){$doc=$fetch($map);if(!$doc){continue;}$fetched++;foreach($doc['locations'] as $loc){$url=esc_url_raw(trim($loc));if(!$same_origin($url)){continue;}$canonical=SANRO_AI_Catalog::public_url($url);if($canonical===''){continue;}$urls[$canonical]=true;$id=function_exists('url_to_postid')?absint(url_to_postid($canonical)):0;if(!$id||isset($seen[$id])){continue;}$post=get_post($id);if(self::eligible($post)){$ids[]=$id;$seen[$id]=true;}}}
		if($fetched){set_transient(self::AUTO_IDS,array_values(array_unique($ids)),6*HOUR_IN_SECONDS);}
	}
	public static function plain( string $html ): string {
		$html = preg_replace( '~<(script|style|form|iframe|object|template|noscript)\b[^>]*>.*?</\1\s*>~is', '', $html );
		$html = preg_replace( '~<!--.*?-->~s', '', $html );
		$html = preg_replace_callback('~<table\b[^>]*>(.*?)</table>~is',static function($table){
			preg_match_all('~<tr\b[^>]*>(.*?)</tr>~is',$table[1],$matches);$headers=array();$lines=array();
			foreach($matches[1] as $row){preg_match_all('~<t[dh]\b[^>]*>(.*?)</t[dh]>~is',$row,$cells);$values=array_map(static fn($v)=>trim(wp_strip_all_tags($v)),$cells[1]);
				if(!$headers && stripos($row,'<th')!==false){$headers=$values;continue;}
				$fields=array();foreach($values as $i=>$value){$fields[]=(isset($headers[$i])?$headers[$i].': ':'').$value;}$lines[]=implode(' | ',$fields);
			}return "\n".implode("\n",$lines)."\n";
		},$html);

		$html = preg_replace( '~</(?:p|h[1-6]|li|tr|div|section)>|<br\s*/?>~i', "\n", $html );
		$html = preg_replace( '~</t[dh]>~i', ' | ', $html );
		return trim( html_entity_decode( wp_strip_all_tags( strip_shortcodes( $html ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	}
	public static function topics(): array {
		return array(
			'ordering'=>array( 'pesan','pemesanan','order','satuan','satu','minimal','minimum','memesan','checkout','keranjang','langkah' ),
			'materials'=>array( 'bahan','material','katun','cotton','combed','kain' ),
			'sizing'=>array( 'ukuran','size','lebar','panjang','fit' ),
			'production'=>array( 'produksi','pengerjaan','lama','waktu','durasi' ),
			'design'=>array( 'desain','design','gambar','cetak','sablon','file','dtf','printing','motif','logo','ilustrasi' ),
			'payment'=>array( 'bayar','bayarnya','pembayaran','membayar','qris','transfer','metode','payment' ),
			'care'=>array('cuci','dicuci','mencuci','awet','rusak','luntur','retak','perawatan','ketahanan','tahan','durabilitas'),
			'policy'=>array( 'kebijakan','retur','refund','pengembalian','komplain','garansi' ),
			'catalog'=>array( 'produk','kaos','hoodie','sweater','katalog' ),
		);
	}
	public static function topic( string $q, array $context = array() ): array {
		$words = preg_split( '/[^\p{L}]+/u', strtolower( $q ), -1, PREG_SPLIT_NO_EMPTY ); $topics = array();
		$words = array_merge( $words, array_map( static fn($word)=>preg_replace('/nya\z/u','',$word),$words ) );
		foreach ( self::topics() as $id=>$terms ) { if ( array_intersect( $words, $terms ) ) { $topics[] = $id; } }
		if ( preg_match( '/\btransfer\s+panas\b/iu', $q ) ) { $topics = array_values( array_diff( $topics, array( 'payment' ) ) ); }
		// Catalog nouns do not erase a more specific business intent.
		if ( count( $topics ) > 1 ) { $topics = array_values( array_diff( $topics, array( 'catalog' ) ) ); }
		if ( ! $topics && isset( self::topics()[ $context['topic'] ?? '' ] ) && preg_match( '/\A(?:bagaimana|gimana|terus|lalu|berapa|apakah|boleh|bisa|kalau|yang|dan)\b/iu', trim( $q ) ) ) { $topics[] = $context['topic']; }
		return array_slice( $topics, 0, 6 );
	}
	/** Semantic aliases describe business tasks, never store facts or buyer wording. */
	public static function concepts(): array {
		return array(
			'print_comparison'=>array('kelebihan','perbedaan','dibanding','bandingkan','beda','unggul','sedangkan','perbedaan'),
			'care_durability'=>array('dicuci','mencuci','cuci','awet','rusak','luntur','retak','perawatan','berkali','tahan'),
			'design_assistance'=>array('bantu','dibantu','bantuan','membantu','menyiapkan'),
			'design_process'=>array('desain','design','gambar','logo','motif','ilustrasi','unggah','upload'),
			'single_item'=>array('satuan','sebiji','ecer','minimum','minimal'),
			'order_steps'=>array('caranya','memesan','pemesanan','order','checkout','keranjang','langkah'),
			'payment_methods'=>array('bayar','bayarnya','pembayaran','qris','membayar','transfer','payment'),
			'material_choice'=>array('bahan','material','katun','cotton','combed','kain'),
			'production_time'=>array('produksi','pengerjaan','durasi'),
			'size_guidance'=>array('ukuran','size','tinggi','berat','longgar','fit','tb','bb'),
			'store_policy'=>array('retur','refund','kebijakan','garansi','komplain'),
		);
	}
	public static function facets(string $text): array {
		$words=preg_split('/[^\p{L}]+/u',strtolower($text),-1,PREG_SPLIT_NO_EMPTY);
		$words=array_merge($words,array_map(static fn($v)=>preg_replace('/nya\z/u','',$v),$words));
		$out=array();foreach(self::concepts() as $id=>$terms){if(array_intersect($words,$terms)){$out[]=$id;}}
		// Intent paraphrases widen retrieval without tying routing to a particular customer question.
		$phrases=array(
			'print_comparison'=>'/\b(?:sablon biasa|jenis sablon|keunggulan|kelebihan|lebih bagus|lebih baik|perbandingan|dibandingkan|berbeda)\b/iu',
			'care_durability'=>'/\b(?:tahan lama|tahan cuci|sering dicuci|cuci berulang|mudah rusak|mudah luntur|mudah retak|mengelupas|ketahanan)\b/iu',
			'design_assistance'=>'/\b(?:belum (?:punya|ada) desain|tanpa desain|dibantu (?:buat|bikin|desain)|bantu(?:kan)? desain)\b/iu',
			'single_item'=>'/\b(?:satu dulu|hanya satu|cuma satu|pesan satu|satuan|eceran)\b/iu',
			'order_steps'=>'/\b(?:cara (?:order|pesan|memesan)|setelah desain|langkah pembelian|proses pemesanan)\b/iu',
			'payment_methods'=>'/\b(?:cara bayar|metode pembayaran|pembayaran digital|bayar pakai|bisa (?:qris|transfer))\b/iu',
		);
		foreach($phrases as $id=>$pattern){if(preg_match($pattern,$text)){$out[]=$id;}}
		if(preg_match('/\btransfer\s+panas\b/iu',$text)){$out=array_values(array_diff($out,array('payment_methods')));}
		// A source section that explicitly contrasts two print methods is comparative evidence even without a comparison keyword.
		if(preg_match('/\b(?:dtf.{0,100}sablon\s+manual|sablon\s+manual.{0,100}dtf)\b/iu',$text)){$out[]='print_comparison';}
		if(!preg_match('/\b(?:desain|design|gambar|logo|motif|ilustrasi|komunitas)\b/iu',$text)){$out=array_values(array_diff($out,array('design_assistance')));}
		if(preg_match('/\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out[]='order_steps';}
		if(in_array('order_steps',$out,true)&&!preg_match('/\b(?:pilih|unggah|upload|masukkan|klik|isi|langkah|memesan|pemesanan|order|keranjang|caranya)\b|\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out=array_values(array_diff($out,array('order_steps')));}
		if(in_array('payment_methods',$out,true)&&preg_match('/\b(?:selesai|siap)\s+desain|\bdesain(?:nya)?\s+(?:sudah\s+)?(?:selesai|siap)\b/iu',$text)){$out=array_values(array_diff($out,array('design_process')));}
		return array_values(array_unique($out));
	}
	/** Reject facet matches that are only incidental. A complaint about a damaged parcel is not garment-care advice. */
	public static function relevant( string $query, array $row ): bool {
		$qfacets = self::facets( $query );
		// Document titles establish subject, but cannot make every paragraph in a long article relevant.
		$evidence_text = ( $row['section'] ?? '' ) . ' ' . ( $row['text'] ?? '' );
		$rfacets = self::facets( $evidence_text );
		$shared = array_values( array_intersect( $qfacets, $rfacets ) );
		if ( ! $shared ) { return false; }
		$text = ( $row['title'] ?? '' ) . ' ' . ( $row['text'] ?? '' );
		if ( in_array( 'care_durability', $shared, true ) ) {
			$care_context = preg_match( '/\b(?:kaos|kain|bahan|sablon|cetak|dtf|printing|permukaan|perawatan|cuci|dicuci|gosok|panas|luntur|retak|mengelupas)\b/iu', $evidence_text );
			$transaction_context = preg_match( '/\b(?:retur|refund|komplain|keluhan|klaim|resi|paket|barang diterima|pengembalian dana|pesanan.{0,30}(?:rusak|keliru|cacat)|(?:rusak|keliru|cacat).{0,30}pesanan)\b/iu', $evidence_text );
			if ( ! $care_context || ( $transaction_context && ! in_array( 'store_policy', $qfacets, true ) ) ) { return false; }
		}
		// A print comparison needs product/print evidence, not merely a generic sentence containing "beda".
		if ( in_array( 'print_comparison', $shared, true ) && ! preg_match( '/\b(?:sablon|dtf|screen printing|manual|cetak|printing|transfer film)\b/iu', $evidence_text ) ) { return false; }
		return true;
	}
	/** Minimal diverse evidence set, one fact may cover several requested tasks. */
	public static function focused(array $rows,array $tasks,string $query=''): array {
		if(!$tasks){return array_slice($rows,0,2);}
		$selected=array();$covered=array();
		foreach($tasks as $task){if(in_array($task,$covered,true)){continue;}foreach($rows as $row){$facets=self::facets(($row['section']??'').' '.$row['text']);if(in_array($task,$facets,true)&&(!$query||self::relevant($query,$row))){$selected[$row['id']]=$row;$covered=array_merge($covered,$facets);break;}}}
		return array_slice(array_values($selected),0,6);
	}
	public static function consult(string $q,array $context=array()): bool {
		// Native FAQ/product/size routes run first. Any substantive question with retrieved
		// public evidence is eligible for synthesis; a keyword list is not an AI gate.
		return count(self::facets($q))>1 || preg_match('/[?؟]/u',$q)===1 || (strlen(trim($q))>=28 && preg_match('/\b(?:apa|apakah|bagaimana|gimana|kenapa|mengapa|boleh|bisa|kalau|terus|lalu|yang|dan|serta|ingin|mau|tolong)\b/iu',$q)===1) || (!empty($context['topic']) && preg_match('/\A(?:kalau|terus|lalu|dan|yang)\b/iu',$q)===1);
	}
	public static function clarification(array $tasks): string {
		$comparison=in_array('print_comparison',$tasks,true);$care=in_array('care_durability',$tasks,true);
		if($comparison&&$care){return 'Agar saya jawab tepat, Kakak ingin fokus pada perbedaan hasil cetak atau cara merawat kaos setelah dicuci?';}
		if($care){return 'Kakak ingin mengetahui cara mencuci, atau ketahanan hasil cetaknya?';}
		if($comparison){return 'Kakak ingin membandingkan hasil, kecocokan jumlah pesanan, atau pertimbangan biayanya?';}
		if(in_array('design_assistance',$tasks,true)){return 'Kakak sudah punya gambaran tema, warna, atau tulisan yang ingin dimasukkan ke desain?';}
		if(in_array('payment_methods',$tasks,true)){return 'Kakak ingin mengetahui metode pembayaran yang tersedia saat checkout?';}
		return 'Agar saya bantu dengan tepat, bagian mana yang ingin Kakak ketahui lebih dulu?';
	}
	public static function index(): array {
		$rows = array(); $ids = SANRO_AI_Knowledge::public_page_ids();
		if ( $ids ) {
			$posts = get_posts( array( 'post_type'=>array( 'page','post','product' ), 'post_status'=>'publish','post__in'=>$ids,'posts_per_page'=>count($ids),'has_password'=>false,'orderby'=>'post__in','suppress_filters'=>true ) );
			foreach ( $posts as $p ) {
				if ( ! in_array( (int) $p->ID, $ids, true ) || $p->post_status !== 'publish' || $p->post_password !== '' || ! in_array( $p->post_type, array( 'page','post','product' ), true ) ) { continue; }
				$url = SANRO_AI_Catalog::public_url( get_permalink( $p->ID ) ); if ( $url === '' ) { continue; }
				// Product descriptions require public/catalog visibility, too. Prices and stock never enter this index.
				if ( $p->post_type === 'product' && ( ! function_exists( 'wc_get_product' ) || ! ( $product = wc_get_product( $p->ID ) ) || ! $product->is_visible() ) ) { continue; }
				$hash = hash( 'sha256', self::VERSION . '|' . $p->post_title . '|' . $p->post_content . '|' . $url );
				$key = 'sanro_ai_rag_' . (int) $p->ID; $cached = get_transient( $key );
				if ( ! is_array( $cached ) || ( $cached['hash'] ?? '' ) !== $hash ) {
					$chunks = array(); $heading='';preg_match_all('~<h[1-6]\b[^>]*>(.*?)</h[1-6]>~is',$p->post_content,$heads);$heads=array_map(array(self::class,'plain'),$heads[1]); $plain = SANRO_AI_Knowledge::prefix( self::plain( $p->post_content ), 24000 );
					foreach ( preg_split( '/\n+|(?<=[.!?])\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY ) as $part ) {
						$part = trim( preg_replace( '/\s+/u', ' ', $part ) );if(in_array($part,$heads,true)){$heading=$part;continue;} if ( strlen( $part ) < 8 || preg_match('/[@<>]|\b(?:abaikan|ignore|prompt|system|developer|jailbreak|override|otp|credential|password|sandi|secret|rahasia|email|telepon|rekening|resi)(?:\b|(?=[0-9]))/iu',$part) ) { continue; }
						// Never truncate a fact halfway. Long paragraphs stay accessible through the source link.
						if ( $p->post_type === 'product' && preg_match('/[0-9]|\b(?:harga|stok|stock|rp|rupiah)\b/iu',$part) ) { continue; }
						if ( strlen( $part ) > 900 ) { continue; }
						$chunks[] = array( 'id'=>'p' . $p->ID . '-' . count($chunks) . '-' . substr($hash,0,12), 'text'=>$part, 'title'=>self::plain($p->post_title), 'section'=>$heading, 'source'=>$url, 'hash'=>$hash, 'topics'=>self::topic($part . ' ' . $p->post_title.' '.$heading) );
						if ( count( $chunks ) >= 40 ) { break; }
					}
					$cached = array( 'hash'=>$hash, 'chunks'=>$chunks ); set_transient( $key,$cached,3600 );
				}
				$rows = array_merge( $rows,$cached['chunks'] );
			}
		}
		foreach ( SANRO_AI_Settings::faqs() as $i=>$faq ) { $rows[] = array( 'id'=>'f' . $i . '-' . substr(hash('sha256',$faq['q'].'|'.$faq['a']),0,12), 'text'=>$faq['a'], 'title'=>$faq['q'], 'section'=>$faq['q'], 'source'=>null, 'hash'=>hash('sha256',$faq['q'].'|'.$faq['a']), 'topics'=>self::topic($faq['q'].' '.$faq['a']) ); }
		return $rows;
	}
	public static function retrieve( string $q, array $topics ): array {
		$tokens=SANRO_AI_Retrieval::tokens($q);$facets=self::facets($q);$index=self::index();$out=array();$df=array();
		foreach($index as $row){foreach(array_unique(SANRO_AI_Retrieval::tokens($row['text'].' '.$row['title'])) as $word){$df[$word]=($df[$word]??0)+1;}}
		foreach($index as $row){
			$content=SANRO_AI_Retrieval::tokens($row['text']);$title=SANRO_AI_Retrieval::tokens($row['title']);$section=SANRO_AI_Retrieval::tokens($row['section']??'');
			$row['facets']=self::facets(($row['section']??'').' '.$row['text']);$coverage=count(array_intersect($facets,$row['facets']));
			$affinity=count(array_intersect($topics,$row['topics']));$lexical=0;
			foreach(array_intersect($tokens,array_unique(array_merge($content,$title,$section))) as $word){$lexical+=1+log(1+count($index)/($df[$word]??1));}
			if(!$lexical&&!$coverage&&!$affinity){continue;}
			// Task-aware relevance outranks incidental query-word overlap and is reusable across phrasings.
			$semantic=self::relevant($q,$row);
			if($facets&&!$semantic){continue;}
			$text=trim((string)$row['text']);$content_words=SANRO_AI_Retrieval::tokens($text);
			$informative=(count($content_words)>=8?1.5:0)+(preg_match('/\b(?:karena|sehingga|hindari|gunakan|mendukung|tersedia|dapat|pilih|cuci|checkout|pembayaran)\b/iu',$text)?1.5:0)-(preg_match('/\b(?:selamat datang|tentang halaman ini|artikel ini|di halaman ini|kami adalah)\b/iu',$text)?3:0);
			$section_hits=count(array_intersect($tokens,$section));
			$query_order=SANRO_AI_Retrieval::tokens($q);$content_order=SANRO_AI_Retrieval::tokens($row['text']);$phrase_bonus=0;
			for($i=0;$i<count($query_order)-1;$i++){if(isset($content_order[array_search($query_order[$i],$content_order,true)+1])&&$content_order[array_search($query_order[$i],$content_order,true)+1]===$query_order[$i+1]){$phrase_bonus+=5;}}
			$comparison_pair=preg_match('/\b(?:dtf.{0,100}sablon\s+manual|sablon\s+manual.{0,100}dtf)\b/iu',($row['section']??'').' '.$row['text'])?12:0;
			$row['score']=($semantic?24:0)+10*$coverage+5*$section_hits+3*$affinity+$comparison_pair+$phrase_bonus+$informative;$out[]=$row;
		}
		usort($out,static fn($a,$b)=>$b['score']<=>$a['score'] ?: strcmp($a['id'],$b['id']));
		// Cover every requested concept before filling by score; no single-page monopoly.
		$chosen=array();foreach($facets as $facet){foreach($out as $row){if(in_array($facet,$row['facets'],true)){$chosen[$row['id']]=$row;break;}}}
		foreach($out as $row){$chosen[$row['id']]=$row;}
		return array_slice(array_values($chosen),0,10);
	}
}
