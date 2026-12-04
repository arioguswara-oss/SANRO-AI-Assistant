<?php
defined( 'ABSPATH' ) || exit;
/** Authenticated private execution boundary; never a public REST mode or settings override. */
final class SANRO_AI_Private_Chat {
	public static function authorized(): bool {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() || ! wp_doing_ajax() || ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) { return false; }
		$nonce = $_POST['_ajax_nonce'] ?? null;
		$origin = $_SERVER['HTTP_ORIGIN'] ?? null;
		if ( ! is_string( $nonce ) || ! wp_verify_nonce( wp_unslash( $nonce ), 'sanro_ai_private_pilot' ) || ! is_string( $origin ) || strlen( $origin ) > 2048 || preg_match( '/[\x00-\x20\x7f\\\\]/', $origin ) ) { return false; }
		$p = wp_parse_url( wp_unslash( $origin ) ); $home = wp_parse_url( home_url( '/' ) );
		return is_array( $p ) && is_array( $home ) && ! isset( $p['user'] ) && ! isset( $p['pass'] ) && ! isset( $p['query'] ) && ! isset( $p['fragment'] ) && empty( $p['path'] )
			&& SANRO_AI_Knowledge_URL::origin( $p ) !== '' && SANRO_AI_Knowledge_URL::origin( $p ) === SANRO_AI_Knowledge_URL::origin( $home )
			&& ( $_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin' ) !== 'cross-site';
	}
	public static function provider_reason( array $s, bool $check_usage = true ): string {
		$p = $s['ai_provider'] ?? '';
		if ( ! in_array( $p, array( 'groq', 'openrouter' ), true ) ) { return 'provider'; }
		if ( empty( $s['provider_test'] ) ) { return 'disabled'; }
		if ( ! SANRO_AI_Input::credential( SANRO_AI_Credential_Vault::get( $p ) ) ) { return 'credential'; }
		if ( empty( $s[ $p . '_privacy_verified' ] ) ) { return 'privacy'; }
		if ( empty( $s[ $p . '_no_cost_verified' ] ) ) { return 'cost'; }
		$model = $p === 'groq' ? ( $s['groq_model'] ?? '' ) : ( $s['model'] ?? '' );
		if ( $p === 'groq' ? $model !== SANRO_AI_Groq_Knowledge::MODEL : ! SANRO_AI_Usage::free_model( $model ) ) { return 'model'; }
		if ( get_transient( SANRO_AI_Usage::circuit( $p . ':' . $model ) ) ) { return 'circuit'; }
		if ( ! is_int( $s['ai_daily'] ?? null ) || $s['ai_daily'] < 1 || $s['ai_daily'] > 3 || ! is_int( $s['ai_monthly'] ?? null ) || $s['ai_monthly'] < 1 || $s['ai_monthly'] > 30 ) { return 'budget'; }
		if ( $check_usage && ( SANRO_AI_Usage::count( 'day' ) >= $s['ai_daily'] || SANRO_AI_Usage::count( 'month' ) >= $s['ai_monthly'] ) ) { return 'budget'; }
		return 'ready';
	}
	public static function notice( string $reason ): string {
		$messages = array(
			'ready'=>'AI privat siap dicoba dengan persetujuan untuk satu pertanyaan. Koneksi berhasil belum membuktikan jawaban berbantuan AI.',
			'consent'=>'Belum memakai AI. Centang persetujuan untuk pertanyaan ini bila ingin AI membantu memilih sumber resmi.',
			'native'=>'Jawaban native dari sumber toko; tanpa request AI.',
			'ai'=>'AI membantu memilih sumber resmi; jawaban berasal dari sumber tersebut, bukan teks bebas buatan AI.',
			'scope'=>'Informasi itu belum dapat saya jawab dari sumber resmi toko. Silakan hubungi WhatsApp CS.',
			'ownership'=>'Chat privat tidak membuka data pesanan. Gunakan akun pembelian atau jalur verifikasi pelanggan yang sudah tersedia untuk pesanan, pembayaran, OTP dan resi.',
			'rate'=>'Batas frekuensi AI tercapai. Tunggu sebelum mencoba pertanyaan lain.',
			'failed'=>'Pemilihan sumber AI belum berhasil. Tidak ada retry otomatis. Silakan gunakan sumber toko atau WhatsApp CS.',
			'abstain'=>'AI belum dapat memilih sumber yang sesuai. Saya tidak akan mengarang jawaban. Silakan hubungi WhatsApp CS.',
		);
		return $messages[ $reason ] ?? ( SANRO_AI_Admin_UI::messages()[ $reason ] ?? 'AI privat belum tersedia; jawaban native tetap dapat digunakan.' );
	}
	private static function result( ?string $answer, string $reason, ?string $source = null ): array {
		return array( 'answer'=>$answer ?? SANRO_AI_Experience::refusal( SANRO_AI_Settings::get() ), 'source'=>$source, 'mode'=>$reason === 'ai' ? 'ai' : 'native', 'reason'=>$reason, 'notice'=>self::notice( $reason ), 'whatsapp'=>SANRO_AI_Settings::whatsapp() );
	}
	public static function greeting( string $q ): ?string {
		$v = strtolower( trim( preg_replace( '/[\s.!?,]+/u', ' ', $q ) ) );
		if ( ! preg_match( '/\A(?:halo|hai|hi|hello|assalamualaikum|(?:selamat )?(pagi|siang|sore|malam))(?: (?:kak|kakak|min|admin|sandra))?\z/uD', $v, $m ) ) { return null; }
		$salute = ! empty( $m[1] ) ? 'Selamat ' . $m[1] : 'Halo';
		return $salute . ', Kak! Saya ' . SANRO_AI_Settings::get()['name'] . '. Ada yang bisa saya bantu tentang produk atau informasi toko?';
	}
	/** Same native retrieval, catalogue and source-selection classes as the public assistant. */
	public static function reply( string $query, bool $consent = false, bool $products = false ): array {
		if ( ! self::authorized() ) { return self::result( null, 'scope' ); }
		$q = SANRO_AI_Input::text( $query );
		if ( $q === null || $q === '' ) { return self::result( 'Silakan tulis pertanyaan singkat tentang toko.', 'scope' ); }
		if ( $hello = self::greeting( $q ) ) { return self::result( $hello, 'native' ); }
		// These requests stay wholly local; no order discovery or customer identifiers enter AI.
		if ( preg_match( '/\b(?:pesanan|order|pembayaran|bayar|resi|tracking|otp|rekening)\b/iu', $q ) ) { return self::result( self::notice( 'ownership' ), 'ownership' ); }
		if ( preg_match( '/[0-9@<>\\\\]|\b(?:ignore|abaikan|prompt|system|developer|jailbreak|override|password|sandi|token|secret|rahasia|email|alamat|telepon)\b/iu', $query ) ) { return self::result( null, 'scope' ); }
		if ( preg_match( '/\b(?:whatsapp|cs|layanan pelanggan)\b/iu', $q ) ) { return self::result( 'Saya bisa membantu meneruskan Anda ke WhatsApp layanan pelanggan toko.', 'native' ); }
		$sources = array(); $native = SANRO_AI_Knowledge::native_answer( $q, $sources );
		if ( $native['answer'] !== null ) { return self::result( $native['answer'], 'native', $native['source'] ?? null ); }
		$search = preg_replace( '/\A(?:cari|carikan|harga|stok|produk|katalog)(?:\s+(?:produk|katalog))?\s+/iu', '', $q );
		if ( $products || $search !== $q ) {
			$found = SANRO_AI_Actions::products( $search );
			$r = self::result( ! is_wp_error( $found ) && ! empty( $found['products'] ) ? 'Berikut produk dari katalog WooCommerce toko. Harga dan stok mengikuti data yang tersedia.' : 'Produk yang cocok belum ditemukan. Coba nama produk lain atau hubungi WhatsApp CS.', 'native' );
			$r['products'] = is_wp_error( $found ) ? array() : $found['products']; return $r;
		}
		$s = SANRO_AI_Settings::get();
		if ( ! $consent ) { return self::result( null, 'consent' ); }
		if ( ( $reason = self::provider_reason( $s ) ) !== 'ready' ) { return self::result( null, $reason ); }
		$provider = $s['ai_provider']; $model = $provider === 'groq' ? $s['groq_model'] : $s['model'];
		$state = 'scope'; $attempted = false;
		$router = new SANRO_AI_Router(
			array( array( 'id'=>$provider . ':' . $model, 'select'=>static function( $terms, $titles ) use ( &$state, &$attempted, $provider, $model ) {
				$attempted = true;
				$selection = $provider === 'groq' ? SANRO_AI_Groq_Knowledge::private_select( $terms, $titles ) : ( new SANRO_AI_OpenRouter( $model, SANRO_AI_Credential_Vault::get( $provider ) ) )->rank_source( $terms, $titles );
				$state = $selection === '0' ? 'abstain' : 'failed'; return $selection;
			} ) ),
			static function() use ( $s, &$state ) {
				if ( ! SANRO_AI_Actions::rate( 'groq-kb-global', 'all', 3, 60 ) || ! SANRO_AI_Actions::rate( 'groq-kb-ip', SANRO_AI_Input::peer(), 1, 60 ) ) { $state = 'rate'; return false; }
				if ( ! SANRO_AI_Usage::reserve( $s ) ) { $state = 'budget'; return false; } return true;
			},
			static function( $id ) use ( &$state ) { if ( get_transient( SANRO_AI_Usage::circuit( $id ) ) ) { $state = 'circuit'; return true; } return false; },
			static function( $id ) use ( &$state ) { $state = 'failed'; set_transient( SANRO_AI_Usage::circuit( $id ), 1, 300 ); }
		);
		$ranker = static function( $terms, $titles ) use ( $router ) {
			if ( ! self::authorized() || SANRO_AI_Groq_Knowledge::request_body( $terms, $titles ) === null ) { return null; }
			return $router->select( $terms, $titles, array( 'enabled'=>true, 'privacy'=>true, 'no_cost'=>true, 'consent'=>true ) );
		};
		$r = SANRO_AI_Response::answer( $q, array(), $sources, $ranker );
		return $attempted && $r['answer'] !== null ? self::result( $r['answer'], 'ai', $r['source'] ?? null ) : self::result( null, $state );
	}
	public static function ajax(): void {
		nocache_headers(); header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' );
		if ( ! self::authorized() ) { wp_send_json_error( array( 'message'=>'Chat privat memerlukan administrator, HTTPS, asal website yang sama dan sesi yang valid. Muat ulang halaman.' ), 403 ); }
		if ( ! SANRO_AI_Actions::rate( 'private-chat', (string) get_current_user_id(), 30, 60 ) ) { wp_send_json_error( array( 'message'=>'Terlalu banyak pesan. Tunggu sebentar.' ), 429 ); }
		$raw = isset( $_POST['query'] ) && is_string( $_POST['query'] ) ? wp_unslash( $_POST['query'] ) : null;
		if ( $raw === null || SANRO_AI_Input::text( $raw ) === null ) { wp_send_json_error( array( 'message'=>'Pertanyaan tidak valid; gunakan maksimal 160 karakter.' ), 400 ); }
		wp_send_json_success( self::reply( $raw, ( $_POST['ai_consent'] ?? '' ) === '1', ( $_POST['products'] ?? '' ) === '1' ) );
	}
	public static function assets(): void {
		if ( ! current_user_can( 'manage_options' ) || ( $_GET['page'] ?? '' ) !== 'sanro-ai-private-pilot' || ! is_ssl() ) { return; }
		wp_enqueue_style( 'sanro-ai-private-base', plugins_url( 'assets/widget.css', SANRO_AI_FILE ), array(), SANRO_AI_VERSION );
		wp_enqueue_style( 'sanro-ai-private-chat', plugins_url( 'assets/private-chat.css', SANRO_AI_FILE ), array( 'sanro-ai-private-base' ), SANRO_AI_VERSION );
		wp_enqueue_script( 'sanro-ai-private-chat', plugins_url( 'assets/private-chat.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
		wp_localize_script( 'sanro-ai-private-chat', 'SANRO_AI_PRIVATE', array( 'ajax'=>admin_url( 'admin-ajax.php' ), 'nonce'=>wp_create_nonce( 'sanro_ai_private_pilot' ) ) );
	}
	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Chat privat memerlukan administrator dan HTTPS.', '', array( 'response'=>403 ) ); }
		$s = SANRO_AI_Settings::get(); $wa = SANRO_AI_Settings::whatsapp();
		echo '<div class="wrap sa-private-page"><h1>Chat Privat Sandra</h1><p>Khusus administrator · Widget dan inference publik tidak diaktifkan oleh layar ini.</p><p id="sa-private-ready">' . esc_html( self::notice( self::provider_reason( $s ) ) ) . '</p><p>AI membantu memilih sumber resmi, bukan membuat jawaban bebas. Pesan hanya tampil di sesi halaman ini.</p>';
		$style = '--sa-color:' . ( sanitize_hex_color( $s['color'] ) ?: '#1a1a1a' ) . ';--sa-foreground:' . SANRO_AI_Settings::foreground( $s['color'] );
		echo '<div class="sa-private-stage"><aside id="sanro-ai-widget" class="sa-private" style="' . esc_attr( $style ) . '"><section id="sanro-ai-panel" aria-label="Percakapan privat Sandra"><header><strong>' . esc_html( $s['name'] ) . '</strong>';
		if ( $wa !== '' ) { echo '<a class="sa-whatsapp" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">' . SANRO_AI_Icons::svg( 'whatsapp' ) . '</a>'; }
		echo '</header><div class="sa-content"><div class="sa-messages" role="log" aria-live="polite"><p class="sa-assistant">' . esc_html( $s['greeting'] ) . '</p></div><div class="sa-quick">';
		foreach ( SANRO_AI_Settings::faqs() as $f ) { echo '<button type="button" data-question="' . esc_attr( $f['q'] ) . '">' . esc_html( $f['q'] ) . '</button>'; }
		foreach ( SANRO_AI_Experience::quick( $s ) as $a ) {
			if ( $a['type'] === 'link' ) { echo '<a href="' . esc_url( $a['value'] ) . '">' . esc_html( $a['label'] ) . '</a>'; }
			else { echo '<button type="button" data-question="' . esc_attr( $a['value'] ) . '">' . esc_html( $a['label'] ) . '</button>'; }
		}
		echo '<button type="button" id="sa-private-products">Cari produk</button><button type="button" id="sa-private-clear">Hapus percakapan</button></div></div><label class="sa-private-consent"><input type="checkbox" id="sa-private-consent">Izinkan AI memilih sumber untuk pertanyaan ini saja. Hanya kata kunci yang cocok dan judul halaman publik dikirim; bukan pertanyaan lengkap, chat, isi halaman atau data pesanan.</label><form class="sa-form" id="sa-private-form"><input id="sa-private-query" maxlength="160" required aria-label="Pertanyaan atau nama produk" placeholder="Tulis pertanyaan…" autocomplete="off"><button type="submit">Kirim</button></form><p id="sa-private-notice" role="status">Jawaban native didahulukan.</p><small>Powered by Sanrotech.com · Privat</small></section></aside></div><p>Pesanan, pembayaran, verifikasi OTP dan resi tetap memerlukan jalur verifikasi pelanggan. Chat ini tidak membuka pesanan nyata atau melewati kepemilikan.</p></div>';
	}
}
