<?php
defined( 'ABSPATH' ) || exit;
/** Content retrieval over explicitly approved, public sources. No vector service or transcript. */
final class SANRO_AI_RAG {
	const VERSION = 5;
	const AUTO_IDS = 'sanro_ai_auto_ids_v1';
	const SITEMAP_CRON = 'sanro_ai_sitemap_discovery';
	const AUTO_POLICY_VERSION = '1';
	public static array $last_retrieval = array();
	public static function invalidate( int $id ): void { delete_transient( 'sanro_ai_rag_' . $id ); self::membership($id); }
	public static function deleted( int $id ): void { delete_transient( 'sanro_ai_rag_' . $id );$ids=get_transient(self::AUTO_IDS);if(is_array($ids)){set_transient(self::AUTO_IDS,array_values(array_diff(array_map('absint',$ids),array($id))),6*HOUR_IN_SECONDS);} }
	public static function selected_types(): array { $s=SANRO_AI_Settings::get();if(empty($s['kb_auto_scope_approved'])||($s['kb_auto_policy_version']??'')!==self::AUTO_POLICY_VERSION){return array();}$types=$s['kb_auto_types']??array();return is_array($types)?array_values(array_intersect(array('page','post','product'),$types)):array(); }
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
		$before=is_array($old['kb_auto_types']??null)?$old['kb_auto_types']:array();$after=is_array($new['kb_auto_types']??null)?$new['kb_auto_types']:array();$policy_changed=($old['kb_auto_policy_version']??'')!==($new['kb_auto_policy_version']??'')||!empty($old['kb_auto_scope_approved'])!==!empty($new['kb_auto_scope_approved']);if($before!==$after||$policy_changed){delete_transient(self::AUTO_IDS);if(self::selected_types()&&!wp_next_scheduled(self::SITEMAP_CRON)){wp_schedule_single_event(time()+30,self::SITEMAP_CRON);}}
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
	/** Preserve WordPress block structure as evidence units; never split a paragraph into orphan sentences. */
	public static function semantic_units( string $html ): array {
		$html=preg_replace('~<(script|style|form|iframe|object|template|noscript)\b[^>]*>.*?</\1\s*>~is','',$html);
		$html=preg_replace('~<!--.*?-->~s','',$html);preg_match_all('~<(h[1-6]|p|ul|ol|table|blockquote)\b[^>]*>.*?</\1\s*>~is',$html,$matches,PREG_SET_ORDER);
		$units=array();$section='';$paragraphs=array();$flush=static function()use(&$units,&$paragraphs,&$section){if($paragraphs){$units[]=array('section'=>$section,'text'=>implode("\n",$paragraphs));$paragraphs=array();}};
		foreach($matches as $match){$tag=strtolower($match[1]);$block=$match[0];if(preg_match('/\Ah[1-6]\z/',$tag)){$flush();$section=self::plain($block);continue;}
			$text=self::plain($block);if($text===''){continue;}
			if(in_array($tag,array('ul','ol','table'),true)){$flush();if(strlen($text)<=1600){$units[]=array('section'=>$section,'text'=>$text);continue;}
				// Oversized tables are divided by complete rows; plain() has retained their header mapping.
				foreach(preg_split('/\n+/u',$text,-1,PREG_SPLIT_NO_EMPTY) as $row){$row=trim($row);if($row!==''){$units[]=array('section'=>$section,'text'=>$row);}}continue;
			}
			if($tag==='p'){$flush();$units[]=array('section'=>$section,'text'=>$text);continue;}
			if($paragraphs&&strlen(implode("\n",$paragraphs))+strlen($text)+1>1100){$flush();}$paragraphs[]=$text;
		}
		$flush();if(!$units){$fallback=self::plain($html);if($fallback!==''){$units[]=array('section'=>'','text'=>SANRO_AI_Knowledge::prefix($fallback,1800));}}
		return $units;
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
			'payment_methods'=>array('bayar','bayarnya','pembayaran','qris','membayar','payment'),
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
			'payment_methods'=>'/\b(?:cara bayar|metode pembayaran|pembayaran digital|bayar pakai|bisa qris|(?:boleh|bisa)\s+transfer|transfer\s+(?:bank|pembayaran|dana))\b/iu',
		);
		foreach($phrases as $id=>$pattern){if(preg_match($pattern,$text)){$out[]=$id;}}
		if(preg_match('/\btransfer\s+panas\b/iu',$text)){$out=array_values(array_diff($out,array('payment_methods')));}
		// A source section that explicitly contrasts two print methods is comparative evidence even without a comparison keyword.
		if(preg_match('/\b(?:dtf.{0,100}sablon\s+manual|sablon\s+manual.{0,100}dtf)\b/iu',$text)){$out[]='print_comparison';}
		if(!preg_match('/\b(?:desain|design|gambar|logo|motif|ilustrasi|komunitas)\b/iu',$text)){$out=array_values(array_diff($out,array('design_assistance')));}
		if(preg_match('/\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out[]='order_steps';}
		if(in_array('order_steps',$out,true)&&!preg_match('/\b(?:pilih|unggah|upload|masukkan|klik|isi|langkah|memesan|pemesanan|order|keranjang|caranya)\b|\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out=array_values(array_diff($out,array('order_steps')));}
		if(preg_match('/\b(?:selesai|siap)\s+desain|\bdesain(?:nya)?\s+(?:sudah\s+)?(?:selesai|siap)\b/iu',$text)){$out=array_values(array_diff($out,array('design_process')));}
		return array_values(array_unique($out));
	}
	/** Separate the buyer's requested task from the topic words used by lexical retrieval. */
	public static function intent_profile(string $text,bool $source=false): array {
		$intents=array();
		if($source){
			if(preg_match('/\b(?:apa itu|pengertian|definisi|cara kerja|transfer panas|disebut sebagai|(?:dtf|teknik|metode).{0,35}\b(?:adalah|merupakan)\b|\b(?:adalah|merupakan)\b.{0,35}\b(?:teknik|metode|proses)\b)\b/iu',$text)){$intents[]='definition';}
			if(preg_match('/\b(?:sablon manual|dibanding|perbandingan|pertimbangan|jumlah kecil|jumlah besar|kelebihan|kekurangan)\b/iu',$text)){$intents[]='comparison';}
			if(preg_match('/\b(?:ketahanan|mudah rusak|retak|mengelupas|pencucian|berkali|awet|tahan cuci)\b/iu',$text)){$intents[]='durability';}
			if(preg_match('/\b(?:desain penuh warna|ilustrasi|gradasi|bahan.{0,30}kompatibel)\b/iu',$text)){$intents[]='design_compatibility';}
			if(preg_match('/\b(?:perawatan|balik kaos|hindari panas|cuci kaos|mencuci)\b/iu',$text)){$intents[]='care';}
			return array_values(array_unique($intents));
		}
		if(preg_match('/\b(?:apa itu|pengertian|yang dimaksud|maksud dari)\b/iu',$text)){$intents[]='definition';}
		if(preg_match('/\b(?:kelebihan|kekurangan|dibanding|bandingkan|perbedaan|lebih baik)\b/iu',$text)){$intents[]='comparison';}
		if(preg_match('/\b(?:sering dicuci|cuci berkali|mudah retak|mengelupas|tahan lama|ketahanan)\b/iu',$text)){$intents[]='durability';}
		if(preg_match('/\b(?:foto|banyak warna|warna-warni|kaos hitam|cocok|ilustrasi)\b/iu',$text)){$intents[]='design_compatibility';}
		if(preg_match('/\b(?:cara merawat|merawat|perawatan|supaya.{0,25}awet|agar.{0,25}awet)\b/iu',$text)){$intents[]='care';}
		if(preg_match('/\b(?:belum punya desain|belum ada desain|dibantu.{0,15}desain|bantu.{0,15}desain)\b/iu',$text)){$intents[]='design_consult';}
		return array_values(array_unique($intents));
	}
	/** Reject facet matches that are only incidental. A complaint about a damaged parcel is not garment-care advice. */
	public static function relevant( string $query, array $row ): bool {
		$qfacets=self::facets($query);$evidence_text=(string)($row['section']??'').' '.(string)($row['text']??'');$rfacets=self::facets($evidence_text);$shared=array_intersect($qfacets,$rfacets);
		$qterms=array_unique(SANRO_AI_Retrieval::tokens($query));$eterms=array_unique(SANRO_AI_Retrieval::tokens($evidence_text));$lexical_hits=count(array_intersect($qterms,$eterms));
		$transactional=preg_match('/\b(?:retur|refund|komplain|keluhan|klaim|resi|paket|barang diterima|pengembalian dana|pesanan.{0,30}(?:rusak|keliru|cacat)|(?:rusak|keliru|cacat).{0,30}pesanan)\b/iu',$evidence_text);
		$transaction_query=in_array('store_policy',$qfacets,true)||preg_match('/\b(?:pesanan saya|barang yang saya terima|klaim|komplain|ajukan retur)\b/iu',$query);
		// Transaction workflow passages are a hard negative for hypothetical product-care consultations.
		if($transactional&&!$transaction_query&&in_array('care_durability',$qfacets,true)){return false;}
		// Relevance is a blended evidence signal; facets are not an answer-acceptance whitelist.
		// A recognized domain facet can be stronger than a token match: suffixes and
		// natural paraphrases may share the same intent while having no identical token.
		return count($shared)>=1||$lexical_hits>=2||(strlen(trim($query))<=24&&count($qfacets)===0&&count(array_intersect(self::topic($query),$row['topics']??array()))>0);
	}
	/** Minimal diverse evidence set, one fact may cover several requested tasks. */
	public static function focused(array $rows,array $tasks,string $query='',array $context=array()): array {
		if(!$rows){return array();}
		// Select evidence per question clause before filling any remaining intent gaps. A
		// multi-question turn can need distinct sources even when its top passage mentions both.
		usort($rows,static fn($a,$b)=>(($b['score']??0)<=>($a['score']??0)) ?: strcmp((string)$a['id'],(string)$b['id']));
		$selected=array();$covered=array();$sourceCount=array();$bytes=0;
		$add=static function(array $row)use(&$selected,&$covered,&$sourceCount,&$bytes):bool{$id=(string)($row['id']??'');$source=(string)($row['source']??'FAQ');$text=(string)($row['text']??'');$facets=self::facets(($row['section']??'').' '.$text);if($id===''||isset($selected[$id])||$text===''||strlen($text)>1800||count($selected)>=5||$bytes+strlen($text)>2000||($sourceCount[$source]??0)>=3){return false;}$selected[$id]=$row;$covered=array_merge($covered,$facets);$bytes+=strlen($text);$sourceCount[$source]=($sourceCount[$source]??0)+1;return true;};
		$matches=static function(array $row,string $clause)use($query,$context):bool{$row_facets=self::facets(($row['section']??'').' '.($row['text']??''));$clause_facets=self::facets($clause);if(array_intersect($clause_facets,$row_facets)||self::relevant($clause,$row)){return true;}$active=self::topic($query,$context);return strlen(trim($query))<=24&&$active&&array_intersect($active,$row['topics']??array())&&array_intersect($clause_facets,$row_facets);};
		$clauses=preg_split('/[?;.!]+/u',$query,-1,PREG_SPLIT_NO_EMPTY);$clauses=array_slice(array_values(array_filter(array_map('trim',$clauses?:array()))),0,6);
		foreach($clauses as $clause){$clause_facets=self::facets($clause);if(!$clause_facets){continue;}$matches_for_clause=array_values(array_filter($rows,static function($row)use($clause,$clause_facets,$matches){return array_intersect($clause_facets,self::facets(($row['section']??'').' '.($row['text']??'')))&&$matches($row,$clause);}));$fresh=array_values(array_filter($matches_for_clause,static fn($row)=>!isset($selected[(string)($row['id']??'')])&&!isset($sourceCount[(string)($row['source']??'FAQ')])));if($fresh){$matches_for_clause=$fresh;}$clause_tokens=SANRO_AI_Retrieval::tokens($clause);usort($matches_for_clause,static function($a,$b)use($clause_tokens){$at=SANRO_AI_Retrieval::tokens(($a['title']??'').' '.($a['section']??'').' '.($a['text']??''));$bt=SANRO_AI_Retrieval::tokens(($b['title']??'').' '.($b['section']??'').' '.($b['text']??''));$ah=count(array_intersect($clause_tokens,$at));$bh=count(array_intersect($clause_tokens,$bt));return $bh<=>$ah ?: (($b['score']??0)<=>($a['score']??0)) ?: strcmp((string)$a['id'],(string)$b['id']);});$added=0;foreach($matches_for_clause as $row){if($add($row)&&++$added>=2){break;}}}
		$needed=array_values(array_unique(array_merge($tasks,self::facets($query))));
		foreach($needed as $task){if(in_array($task,$covered,true)){continue;}foreach($rows as $row){$facets=self::facets(($row['section']??'').' '.($row['text']??''));if(!in_array($task,$facets,true)||($query&&!$matches($row,$query))){continue;}if($add($row)){break;}}}
		// Do not pad the envelope with adjacent passages after all detected needs have
		// evidence. Smaller, intent-complete context is more useful and costs fewer tokens.
		if(!$selected){foreach($rows as $row){if((!$query||self::relevant($query,$row))&&strlen((string)($row['text']??''))<=1800){$selected[$row['id']]=$row;break;}}}
		return array_values($selected);
	}
	public static function consult(string $q,array $context=array()): bool {
		// Native FAQ/product/size routes run first. Any substantive question with retrieved
		// public evidence is eligible for synthesis; a keyword list is not an AI gate.
		return count(self::facets($q))>1 || preg_match('/[?؟]/u',$q)===1 || (strlen(trim($q))>=28 && preg_match('/\b(?:apa|apakah|bagaimana|gimana|kenapa|mengapa|boleh|bisa|kalau|terus|lalu|yang|dan|serta|ingin|mau|tolong)\b/iu',$q)===1) || (!empty($context['topic']) && preg_match('/\A(?:kalau|terus|lalu|dan|yang)\b/iu',$q)===1);
	}
	public static function clarification(array $tasks,string $query=''): string {
		$intents=self::intent_profile($query);
		$comparison=in_array('print_comparison',$tasks,true);$care=in_array('care_durability',$tasks,true);
		if($comparison&&$care){return 'Agar saya jawab tepat, Kakak ingin fokus pada perbedaan hasil cetak atau cara merawat kaos setelah dicuci?';}
		if($care){return 'Kakak ingin mengetahui cara mencuci, atau ketahanan hasil cetaknya?';}
		if($comparison){return 'Kakak ingin membandingkan hasil, kecocokan jumlah pesanan, atau pertimbangan biayanya?';}
		if(in_array('design_assistance',$tasks,true)){return 'Kakak sudah punya gambaran tema, warna, atau tulisan yang ingin dimasukkan ke desain?';}
		if(in_array('payment_methods',$tasks,true)){return 'Kakak ingin mengetahui metode pembayaran yang tersedia saat checkout?';}
		if(in_array('definition',$intents,true)){return 'Kakak ingin tahu cara kerja teknik tersebut atau kecocokannya untuk jenis desain tertentu?';}
		if(in_array('design_compatibility',$intents,true)){return 'Foto dan warna seperti apa yang ingin dicetak, dan apakah Kakak sudah menentukan bahan kaosnya?';}
		if(in_array('design_consult',$intents,true)){return 'Kakak punya tema atau contoh gambar yang ingin dijadikan acuan?';}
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
					$chunks=array();$consumed=0;
					foreach(self::semantic_units($p->post_content) as $unit){$part=trim(preg_replace('/\s+/u',' ',$unit['text']));$section=trim((string)$unit['section']);if(strlen($part)<8||strlen($part)>1800||preg_match('/[@<>]|\b(?:abaikan|ignore|prompt|system|developer|jailbreak|override|otp|credential|password|sandi|secret|rahasia|email|telepon|rekening|resi)(?:\b|(?=[0-9]))/iu',$part.' '.$section)){continue;}
						if($p->post_type==='product'&&preg_match('/[0-9]|\b(?:harga|stok|stock|rp|rupiah)\b/iu',$part)){continue;}$consumed+=strlen($part);if($consumed>24000||count($chunks)>=120){break;}
						$chunks[]=array('id'=>'p'.$p->ID.'-'.count($chunks).'-'.substr($hash,0,12),'text'=>$part,'title'=>self::plain($p->post_title),'section'=>$section,'source'=>$url,'hash'=>$hash,'post_type'=>$p->post_type,'topics'=>self::topic($part.' '.$p->post_title.' '.$section));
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
		$tokens=array_values(array_unique(SANRO_AI_Retrieval::tokens($q)));$facets=self::facets($q);$clauses=preg_split('/[?;.!]+/u',$q,-1,PREG_SPLIT_NO_EMPTY);$clauses=array_slice(array_values(array_filter(array_map('trim',$clauses?:array()))),0,6);$index=self::index();$candidates=array();$df=array();
		foreach($index as $row){foreach(array_unique(SANRO_AI_Retrieval::tokens($row['text'].' '.$row['section'].' '.$row['title'])) as $word){$df[$word]=($df[$word]??0)+1;}}
		$queryIntents=self::intent_profile($q);foreach($index as $row){$bodyTokens=SANRO_AI_Retrieval::tokens($row['text']);$body=array_values(array_unique($bodyTokens));$heading=array_unique(SANRO_AI_Retrieval::tokens($row['section']??''));$title=array_unique(SANRO_AI_Retrieval::tokens($row['title']));$row['facets']=self::facets(($row['section']??'').' '.$row['text']);$row['intent_coverage']=count(array_intersect($facets,$row['facets']));$sourceIntents=self::intent_profile(($row['section']??'').' '.$row['title'].' '.$row['text'],true);$row['intent_matches']=count(array_intersect($queryIntents,$sourceIntents));$row['intent_alignment']=$row['intent_matches']-(count($queryIntents)?0.75*count(array_diff($sourceIntents,$queryIntents)):0);$row['lexical_hits']=count(array_intersect($tokens,array_unique(array_merge($body,$heading,$title))));
			$bm25=0.0;foreach(array_intersect($tokens,$body) as $term){$tf=count(array_filter($bodyTokens,static fn($x)=>$x===$term));$idf=log(1+((count($index)-($df[$term]??0)+0.5)/(($df[$term]??0)+0.5)));$bm25+=$idf*(2.2*$tf)/(1.2+$tf);}
			$bm25+=0.7*count(array_intersect($tokens,$heading))+0.25*count(array_intersect($tokens,$title));$row['lexical_score']=$bm25;
			$bodyCoverage=count(array_intersect($tokens,$body));$boilerplate=(bool)preg_match('/\b(?:baca juga|artikel terkait|selengkapnya|cek juga|kunjungi tautan|pada artikel ini|di artikel ini akan)\b/iu',$row['text']);$row['context_score']=1.5*$row['intent_coverage']+1.25*$row['intent_matches']+1.5*$row['intent_alignment']+0.35*$bodyCoverage+0.65*count(array_intersect($topics,$row['topics']))-($boilerplate?2.0:0.0);
			$row['completeness_score']=min(2.0,count($body)/24)+(preg_match('/\b(?:karena|sehingga|namun|sedangkan|hindari|perawatan|ketahanan|cara|langkah)\b/iu',$row['text'])?0.7:0)+(strlen($row['text'])<90?-0.8:0);
			if(!$row['lexical_hits']&&!$row['intent_coverage']&&!$row['intent_matches']&&!array_intersect($topics,$row['topics'])){continue;}
			$clause_match=false;foreach($clauses as $clause){$semantic_match=array_intersect(self::intent_profile($clause),self::intent_profile(($row['section']??'').' '.$row['title'].' '.$row['text'],true));$facet_match=array_intersect(self::facets($clause),$row['facets']);if($semantic_match||($facet_match&&self::relevant($clause,$row))){$clause_match=true;break;}}
			if(!self::relevant($q,$row)&&!$clause_match&&!(strlen(trim($q))<=24&&array_intersect($topics,$row['topics']))){continue;}$candidates[]=$row;
		}
		if(!$candidates){self::$last_retrieval=array('candidate_count'=>0,'top_score'=>0.0,'source_ids'=>array(),'confidence'=>'none');return array();}
		$ranked=array();foreach(array('lexical_score','context_score','intent_alignment','completeness_score') as $field){$order=$candidates;usort($order,static fn($a,$b)=>$b[$field]<=>$a[$field] ?: strcmp($a['id'],$b['id']));foreach($order as $rank=>$row){$id=$row['id'];$ranked[$id]['row']=$row;$weight=$field==='context_score'?1.5:($field==='intent_alignment'?1.25:($field==='lexical_score'?1.0:0.35));$ranked[$id]['rrf']=($ranked[$id]['rrf']??0)+$weight/(60+$rank+1);}}
		foreach($ranked as &$item){$item['row']['score']=$item['rrf'];$item['row']['source_confidence']=min(1.0,($item['row']['intent_coverage']?0.45:0)+min(0.55,$item['row']['lexical_hits']*0.14));}unset($item);
		$ranked=array_values($ranked);usort($ranked,static fn($a,$b)=>$b['rrf']<=>$a['rrf'] ?: strcmp($a['row']['id'],$b['row']['id']));$chosen=array();$source_count=array();
		// Intent coverage selects evidence across tasks; RRF and a per-source cap retain diversity.
		foreach($facets as $facet){foreach($ranked as $item){$row=$item['row'];$src=$row['source']??'FAQ';if(in_array($facet,$row['facets'],true)&&!isset($chosen[$row['id']])&&($source_count[$src]??0)<3){$chosen[$row['id']]=$row;$source_count[$src]=($source_count[$src]??0)+1;break;}}}
		// Preserve clause-specific evidence as well: a source selected for one clause
		// should not crowd out a second approved source for another clause.
		foreach($clauses as $clause){$clause_facets=self::facets($clause);if(!$clause_facets){continue;}$matches=array_values(array_filter($ranked,static fn($item)=>array_intersect($clause_facets,$item['row']['facets'])&&self::relevant($clause,$item['row'])));$fresh=array_values(array_filter($matches,static fn($item)=>!isset($source_count[$item['row']['source']??'FAQ'])&&!isset($chosen[$item['row']['id']])));if($fresh){$matches=$fresh;}foreach($matches as $item){$row=$item['row'];$src=$row['source']??'FAQ';if(isset($chosen[$row['id']])||($source_count[$src]??0)>=3){continue;}$chosen[$row['id']]=$row;$source_count[$src]=($source_count[$src]??0)+1;break;}}
		foreach($ranked as $item){$row=$item['row'];if(isset($chosen[$row['id']])){continue;}$src=$row['source']??'FAQ';if(($source_count[$src]??0)>=3){continue;}$chosen[$row['id']]=$row;$source_count[$src]=($source_count[$src]??0)+1;if(count($chosen)>=12){break;}}
		$out=array_values($chosen);$top=(float)($out[0]['score']??0);$confidence=($top>0.045&&($out[0]['source_confidence']??0)>=0.5)?'supported':(($top>0.025)?'review':'low');if($confidence==='low'){$out=array();}
		self::$last_retrieval=array('candidate_count'=>count($candidates),'top_score'=>round($top,6),'source_ids'=>array_slice(array_column($out,'id'),0,12),'confidence'=>$confidence);return $out;
	}
}
