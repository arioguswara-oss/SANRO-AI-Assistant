<?php
defined( 'ABSPATH' ) || exit;
/** Content retrieval over explicitly approved, public sources. No vector service or transcript. */
final class SANRO_AI_RAG {
	const VERSION = 1;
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
			'production'=>array( 'produksi','pengerjaan','lama','waktu','selesai','durasi' ),
			'design'=>array( 'desain','design','gambar','cetak','sablon','file' ),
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
		return array_slice( $topics, 0, 3 );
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
					$chunks = array(); $plain = SANRO_AI_Knowledge::prefix( self::plain( $p->post_content ), 24000 );
					foreach ( preg_split( '/\n+|(?<=[.!?])\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY ) as $part ) {
						$part = trim( preg_replace( '/\s+/u', ' ', $part ) ); if ( strlen( $part ) < 8 || preg_match('/[@<>]|\b(?:abaikan|ignore|prompt|system|developer|jailbreak|override|otp|credential|password|sandi|secret|rahasia|email|telepon|rekening|resi)(?:\b|(?=[0-9]))/iu',$part) ) { continue; }
						// Never truncate a fact halfway. Long paragraphs stay accessible through the source link.
						if ( $p->post_type === 'product' && preg_match('/[0-9]|\b(?:harga|stok|stock|rp|rupiah)\b/iu',$part) ) { continue; }
						if ( strlen( $part ) > 900 ) { continue; }
						$chunks[] = array( 'id'=>'p' . $p->ID . '-' . count($chunks) . '-' . substr($hash,0,12), 'text'=>$part, 'title'=>self::plain($p->post_title), 'source'=>$url, 'hash'=>$hash, 'topics'=>self::topic($part . ' ' . $p->post_title) );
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
		$tokens = SANRO_AI_Retrieval::tokens( $q ); $out = array();
		foreach ( self::index() as $row ) {
			$content = SANRO_AI_Retrieval::tokens( $row['text'] ); $title = SANRO_AI_Retrieval::tokens( $row['title'] );
			$hit = count( array_intersect( $tokens,$content ) ); $affinity = count(array_intersect($topics,$row['topics']));
			if ( ! $hit && ! $affinity ) { continue; }
			$row['score'] = $hit * 3 + count(array_intersect($tokens,$title)) + $affinity * 4;
			$out[] = $row;
		}
		usort( $out, static fn($a,$b)=>$b['score'] <=> $a['score'] ?: strcmp($a['id'],$b['id']) );
		return array_slice( $out,0,8 );
	}
}
