<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/icons.php';
final class SANRO_AI_Settings {
	const OPTION = 'sanro_ai_settings_v1';
	public static function defaults(): array {
		return array(
			'enabled'            => false,
			'name'               => 'SANRO Assistant',
			'greeting'           => 'Halo! Ada yang bisa kami bantu?',
			'side'               => 'right',
			'size'               => 50,
			'radius'             => 14,
			'offset'             => 15,
			'mobile_offset'      => 15,
			'mobile_side_offset' => 15,
			'color'              => '#1a1a1a',
			'avatar'             => 0,
			'phone'              => '',
			'wa_message'         => 'Halo, saya membutuhkan bantuan.',
			'faq'                => '',
			'kb_pages'           => '',
			'model'              => '',
			'fallback_model'     => '',
			'provider_test'      => false,
			'ai_daily'           => 3,
			'ai_monthly'         => 30,
			'metrics_enabled'    => false,
			'gemini_model'       => '',
			'openai_model'       => '',
			'ai_public_qa'       => false,
			'shipment_verified'  => false,
			'shipment_awb'       => '',
			'shipment_carrier'   => '',
			'shipment_url_key'   => '',
			'shipment_url_host'  => '',
			'conversation_qa'    => false,
			'qa_provider_order'  => 'openrouter',
		) + ( class_exists( 'SANRO_AI_Experience' ) ? SANRO_AI_Experience::defaults() : array() );
	}
	public static function get(): array {
		return array_replace( self::defaults(), (array) get_option( self::OPTION, array() ) ); }
	public static function phone( string $value ): string {
		$v = preg_replace( '/[\s()+.-]/', '', trim( $value ) );
		if ( strpos( $v, '08' ) === 0 ) {
			$v = '62' . substr( $v, 1 );
		}
		return preg_match( '/\A62[1-9][0-9]{7,12}\z/D', $v ) ? $v : '';
	}
	public static function foreground( string $color ): string {
		$hex = sanitize_hex_color( $color );
		if ( ! $hex ) {
			return '#ffffff';
		}
		$hex = substr( $hex, 1 );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$rgb       = array_map( static fn( $v )=>hexdec( $v ) / 255, str_split( $hex, 2 ) );
		$linear    = array_map( static fn( $v )=>$v <= 0.04045 ? $v / 12.92 : ( ( $v + 0.055 ) / 1.055 ) ** 2.4, $rgb );
		$luminance = 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
		$white     = 1.05 / ( $luminance + 0.05 );
		$black     = ( $luminance + 0.05 ) / 0.05;
		return $black > $white ? '#000000' : '#ffffff';
	}
	public static function clean( $input ): array {
		$v = is_array( $input ) ? $input : array();
		$d = self::defaults();
		$s = $d;
		foreach ( array( 'enabled', 'provider_test', 'metrics_enabled', 'ai_public_qa', 'shipment_verified', 'conversation_qa' ) as $k ) {
			$s[ $k ] = ! empty( $v[ $k ] );
		}
		foreach ( array( 'name', 'greeting', 'wa_message' ) as $k ) {
			$s[ $k ] = is_string( $v[ $k ] ?? null ) ? substr( sanitize_text_field( $v[ $k ] ), 0, 500 ) : $d[ $k ];
		}
		$s['side'] = ( $v['side'] ?? '' ) === 'left' ? 'left' : 'right';
		foreach ( array(
			'size'               => array( 40, 72 ),
			'radius'             => array( 0, 36 ),
			'offset'             => array( 8, 80 ),
			'mobile_offset'      => array( 8, 150 ),
			'mobile_side_offset' => array( 8, 80 ),
		) as $k => $range ) {
			$s[ $k ] = max( $range[0], min( $range[1], (int) ( $v[ $k ] ?? $d[ $k ] ) ) );
		}
		$s['color']  = sanitize_hex_color( is_string( $v['color'] ?? null ) ? $v['color'] : '' ) ?: $d['color'];
		$s['avatar'] = absint( $v['avatar'] ?? 0 );
		$s['phone']  = self::phone( is_string( $v['phone'] ?? null ) ? $v['phone'] : '' );
		$s['faq']    = is_string( $v['faq'] ?? null ) ? substr( sanitize_textarea_field( $v['faq'] ), 0, 12000 ) : '';
		$model       = is_string( $v['model'] ?? null ) ? trim( $v['model'] ) : '';
		$kb          = $v['kb_pages'] ?? '';
		if ( is_array( $kb ) ) {
			$kb = implode( ',', array_map( 'absint', array_slice( $kb, 0, 60 ) ) );
		}
		$s['kb_pages']          = implode( ',', SANRO_AI_Knowledge::ids( is_string( $kb ) ? $kb : '' ) );
		$s['ai_daily']          = max( 1, min( 20, (int) ( $v['ai_daily'] ?? 3 ) ) );
		$s['ai_monthly']        = max( 1, min( 100, (int) ( $v['ai_monthly'] ?? 30 ) ) );
		$s['fallback_model']    = SANRO_AI_Usage::free_model( $v['fallback_model'] ?? null ) ? trim( $v['fallback_model'] ) : '';
		$s['model']             = preg_match( '~\A[a-z0-9._-]+/[a-z0-9._-]+:free\z~D', $model ) ? $model : '';
		$gm                     = is_string( $v['gemini_model'] ?? null ) ? trim( $v['gemini_model'] ) : '';
		$s['gemini_model']      = SANRO_AI_Gemini::valid_model( $gm ) ? $gm : '';
		$om                     = is_string( $v['openai_model'] ?? null ) ? trim( $v['openai_model'] ) : '';
		$s['openai_model']      = preg_match( '/\A[a-z0-9][a-z0-9._-]{0,79}\z/iD', $om ) ? $om : '';
		$s['shipment_awb']      = SANRO_AI_Feature_QA::meta_key( $v['shipment_awb'] ?? null, 'awb' );
		$s['shipment_carrier']  = SANRO_AI_Feature_QA::meta_key( $v['shipment_carrier'] ?? null, 'carrier' );
		$s['shipment_url_key']  = SANRO_AI_Feature_QA::meta_key( $v['shipment_url_key'] ?? null, 'url' );
		$s['shipment_url_host'] = SANRO_AI_Tracking_Link::host( $v['shipment_url_host'] ?? null );
		$order                  = $v['qa_provider_order'] ?? '';
		$s['qa_provider_order'] = in_array( $order, array( 'openrouter_gemini', 'openrouter_openai', 'writer_free' ), true ) ? $order : 'openrouter';
		return array_replace( $s, SANRO_AI_Experience::clean( $v ) );
	}
	public static function register(): void {
		register_setting(
			'sanro_ai',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( self::class, 'clean' ),
				'default'           => self::defaults(),
			)
		); }
	public static function menu(): void {
		add_menu_page( 'SANRO AI Assistant', 'SANRO AI', 'manage_options', 'sanro-ai', array( self::class, 'page' ), 'dashicons-format-chat' ); }
	public static function admin_assets(): void {
		$page = $_GET['page'] ?? '';
		if ( ! current_user_can( 'manage_options' ) || ! is_string( $page ) || sanitize_key( wp_unslash( $page ) ) !== 'sanro-ai-settings' ) {
			return;
		}
		wp_enqueue_style( 'sanro-ai-admin-preview', plugins_url( 'assets/admin-preview.css', SANRO_AI_FILE ), array(), SANRO_AI_VERSION );
		wp_enqueue_script( 'sanro-ai-admin-preview', plugins_url( 'assets/admin-preview.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
		wp_enqueue_script( 'sanro-ai-kb-picker', plugins_url( 'assets/admin-kb-picker.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
		wp_localize_script(
			'sanro-ai-kb-picker',
			'SANRO_AI_KB_PICKER',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'sanro_ai_kb_search' ),
			)
		);
	}
	public static function search_kb_pages(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}
		check_ajax_referer( 'sanro_ai_kb_search' );
		$raw   = isset( $_POST['query'] ) ? wp_unslash( $_POST['query'] ) : '';
		$query = SANRO_AI_Input::text( $raw );
		if ( ! is_string( $query ) || strlen( $query ) < 2 ) {
			wp_send_json_success( array( 'pages' => array() ) );
		}
		$ids   = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => 'publish',
				'has_password'           => false,
				's'                      => $query,
				'posts_per_page'         => 20,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'suppress_filters'       => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$pages = array();
		foreach ( array_slice( array_map( 'absint', (array) $ids ), 0, 20 ) as $id ) {
			$title = function_exists( 'get_the_title' ) ? get_the_title( $id ) : '';
			$label = is_string( $title ) && $title !== '' ? self::field_text( $title, 120 ) : '';
			if ( $id > 0 && $label !== '' ) {
				$pages[] = array(
					'id'    => $id,
					'title' => $label,
				);
			}
		}
		wp_send_json_success( array( 'pages' => $pages ) );
	}
	public static function render_toggle( string $option, array $settings, string $key, string $label ): void {
		echo '<p><label><input id="sa-setting-' . esc_attr( $key ) . '" type="checkbox" name="' . esc_attr( $option . '[' . $key . ']' ) . '" value="1" ' . checked( $settings[ $key ] ?? false, true, false ) . '> ' . esc_html( $label ) . '</label></p>';
	}
	public static function render_fields( string $option, array $settings, array $fields ): void {
		foreach ( $fields as $key => $label ) {
			echo '<p><label>' . esc_html( $label ) . '<br><input id="sa-setting-' . esc_attr( $key ) . '" class="regular-text" name="' . esc_attr( $option . '[' . $key . ']' ) . '" value="' . esc_attr( (string) ( $settings[ $key ] ?? '' ) ) . '"></label></p>';
		}
	}
	public static function render_kb_pages( string $option, array $settings ): void {
		$selected  = SANRO_AI_Knowledge::ids( (string) ( $settings['kb_pages'] ?? '' ) );
		$available = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => 'publish',
				'has_password'           => false,
				'posts_per_page'         => 100,
				'fields'                 => 'ids',
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'suppress_filters'       => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$available = array_values( array_unique( array_filter( array_map( 'absint', (array) $available ) ) ) );
		$rows      = array_values( array_unique( array_merge( $selected, $available ) ) );
		echo '<fieldset class="sa-kb-page-picker"><legend>Halaman publik Knowledge Base (maks. 30 dipilih)</legend><p class="description">Pilih halaman publik yang telah ditinjau. Hanya halaman publik tanpa proteksi sandi yang dipakai sebagai sumber.</p><label for="sa-kb-page-search">Cari judul halaman publik</label><br><input id="sa-kb-page-search" type="search" autocomplete="off" maxlength="160"><span id="sa-kb-page-search-status" role="status" aria-live="polite"></span><select id="sa-setting-kb-pages" name="' . esc_attr( $option ) . '[kb_pages][]" multiple size="8" aria-label="Pilih halaman Knowledge Base">';
		foreach ( array_slice( $rows, 0, 130 ) as $id ) {
			$title = function_exists( 'get_the_title' ) ? get_the_title( $id ) : '';
			$label = is_string( $title ) && $title !== '' ? self::field_text( $title, 120 ) : 'Halaman ID ' . $id . ' (tidak tersedia atau tidak publik)';
			echo '<option value="' . (int) $id . '" ' . selected( in_array( $id, $selected, true ), true, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></fieldset>';
	}
	public static function field_text( string $value, int $bytes ): string {
		$value = substr( wp_strip_all_tags( $value ), 0, $bytes );
		while ( $value !== '' && preg_match( '//u', $value ) !== 1 ) {
			$value = substr( $value, 0, -1 );
		}
		return trim( sanitize_text_field( $value ) );
	}
	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		$s = self::get();
		$o = self::OPTION;
		echo '<div class="wrap"><h1>SANRO AI Assistant — Development</h1><p>Widget OFF secara default. AI pelanggan QA default OFF. Guest order hanya untuk QA HTTPS dengan konstanta SANRO_AI_GUEST_QA.</p><form method="post" action="options.php">';
		settings_fields( 'sanro_ai' );
		echo '<h2>Widget dan tampilan</h2>';
		self::render_toggle( $o, $s, 'enabled', 'Aktifkan widget' );
		echo '<p><label>Posisi <select id="sa-setting-side" name="' . esc_attr( $o . '[side]' ) . '"><option value="right" ' . selected( $s['side'], 'right', false ) . '>Kanan</option><option value="left" ' . selected( $s['side'], 'left', false ) . '>Kiri</option></select></label></p>';
		self::render_fields(
			$o,
			$s,
			array(
				'name'               => 'Nama',
				'greeting'           => 'Salam',
				'color'              => 'Warna HEX',
				'avatar'             => 'ID attachment logo',
				'size'               => 'Ukuran launcher',
				'radius'             => 'Radius',
				'offset'             => 'Offset desktop',
				'mobile_offset'      => 'Jarak bawah mobile',
				'mobile_side_offset' => 'Jarak sisi mobile',
			)
		);
		echo '<h2>WhatsApp, FAQ, dan Knowledge Base</h2>';
		self::render_fields(
			$o,
			$s,
			array(
				'phone'      => 'WhatsApp Indonesia',
				'wa_message' => 'Pesan WhatsApp',
			)
		);
		self::render_kb_pages( $o, $s );
		echo '<p><label>FAQ publik (satu baris per pertanyaan | jawaban)<br><textarea rows="6" class="large-text" name="' . esc_attr( $o . '[faq]' ) . '">' . esc_textarea( $s['faq'] ) . '</textarea></label></p>';
		echo '<h2>AI Router — pelanggan tetap terkunci</h2>';
		self::render_toggle( $o, $s, 'provider_test', 'Izinkan uji model (admin saja; gate no-cost wajib)' );
		self::render_toggle( $o, $s, 'ai_public_qa', 'Izinkan pemilih sumber AI setelah seluruh gate provider, privacy, no-cost, consent, dan TLS diverifikasi' );
		self::render_fields(
			$o,
			$s,
			array(
				'model'          => 'OpenRouter model utama (:free)',
				'fallback_model' => 'OpenRouter model cadangan (:free)',
				'gemini_model'   => 'Gemini model (QA saja)',
				'openai_model'   => 'OpenAI-compatible model (QA saja)',
				'ai_daily'       => 'Batas reservasi AI per hari (UTC)',
				'ai_monthly'     => 'Batas reservasi AI per bulan (UTC)',
			)
		);
		echo '<p class="description">Inference publik Knowledge Base tetap terkunci kecuali SANRO_AI_PUBLIC_AI_QA=true, SANRO_AI_OPENROUTER_PRIVACY_VERIFIED=true, SANRO_AI_OPENROUTER_NO_COST_VERIFIED=true, model :free, key valid, widget aktif, dan HTTPS. Status gate saat ini: <strong>' . ( SANRO_AI_Feature_QA::public_ai_ready( $s ) ? 'memenuhi konfigurasi gate' : 'OFF / verifikasi belum lengkap' ) . '</strong>. Pemeriksaan ini tidak mengirim request.</p>';
		echo '<p><label>Urutan provider tes sintetis <select id="sa-setting-qa-provider-order" name="' . esc_attr( $o . '[qa_provider_order]' ) . '"><option value="openrouter" ' . selected( $s['qa_provider_order'], 'openrouter', false ) . '>OpenRouter saja</option><option value="openrouter_gemini" ' . selected( $s['qa_provider_order'], 'openrouter_gemini', false ) . '>OpenRouter lalu Gemini (QA berizin)</option><option value="openrouter_openai" ' . selected( $s['qa_provider_order'], 'openrouter_openai', false ) . '>OpenRouter lalu OpenAI-compatible (injected transport QA)</option><option value="writer_free" ' . selected( $s['qa_provider_order'], 'writer_free', false ) . '>Groq lalu Cloudflare (Writer Free First, synthetic QA)</option></select></label></p><p class="description">OpenAI-compatible QA default OFF; hanya masuk rencana dengan SANRO_AI_OPENAI_QA=true, SANRO_AI_OPENAI_NO_COST_VERIFIED=true, SANRO_AI_OPENAI_PRIVACY_VERIFIED=true, SANRO_AI_OPENAI_KEY, callable SANRO_AI_OPENAI_TRANSPORT, provider test aktif, izin admin, dan model valid. Tidak mengaktifkan inference pelanggan.</p><p>Status gate OpenAI-compatible: <strong>' . ( SANRO_AI_Provider_Plan::openai_ready( $s ) ? 'siap untuk tes sintetis admin' : 'OFF / konfigurasi belum memenuhi gate' ) . '</strong>. Pemeriksaan ini tidak mengirim request.</p>';
		echo '<h2>Privasi dan pelaporan</h2>';
		self::render_fields( $o, $s, array( 'review_days' => 'Retensi review (0 = hapus; 1–90 hari)' ) );
		self::render_toggle( $o, $s, 'metrics_enabled', 'Aktifkan metrik agregat tanpa isi percakapan' );
		self::render_toggle( $o, $s, 'conversation_qa', 'Simpan interaksi KB dengan persetujuan per pertanyaan (QA, retensi wajib)' );
		echo '<h2>Tracking — konfigurasi lokal QA</h2>';
		self::render_toggle( $o, $s, 'shipment_verified', 'Mapping resi sudah diverifikasi admin (memerlukan SANRO_AI_SHIPMENT_QA)' );
		self::render_fields(
			$o,
			$s,
			array(
				'shipment_awb'      => 'Meta key resi terverifikasi',
				'shipment_carrier'  => 'Meta key kurir terverifikasi',
				'shipment_url_key'  => 'Meta key link tracking (opsional)',
				'shipment_url_host' => 'Hostname HTTPS link tracking (opsional)',
			)
		);
		$tracking_limits = SANRO_AI_Tracking_Cache::limits();
		echo '<p class="description">Budget cache tracking: <strong>' . ( $tracking_limits === null ? 'OFF — konstanta QA atau batas harian/bulanan belum valid' : 'QA guards configured' ) . '</strong>' . ( $tracking_limits !== null ? ' Maksimum ' . (int) $tracking_limits[0] . ' reservasi per hari UTC dan ' . (int) $tracking_limits[1] . ' per bulan kalender UTC; batas per pesanan tetap 3 per jam.' : '' ) . ' Tetap memerlukan schema siap, capability admin, dan mapping metadata yang diverifikasi. Tampilan ini tidak membaca pesanan atau memanggil kurir.</p>';
		echo '<p class="description">Jangan menebak metadata AgenWebsite atau kurir. Tidak ada API eksternal yang dikonfigurasi dari pengaturan ini.</p>';
		echo '<h2>Business context dan quick actions</h2>';
		SANRO_AI_Experience::fields( $s, $o );
		$avatar = $s['avatar'] ? wp_get_attachment_image_url( $s['avatar'], 'thumbnail' ) : '';
		echo '<template id="sa-preview-launch-icon">' . SANRO_AI_Icons::svg( 'chat' ) . '</template><section class="sa-admin-preview" aria-labelledby="sa-preview-title"><h2 id="sa-preview-title">Live preview widget</h2><p>Pratinjau lokal mengikuti pengaturan yang belum disimpan. Pratinjau avatar mengikuti gambar tersimpan; ID avatar yang baru diubah terlihat setelah disimpan.</p><div class="sa-admin-preview-controls" role="group" aria-label="Ukuran pratinjau"><button type="button" data-preview-viewport="desktop" aria-pressed="true">Desktop</button><button type="button" data-preview-viewport="mobile" aria-pressed="false">Mobile</button><button type="button" data-preview-toggle aria-expanded="true">Buka / tutup panel</button></div><div class="sa-admin-preview-stage" id="sa-preview-stage" data-viewport="desktop"><span class="sa-admin-preview-store">Pratinjau halaman toko</span><aside class="sa-admin-preview-widget sa-right" id="sa-preview-widget" style="--sa-preview-color:' . esc_attr( $s['color'] ) . ';--sa-preview-size:' . (int) $s['size'] . 'px;--sa-preview-radius:' . (int) $s['radius'] . 'px;--sa-preview-offset:' . (int) $s['offset'] . 'px;--sa-preview-mobile:' . (int) $s['mobile_offset'] . 'px;--sa-preview-mobile-side:' . (int) $s['mobile_side_offset'] . 'px" data-avatar="' . esc_url( $avatar ) . '" data-avatar-id="' . (int) $s['avatar'] . '" aria-label="Pratinjau widget"><button class="sa-admin-preview-launch" type="button" aria-label="Buka bantuan">' . ( $avatar ? '<img src="' . esc_url( $avatar ) . '" alt="">' : SANRO_AI_Icons::svg( 'chat' ) ) . '</button><section class="sa-admin-preview-panel"><header><strong>' . esc_html( $s['name'] ) . '</strong><a class="sa-preview-whatsapp" href="#preview-whatsapp" tabindex="-1" aria-label="WhatsApp" title="WhatsApp">' . SANRO_AI_Icons::svg( 'whatsapp' ) . '</a><span aria-hidden="true">×</span></header><div class="sa-admin-preview-messages"><p>' . esc_html( $s['greeting'] ) . '</p></div><div class="sa-admin-preview-form"><span>' . esc_html( SANRO_AI_Experience::label( $s, 'Tulis pertanyaan…', 'Ask a question…' ) ) . '</span><b>' . esc_html( SANRO_AI_Experience::label( $s, 'Kirim', 'Send' ) ) . '</b></div></section></aside></div><p class="description">Preview tidak mengirim request, memuat data toko, atau mengaktifkan AI.</p></section>';
		submit_button();
		echo '</form><h2>AI Provider — OpenRouter</h2><p>Key server-side: SANRO_AI_OPENROUTER_KEY di wp-config.php. Model harus berakhiran :free; jangan aktifkan sebelum memeriksa ketentuan model dan privasi. Tes hanya mengirim prompt sintetis. Model utama dahulu, cadangan maksimal satu kali. Paid fallback OFF.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sanro_ai_test">';
		wp_nonce_field( 'sanro_ai_test' );
		submit_button( 'Test Connection', 'secondary' );
		echo '</form><h2>Gemini — synthetic QA</h2><p>OFF kecuali SANRO_AI_GEMINI_FREE_QA=true, SANRO_AI_GEMINI_NO_COST_VERIFIED=true, SANRO_AI_GEMINI_PRIVACY_VERIFIED=true, key server-side tersedia dan admin capability aktif. API tidak memiliki hard zero-price request cap; jangan set no-cost verification sebelum biaya nol benar-benar dikonfirmasi. Fallback lintas provider hanya untuk tes sintetis dengan izin SANRO_AI_CROSS_PROVIDER_QA; tidak untuk pelanggan.</p><p>Status gate saat ini: <strong>' . ( SANRO_AI_Gemini::admin_ready( $s ) ? 'siap untuk tes sintetis admin' : 'OFF / konfigurasi belum memenuhi gate' ) . '</strong>. Pemeriksaan ini tidak mengirim request.</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sanro_ai_gemini_test">';
		wp_nonce_field( 'sanro_ai_gemini_test' );
		submit_button( 'Test Gemini', 'secondary' );
		echo '</form><h2>Penggunaan AI — reservasi percobaan (UTC)</h2><p>' . esc_html( (string) SANRO_AI_Usage::count( 'day' ) ) . ' / ' . esc_html( (string) $s['ai_daily'] ) . ' hari ini; ' . esc_html( (string) SANRO_AI_Usage::count( 'month' ) ) . ' / ' . esc_html( (string) $s['ai_monthly'] ) . ' bulan ini. Bukan laporan token aktual atau tagihan provider.</p><h2>Diagnostics</h2>';
		foreach ( array_reverse( (array) get_option( 'sanro_ai_diag', array() ) ) as $event ) {
			if ( is_array( $event ) && isset( $event['time'], $event['event'] ) ) {
				echo '<p>' . esc_html( gmdate( 'Y-m-d H:i:s', (int) $event['time'] ) . ' UTC — ' . $event['event'] ) . '</p>';
			}
		}
		$router_key = defined( 'SANRO_AI_OPENROUTER_KEY' ) ? (string) SANRO_AI_OPENROUTER_KEY : '';
		echo '<p class="description">Writer Free First: kandidat Groq / Cloudflare, transport wajib diinjeksi untuk QA. Default OFF, membutuhkan gate privasi, no-cost, admin, dan cross-provider QA terpisah. Belum diaktifkan untuk pelanggan.</p>';
		$route_preview = SANRO_AI_Provider_Plan::preview( $s, $router_key );
		echo '<h3>Pratinjau urutan provider QA</h3><p>Pratinjau baca-saja; tidak mengirim request atau mengambil reservasi budget.</p>';
		if ( ! $route_preview ) {
			echo '<p>Provider test OFF atau belum ada model yang dapat direncanakan.</p>';
		} else {
			echo '<ol>';
			foreach ( $route_preview as $step ) {
				echo '<li>' . esc_html( $step['provider'] . ' — ' . $step['model'] . ' — ' . ( $step['state'] === 'ready' ? 'siap (belum dites)' : ( $step['state'] === 'circuit_open' ? 'circuit terbuka' : ( $step['state'] === 'verification_missing' ? 'verifikasi privasi/biaya belum lengkap' : 'key tidak tersedia' ) ) ) ) . '</li>';
			}
			echo '</ol>'; }
		echo '</div>';
	}
	public static function faqs(): array {
		$out = array();
		foreach ( preg_split( '/\R/', self::get()['faq'] ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line, 2 ) );
			if ( count( $p ) === 2 && $p[0] !== '' && $p[1] !== '' ) {
				$out[] = array(
					'q' => $p[0],
					'a' => $p[1],
				);
			}
			if ( count( $out ) >= 30 ) {
				break;
			}
		}
		return $out;
	}
	public static function whatsapp(): string {
		$s     = self::get();
		$phone = self::phone( is_string( $s['phone'] ?? null ) ? $s['phone'] : '' );
		if ( $phone === '' ) {
			return '';
		}
		$message = is_string( $s['wa_message'] ?? null ) ? sanitize_text_field( substr( $s['wa_message'], 0, 500 ) ) : self::defaults()['wa_message'];
		return 'https://wa.me/' . $phone . '?text=' . rawurlencode( $message );
	}
}
