<?php
defined( 'ABSPATH' ) || exit;
/** Personal Use administration. Customer presentation and provider transports stay separate. */
final class SANRO_AI_Admin_UI {
	const TEST_OPTION = 'sanro_ai_connection_results_v1';
	public static function sections(): array {
		return array(
			'appearance' => array( 'name', 'greeting', 'side', 'size', 'radius', 'offset', 'mobile_offset', 'mobile_side_offset', 'color', 'avatar', 'language', 'tone' ),
			'ai' => array( 'ai_provider', 'ai_fallback', 'provider_test', 'ai_private_enabled', 'ai_public_qa', 'ai_customer_consent_required', 'ai_query_sharing_approved', 'ai_daily', 'ai_monthly' ),
			'behavior' => array( 'ai_generate','ai_claim_verifier','ai_claim_verifier_contract_approved','ai_instructions','ai_role','ai_style','ai_temperature','ai_max_chars','ai_session_context','ai_unknown','ai_clarify' ),
			'quota' => array( 'ai_quota_verified','ai_account_rpm','ai_account_rpd','ai_account_tpm','ai_account_tpd','ai_rpm','ai_daily','ai_monthly','ai_tpm','ai_tpd' ),
			'groq' => array( 'groq_model', 'groq_privacy_verified', 'groq_no_cost_verified' ),
			'openrouter' => array( 'model', 'fallback_model', 'openrouter_privacy_verified', 'openrouter_no_cost_verified' ),
			'knowledge' => array( 'faq', 'kb_pages', 'kb_auto_types', 'kb_auto_scope_approved', 'kb_auto_policy_version', 'show_faq_buttons', 'refusal' ),
			'sizing' => array( 'size_source', 'size_rules', 'size_hash' ),
			'actions' => array( 'quick_actions' ),
			'orders' => array( 'guest_verification', 'order_lookup' ),
			'whatsapp' => array( 'phone', 'wa_message' ),
			'review' => array( 'review_days' ),
			'advanced' => array( 'enabled', 'metrics_enabled', 'conversation_qa', 'qa_provider_order', 'visibility', 'visible_pages', 'shipment_verified', 'shipment_awb', 'shipment_carrier', 'shipment_url_key', 'shipment_url_host', 'gemini_model', 'openai_model' ),
		);
	}
	public static function navigation(): array {
		return array( 'sanro-ai'=>'Dashboard', 'sanro-ai-settings'=>'Asisten Saya', 'sanro-ai-knowledge'=>'Pengetahuan Toko', 'sanro-ai-review'=>'Percakapan', 'sanro-ai-advanced'=>'Pengaturan' );
	}
	public static function pages(): array {
		// Keep every historical page slug working for bookmarks and saved admin URLs.
		return self::navigation() + array( 'sanro-ai-providers'=>'Hubungkan AI', 'sanro-ai-integrations'=>'Integrasi Toko', 'sanro-ai-behavior'=>'Instruksi & Perilaku AI', 'sanro-ai-actions'=>'Quick Actions', 'sanro-ai-orders'=>'Pesanan & Tracking', 'sanro-ai-whatsapp'=>'WhatsApp' );
	}
	public static function active_group( string $page ): string {
		if ( isset( self::navigation()[ $page ] ) ) { return $page; }
		return array( 'sanro-ai-behavior'=>'sanro-ai-settings', 'sanro-ai-whatsapp'=>'sanro-ai-settings', 'sanro-ai-actions'=>'sanro-ai-knowledge', 'sanro-ai-providers'=>'sanro-ai-advanced', 'sanro-ai-integrations'=>'sanro-ai-advanced', 'sanro-ai-orders'=>'sanro-ai-advanced' )[ $page ] ?? 'sanro-ai';
	}
	public static function menu(): void {
		add_menu_page( 'SANRO AI Assistant', 'SANRO AI', 'manage_options', 'sanro-ai', array( self::class, 'page' ), 'dashicons-format-chat' );
		foreach ( self::navigation() as $slug => $label ) { add_submenu_page( 'sanro-ai', $label, $label, 'manage_options', $slug, array( self::class, 'page' ) ); }
		// Register every secondary page without adding another visible submenu.
		foreach ( array_diff_key( self::pages(), self::navigation() ) as $slug => $label ) { add_submenu_page( null, $label, $label, 'manage_options', $slug, array( self::class, 'page' ) ); }
		add_submenu_page( null, 'Uji Privat', 'Uji Privat', 'manage_options', 'sanro-ai-private-pilot', array( SANRO_AI_Standalone::class, 'pilot_page' ) );
		add_submenu_page( null, 'Statistik', 'Statistik', 'manage_options', 'sanro-ai-analytics', array( SANRO_AI_Dashboard::class, 'analytics' ) );
		add_submenu_page( null, 'Lisensi ditunda', 'Lisensi ditunda', 'manage_options', 'sanro-ai-license', array( SANRO_AI_License::class, 'page' ) );
	}
	public static function assets(): void {
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( current_user_can( 'manage_options' ) && ( isset( self::pages()[ $page ] ) || $page === 'sanro-ai-private-pilot' ) ) {
			wp_enqueue_style( 'sanro-ai-admin', plugins_url( 'assets/admin-ui.css', SANRO_AI_FILE ), array(), SANRO_AI_VERSION );
			wp_enqueue_script( 'sanro-ai-admin', plugins_url( 'assets/admin-ui.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
			if ( $page === 'sanro-ai-settings' ) {
				wp_enqueue_media();
				wp_enqueue_script( 'sanro-ai-media-picker', plugins_url( 'assets/admin-media-picker.js', SANRO_AI_FILE ), array( 'media-editor' ), SANRO_AI_VERSION, true );
			}
			if ( $page === 'sanro-ai-knowledge' ) {
				wp_enqueue_script( 'sanro-ai-kb-picker', plugins_url( 'assets/admin-kb-picker.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
				wp_localize_script( 'sanro-ai-kb-picker', 'SANRO_AI_KB_PICKER', array( 'ajaxUrl'=>admin_url( 'admin-ajax.php' ), 'nonce'=>wp_create_nonce( 'sanro_ai_kb_search' ) ) );
			}
		}
	}
	public static function privacy_headers(): void {
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( isset( self::pages()[ $page ] ) || $page === 'sanro-ai-private-pilot' ) { nocache_headers(); header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' ); }
	}
	public static function authorize( string $nonce ): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Akses ini memerlukan administrator dan HTTPS.', '', array( 'response' => 403 ) ); }
		check_admin_referer( $nonce );
	}
	/** Pure scope merge: unrelated and unknown legacy values are retained byte-for-byte. */
	public static function merge( array $latest, string $section, array $input ): array {
		$fields = self::sections()[ $section ] ?? array();
		if ( ! $fields ) { throw new InvalidArgumentException( 'Bagian pengaturan tidak valid.' ); }
		$candidate = array_replace( SANRO_AI_Settings::defaults(), $latest );
		foreach ( $fields as $key ) {
			if ( is_bool( SANRO_AI_Settings::defaults()[ $key ] ) ) { $candidate[ $key ] = isset( $input[ $key ] ) && $input[ $key ] === '1'; }
			elseif ( array_key_exists( $key, $input ) ) {
				if($key==='kb_auto_types'){$values=is_array($input[$key])?$input[$key]:(is_string($input[$key])&&$input[$key]===''?array():array($input[$key]));if(count(array_filter($values,'is_string'))!==count($values)){throw new InvalidArgumentException('Jenis konten Knowledge Base tidak valid.');}$candidate[$key]=array_values(array_intersect(array('page','post','product'),array_unique(array_map('sanitize_key',$values))));continue;}
			if ( ! is_scalar( $input[ $key ] ) && ! ( $key === 'kb_pages' && is_array( $input[ $key ] ) && count( array_filter( $input[ $key ], 'is_scalar' ) ) === count( $input[ $key ] ) ) ) { throw new InvalidArgumentException( 'Nilai kolom ' . $key . ' harus berupa teks atau angka tunggal.' ); }
				$candidate[ $key ] = $input[ $key ];
			}
		}
		if($section==='groq'){
			if(!SANRO_AI_Groq_Models::valid($candidate['groq_model'])){throw new InvalidArgumentException('Pilih model Groq GPT-OSS 20B atau 120B dari daftar.');}
			if(SANRO_AI_Groq_Models::selected($latest)!==$candidate['groq_model']){$latest['ai_quota_verified']=false;$latest['groq_profile_model']='pending';}
		}
		if($section==='quota'&&!empty($candidate['ai_quota_verified'])){
			if(($candidate['ai_provider']??'')!=='groq'||($input['profile_model']??null)!==SANRO_AI_Groq_Models::selected($candidate)){throw new InvalidArgumentException('Model pada formulir verifikasi tidak sesuai model aktif. Muat ulang AI Provider lalu verifikasi model yang dipilih.');}
			if(empty($candidate['groq_privacy_verified'])||empty($candidate['groq_no_cost_verified'])){throw new InvalidArgumentException('Verifikasi privasi dan akses tanpa biaya untuk model Groq aktif sebelum menyetujui profil.');}
			foreach(array('ai_account_rpm','ai_account_rpd','ai_account_tpm','ai_account_tpd') as $key){if(!is_scalar($candidate[$key])||!preg_match('/\A[0-9]{1,8}\z/D',(string)$candidate[$key])||(int)$candidate[$key]<1){throw new InvalidArgumentException('Isi batas organisasi terverifikasi untuk model aktif pada kolom '.$key.'.');}}
			$latest['groq_profile_model']=SANRO_AI_Groq_Models::selected($candidate);
		}
		if ( $section === 'quota' && ( $input['apply_preset'] ?? '' ) === '1' ) {
			if ( ($candidate['ai_provider']??'') !== 'groq' || empty($candidate['ai_quota_verified']) || empty($candidate['groq_privacy_verified']) || empty($candidate['groq_no_cost_verified']) ) { throw new InvalidArgumentException('Verifikasi akun dan akses gratis diperlukan.'); }
			foreach(array('ai_account_rpm'=>20,'ai_account_rpd'=>800,'ai_account_tpm'=>6000,'ai_account_tpd'=>160000) as $key=>$min){if((int)$candidate[$key]<$min){throw new InvalidArgumentException('Kuota akun pada kolom '.$key.' harus sekurangnya '.$min.' untuk preset. Masukkan batas akun yang telah Anda verifikasi.');}}
			$candidate=array_replace($candidate,array('ai_rpm'=>20,'ai_daily'=>800,'ai_monthly'=>24000,'ai_tpm'=>6000,'ai_tpd'=>160000));
		}
		if($section==='quota'){
			foreach(array('ai_account_rpm','ai_account_rpd','ai_account_tpm','ai_account_tpd','ai_rpm','ai_daily','ai_monthly','ai_tpm','ai_tpd') as $key){
				$v=$candidate[$key];if(!is_scalar($v)||!preg_match('/\A[0-9]{1,8}\z/D',(string)$v)||(int)$v>10000000){throw new InvalidArgumentException('Kolom '.$key.' harus berupa bilangan bulat antara nol dan sepuluh juta.');}
				if(!str_starts_with($key,'ai_account_')&&(int)$v<1){throw new InvalidArgumentException('Batas SANRO pada kolom '.$key.' minimal satu.');}
			}
		}
		$clean = SANRO_AI_Settings::clean( $candidate );
		if ( $section === 'behavior' && ( $input['review_excerpts'] ?? '' ) === '1' ) { $latest['ai_excerpt_review'] = SANRO_AI_Intelligence::review(); }
		if($section==='behavior'&&($input['review_instructions']??'')==='1'){
			if(!SANRO_AI_Intelligence::instruction_allowed($clean['ai_instructions'])){throw new InvalidArgumentException('Instruksi memuat data pribadi/rahasia atau mencoba mengubah keamanan. Hapus bagian tersebut; simpan fakta, harga, stok dan pembayaran pada sumber toko.');}
			$latest['ai_instruction_review']=hash('sha256',$clean['ai_instructions']);
		}

		if ( $section === 'sizing' ) {
			if ( ! is_string( $input['size_rules'] ?? '' ) || strlen( $input['size_rules'] ?? '' ) > 16000 ) { throw new InvalidArgumentException( 'Data ukuran terlalu panjang.' ); }
			$clean = SANRO_AI_Sizing::configuration( $clean );
		}
		foreach ( $fields as $key ) { $latest[ $key ] = $clean[ $key ]; }
		return $latest;
	}
	public static function save(): void {
		$section = isset( $_POST['section'] ) && is_string( $_POST['section'] ) ? sanitize_key( wp_unslash( $_POST['section'] ) ) : '';
		self::authorize( 'sanro_ai_section_' . $section );
		if ( ! isset( self::sections()[ $section ] ) || ! isset( $_POST['settings'] ) || ! is_array( $_POST['settings'] ) ) { wp_die( 'Bagian pengaturan tidak valid.', '', array( 'response' => 400 ) ); }
		global $wpdb;
		$lock = 'sanro-settings:' . substr( hash( 'sha256', $wpdb->options ), 0, 40 );
		if ( (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,3)', $lock ) ) !== '1' ) { wp_die( 'Pengaturan sedang disimpan. Tunggu sebentar, lalu coba simpan bagian ini lagi.', '', array( 'response'=>409 ) ); }
		try {
			// Serialize SANRO section writes and reload the latest option even with persistent caching.
			wp_cache_delete( SANRO_AI_Settings::OPTION, 'options' );
			wp_cache_delete( 'alloptions', 'options' );
			$latest = (array) get_option( SANRO_AI_Settings::OPTION, array() );
			try { $merged = self::merge( $latest, $section, wp_unslash( $_POST['settings'] ) ); }
			catch ( InvalidArgumentException $error ) { wp_die( esc_html( $error->getMessage() ), '', array( 'response' => 400 ) ); }
			// Blank means keep. Never move a key between providers.
			if ( in_array( $section, array( 'groq', 'openrouter' ), true ) && isset( $_POST['credential'] ) ) {
				if ( ! is_string( $_POST['credential'] ) ) { wp_die( 'API key tidak valid.', '', array( 'response' => 400 ) ); }
				$key = wp_unslash( $_POST['credential'] );
				if ( $key !== '' && ! SANRO_AI_Credential_Vault::save( $section, $key ) ) { wp_die( 'API key tidak dapat disimpan dengan aman. Periksa format dan dukungan enkripsi server.', '', array( 'response' => 400 ) ); }
			}
			SANRO_AI_Settings::persist_section( $merged );
		} finally { $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); }
		$slug = array( 'behavior'=>'sanro-ai-behavior', 'quota'=>'sanro-ai-providers', 'appearance'=>'sanro-ai-settings', 'ai'=>'sanro-ai-providers', 'groq'=>'sanro-ai-providers', 'openrouter'=>'sanro-ai-providers', 'knowledge'=>'sanro-ai-knowledge', 'sizing'=>'sanro-ai-knowledge', 'actions'=>'sanro-ai-actions', 'orders'=>'sanro-ai-orders', 'whatsapp'=>'sanro-ai-whatsapp', 'review'=>'sanro-ai-review', 'advanced'=>'sanro-ai-advanced' )[ $section ];
		wp_safe_redirect( admin_url( 'admin.php?page=' . $slug . '&saved=1' ) ); exit;
	}
	public static function fingerprint( string $provider, array $s ): string {
		$model = $provider === 'groq' ? $s['groq_model'] : $s['model'];
		return hash_hmac( 'sha256', $provider . '|' . $model . '|' . SANRO_AI_Credential_Vault::get( $provider ) . '|' . (int) $s[ $provider . '_privacy_verified' ] . '|' . (int) $s[ $provider . '_no_cost_verified' ], wp_salt( 'auth' ) );
	}
	public static function connected( string $provider, array $s ): bool {
		$record = (array) get_option( self::TEST_OPTION, array() );
		$r = $record[ $provider ] ?? array();
		return ( $r['result'] ?? '' ) === 'passed' && isset( $r['fingerprint'] ) && hash_equals( self::fingerprint( $provider, $s ), $r['fingerprint'] );
	}
	public static function ai_status( array $s ): string {
		$p=$s['ai_provider']??'groq';
		if(SANRO_AI_Credential_Vault::get($p)===''){return 'API key belum tersimpan. Simpan key pada panel provider.';}
		if(!self::connected($p,$s)){return 'Koneksi belum berhasil untuk konfigurasi/model saat ini. Jalankan Test Connection; AI publik tidak perlu dimatikan.';}
		if(empty($s[$p.'_privacy_verified'])){return 'Tinjau dan konfirmasi privasi provider.';}
		if(empty($s[$p.'_no_cost_verified'])){return 'Verifikasi batas biaya akun. Nama model tidak membuktikan akses gratis.';}
		if($p==='groq'&&!SANRO_AI_Groq_Models::allowed($s)){return 'Profil kuota untuk model aktif belum diverifikasi.';}
		if(empty($s['ai_excerpt_review'])||!hash_equals(SANRO_AI_Intelligence::review(),$s['ai_excerpt_review'])){return 'Sumber publik berubah atau belum disetujui. Buka Instruksi & Perilaku AI, tinjau cuplikan, lalu setujui ulang.';}
		if(empty($s['ai_query_sharing_approved'])){return 'Kontrak ringkasan pertanyaan belum disetujui. AI hanya memakai sumber native sampai administrator menyetujuinya.';}
		if(empty($s['ai_generate'])){return 'Komposisi AI belum diizinkan. WooCommerce, FAQ dan Knowledge Base native tetap berjalan.';}
		if(empty($s['ai_public_qa'])){return 'Konfigurasi AI siap, tetapi inference pelanggan sengaja nonaktif.';}
		if(empty($s['enabled'])){return 'Inference diizinkan, tetapi widget publik nonaktif.';}
		return 'AI siap untuk routing setelah jawaban native; kuota, consent privasi dan circuit tetap berlaku.';
	}
	public static function messages(): array {
		return array(
			'passed' => 'Koneksi berhasil pada tes terakhir. Aktivasi publik tetap terpisah.',
			'credential' => 'API key belum tersedia atau tidak dapat dibaca. Simpan ulang API key untuk provider ini.',
			'privacy' => 'Konfirmasi privasi belum lengkap. Verifikasi kebijakan penyimpanan data pada akun provider, lalu centang persetujuan di panel ini.',
			'cost' => 'Akses tanpa biaya belum dikonfirmasi. Periksa Free Tier akun dan batas biayanya, lalu konfirmasikan di panel ini.',
			'disabled' => 'Tes koneksi belum diizinkan. Aktifkan izin tes administrator di bagian Pilihan AI, lalu simpan.',
			'public' => 'Tes koneksi tidak mengubah aktivasi inference publik.',
			'model' => 'Model belum valid. Groq hanya menerima GPT-OSS 20B atau 120B; OpenRouter hanya ID berakhiran :free.',
			'profile'=>'Profil model Groq belum diverifikasi. Tinjau akses tanpa biaya, privasi dan kuota organisasi untuk model aktif, lalu simpan verifikasi kuota. Pergantian model tidak menambah jatah.',
			'circuit' => 'Provider sedang dijeda setelah kegagalan. Tunggu hingga jeda pengaman selesai; jangan mereset penghitung.',
			'rate' => 'Tes terlalu sering. Tunggu setidaknya satu menit sebelum mencoba lagi.',
			'budget' => 'Batas penggunaan SANRO tercapai. Tunggu periode berikutnya; tes ini tidak mengirim request ke provider.',
			'failed' => 'Koneksi belum berhasil. Periksa API key, izin outbound hosting, TLS dan akses model pada akun provider. Tidak ada retry otomatis.',
			'outbound' => 'Hosting memblokir koneksi keluar ke provider ini. Minta administrator mengizinkan host provider secara khusus; jangan mematikan proteksi outbound.',
			'provider' => 'Provider tes tidak didukung. Pilih tombol tes pada panel Groq atau OpenRouter.',
		);
	}
	private static function link( string $slug, string $label ): void { echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=' . $slug ) ) . '">' . esc_html( $label ) . '</a>'; }
	private static function field( array $s, string $key, string $label, string $type = 'text', string $help = '' ): void {
		echo '<div class="sa-field"><label for="sa-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
		if ( $type === 'textarea' ) { echo '<textarea id="sa-' . esc_attr( $key ) . '" name="settings[' . esc_attr( $key ) . ']" rows="6">' . esc_textarea( (string) $s[ $key ] ) . '</textarea>'; }
		else { echo '<input id="sa-' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '"' . ( $key === 'ai_temperature' ? ' step="0.1" min="0" max="0.5"' : '' ) . ' name="settings[' . esc_attr( $key ) . ']" value="' . esc_attr( (string) $s[ $key ] ) . '">'; }
		if ( $help !== '' ) { echo '<p class="sa-help">' . esc_html( $help ) . '</p>'; }
		echo '</div>';
	}
	private static function avatar_picker( array $s ): void {
		$id = absint( $s['avatar'] ?? 0 );
		$url = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
		echo '<div class="sa-field sa-avatar-picker"><label>Logo asisten</label><input id="sa-setting-avatar" type="hidden" name="settings[avatar]" value="' . (int) $id . '"><div id="sa-avatar-preview" aria-live="polite">' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="Pratinjau logo">' : '<span>Ikon bawaan SANRO</span>' ) . '</div><button type="button" class="button" data-sa-avatar-select>Pilih atau unggah gambar</button> <button type="button" class="button" data-sa-avatar-reset>Gunakan ikon bawaan</button><p class="sa-help">Media ID tersimpan: ' . (int) $id . '. Perubahan hanya disimpan setelah Anda menekan Simpan tampilan.</p></div>';
	}
	private static function select( array $s, string $key, string $label, array $choices ): void {
		echo '<div class="sa-field"><label for="sa-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label><select id="sa-' . esc_attr( $key ) . '" name="settings[' . esc_attr( $key ) . ']">';
		foreach ( $choices as $v=>$text ) { echo '<option value="' . esc_attr( $v ) . '" ' . selected( $s[ $key ], $v, false ) . '>' . esc_html( $text ) . '</option>'; } echo '</select></div>';
	}
	private static function toggle( array $s, string $key, string $label ): void { echo '<label class="sa-check"><input type="checkbox" name="settings[' . esc_attr( $key ) . ']" value="1" ' . checked( ! empty( $s[ $key ] ), true, false ) . '> <span>' . esc_html( $label ) . '</span></label>'; }
	private static function form( string $section ): void {
		echo '<form class="sa-form" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_section"><input type="hidden" name="section" value="' . esc_attr( $section ) . '"><input type="hidden" name="settings[_section]" value="1">'; wp_nonce_field( 'sanro_ai_section_' . $section );
	}
	private static function endform( string $label = 'Simpan perubahan' ): void { echo '<button class="button button-primary" type="submit">' . esc_html( $label ) . '</button><p class="sa-help">Hanya bagian ini yang disimpan. Pengaturan lainnya tetap dipertahankan.</p></form>'; }
	public static function readiness( array $s ): array {
		$r = SANRO_AI_Dashboard::readiness();
		return array(
			array( 'Identitas asisten', $s['name'] !== '' && $s['greeting'] !== '', 'sanro-ai-settings', 'Nama dan salam tersimpan.' ),
			array( 'Hubungkan AI', self::connected( $s['ai_provider'], $s ), 'sanro-ai-providers', 'API key tersimpan belum berarti koneksi berhasil. AI bersifat opsional; jawaban native tetap tersedia.' ),
			array( 'Pengetahuan dan pelatihan', $r['faq_count'] > 0 || $r['approved_kb_pages'] > 0, 'sanro-ai-knowledge', 'Gunakan FAQ atau halaman publik yang telah ditinjau.' ),
			array( 'Integrasi WhatsApp', $r['whatsapp'], 'sanro-ai-whatsapp', 'Nomor WhatsApp toko valid. Akses pesanan tetap memerlukan verifikasi pemilik.' ),
			array( 'Uji dan aktifkan', false, 'sanro-ai-private-pilot', 'Uji asisten secara privat. Widget dan AI publik hanya aktif setelah administrator mengaktifkannya secara terpisah di Pengaturan Lanjutan.' ),
		);
	}
	private static function dashboard( array $s ): void {
		$r = SANRO_AI_Dashboard::readiness();
		echo '<div class="sa-stats">';
		foreach ( array( 'FAQ tersimpan'=>(string) $r['faq_count'], 'Sumber KB terkonfigurasi'=>(string) $r['configured_kb_pages'], 'Halaman KB tersedia'=>(string) $r['approved_kb_pages'] ) as $label=>$value ) { echo '<div class="sa-stat"><strong>' . esc_html( $value ) . '</strong><span>' . esc_html( $label ) . '</span></div>'; }
		echo '</div><section class="sa-card"><h2>Kelola asisten toko</h2><p>Mulai dari kebutuhan bisnis Anda. Pengaturan teknis tetap tersedia saat diperlukan.</p><div class="sa-buttons">'; self::link('sanro-ai-settings','Asisten Saya'); self::link('sanro-ai-knowledge','Pengetahuan Toko'); self::link('sanro-ai-review','Percakapan'); self::link('sanro-ai-advanced','Pengaturan'); echo '</div></section><details class="sa-card"><summary>Panduan setup asisten (5 langkah)</summary><p>Setup 5 langkah: Identitas asisten → Hubungkan AI → Pengetahuan & pelatihan → Integrasi WhatsApp → Uji dan aktifkan. Progres dibaca dari konfigurasi yang tersimpan dan bisa dilanjutkan kapan saja. Aktivasi publik selalu tindakan terpisah dari administrator.</p><ol class="sa-steps">';
		foreach ( self::readiness( $s ) as $i=>$step ) { echo '<li><div><h3>' . esc_html( $step[0] ) . '</h3><span class="sa-pill">' . ( $i === 4 ? 'Uji sebelum aktivasi' : ( $step[1] ? 'Siap' : 'Belum lengkap' ) ) . '</span><p>' . esc_html( $step[3] ) . '</p>'; self::link( $step[2], $i === 4 ? 'Buka uji privat' : 'Lanjutkan tahap ' . ( $i + 1 ) ); echo '</div></li>'; }
		echo '</ol></details><section class="sa-card"><h2>Status kesiapan AI</h2><p>' . esc_html(self::ai_status($s)) . '</p>';self::link('sanro-ai-providers','Periksa pengaturan AI');echo '</section><section class="sa-card"><h2>WooCommerce lebih dahulu</h2><p>FAQ, pengetahuan toko dan katalog menjawab sebelum AI. Harga, stok, pembayaran dan resi mengikuti data WooCommerce yang terverifikasi.</p><p>Penggunaan pribadi · Lisensi komersial ditunda · Tidak ada fallback berbayar.</p></section>';
	}
	private static function provider( string $provider, array $s ): void {
		$name = $provider === 'groq' ? 'Groq' : 'OpenRouter';
		$key = SANRO_AI_Credential_Vault::get( $provider );
		echo '<section class="sa-card" id="provider-' . esc_attr( $provider ) . '"><h2>' . esc_html( $name ) . ( $provider === 'groq' ? ' <span class="sa-pill">Free First</span>' : '' ) . '</h2><p><strong>API key:</strong> ' . ( $key !== '' ? '•••••••• — tersedia di server' : 'Belum tersedia' ) . '</p><p><strong>Koneksi:</strong> ' . ( self::connected( $provider, $s ) ? 'Berhasil pada tes terakhir untuk konfigurasi ini' : 'Belum terverifikasi untuk konfigurasi ini' ) . '</p>';
		$records = (array) get_option( self::TEST_OPTION, array() ); $last = $records[ $provider ] ?? array();
		if($provider==='groq'&&isset($last['model'])&&SANRO_AI_Groq_Models::valid($last['model'])){echo '<p>Model pada tes terakhir: '.esc_html($last['model']).'.</p>';}
		if ( isset( $last['result'], self::messages()[ $last['result'] ] ) && ( $last['result'] !== 'passed' || self::connected( $provider, $s ) ) ) { echo '<p class="sa-feedback" role="status">' . esc_html( self::messages()[ $last['result'] ] ) . ( isset( $last['time'] ) ? ' (' . esc_html( gmdate( 'd M Y H:i', (int) $last['time'] ) ) . ' UTC)' : '' ) . '</p>'; }
		self::form( $provider );
		echo '<div class="sa-field"><label for="key-' . esc_attr( $provider ) . '">API key ' . esc_html( $name ) . ' baru / pengganti</label><input id="key-' . esc_attr( $provider ) . '" type="password" name="credential" value="" autocomplete="new-password" spellcheck="false" maxlength="512"><p class="sa-help">Kosongkan untuk mempertahankan API key. Nilai tersimpan tidak pernah dikirim kembali ke browser.</p></div>';
		if($provider==='groq'){self::select($s,'groq_model','Model Groq',SANRO_AI_Groq_Models::MODELS);echo '<p class="sa-help">120B adalah kandidat evaluasi kualitas. Upgrade mempertahankan model existing. Pergantian model memerlukan verifikasi profil baru; API key sama dan penghitung organisasi tetap bersama. Nama model tidak menjamin akses gratis.</p>';}else{self::field($s,'model','Model '.$name,'text','Gunakan ID model berakhiran :free. Nama model saja tidak membuktikan akses tanpa biaya.');}
		if ( $provider === 'openrouter' ) { self::field( $s, 'fallback_model', 'Model cadangan OpenRouter (opsional)', 'text', 'Hanya model :free; tidak mengaktifkan fallback otomatis.' ); }
		self::toggle( $s, $provider . '_privacy_verified', 'Saya telah memverifikasi privasi / penyimpanan data pada akun ' . $name );
		self::toggle( $s, $provider . '_no_cost_verified', 'Saya telah memverifikasi akses tanpa biaya dan batas akun ' . $name );
		self::endform( 'Simpan ' . $name );
		$simulations=(array)get_option('sanro_ai_synthetic_config_v1',array());$simulation=$simulations[$provider]??array();if(isset($simulation['result'])){echo '<p class="sa-help">Simulasi lokal: '.esc_html($simulation['result']==='synthetic_pass'?'Konfigurasi dan gate lulus — tidak memverifikasi konektivitas provider.':$simulation['result']).'</p>'; }
		echo '<div class="sa-buttons"><form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_synthetic_configuration_test"><input type="hidden" name="provider" value="' . esc_attr( $provider ) . '">'; wp_nonce_field( 'sanro_ai_synthetic_configuration_' . $provider );echo '<button class="button" type="submit">Uji konfigurasi lokal (tanpa request)</button></form><form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_connection_test"><input type="hidden" name="provider" value="' . esc_attr( $provider ) . '">'; wp_nonce_field( 'sanro_ai_connection_test_' . $provider );
		echo '<button class="button" type="submit">Test Connection ' . esc_html( $name ) . '</button></form><form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_credential"><input type="hidden" name="provider" value="' . esc_attr( $provider ) . '"><input type="hidden" name="operation" value="delete">'; wp_nonce_field( 'sanro_ai_credential_' . $provider );
		echo '<button class="button sa-danger" type="submit">Hapus API key ' . esc_html( $name ) . '</button></form></div><p class="sa-help">Test Connection mengirim satu request koneksi aktual dan memakai batas request/token. Tidak memerlukan inference publik OFF; tidak ada retry. Uji konfigurasi lokal di atas tidak mengirim HTTP dan tidak memakai kuota. Penghapusan hanya berlaku untuk provider ini.</p></section>';
	}
	private static function routing(): void {
		$s=SANRO_AI_Settings::get();echo '<section class="sa-card"><p><strong>Model Groq aktif:</strong> '.esc_html(SANRO_AI_Groq_Models::selected($s)?:'Tidak valid').' · <strong>Koneksi konfigurasi ini:</strong> '.(self::connected('groq',$s)?'Berhasil pada tes terakhir':'Belum terverifikasi').'</p></section>';
		echo '<section class="sa-card"><h2>Diagnosis routing Sandra</h2><p>Tanpa pertanyaan, riwayat, identitas pelanggan atau credential. Token adalah total aktual hari ini, bukan estimasi kualitas model. Penolakan dirinci sebagai response_format (bentuk provider tidak terbaca), response_json/schema, source_reference, claim_support, claim_review_required, verifier_unavailable, relevance, coverage, response_length, atau response_schema. Klaim berisiko ditahan jika verifikasi tahap kedua tidak disetujui; penolakan kualitas tidak membuka circuit provider. Kode ini menjelaskan pemeriksaan lokal, bukan menilai kualitas asli model.</p><ul>';
		foreach(array_reverse((array)get_option('sanro_ai_routing_v1',array())) as $row){
			if(!is_array($row)){continue;}
			$details=($row['time']??'').' · runtime '.($row['runtime_version']??'lama').' · '.($row['source']??'').' · '.($row['route']??'').' · ID sumber terpilih: '.implode(', ',array_map('sanitize_text_field',(array)($row['source_ids']??array()))).' · Groq: '.($row['groq']??'').' · alasan validasi: '.($row['validation']??'Tidak tercatat pada versi lama').' · model aktif: '.($row['active_model']??'Belum tercatat').' · model request: '.($row['request_model']??'Tidak ada / belum tercatat').' · status: '.($row['request_status']??'Belum tercatat').' · jumlah request: '.(int)($row['request_count']??0).' · token aktual giliran: '.(isset($row['actual_tokens_total'])?(string)$row['actual_tokens_total']:'Belum tersedia').' · token request terakhir: '.(isset($row['request_actual_tokens'])?(string)$row['request_actual_tokens']:'Belum tersedia').' · retrieval: '.($row['retrieval']['confidence']??'n/a').' / '.(int)($row['retrieval']['candidate_count']??0).' kandidat · token aktual hari ini: '.($row['actual_tokens_today']??0);
			echo '<li>'.esc_html($details).'</li>';
		}
		echo '</ul></section>';
	}
	private static function quota( array $s ): void {
		echo '<section class="sa-card"><h2>Kuota operasional AI</h2><p>Batas efektif mengikuti nilai terkecil dari request, token dan akun provider. Kuota organisasi juga dipakai aplikasi lain. Paket gratis bukan jaminan kapasitas atau biaya; verifikasi akun Anda. Batas lama dipertahankan saat upgrade.</p>';
		$policy=SANRO_AI_Quota::policy($s); echo '<p>Request hari ini: '.(int)SANRO_AI_Usage::count('day').' / '.(int)$policy['day'].' · bulan ini: '.(int)SANRO_AI_Usage::count('month').' / '.(int)$policy['month'].'. Token aktual hari ini: '.(int)SANRO_AI_Quota::count('actual-day').'; total dibebankan (aktual + reservasi belum terkonfirmasi): '.(int)SANRO_AI_Quota::count('token-day').' / '.(int)$policy['token-day'].'.</p>';
		echo '<p>Sisa lokal: '.max(0,$policy['day']-SANRO_AI_Usage::count('day')).' request hari ini · '.max(0,$policy['month']-SANRO_AI_Usage::count('month')).' bulan ini · '.max(0,$policy['minute']-SANRO_AI_Quota::count('minute')).' menit ini. Sisa token dibebankan: '.max(0,$policy['token-day']-SANRO_AI_Quota::count('token-day')).' hari ini · '.max(0,$policy['token-minute']-SANRO_AI_Quota::count('token-minute')).' menit ini. Angka ini hanya pemakaian SANRO, bukan seluruh organisasi provider.</p>';
		echo '<p><strong>'.esc_html(($s['ai_provider']??'')==='groq'&&SANRO_AI_Groq_Models::verified($s)?'Profil akun terverifikasi digunakan. Batas efektif juga mengikuti kuota akun.':'Profil operasional belum terverifikasi lengkap. Batas aman efektif tetap maksimal 3/hari dan 30/bulan; menyimpan angka saja tidak mengaktifkan preset.').'</strong> Batas tersimpan: '.(int)$s['ai_daily'].'/hari, '.(int)$s['ai_monthly'].'/bulan.</p>';
		self::form('quota');echo '<input type="hidden" name="settings[profile_model]" value="'.esc_attr(SANRO_AI_Groq_Models::selected($s)).'"><p>Profil untuk <strong>'.esc_html(SANRO_AI_Groq_Models::selected($s)).'</strong>. Penggunaan kedua model dihitung bersama. Verifikasi batas organisasi yang berlaku untuk model ini; gunakan batas bersama terendah bila akun menerapkan pool bersama.</p>';self::toggle($s,'ai_quota_verified','Saya memverifikasi kuota organisasi, akses tanpa biaya dan privasi untuk model Groq yang ditampilkan');
		foreach(array('ai_account_rpm'=>'Kuota akun: request per menit','ai_account_rpd'=>'Kuota akun: request per hari','ai_account_tpm'=>'Kuota akun: token per menit','ai_account_tpd'=>'Kuota akun: token per hari','ai_rpm'=>'Batas SANRO: request per menit','ai_daily'=>'Batas SANRO: request per hari','ai_monthly'=>'Batas SANRO: request per bulan (lokal)','ai_tpm'=>'Batas SANRO: token per menit','ai_tpd'=>'Batas SANRO: token per hari') as $key=>$label){if($key==='ai_rpm'){echo '<details><summary>Batas SANRO khusus (opsional jika memakai preset)</summary>';}self::field($s,$key,$label,'number');}echo '</details><button type="button" class="button" data-sanro-quota-recommendation>Isi rekomendasi Groq Free Plan</button><p class="sa-help">Nilai rekomendasi hanya mengisi batas lokal dan belum disimpan. Ini bukan bukti kuota akun atau persetujuan kontrak; batas efektif tetap dikunci oleh profil akun yang diverifikasi.</p>';
		echo '<button class="button" type="submit" name="settings[apply_preset]" value="1">Setujui & terapkan preset Groq Free Plan</button><p class="sa-help">20 request/menit · 800/hari · 24.000/bulan · 6.000 token/menit · 160.000 token/hari. Memerlukan kuota akun yang cukup. Tidak mengaktifkan AI, tidak mereset penghitung, tanpa fallback berbayar atau retry. Reservasi token berdasarkan batas konservatif ukuran payload, completion dan margin, maksimal 5.500; penggunaan aktual direkonsiliasi sekali. Request gagal tetap dibebankan. Pada 1.000 token/turn, 160.000 token berarti sekitar 160 turn/hari.</p>';self::endform('Simpan batas terverifikasi');echo '</section>';
	}
	private static function behavior( array $s ): void {
		echo '<section class="sa-card"><h2>Instruksi & Perilaku AI</h2><p>Harga, stok, ukuran dan transaksi tetap mengikuti sumber native. Instruksi tidak dapat mengubah privasi, keamanan atau otorisasi. Persistent Context: OFF. Konteks topik hanya hidup dalam memori tab sesi ini.</p>';self::form('behavior');
		self::field($s,'ai_instructions','Instruksi utama asisten','textarea','Arahan perilaku bisnis dapat dikirim kepada Groq setelah ditinjau dan disetujui di bawah. Jangan masukkan data pribadi atau rahasia. Instruksi tidak menetapkan fakta, harga, stok, pembayaran atau otorisasi; gunakan sumber Knowledge Base.');
		echo '<label class="sa-check"><input type="checkbox" name="settings[review_instructions]" value="1"><span>Saya telah meninjau dan menyetujui pengiriman instruksi perilaku ini kepada provider. Perubahan instruksi memerlukan persetujuan baru.</span></label>';
		self::select($s,'ai_role','Peran',array('service'=>'Customer Service','service-sales'=>'Customer Service dan Sales Assistant'));self::select($s,'ai_style','Gaya respons',array('warm'=>'Ramah','formal'=>'Formal','concise'=>'Ringkas'));
		self::field($s,'ai_temperature','Temperature (0–0,5)','number','Usulan 0,2.');self::field($s,'ai_max_chars','Panjang respons (300–2.000 karakter)','number');self::toggle($s,'ai_session_context','Gunakan konteks topik pada satu sesi');self::toggle($s,'ai_clarify','Klarifikasi sebelum meneruskan ke WhatsApp');self::field($s,'ai_unknown','Jawaban jika informasi belum ditemukan','textarea');
		self::toggle($s,'ai_generate','Izinkan komposisi jawaban Groq dari cuplikan publik yang disetujui (izin publik tetap terpisah)');echo '<details><summary>Verifikasi klaim lanjutan (menambah satu request; default mati)</summary>';self::toggle($s,'ai_claim_verifier','Gunakan verifikasi klaim tahap kedua bila perlu');self::toggle($s,'ai_claim_verifier_contract_approved','Setujui pengiriman klaim dan cuplikan publik ke verifier');echo '</details>';
		echo '<details><summary>Tinjau cuplikan publik untuk kontrak generatif</summary><p>Hanya cuplikan ini yang dapat dibagikan: sumber publik yang disetujui, relevan dengan bisnis, tanpa angka, harga, stok atau indikator data pribadi. Tinjau sebelum menyetujui. Perubahan isi atau daftar sumber membatalkan fingerprint persetujuan. Riwayat dan teks mentah tidak dikirim; ringkasan pertanyaan hanya dikirim jika kontrak pertanyaan disetujui.</p>';
		foreach(SANRO_AI_RAG::index() as $row){if(SANRO_AI_Intelligence::shareable($row)){echo '<p><strong>'.esc_html($row['title']).'</strong><br>'.esc_html($row['text']).'</p>';}} echo '</details><label class="sa-check"><input type="checkbox" name="settings[review_excerpts]" value="1"><span>Saya telah meninjau cuplikan publik di atas dan menyetujui kontrak data ini</span></label>';
		echo '<p class="sa-help">Jawaban memakai referensi cuplikan yang dipilih untuk maksud buyer dan menjaga negasi serta batasan sumber. Pemeriksaan otomatis konservatif tidak dapat membuktikan kesetaraan semantik; UAT aktual diperlukan. UAT aktual tetap diperlukan. Status tinjauan: '.(hash_equals(SANRO_AI_Intelligence::review(),$s['ai_excerpt_review']??'')?'Sesuai sumber saat ini':'Perlu tinjauan').'.</p>';self::endform('Simpan perilaku AI');echo '</section>';
	}
	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Akses ditolak.', '', array( 'response'=>403 ) ); }
		if ( ! headers_sent() ) { nocache_headers(); header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' ); }
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'sanro-ai';
		$s = SANRO_AI_Settings::get(); $title = self::pages()[ $page ] ?? 'Dashboard';
		echo '<div class="wrap sa-admin"><header class="sa-heading"><p class="sa-eyebrow">SANRO AI · Penggunaan pribadi</p><h1>' . esc_html( $title ) . '</h1><p>Kelola asisten toko Anda, satu langkah setiap kali.</p><div class="sa-badges"><span class="sa-pill">Widget publik: ' . ( $s['enabled'] ? 'Aktif' : 'Nonaktif' ) . '</span><span class="sa-pill">Inference publik: ' . ( $s['ai_public_qa'] ? 'Gate diizinkan; proteksi lain tetap berlaku' : 'Nonaktif' ) . '</span></div></header><nav class="sa-nav" aria-label="Menu SANRO AI">';
		foreach ( self::navigation() as $slug=>$label ) { $active = $slug === self::active_group( $page ); echo '<a ' . ( $active ? 'aria-current="page" ' : '' ) . 'href="' . esc_url( admin_url( 'admin.php?page=' . $slug ) ) . '">' . esc_html( $label ) . '</a>'; } echo '</nav>';
		if ( ! is_ssl() ) { echo '<p class="sa-feedback">Gunakan HTTPS untuk menyimpan pengaturan dan mengelola API key.</p>'; }
		if ( isset( $_GET['saved'] ) ) { echo '<p class="sa-feedback" role="status">Bagian ini sudah disimpan.</p>'; }
		if ( isset( $_GET['credential'] ) ) { echo '<p class="sa-feedback" role="status">Perubahan API key selesai. Status koneksi perlu ditinjau kembali.</p>'; }
		if ( $page === 'sanro-ai' ) { self::dashboard( $s ); }
		elseif ( $page === 'sanro-ai-providers' ) {
			echo '<section class="sa-card"><h2>Pilihan AI</h2><p>Groq diprioritaskan dengan prinsip Free First. FAQ dan katalog tetap dapat digunakan tanpa AI. Menyimpan API key tidak mengaktifkan koneksi atau widget publik.</p>';
			echo '<p class="sa-feedback"><strong>Status kesiapan saat ini:</strong> ' . esc_html(self::ai_status($s)) . '</p>'; self::form( 'ai' ); self::select( $s, 'ai_provider', 'Provider utama', array( 'groq'=>'Groq — prioritas Free First', 'openrouter'=>'OpenRouter — hanya akses gratis terverifikasi' ) ); self::select( $s, 'ai_fallback', 'Provider cadangan', array( 'none'=>'Nonaktif (disarankan)', 'openrouter-free'=>'OpenRouter gratis terverifikasi' ) ); self::toggle( $s, 'provider_test', 'Izinkan Test Connection oleh administrator' ); echo '<details><summary>Izin penggunaan AI dan privasi</summary>'; self::toggle( $s, 'ai_private_enabled', 'Izinkan AI otomatis pada Chat Privat administrator' ); self::toggle( $s, 'ai_public_qa', 'Izinkan AI untuk pelanggan (widget publik diaktifkan terpisah)' ); self::toggle( $s, 'ai_customer_consent_required', 'Situs mewajibkan persetujuan pemrosesan data pelanggan sebelum AI publik' ); self::toggle( $s, 'ai_query_sharing_approved', 'Setujui pengiriman ringkasan pertanyaan bisnis yang telah disanitasi' ); echo '<p class="sa-help"><strong>Kontrak pertanyaan: ' . ( !empty($s['ai_query_sharing_approved']) ? 'Disetujui administrator' : 'Belum disetujui — AI hanya memakai layanan native' ) . '.</strong> Tanpa persetujuan ini, pertanyaan buyer tidak dikirim dan Sandra tetap memakai FAQ, WooCommerce, Knowledge Base lokal, kalkulator ukuran dan WhatsApp. Jika disetujui, ringkasan bisnis ternormalisasi dan cuplikan publik yang ditinjau dapat dikirim. PII, nomor/transaksi, pembayaran, OTP dan riwayat sesi ditolak sebelum request.</p><p class="sa-help">Izin operasional AI ditentukan administrator. Persetujuan pelanggan untuk data pribadi tetap terpisah. Jika diwajibkan, AI publik menunggu bukti persetujuan dari integrasi privasi server situs; default menolak tanpa bukti. Riwayat dan ringkasan WhatsApp tetap memerlukan persetujuan tersendiri.</p>'; echo '</details>'; self::endform( 'Simpan pilihan AI' ); echo '</section>'; self::provider( 'groq', $s ); self::provider( 'openrouter', $s ); echo '<details class="sa-card"><summary>Kuota, batas penggunaan, dan diagnostik lanjutan</summary>'; self::quota( $s ); self::routing(); echo '</details>';
		} elseif ( $page === 'sanro-ai-settings' ) {
			echo '<section class="sa-card"><h2>Identitas & tampilan asisten</h2><p>Visual Sandra tetap menjadi baseline yang disetujui. Perubahan hanya diterapkan jika Anda menyimpan bagian ini.</p>'; self::form( 'appearance' );
			foreach ( array( 'name'=>'Nama asisten', 'greeting'=>'Salam pembuka' ) as $k=>$label ) { self::field( $s, $k, $label ); }
			self::select( $s, 'language', 'Bahasa', array( 'id'=>'Indonesia', 'en'=>'English', 'auto'=>'Ikuti bahasa browser' ) ); self::select( $s, 'tone', 'Gaya bahasa', array( 'neutral'=>'Netral', 'friendly'=>'Ramah', 'formal'=>'Formal' ) );
			echo '<details><summary>Detail tampilan tersimpan</summary>'; self::field( $s, 'color', 'Warna utama', 'color' ); self::select( $s, 'side', 'Posisi launcher', array( 'right'=>'Kanan', 'left'=>'Kiri' ) );
			self::avatar_picker( $s ); foreach ( array( 'size'=>'Ukuran launcher (px)', 'radius'=>'Sudut launcher (px)', 'offset'=>'Jarak bawah desktop (px)', 'mobile_offset'=>'Jarak bawah mobile (px)', 'mobile_side_offset'=>'Jarak samping mobile (px)' ) as $k=>$label ) { self::field( $s, $k, $label, 'number' ); } echo '</details>'; self::endform( 'Simpan tampilan' ); echo '</section><section class="sa-card"><h2>Pelayanan pelanggan</h2><p>Atur gaya jawaban, instruksi dan jalur bantuan WhatsApp.</p><div class="sa-buttons">'; self::link('sanro-ai-behavior','Perilaku asisten'); self::link('sanro-ai-whatsapp','WhatsApp'); echo '</div></section>';
		} elseif ( $page === 'sanro-ai-integrations' ) { echo '<section class="sa-card"><h2>Integrasi Toko</h2><p>Hubungkan layanan toko tanpa mengubah sumber data WooCommerce atau pengaturan plugin lain.</p><div class="sa-buttons">'; self::link('sanro-ai-orders','Pesanan & tracking'); self::link('sanro-ai-whatsapp','WhatsApp'); self::link('sanro-ai-actions','Quick Actions'); self::link('sanro-ai-review','Percakapan'); echo '</div></section>';
		} elseif ( $page === 'sanro-ai-behavior' ) { self::behavior( $s );
		} elseif ( $page === 'sanro-ai-knowledge' ) {
			echo '<section class="sa-card"><h2>Pengetahuan toko</h2><p>Konten publik yang dipilih dapat diindeks secara lokal. Persetujuan ini tidak mengizinkan pengiriman ke AI provider; berbagi pertanyaan dan cuplikan memerlukan persetujuan terpisah. Draft, privat, terlindungi kata sandi, checkout, akun, dan data transaksi dikecualikan.</p>'; self::form( 'knowledge' ); self::field( $s, 'faq', 'FAQ toko', 'textarea', 'Satu baris per FAQ: Pertanyaan | Jawaban. Isi yang sudah tersimpan tetap ditampilkan.' ); echo '<input type="hidden" name="settings[kb_pages]" value="">'; SANRO_AI_Settings::render_kb_pages( 'settings', $s ); self::toggle( $s, 'show_faq_buttons', 'Tampilkan pilihan FAQ pada widget' ); self::field( $s, 'refusal', 'Jawaban jika informasi belum tersedia', 'textarea' ); self::endform( 'Simpan pengetahuan' ); echo '</section><details class="sa-card"><summary>Kelola sumber dan lihat perubahan</summary>'; SANRO_AI_Dashboard::knowledge( true ); echo '</details>'; echo '<p class="sa-help">Perubahan sumber membatalkan fingerprint cuplikan yang disetujui. Periksa ringkasan sumber dan tinjau ulang sebelum AI mengirim cuplikan baru; persetujuan lama tidak diperluas otomatis.</p>';

			echo '<section class="sa-card"><h2>Jalan pintas pelanggan</h2><p>Atur pilihan FAQ, pertanyaan atau tautan menuju halaman toko.</p>'; self::link('sanro-ai-actions','Atur Quick Actions'); echo '</section>';
			echo '<section class="sa-card"><h2>Panduan & kalkulator ukuran</h2><p>Gunakan halaman publik yang telah disetujui di Knowledge Base. Mode otomatis membaca tabel dan format kalkulator yang dikenali; kode halaman tidak dijalankan. Jika sumber ambigu atau berubah, jawaban ukuran dibatasi.</p>'; self::form( 'sizing' );
			$choices = array( 0=>'Otomatis: satu sumber ukuran yang dapat diverifikasi' ); foreach ( SANRO_AI_Knowledge::public_page_ids() as $id ) { $choices[ $id ] = get_the_title( $id ); } self::select( $s, 'size_source', 'Sumber panduan ukuran', $choices );
			$source = SANRO_AI_Sizing::source(); echo '<p class="sa-help">' . esc_html( $source ? 'Sumber terverifikasi #' . $source['id'] . ' · ' . substr( $source['hash'], 0, 12 ) : 'Sumber ukuran belum siap. Pilih halaman atau periksa format data.' ) . '</p>';
			echo '<details><summary>Data tabel terstruktur untuk format sumber lain</summary>'; self::field( $s, 'size_rules', 'Data ukuran yang telah Anda verifikasi (JSON v1)', 'textarea', 'Kosongkan untuk membaca format halaman yang dikenali. Data manual memerlukan sumber terpilih; disimpan dengan fingerprint halaman dan ditolak bila halaman berubah. Kalkulator hanya kaos reguler dewasa. Lihat contoh dan kontrak JSON pada dokumentasi RC7.' ); echo '</details>'; self::endform( 'Simpan sumber ukuran' ); echo '</section>';
		} elseif ( $page === 'sanro-ai-actions' ) {
			echo '<section class="sa-card"><h2>Jalan pintas pelanggan</h2><p>Quick Actions membantu pelanggan memilih pertanyaan atau halaman toko.</p>'; self::form( 'actions' ); self::field( $s, 'quick_actions', 'Quick Actions (maksimal 8)', 'textarea', 'Satu baris: Label | question | pertanyaan. Untuk FAQ: Label | faq | pertanyaan FAQ persis. Untuk tautan: Label | link | URL website sendiri.' ); self::endform( 'Simpan Quick Actions' ); echo '</section>';
		} elseif ( $page === 'sanro-ai-orders' ) {
			echo '<section class="sa-card"><h2>Pesanan & verifikasi pelanggan</h2><p>Informasi pesanan hanya diberikan setelah kepemilikan terverifikasi. Administrator pada uji privat tidak melewati pemeriksaan ini.</p>'; self::form( 'orders' ); self::toggle( $s, 'guest_verification', 'Izinkan verifikasi tamu dengan OTP (memerlukan HTTPS)' ); self::toggle( $s, 'order_lookup', 'Izinkan cek pesanan setelah verifikasi pemilik' ); self::endform( 'Simpan layanan pesanan' ); echo '</section><section class="sa-card"><h2>Resi & tracking</h2><p>AgenWebsite: ' . ( ( defined( 'AW_SHIPPING_VERSION' ) && AW_SHIPPING_VERSION === '9.3.0' ) ? '9.3.0 terdeteksi; gunakan metadata native.' : '9.3.0 belum terverifikasi di runtime ini.' ) . '</p><p>Kurir mengikuti konfigurasi AgenWebsite existing. Resi dan tautan berasal dari metadata tersimpan setelah verifikasi pemilik. Tidak ada API tracking tambahan, polling atau webhook.</p>'; self::link( 'sanro-ai-advanced', 'Tinjau mapping lanjutan' ); echo '</section>';
		} elseif ( $page === 'sanro-ai-whatsapp' ) {
			echo '<section class="sa-card"><h2>Hubungkan layanan pelanggan</h2><p>WhatsApp menjadi jalur bantuan ketika informasi toko belum tersedia.</p>'; self::form( 'whatsapp' ); self::field( $s, 'phone', 'Nomor WhatsApp toko', 'tel', 'Contoh sintetis: 6281234567890. Nomor 08 akan dinormalisasi menjadi 62.' ); self::field( $s, 'wa_message', 'Pesan pembuka WhatsApp', 'textarea' ); self::endform( 'Simpan WhatsApp' ); echo '</section>';
		} elseif ( $page === 'sanro-ai-review' ) {
			echo '<section class="sa-card"><h2>Privasi percakapan</h2><p>Riwayat QA memerlukan gate dan persetujuan per pertanyaan. Retensi nol berarti tidak menyimpan riwayat.</p>'; self::form( 'review' ); self::field( $s, 'review_days', 'Masa simpan (0–90 hari)', 'number' ); self::endform( 'Simpan retensi' ); echo '</section><details class="sa-card"><summary>Lihat riwayat yang diizinkan</summary>'; SANRO_AI_Review::page( true ); echo '</details>';
		} else { self::advanced( $s ); }
		echo '<footer class="sa-footer">SANRO AI ' . esc_html( SANRO_AI_VERSION ) . ' · Pengaturan server-side existing tetap kompatibel.</footer></div>';
	}
	private static function advanced( array $s ): void {
		echo '<section class="sa-card"><h2>Pengaturan teknis</h2><p>Kelola AI, model, kuota serta integrasi toko. Setiap perubahan tetap memerlukan penyimpanan oleh administrator.</p><div class="sa-buttons">'; self::link('sanro-ai-providers','Provider, model & kuota'); self::link('sanro-ai-integrations','Integrasi toko'); self::link('sanro-ai-orders','Pesanan & tracking'); echo '</div></section>';
		echo '<section class="sa-card"><h2>Aktivasi publik & proteksi</h2><p>Pengaturan ini bersifat teknis. Aktivasi harus dilakukan secara sadar setelah tinjauan hasil uji. Panduan tidak pernah mengaktifkannya otomatis.</p>'; self::form( 'advanced' );
		foreach ( array( 'enabled'=>'Aktifkan widget publik', 'metrics_enabled'=>'Aktifkan metrik agregat', 'conversation_qa'=>'Izinkan gate riwayat QA (consent dan retensi tetap wajib)' ) as $k=>$label ) { self::toggle( $s, $k, $label ); }
				self::select( $s, 'visibility', 'Visibilitas widget', array( 'all'=>'Semua halaman yang aman', 'selected'=>'Hanya halaman terpilih' ) ); self::field( $s, 'visible_pages', 'ID halaman visibilitas (koma)' );
		echo '<details><summary>Mapping resi khusus</summary><p>Kosongkan mapping untuk deteksi native AgenWebsite 9.3.0. Jangan menebak nama metadata.</p>'; self::toggle( $s, 'shipment_verified', 'Metadata tracking telah diverifikasi' ); foreach ( array( 'shipment_awb'=>'Metadata nomor resi', 'shipment_carrier'=>'Metadata kurir', 'shipment_url_key'=>'Metadata tautan tracking', 'shipment_url_host'=>'Host tautan tracking yang diizinkan' ) as $k=>$label ) { self::field( $s, $k, $label ); } echo '</details><details><summary>Adapter server-side & urutan QA</summary><p>Gemini dan OpenAI-compatible adalah adapter lanjutan dengan transport terinjeksi. Tidak tersedia tes koneksi HTTP mandiri dari panel ini. Credential existing tetap pada provider asalnya.</p>';
		self::field( $s, 'gemini_model', 'Model Gemini legacy' ); self::field( $s, 'openai_model', 'Model OpenAI-compatible legacy' ); self::select( $s, 'qa_provider_order', 'Urutan QA legacy', array( 'openrouter'=>'OpenRouter', 'openrouter_gemini'=>'OpenRouter → Gemini terinjeksi', 'openrouter_openai'=>'OpenRouter → OpenAI terinjeksi', 'writer_free'=>'Writer gratis terverifikasi' ) ); echo '</details>'; self::endform( 'Simpan pengaturan lanjutan' ); echo '</section>';
		echo '<section class="sa-card"><h2>Credential adapter lanjutan</h2><p>API key tetap terpisah menurut provider. Tes mandiri belum tersedia untuk adapter ini.</p>';
		foreach ( array( 'gemini'=>'Gemini', 'openai'=>'OpenAI-compatible' ) as $provider=>$label ) {
			echo '<details><summary>' . esc_html( $label ) . ' — ' . ( SANRO_AI_Credential_Vault::get( $provider ) !== '' ? 'API key tersedia' : 'Belum ada API key' ) . '</summary><form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post"><input type="hidden" name="action" value="sanro_ai_credential"><input type="hidden" name="provider" value="' . esc_attr( $provider ) . '">'; wp_nonce_field( 'sanro_ai_credential_' . $provider ); echo '<label class="sa-field">API key pengganti ' . esc_html( $label ) . '<input name="credential" type="password" value="" autocomplete="new-password" maxlength="512"></label><div class="sa-buttons"><button class="button" name="operation" value="save">Simpan ' . esc_html( $label ) . '</button><button class="button sa-danger" name="operation" value="delete">Hapus API key ' . esc_html( $label ) . '</button></div></form></details>';
		} echo '</section><section class="sa-card"><h2>Alat pendukung</h2><div class="sa-buttons">'; self::link( 'sanro-ai-private-pilot', 'Chat Privat Sandra' ); self::link( 'sanro-ai-analytics', 'Statistik agregat' ); echo '</div><p>Lisensi komersial ditunda untuk penggunaan pribadi.</p></section>';
	}
}
