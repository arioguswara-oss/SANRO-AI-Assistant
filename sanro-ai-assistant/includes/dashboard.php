<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Dashboard {
	public static function menu(): void {
		add_menu_page( 'SANRO AI Assistant', 'SANRO AI', 'manage_options', 'sanro-ai', array( self::class, 'overview' ), 'dashicons-format-chat' );
		add_submenu_page( 'sanro-ai', 'Dashboard', 'Dashboard', 'manage_options', 'sanro-ai', array( self::class, 'overview' ) );
		add_submenu_page( 'sanro-ai', 'Agent / Widget / Providers', 'Pengaturan', 'manage_options', 'sanro-ai-settings', array( SANRO_AI_Settings::class, 'page' ) );
		add_submenu_page( 'sanro-ai', 'Private Pilot', 'Private Pilot', 'manage_options', 'sanro-ai-private-pilot', array( SANRO_AI_Standalone::class, 'pilot_page' ) );
		add_submenu_page( 'sanro-ai', 'Knowledge Base', 'Knowledge Base', 'manage_options', 'sanro-ai-knowledge', array( self::class, 'knowledge' ) );
		add_submenu_page( 'sanro-ai', 'Actions', 'Actions', 'manage_options', 'sanro-ai-actions', array( self::class, 'actions' ) );
		add_submenu_page( 'sanro-ai', 'Analytics', 'Analytics', 'manage_options', 'sanro-ai-analytics', array( self::class, 'analytics' ) );
		add_submenu_page( 'sanro-ai', 'Conversations', 'Conversations', 'manage_options', 'sanro-ai-review', array( SANRO_AI_Review::class, 'page' ) );
		add_submenu_page( 'sanro-ai', 'License', 'License', 'manage_options', 'sanro-ai-license', array( SANRO_AI_License::class, 'page' ) );
	}
	public static function guard(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		} }
	public static function readiness(): array {
		$s     = SANRO_AI_Settings::get();
		$pages = array_values( array_unique( array_merge( SANRO_AI_Knowledge::ids( $s['kb_pages'] ?? '' ), SANRO_AI_Knowledge_URL::approved() ) ) );
		return array(
			'whatsapp'            => SANRO_AI_Settings::whatsapp() !== '',
			'faq_count'           => count( SANRO_AI_Settings::faqs() ),
			'configured_kb_pages' => count( $pages ),
			'approved_kb_pages'   => count( SANRO_AI_Knowledge::public_page_ids() ),
		);
	}
	public static function source_previews(): array {
		$out = array();
		foreach ( array_slice( SANRO_AI_Knowledge::sources(), 0, 60 ) as $source ) {
			if ( ! is_array( $source ) || ! is_string( $source['title'] ?? null ) || ! is_string( $source['source'] ?? null ) || ! is_string( $source['answer'] ?? null ) ) {
				continue;
			}
			$out[] = array(
				'title'   => $source['title'],
				'source'  => $source['source'],
				'excerpt' => $source['answer'],
			);
		}
		return $out;
	}
	public static function overview(): void {
		self::guard();
		$s = SANRO_AI_Settings::get();
		$r = self::readiness();
		echo '<div class="wrap"><h1>SANRO AI Assistant ' . esc_html( SANRO_AI_VERSION ) . '</h1><p>Development only. AI pemilih sumber QA: ' . ( SANRO_AI_Feature_QA::ranker( $s ) !== null ? 'ON' : 'OFF' ) . '. Public customer AI answer remains gated.</p><p>Widget: ' . ( $s['enabled'] ? 'ON' : 'OFF' ) . '</p><h2>Setup readiness</h2><p>WhatsApp handover: ' . ( $r['whatsapp'] ? 'configured' : 'not configured — set a valid store number before enabling the widget' ) . '</p><p>Manual FAQs: ' . esc_html( (string) $r['faq_count'] ) . '</p><p>Halaman KB: ' . esc_html( (string) $r['approved_kb_pages'] ) . ' publik/tersedia dari ' . esc_html( (string) $r['configured_kb_pages'] ) . ' ID yang dikonfigurasi.</p><p>WooCommerce: ' . ( function_exists( 'wc_get_product' ) ? 'Terdeteksi' : 'Tidak terdeteksi' ) . '</p><p>Guest verification: ' . ( SANRO_AI_Customer::enabled() ? 'QA ON' : 'OFF' ) . '</p><p>Tracking cache: internal QA guard only; OFF without explicit constants and budgets. No courier API is connected. AgenWebsite keys/host remain pending verification; delivery status is never inferred from WooCommerce order status.</p><p>Lisensi: hanya fondasi identitas website; penerbitan dan kebijakan komersial pending Owner.</p><p>Riwayat KB server QA default OFF, membutuhkan persetujuan per pertanyaan dan retensi aktif.</p><p><a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=sanro-ai-settings' ) ) . '">Pengaturan asisten</a></p></div>';
	}
	public static function knowledge( bool $embedded = false ): void {
		self::guard();
		echo '<div class="wrap"><' . ( $embedded ? 'h2' : 'h1' ) . '>Knowledge Base — Import URL</' . ( $embedded ? 'h2' : 'h1' ) . '><p>Masukkan permalink halaman publik website ini, satu URL per baris, maksimal 30. Menyimpan daftar ini berarti menyetujui halaman sebagai sumber. Daftar lama diganti. Konten dibaca langsung dari WordPress tanpa request HTTP.</p>';
		if ( isset( $_GET['imported'], $_GET['rejected'] ) ) {
			echo '<p>Disetujui: ' . esc_html( (string) absint( $_GET['imported'] ) ) . '; ditolak: ' . esc_html( (string) absint( $_GET['rejected'] ) ) . '.</p>';
		}
		echo '<form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_import_urls">';
		wp_nonce_field( 'sanro_ai_import_urls' );
		$urls = array();
		foreach ( SANRO_AI_Knowledge_URL::approved() as $id ) {
			$url = get_permalink( $id );
			if ( is_string( $url ) && SANRO_AI_Knowledge_URL::resolve( $url ) === $id ) {
				$urls[] = $url;
			}
		}
		echo '<textarea name="urls" rows="10" class="large-text">' . esc_textarea( implode( "\n", $urls ) ) . '</textarea>';
		submit_button( 'Simpan sumber URL' );
		echo '</form><h2>Preview sumber aktif</h2><p>Menampilkan cuplikan lokal dari halaman yang saat ini publik dan disetujui. Preview ini tidak mengirim request ke provider atau website eksternal.</p>';
		$previews = self::source_previews();
		if ( ! $previews ) {
			echo '<p>Belum ada halaman publik yang dapat digunakan sebagai sumber.</p>';
		} else {
			echo '<table class="widefat striped"><thead><tr><th>Halaman</th><th>Cuplikan sumber</th></tr></thead><tbody>';
			foreach ( $previews as $item ) {
				echo '<tr><td><a href="' . esc_url( $item['source'] ) . '">' . esc_html( $item['title'] ) . '</a></td><td>' . esc_html( $item['excerpt'] ) . '</td></tr>';
			}
			echo '</tbody></table>'; }
		echo '<p>FAQ manual dan ID halaman juga dapat dikelola di Pengaturan.</p></div>';
	}
	public static function import_urls(): void {
		self::guard();
		check_admin_referer( 'sanro_ai_import_urls' );
		$v = $_POST['urls'] ?? null;
		if ( ! is_string( $v ) || strlen( $v ) > 16384 ) {
			wp_die( 'Input tidak valid.' );
		}
		$r = SANRO_AI_Knowledge_URL::parse( wp_unslash( $v ) );
		update_option( SANRO_AI_Knowledge_URL::OPTION, $r['ids'], false );
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'     => 'sanro-ai-knowledge',
					'imported' => count( $r['ids'] ),
					'rejected' => $r['rejected'],
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
	public static function actions(): void {
		self::guard();
		echo '<div class="wrap"><h1>Native Actions</h1>';
		foreach ( SANRO_AI_Actions::registry() as $name => $action ) {
			echo '<p><strong>' . esc_html( $name ) . '</strong> — ' . esc_html( $action['description'] ) . ' (' . ( $action['public'] ? 'public' : 'internal' ) . ')</p>';
		}
		echo '<p>HTTP Actions eksternal dan mapping resi belum aktif.</p></div>';
	}
	public static function analytics(): void {
		self::guard();
		echo '<div class="wrap"><h1>Analytics — UTC hari ini</h1><p>Metrik agregat server, bukan jumlah pelanggan unik. FAQ lokal pada widget tidak dihitung. Tidak menyimpan pertanyaan, identitas, OTP atau isi percakapan.</p>';
		foreach ( SANRO_AI_Metrics::report() as $name => $count ) {
			echo '<p>' . esc_html( $name ) . ': ' . esc_html( (string) $count ) . '</p>';
		}
		echo '<p>Reservasi percobaan AI hari ini: ' . esc_html( (string) SANRO_AI_Usage::count( 'day' ) ) . '</p></div>';
	}
}
