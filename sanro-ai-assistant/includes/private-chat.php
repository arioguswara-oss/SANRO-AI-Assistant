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
	public static function provider_reason( array $s, bool $check_usage = true ): string { return SANRO_AI_Chat::provider_reason( $s, $check_usage, true ); }
	public static function notice( string $reason ): string { return SANRO_AI_Chat::notice( $reason ); }
	public static function greeting( string $q ): ?string { return SANRO_AI_Chat::greeting( $q ); }
	public static function reply( string $query, bool $obsolete_consent = false, bool $products = false, $context = array() ): array { return SANRO_AI_Chat::private_answer( $query, $products, $context ); }
	public static function ajax(): void {
		nocache_headers(); header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' );
		if ( ! self::authorized() ) { wp_send_json_error( array( 'message'=>'Chat privat memerlukan administrator, HTTPS, asal website yang sama dan sesi yang valid. Muat ulang halaman.' ), 403 ); }
		if ( ! SANRO_AI_Actions::rate( 'private-chat', (string) get_current_user_id(), 30, 60 ) ) { wp_send_json_error( array( 'message'=>'Terlalu banyak pesan. Tunggu sebentar.' ), 429 ); }
		$raw = isset( $_POST['query'] ) && is_string( $_POST['query'] ) ? wp_unslash( $_POST['query'] ) : null;
		if ( $raw === null || SANRO_AI_Input::text( $raw ) === null ) { wp_send_json_error( array( 'message'=>'Pertanyaan tidak valid; gunakan maksimal 160 karakter.' ), 400 ); }
		wp_send_json_success( self::reply( $raw, false, ( $_POST['products'] ?? '' ) === '1', isset($_POST['context']) && is_string($_POST['context']) ? json_decode(wp_unslash($_POST['context']),true) : array() ) );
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
		echo '<div class="wrap sa-private-page"><h1>Chat Privat Sandra</h1><p>Khusus administrator · Widget dan inference publik tidak diaktifkan oleh layar ini.</p><details class="sa-private-diagnostics"><summary>Diagnostik administrator</summary><p id="sa-private-ready">' . esc_html( self::notice( self::provider_reason( $s ) ) ) . '</p><p>Kuota hari ini: ' . esc_html( (string) SANRO_AI_Usage::count( 'day' ) ) . ' / ' . (int) $s['ai_daily'] . '. Bulan ini: ' . esc_html( (string) SANRO_AI_Usage::count( 'month' ) ) . ' / ' . (int) $s['ai_monthly'] . '.</p><p id="sa-private-diagnostic">Belum ada pesan pada sesi ini.</p></details>';
		$style = '--sa-color:' . ( sanitize_hex_color( $s['color'] ) ?: '#1a1a1a' ) . ';--sa-foreground:' . SANRO_AI_Settings::foreground( $s['color'] );
		echo '<div class="sa-private-stage"><aside id="sanro-ai-widget" class="sa-private" style="' . esc_attr( $style ) . '"><section id="sanro-ai-panel" aria-label="Percakapan privat Sandra"><header><strong>' . esc_html( $s['name'] ) . '</strong>';
		if ( $wa !== '' ) { echo '<a class="sa-whatsapp" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">' . SANRO_AI_Icons::svg( 'whatsapp' ) . '</a>'; }
		echo '</header><div class="sa-content"><div class="sa-messages" role="log" aria-live="polite"><p class="sa-assistant">' . esc_html( $s['greeting'] ) . '</p></div><div class="sa-quick">';
		foreach ( SANRO_AI_Settings::faqs() as $f ) { echo '<button type="button" data-question="' . esc_attr( $f['q'] ) . '">' . esc_html( $f['q'] ) . '</button>'; }
		foreach ( SANRO_AI_Experience::quick( $s ) as $a ) {
			if ( $a['type'] === 'link' ) { echo '<a href="' . esc_url( $a['value'] ) . '">' . esc_html( $a['label'] ) . '</a>'; }
			else { echo '<button type="button" data-question="' . esc_attr( $a['value'] ) . '">' . esc_html( $a['label'] ) . '</button>'; }
		}
		echo '<button type="button" id="sa-private-products">Cari produk</button><button type="button" id="sa-private-clear">Hapus percakapan</button></div></div><form class="sa-form" id="sa-private-form"><input id="sa-private-query" maxlength="160" required aria-label="Pertanyaan atau nama produk" placeholder="Tulis pertanyaan…" autocomplete="off"><button type="submit">Kirim</button></form><p id="sa-private-notice" role="status">Silakan tulis pertanyaan Anda.</p><small>Jangan kirim data pribadi. · Powered by Sanrotech.com</small></section></aside></div><p>Pesanan, pembayaran, verifikasi OTP dan resi tetap memerlukan jalur verifikasi pelanggan. Chat ini tidak membuka pesanan nyata atau melewati kepemilikan.</p></div>';
	}
}
