<?php
defined( 'ABSPATH' ) || exit;
/** Local, source-bound garment guidance. No page JavaScript is ever executed. */
final class SANRO_AI_Sizing {
	const KINDS = array( 'regular', 'hoodie', 'kids', 'oversize', 'long_sleeve' );
	const LABELS = array( 'regular'=>'kaos reguler dewasa', 'hoodie'=>'hoodie/sweater', 'kids'=>'kaos anak', 'oversize'=>'kaos oversize', 'long_sleeve'=>'kaos lengan panjang' );
	public static function number( $v, float $min, float $max ): bool { return ( is_int( $v ) || is_float( $v ) ) && is_finite( (float) $v ) && $v >= $min && $v <= $max; }
	public static function context( $v ): array {
		if ( ! is_array( $v ) || count( $v ) > 5 ) { return array(); }
		$out = array();
		if ( in_array( $v['kind'] ?? '', self::KINDS, true ) ) { $out['kind'] = $v['kind']; }
		if ( in_array( $v['fit'] ?? '', array( 'regular', 'slim', 'loose' ), true ) ) { $out['fit'] = $v['fit']; }
		foreach ( array( 'height'=>array( 30, 250 ), 'weight'=>array( 2, 300 ) ) as $k=>$range ) { if ( self::number( $v[ $k ] ?? null, $range[0], $range[1] ) ) { $out[ $k ] = $v[ $k ]; } }
		return $out;
	}
	public static function validate( $v ): ?array {
		if ( ! is_array( $v ) || ( $v['version'] ?? null ) !== 1 || ! is_array( $v['charts'] ?? null ) || count( $v['charts'] ) < 1 || count( $v['charts'] ) > 5 ) { return null; }
		$out = array( 'version'=>1, 'charts'=>array() );
		foreach ( $v['charts'] as $kind=>$rows ) {
			if ( ! in_array( $kind, self::KINDS, true ) || ! is_array( $rows ) || count( $rows ) < 1 || count( $rows ) > 16 ) { return null; }
			foreach ( $rows as $size=>$row ) {
				if ( ! is_string( $size ) || ! preg_match( '/\A(?:X{0,3}[SML]|[2-5]XL|SS)\z/D', $size ) || ! is_array( $row ) || ! self::number( $row['width'] ?? null, 15, 120 ) || ! self::number( $row['length'] ?? null, 20, 150 ) ) { return null; }
				$out['charts'][ $kind ][ $size ] = array( 'width'=>$row['width'], 'length'=>$row['length'] );
				if ( isset( $row['sleeve'] ) ) { if ( ! self::number( $row['sleeve'], 10, 100 ) ) { return null; } $out['charts'][ $kind ][ $size ]['sleeve'] = $row['sleeve']; }
			}
		}
		if ( isset( $v['calculator'] ) ) {
			$c = $v['calculator'];
			if ( ! is_array( $c ) || ( $c['kind'] ?? '' ) !== 'regular' || ! isset( $out['charts']['regular'] ) || ! in_array( $c['rounding'] ?? '', array( 'floor', 'none' ), true ) ) { return null; }
			foreach ( array( 'height_min'=>array( 100, 200 ), 'height_max'=>array( 150, 250 ), 'weight_min'=>array( 20, 100 ), 'weight_max'=>array( 60, 300 ), 'height_base'=>array( 100, 220 ), 'height_factor'=>array( 0, 2 ) ) as $k=>$range ) { if ( ! self::number( $c[ $k ] ?? null, $range[0], $range[1] ) ) { return null; } }
			if ( $c['height_min'] >= $c['height_max'] || $c['weight_min'] >= $c['weight_max'] || ! is_array( $c['fit'] ?? null ) || array_keys( $c['fit'] ) !== array( 'regular', 'slim', 'loose' ) ) { return null; }
			foreach ( $c['fit'] as $adjust ) { if ( ! self::number( $adjust, -20, 20 ) ) { return null; } }
			if ( ! is_array( $c['bands'] ?? null ) || count( $c['bands'] ) < 2 || count( $c['bands'] ) > 16 ) { return null; }
			$last = -1; $labels = array();
			foreach ( $c['bands'] as $i=>$band ) {
				if ( ! is_array( $band ) || ! is_string( $band['size'] ?? null ) || ! isset( $out['charts']['regular'][ $band['size'] ] ) || in_array( $band['size'], $labels, true ) ) { return null; }
				$labels[] = $band['size']; $upper = $band['below'] ?? null;
				if ( $i === count( $c['bands'] ) - 1 ? $upper !== null : ( ! self::number( $upper, 1, 500 ) || $upper <= $last ) ) { return null; }
				$last = $upper ?? $last;
			}
			$out['calculator'] = array_intersect_key( $c, array_flip( array( 'kind', 'rounding', 'height_min', 'height_max', 'weight_min', 'weight_max', 'height_base', 'height_factor', 'fit', 'bands' ) ) );
		}
		return $out;
	}
	private static function plain( string $s ): string { return trim( html_entity_decode( strip_tags( $s ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ); }
	private static function category( string $s ): ?string {
		$s = strtolower( $s );
		if ( preg_match( '/hoodie|sweater/', $s ) ) { return 'hoodie'; }
		if ( preg_match( '/anak|kids/', $s ) ) { return 'kids'; }
		if ( str_contains( $s, 'oversize' ) ) { return 'oversize'; }
		if ( str_contains( $s, 'lengan panjang' ) ) { return 'long_sleeve'; }
		return preg_match( '/(?:kaos|shirt).*regul[ae]r/', $s ) ? 'regular' : null;
	}
	/** Narrow data importer for the reviewed table/calculator format. Unknown algorithms fail closed. */
	public static function import( string $html ): ?array {
		if ( strlen( $html ) > 200000 ) { return null; }
		$v = array( 'version'=>1, 'charts'=>array() );
		preg_match_all( '~<section\b[^>]*>(.*?)</section>~is', $html, $sections );
		foreach ( array_slice( $sections[1], 0, 20 ) as $section ) {
			if ( ! preg_match( '~<h[23]\b[^>]*>(.*?)</h[23]>~is', $section, $h ) || ! ( $kind = self::category( self::plain( $h[1] ) ) ) || isset( $v['charts'][ $kind ] ) || ! preg_match( '~<tbody\b[^>]*>(.*?)</tbody>~is', $section, $body ) ) { continue; }
			if ( ! preg_match( '~<thead\b[^>]*>(.*?)</thead>~is', $section, $head ) ) { return null; }
			preg_match_all( '~<th\b[^>]*>(.*?)</th>~is', $head[1], $headers ); $headers = array_map( array( self::class, 'plain' ), $headers[1] );
			if ( count( $headers ) < 3 || ! preg_match( '/ukuran|size/i', $headers[0] ) || ! preg_match( '/lebar|width/i', $headers[1] ) || ! preg_match( '/panjang|length/i', $headers[2] ) ) { return null; }
			preg_match_all( '~<tr\b[^>]*>(.*?)</tr>~is', $body[1], $rows );
			foreach ( array_slice( $rows[1], 0, 16 ) as $row ) {
				preg_match_all( '~<t[dh]\b[^>]*>(.*?)</t[dh]>~is', $row, $cells ); $cells = array_map( array( self::class, 'plain' ), $cells[1] );
				if ( count( $cells ) < 3 || ! preg_match( '/\A(?:X{0,3}[SML]|[2-5]XL|SS)\z/D', $cells[0] ) ) { return null; }
				$values = array();
				foreach ( array( 1=>'width', 2=>'length' ) as $i=>$key ) { if ( ! preg_match( '/\A([0-9]+(?:[.,][0-9]+)?)\s*cm\z/iD', $cells[ $i ], $n ) ) { return null; } $values[ $key ] = (float) str_replace( ',', '.', $n[1] ); }
				if ( in_array( $kind, array( 'hoodie', 'long_sleeve' ), true ) && isset( $cells[3], $headers[3] ) && preg_match( '/lengan|sleeve/i', $headers[3] ) && preg_match( '/\A([0-9]+(?:[.,][0-9]+)?)\s*cm\z/iD', $cells[3], $n ) ) { $values['sleeve'] = (float) str_replace( ',', '.', $n[1] ); }
				if ( isset( $v['charts'][ $kind ][ $cells[0] ] ) ) { return null; } $v['charts'][ $kind ][ $cells[0] ] = $values;
			}
		}
		// Parse constants only, never evaluate JavaScript, expressions, remote URLs or callbacks.
		if ( preg_match( '~let score = bb;(.*?)resultBadge\.textContent = size;~s', $html, $m ) ) {
			$code = 'let score = bb;' . $m[1];
			$c = array( 'kind'=>'regular', 'rounding'=>'floor' );
			foreach ( array( 'berat'=>'weight', 'tinggi'=>'height' ) as $id=>$key ) {
				if ( ! preg_match( '~<input\b(?=[^>]*\bid="input-' . $id . '")[^>]*>~i', $html, $input ) || ! preg_match( '/\bmin="([0-9]+)"/', $input[0], $lo ) || ! preg_match( '/\bmax="([0-9]+)"/', $input[0], $hi ) ) { return self::validate( $v ); }
				$c[ $key . '_min' ] = (int) $lo[1]; $c[ $key . '_max' ] = (int) $hi[1];
			}
			$height = '~if\s*\(tb > ([0-9]+)\) score \+= \(tb - \1\) \* ([0-9.]+);~';
			if ( ! preg_match( $height, $code, $h ) || ! preg_match( "~if \\(fit === 'slim'\\) score -= ([0-9.]+);~", $code, $slim ) || ! preg_match( "~if \\(fit === 'oversize'\\) score \\+= ([0-9.]+);~", $code, $loose ) || ! str_contains( $html, 'parseInt(inputBerat.value)' ) || ! str_contains( $html, 'parseInt(inputTinggi.value)' ) ) { return self::validate( $v ); }
			$c['height_base'] = (int) $h[1]; $c['height_factor'] = (float) $h[2]; $c['fit'] = array( 'regular'=>0, 'slim'=>-(float) $slim[1], 'loose'=>(float) $loose[1] );
			preg_match_all( "~if \\(score < ([0-9]+)\\) \\{\\s*size = '([A-Z0-9]+)';~", $code, $bands, PREG_SET_ORDER );
			$c['bands'] = array(); foreach ( $bands as $b ) { $c['bands'][] = array( 'below'=>(int) $b[1], 'size'=>$b[2] === 'XXL' ? '2XL' : $b[2] ); }
			if ( ! preg_match( "~else \\{\\s*size = '([A-Z0-9]+)';[^}]*\\}\\s*\\}\\s*$~s", $code, $end ) ) { return self::validate( $v ); }
			$c['bands'][] = array( 'below'=>null, 'size'=>$end[1] );
			$rest = preg_replace( array( '~let score = bb;~', $height, "~if \\(fit === '(?:slim|oversize)'\\) score (?:-=|\\+=) [0-9.]+;~", '~score < [0-9]+~' ), '', $code );
			if ( preg_match( '/\bscore\b/', $rest ) || count( $bands ) < 1 ) { return self::validate( $v ); }
			$v['calculator'] = $c;
		}
		return self::validate( $v );
	}
	public static function source(): ?array {
		if ( ! function_exists( 'get_post' ) ) { return null; }
		$s = SANRO_AI_Settings::get(); $ids = SANRO_AI_Knowledge::public_page_ids(); $selected = $s['size_source'] ?? 0;
		if ( $selected ) { $ids = in_array( $selected, $ids, true ) ? array( $selected ) : array(); }
		$found = array();
		foreach ( $ids as $id ) {
			$p = get_post( $id ); if ( ! $p || $p->post_status !== 'publish' || $p->post_password !== '' || strlen( $p->post_content ) > 200000 ) { continue; }
			$hash = hash( 'sha256', $p->post_content );
			if ( $selected && ( $s['size_rules'] ?? '' ) !== '' ) {
				if ( ! hash_equals( $s['size_hash'] ?? '', $hash ) ) { return null; }
				$v = self::validate( json_decode( $s['size_rules'], true ) );
			} else { $v = self::import( $p->post_content ); }
			if ( $v ) { $found[] = array( 'id'=>$id, 'hash'=>$hash, 'source'=>get_permalink( $id ), 'rules'=>$v ); }
		}
		return count( $found ) === 1 ? $found[0] : null;
	}
	/** Validate admin-provided structured data and pin it to the current approved source. */
	public static function configuration( array $settings ): array {
		$id = $settings['size_source']; $raw = $settings['size_rules'];
		if ( $id === 0 && $raw === '' ) { $settings['size_hash'] = ''; return $settings; }
		if ( ! in_array( $id, SANRO_AI_Knowledge::public_page_ids(), true ) || ! ( $p = get_post( $id ) ) ) { throw new InvalidArgumentException( 'Pilih sumber ukuran publik yang sudah disetujui di Knowledge Base.' ); }
		if ( $raw !== '' ) { $v = self::validate( json_decode( $raw, true ) ); if ( $v === null ) { throw new InvalidArgumentException( 'Data tabel atau kalkulator ukuran tidak valid.' ); } $settings['size_rules'] = json_encode( $v ); }
		$settings['size_hash'] = hash( 'sha256', $p->post_content ); return $settings;
	}
	public static function answer( string $q, array $hints ): ?array {
		$ctx = self::context( $hints ); $lower = strtolower( $q ); $kind = self::category( $lower );
		if ( ! $kind && preg_match( '/\bkaos\b/', $lower ) && ( trim( $lower ) === 'kaos' || preg_match( '/\b(?:ukuran|size|tinggi|berat|fit)\b/', $lower ) ) && ! preg_match( '/\b(?:harga|stok|cari|katalog|tersedia)\b/', $lower ) ) { $kind = 'regular'; }
		$signal = preg_match( '/\b(?:ukuran|size|tinggi|berat|tb|bb|cm|kg|longgar|standar|slim|pas body)\b/', $lower ) || preg_match( '/[0-9](?:cm|kg)\b|\b(?:tinggi|berat|tb|bb)[0-9]/', $lower );
		if ( ! $signal && ! $kind ) { return null; }
		// Measurements alone never turn an unrelated request into business intent.
		$words = preg_split( '/[^\p{L}]+/u', preg_replace( '/[0-9]+(?:[.,][0-9]+)?/', ' ', $lower ), -1, PREG_SPLIT_NO_EMPTY );
		$allowed = explode( ' ', 'kaos baju pakaian shirt reguler regular dewasa hoodie sweater anak kids oversize lengan panjang tinggi height berat weight badan tb bb cm kg m lb meter ukuran size fit standar standard slim pas body longgar loose lebar width length lingkar keliling dada nyaman s l xl xxl xxxl xs ss sarankan rekomendasi saran sarannya pilih pilihkan memilih untuk dengan dan serta saya aku nya punya pakai pake dipakai ambil yang apa berapa bagaimana gimana kalau kalo jika mohon tolong boleh bisa cocok cocoknya pasnya perlu ingin mau minta dong ya kak kakak min sandra ini itu sekitar estimasi tanya celana jaket dress sepatu bayi kira lebih suka agak sedikit lumayan dong sebaiknya cocokkah rekomendasikan sepertinya cocokkan kira-kira aku biasanya normal enak kebesaran kekecilan panduan tabel' );
		if ( ! is_array( $words ) || array_diff( $words, $allowed ) ) { return null; }

		if ( ! $kind && preg_match( '/\b(?:panduan|tabel)\b/', $lower ) && ! preg_match( '/[0-9]/', $lower ) ) { return null; }
		if ( preg_match( '/\b(?:hoodie|sweater|anak|oversize|lengan panjang)\b/', $lower ) && preg_match( '/\bkaos reguler\b/', $lower ) ) { return array( 'answer'=>'Pilih satu jenis pakaian dahulu: kaos reguler atau jenis lainnya? Tabel ukurannya berbeda.', 'source'=>null, 'context'=>array() ); }
		if ( $kind ) { if ( ( $ctx['kind'] ?? '' ) !== $kind ) { unset( $ctx['fit'] ); } $ctx['kind'] = $kind; }
		if ( preg_match( '/\b(?:longgar|loose)\b/', $lower ) ) { $ctx['fit'] = 'loose'; }
		elseif ( preg_match( '/\b(?:slim|pas body)\b/', $lower ) ) { $ctx['fit'] = 'slim'; }
		elseif ( preg_match( '/\b(?:standar|standard|regular fit)\b/', $lower ) ) { $ctx['fit'] = 'regular'; }
		$bad = false;
		foreach ( array( 'height'=>'(?:tinggi(?: badan)?|tb)', 'weight'=>'(?:berat(?: badan)?|bb)' ) as $key=>$label ) {
			$unit = $key === 'height' ? 'cm' : 'kg';
			if ( preg_match( '/\b(?:lebar|panjang|lengan)\b/', $lower ) && ! preg_match( '/\b(?:tinggi|berat|tb|bb)\b/', $lower ) ) { continue; }
			$pattern = '/(?:\b' . $label . '\s*(?:saya\s*)?(?:sekitar\s*)?[:=]?\s*([0-9]+(?:[.,][0-9]+)?)\s*(cm|kg|m|lb)?\b|\b([0-9]+(?:[.,][0-9]+)?)\s*(' . $unit . ')\b)/i';
			preg_match_all( $pattern, $q, $matches, PREG_SET_ORDER );
			$values = array(); foreach ( $matches as $m ) { $value = (float) str_replace( ',', '.', $m[1] !== '' ? $m[1] : $m[3] ); $u = $m[1] !== '' ? ( $m[2] ?? '' ) : $m[4]; if ( $u !== '' && strtolower( $u ) !== $unit ) { $bad = true; } $values[] = $value; }
			if ( count( array_unique( $values ) ) > 1 ) { $bad = true; } if ( $values ) { $ctx[ $key ] = $values[0]; }
		}
		$source = self::source(); $url = $source['source'] ?? null;
		$reply = static fn( $text, $context = array() )=>array( 'answer'=>$text, 'source'=>$url, 'context'=>$context );
		if ( preg_match( '/\b(?:lingkar|keliling)\b/', $lower ) ) { return $reply( 'Lebar pada tabel adalah lebar pakaian dibentangkan rata, bukan lingkar dada tubuh. Berapa lebar dan panjang pakaian yang nyaman dipakai?', $ctx ); }
		if ( $bad || preg_match( '/(?:^|[\s:,])-\s*[0-9]/', $q ) || preg_match( '/(?:\b(?:tinggi|berat|tb|bb)\s*[:=]?\s*-|\b(?:lb|meter)\b|[0-9]\s*m\b)/i', $q ) ) { return $reply( 'Mohon tulis tinggi dalam cm dan berat dalam kg, masing-masing satu nilai yang jelas.' ); }
		if ( preg_match( '/\b(?:celana|jaket|dress|sepatu|bayi)\b/', $lower ) ) { return $reply( 'Panduan yang tersedia belum menetapkan kalkulator untuk jenis pakaian itu. Gunakan tabel produk tersebut atau konfirmasi ukuran ke CS.' ); }
		if ( ! $source ) { return $reply( 'Panduan ukuran terverifikasi belum tersedia atau perlu diperbarui. Jenis pakaian serta lebar dan panjang pakaian yang nyaman dipakai bisa dikonfirmasi ke WhatsApp CS.' ); }
		if ( ! isset( $ctx['kind'] ) && isset( $ctx['height'], $ctx['weight'] ) ) { $ctx['kind'] = 'regular'; }
		if ( ! isset( $ctx['kind'] ) ) { return $reply( 'Untuk pakaian apa: kaos reguler dewasa, hoodie/sweater, kaos anak, oversize atau lengan panjang?', $ctx ); }
		$kind = $ctx['kind']; $chart = $source['rules']['charts'][ $kind ] ?? array(); $name = self::LABELS[ $kind ];
		if ( ! $chart ) { return $reply( 'Tabel ' . $name . ' belum tersedia pada sumber terverifikasi. Jangan gunakan rumus kaos reguler untuk jenis ini. Silakan konfirmasi ke WhatsApp CS.', $ctx ); }
		$measure = array(); foreach ( array( 'width'=>'lebar', 'length'=>'panjang' ) as $key=>$label ) { if ( preg_match( '/\b' . $label . '(?: pakaian| baju)?\s*[:=]?\s*([0-9]+(?:[.,][0-9]+)?)\s*cm\b/i', $q, $n ) ) { $measure[ $key ] = (float) str_replace( ',', '.', $n[1] ); } }
		if ( count( $measure ) === 2 ) { foreach ( $chart as $label=>$row ) { if ( $row['width'] == $measure['width'] && $row['length'] == $measure['length'] ) { return $reply( 'Pada tabel resmi ' . $name . ', lebar pakaian rata ' . $row['width'] . ' cm dan panjang ' . $row['length'] . ' cm tercantum sebagai ' . $label . '. Ini perbandingan ukuran pakaian, bukan jaminan pas atau stok.', $ctx ); } } return $reply( 'Belum ada kecocokan ukuran pakaian yang persis pada tabel ' . $name . '. Bandingkan tabel resmi atau konfirmasi toleransi ke CS.', $ctx ); }
		$size = null;
		if ( preg_match( '/\b(?:ukuran|size)\s*(XS|SS|S|M|L|XL|XXL|XXXL|[2-5]XL)\b/i', $q, $m ) ) { $size = strtoupper( $m[1] ); if ( $size === 'XXL' && ! isset( $chart['XXL'] ) ) { $size = '2XL'; } }
		if ( $size && isset( $chart[ $size ] ) ) { $row = $chart[ $size ]; return $reply( 'Pada tabel resmi ' . $name . ', ' . $size . ': lebar pakaian rata ' . $row['width'] . ' cm, panjang ' . $row['length'] . ' cm' . ( isset( $row['sleeve'] ) ? ', lengan ' . $row['sleeve'] . ' cm' : '' ) . '. Bandingkan dengan pakaian yang nyaman. Ketersediaan mengikuti produk toko.', $ctx ); }
		if ( $kind !== 'regular' ) { return $reply( 'Untuk ' . $name . ', tinggi dan berat saja belum cukup. Kalkulator kaos reguler tidak berlaku. Berapa lebar dan panjang pakaian yang nyaman dipakai' . ( $kind === 'hoodie' ? ', serta panjang lengannya' : '' ) . '? Bandingkan dengan tabel resmi.', $ctx ); }
		$c = $source['rules']['calculator'] ?? null;
		if ( ! $c ) { return $reply( 'Kalkulator kaos reguler belum terverifikasi. Bandingkan lebar dan panjang pakaian yang nyaman dengan tabel resmi.', $ctx ); }
		foreach ( array( 'height'=>'tinggi (cm)', 'weight'=>'berat (kg)' ) as $key=>$label ) { if ( ! isset( $ctx[ $key ] ) ) { return $reply( 'Untuk estimasi kaos reguler dewasa, berapa ' . $label . ' Anda?', $ctx ); } }
		if ( ! self::number( $ctx['height'], $c['height_min'], $c['height_max'] ) || ! self::number( $ctx['weight'], $c['weight_min'], $c['weight_max'] ) ) { return $reply( 'Rentang kalkulator resmi adalah tinggi ' . $c['height_min'] . '–' . $c['height_max'] . ' cm dan berat ' . $c['weight_min'] . '–' . $c['weight_max'] . ' kg. Di luar rentang ini, bandingkan ukuran pakaian dengan tabel atau tanyakan CS.' ); }
		$fit = $ctx['fit'] ?? 'regular'; $ctx['fit'] = $fit;
		$height = $c['rounding'] === 'floor' ? floor( $ctx['height'] ) : $ctx['height']; $weight = $c['rounding'] === 'floor' ? floor( $ctx['weight'] ) : $ctx['weight'];
		$score = $weight + max( 0, $height - $c['height_base'] ) * $c['height_factor'] + $c['fit'][ $fit ];
		foreach ( $c['bands'] as $b ) { if ( $b['below'] === null || $score < $b['below'] ) { $size = $b['size']; break; } }
		$row = $chart[ $size ];
		return $reply( 'Estimasi kaos reguler dewasa: ' . $size . ', lebar pakaian rata ' . $row['width'] . ' cm dan panjang ' . $row['length'] . ' cm. ' . ( $fit === 'regular' ? 'Dengan asumsi fit standar.' : 'Pilihan fit ' . ( $fit === 'loose' ? 'longgar.' : 'pas body.' ) ) . ' Ini estimasi dari kalkulator sumber resmi, bukan jaminan pas atau ketersediaan stok. Lebar bukan lingkar dada tubuh; bandingkan dengan kaos yang nyaman. Tidak berlaku untuk hoodie, sweater atau anak.' . ( $height != $ctx['height'] || $weight != $ctx['weight'] ? ' Kalkulator membulatkan input ke bawah.' : '' ), $ctx );
	}
}
