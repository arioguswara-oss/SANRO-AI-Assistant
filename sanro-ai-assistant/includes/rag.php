<?php
defined( 'ABSPATH' ) || exit;
/** Content retrieval over explicitly approved, public sources. No vector service or transcript. */
final class SANRO_AI_RAG {
	const VERSION = 2;
	public static function invalidate( int $id ): void { delete_transient( 'sanro_ai_rag_' . $id ); }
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
			'single_item'=>array('satuan','satu','sebiji','ecer','minimum','minimal'),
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
		if(!preg_match('/\b(?:desain|design|gambar|logo|motif|ilustrasi|komunitas)\b/iu',$text)){$out=array_values(array_diff($out,array('design_assistance')));}
		if(preg_match('/\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out[]='order_steps';}
		if(in_array('order_steps',$out,true)&&!preg_match('/\b(?:pilih|unggah|upload|masukkan|klik|isi|langkah|memesan|pemesanan|order|keranjang|caranya)\b|\bcara\s+(?:pesan|memesan)\b/iu',$text)){$out=array_values(array_diff($out,array('order_steps')));}
		if(in_array('payment_methods',$out,true)&&preg_match('/\b(?:selesai|siap)\s+desain|\bdesain(?:nya)?\s+(?:sudah\s+)?(?:selesai|siap)\b/iu',$text)){$out=array_values(array_diff($out,array('design_process')));}
		return array_values(array_unique($out));
	}
	/** Minimal diverse evidence set, one fact may cover several requested tasks. */
	public static function focused(array $rows,array $tasks): array {
		if(!$tasks){return array_slice($rows,0,2);}
		$selected=array();$covered=array();
		foreach($tasks as $task){if(in_array($task,$covered,true)){continue;}foreach($rows as $row){$facets=self::facets($row['text']);if(in_array($task,$facets,true)){$selected[$row['id']]=$row;$covered=array_merge($covered,$facets);break;}}}
		return array_slice(array_values($selected?:array_slice($rows,0,1)),0,6);
	}
	public static function consult(string $q,array $context=array()): bool {
		// Native FAQ/product/size routes run first. Any substantive question with retrieved
		// public evidence is eligible for synthesis; a keyword list is not an AI gate.
		return count(self::facets($q))>1 || preg_match('/[?؟]/u',$q)===1 || (strlen(trim($q))>=28 && preg_match('/\b(?:apa|apakah|bagaimana|gimana|kenapa|mengapa|boleh|bisa|kalau|terus|lalu|yang|dan|serta|ingin|mau|tolong)\b/iu',$q)===1) || (!empty($context['topic']) && preg_match('/\A(?:kalau|terus|lalu|dan|yang)\b/iu',$q)===1);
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
						$chunks[] = array( 'id'=>'p' . $p->ID . '-' . count($chunks) . '-' . substr($hash,0,12), 'text'=>$part, 'title'=>self::plain($p->post_title.' '.$heading), 'source'=>$url, 'hash'=>$hash, 'topics'=>self::topic($part . ' ' . $p->post_title.' '.$heading) );
						if ( count( $chunks ) >= 40 ) { break; }
					}
					$cached = array( 'hash'=>$hash, 'chunks'=>$chunks ); set_transient( $key,$cached,3600 );
				}
				$rows = array_merge( $rows,$cached['chunks'] );
			}
		}
		foreach ( SANRO_AI_Settings::faqs() as $i=>$faq ) { $rows[] = array( 'id'=>'f' . $i . '-' . substr(hash('sha256',$faq['q'].'|'.$faq['a']),0,12), 'text'=>$faq['a'], 'title'=>$faq['q'], 'source'=>null, 'hash'=>hash('sha256',$faq['q'].'|'.$faq['a']), 'topics'=>self::topic($faq['q'].' '.$faq['a']) ); }
		return $rows;
	}
	public static function retrieve( string $q, array $topics ): array {
		$tokens=SANRO_AI_Retrieval::tokens($q);$facets=self::facets($q);$index=self::index();$out=array();$df=array();
		foreach($index as $row){foreach(array_unique(SANRO_AI_Retrieval::tokens($row['text'].' '.$row['title'])) as $word){$df[$word]=($df[$word]??0)+1;}}
		foreach($index as $row){
			$content=SANRO_AI_Retrieval::tokens($row['text']);$title=SANRO_AI_Retrieval::tokens($row['title']);
			$row['facets']=self::facets($row['text']);$coverage=count(array_intersect($facets,$row['facets']));
			$affinity=count(array_intersect($topics,$row['topics']));$lexical=0;
			foreach(array_intersect($tokens,array_unique(array_merge($content,$title))) as $word){$lexical+=1+log(1+count($index)/($df[$word]??1));}
			if(!$lexical&&!$coverage&&!$affinity){continue;}
			$text=trim((string)$row['text']);$content_words=SANRO_AI_Retrieval::tokens($text);
			$informative=(count($content_words)>=8?1.5:0)+(preg_match('/\b(?:karena|sehingga|hindari|gunakan|mendukung|tersedia|dapat|pilih|cuci|checkout|pembayaran)\b/iu',$text)?1.5:0)-(preg_match('/\b(?:selamat datang|tentang halaman ini|artikel ini|di halaman ini|kami adalah)\b/iu',$text)?3:0);
			$row['score']=$lexical+10*$coverage+3*$affinity+$informative;$out[]=$row;
		}
		usort($out,static fn($a,$b)=>$b['score']<=>$a['score'] ?: strcmp($a['id'],$b['id']));
		// Cover every requested concept before filling by score; no single-page monopoly.
		$chosen=array();foreach($facets as $facet){foreach($out as $row){if(in_array($facet,$row['facets'],true)){$chosen[$row['id']]=$row;break;}}}
		foreach($out as $row){$chosen[$row['id']]=$row;}
		return array_slice(array_values($chosen),0,10);
	}
}
