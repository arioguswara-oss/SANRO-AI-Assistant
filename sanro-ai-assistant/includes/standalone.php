<?php
defined( 'ABSPATH' ) || exit;
/** Standalone dashboard controls and administrator-only private pilot. */
final class SANRO_AI_Standalone {
	public static function credential(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Akses ini memerlukan administrator dan HTTPS.', '', array( 'response' => 403 ) ); }
		$provider = isset( $_POST['provider'] ) && is_string( $_POST['provider'] ) ? sanitize_key( wp_unslash( $_POST['provider'] ) ) : '';
		if ( ! SANRO_AI_Credential_Vault::valid_provider( $provider ) ) { wp_die( 'Invalid provider', '', array( 'response' => 400 ) ); }
		check_admin_referer( 'sanro_ai_credential_' . $provider );
		$operation = isset( $_POST['operation'] ) && is_string( $_POST['operation'] ) ? sanitize_key( wp_unslash( $_POST['operation'] ) ) : 'save';
		if ( ! in_array( $operation, array( 'save', 'delete' ), true ) ) { wp_die( 'Operasi tidak valid.', '', array( 'response'=>400 ) ); }
		if ( $operation === 'delete' ) {
			SANRO_AI_Credential_Vault::delete( $provider );
		} else {
			$value = isset( $_POST['credential'] ) && is_string( $_POST['credential'] ) ? wp_unslash( $_POST['credential'] ) : '';
			if ( ! SANRO_AI_Credential_Vault::save( $provider, $value ) ) { wp_die( 'Credential tidak dapat disimpan dengan aman.', '', array( 'response' => 400 ) ); }
		}
		wp_safe_redirect( admin_url( 'admin.php?page=' . ( in_array( $provider, array( 'groq', 'openrouter' ), true ) ? 'sanro-ai-providers' : 'sanro-ai-advanced' ) . '&credential=' . ( $operation === 'delete' ? 'deleted' : 'saved' ) ) );
		exit;
	}
	/** Explicit provider only; a test never follows the selected public routing provider. */
	public static function connection_test(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Akses ini memerlukan administrator dan HTTPS.', '', array( 'response' => 403 ) ); }
		$provider = isset( $_POST['provider'] ) && is_string( $_POST['provider'] ) ? sanitize_key( wp_unslash( $_POST['provider'] ) ) : '';
		if ( ! in_array( $provider, array( 'groq', 'openrouter' ), true ) ) { wp_die( 'Pilih tes pada panel Groq atau OpenRouter.', '', array( 'response'=>400 ) ); }
		check_admin_referer( 'sanro_ai_connection_test_' . $provider );
		$s = SANRO_AI_Settings::get();
		$result = self::test_provider( $provider, $s );
		$records = (array) get_option( SANRO_AI_Admin_UI::TEST_OPTION, array() );
		$records[ $provider ] = array( 'result'=>$result, 'time'=>time(), 'fingerprint'=>SANRO_AI_Admin_UI::fingerprint( $provider, $s ) );
		update_option( SANRO_AI_Admin_UI::TEST_OPTION, $records, false );
		wp_safe_redirect( admin_url( 'admin.php?page=sanro-ai-providers#provider-' . $provider ) ); exit;
	}
	public static function test_provider( string $provider, array $s ): string {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { return 'provider'; }
		if ( ! in_array( $provider, array( 'groq', 'openrouter' ), true ) ) { return 'provider'; }
		if ( empty( $s['provider_test'] ) ) { return 'disabled'; }
		if ( ! empty( $s['ai_public_qa'] ) ) { return 'public'; }
		$key = SANRO_AI_Credential_Vault::get( $provider );
		if ( ! SANRO_AI_Input::credential( $key ) ) { return 'credential'; }
		if ( empty( $s[ $provider . '_privacy_verified' ] ) ) { return 'privacy'; }
		if ( empty( $s[ $provider . '_no_cost_verified' ] ) ) { return 'cost'; }
		$model = $provider === 'groq' ? (string) $s['groq_model'] : (string) $s['model'];
		if ( $provider === 'groq' ? $model !== SANRO_AI_Groq_Knowledge::MODEL : ! SANRO_AI_Usage::free_model( $model ) ) { return 'model'; }
		if ( get_transient( SANRO_AI_Usage::circuit( $provider . ':' . $model ) ) ) { return 'circuit'; }
		$url = $provider === 'groq' ? SANRO_AI_Groq_Knowledge::ENDPOINT : 'https://openrouter.ai/api/v1/chat/completions';
		if ( class_exists( 'WP_Http' ) && ( new WP_Http() )->block_request( $url ) ) { return 'outbound'; }
		if ( ! SANRO_AI_Actions::rate( 'private-provider-test', (string) get_current_user_id(), 1, 60 ) ) { return 'rate'; }
		if ( ! SANRO_AI_Usage::reserve( $s ) ) { return 'budget'; }
		$ok = $provider === 'groq' ? SANRO_AI_Groq_Knowledge::admin_test( $key ) : ( new SANRO_AI_OpenRouter( $model, $key ) )->test_connection();
		if ( ! $ok ) { set_transient( SANRO_AI_Usage::circuit( $provider . ':' . $model ), 1, 300 ); }
		return $ok ? 'passed' : 'failed';
	}
	public static function pilot_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Forbidden', '', array( 'response' => 403 ) ); }
		if ( ! is_ssl() ) { wp_die( 'Private Pilot requires HTTPS.', '', array( 'response' => 403 ) ); }
		nocache_headers();
		if ( ! headers_sent() ) { header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' ); }
		echo '<div class="wrap"><h1>Private Pilot — Sandra</h1><p>Administrator-only sandbox. Widget publik dan inference publik tetap mengikuti gate tersendiri. Pertanyaan memakai FAQ/Knowledge Base dan katalog publik. Data pesanan pelanggan tidak pernah ditampilkan dari layar pilot.</p><form id="sanro-private-pilot"><label for="sanro-pilot-query">Pertanyaan FAQ atau Knowledge Base</label><p><input id="sanro-pilot-query" class="large-text" maxlength="160" required></p><button class="button button-primary">Tanya SANRO</button><button type="button" class="button" data-pilot="products">Cari produk contoh</button><button type="button" class="button" data-pilot="whatsapp">Periksa WhatsApp</button></form><pre id="sanro-pilot-result" aria-live="polite"></pre><h2>Customer journey QA</h2><p>Guest OTP, order/payment ownership, resi dan tracking diuji hanya dengan fixture sintetis pada database QA. Layar ini tidak menerima order ID atau identifier pelanggan. AgenWebsite 9.3.0 mengikuti metadata yang tersimpan di WooCommerce; tidak ada API kurir tambahan.</p><p>Quick actions dan WhatsApp menggunakan konfigurasi SANRO tersimpan. Semua respons pilot diberi header no-store.</p></div>';
		echo '<script>(function(){const f=document.getElementById("sanro-private-pilot"),o=document.getElementById("sanro-pilot-result");function run(task){const d=new URLSearchParams({action:"sanro_ai_private_pilot",_ajax_nonce:' . wp_json_encode( wp_create_nonce( 'sanro_ai_private_pilot' ) ) . ',task:task,query:document.getElementById("sanro-pilot-query").value});fetch(ajaxurl,{method:"POST",credentials:"same-origin",cache:"no-store",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:d.toString()}).then(r=>r.json()).then(j=>{o.textContent=JSON.stringify(j.data||j,null,2)}).catch(()=>{o.textContent="Pilot tidak tersedia."})}f.addEventListener("submit",e=>{e.preventDefault();run("knowledge")});f.querySelectorAll("[data-pilot]").forEach(b=>b.addEventListener("click",()=>run(b.dataset.pilot)))})();</script>';
	}
	public static function pilot(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_send_json_error( array( 'message' => 'Private pilot denied.' ), 403 ); }
		check_ajax_referer( 'sanro_ai_private_pilot' );
		nocache_headers();
		if ( ! headers_sent() ) { header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' ); }
		$task = isset( $_POST['task'] ) && is_string( $_POST['task'] ) ? sanitize_key( wp_unslash( $_POST['task'] ) ) : '';
		if ( $task === 'whatsapp' ) { wp_send_json_success( array( 'available' => SANRO_AI_Settings::whatsapp() !== '', 'channel' => 'WhatsApp' ) ); }
		if ( $task === 'products' ) {
			$query = isset( $_POST['query'] ) && is_string( $_POST['query'] ) ? SANRO_AI_Input::text( wp_unslash( $_POST['query'] ) ) : '';
			if ( ! is_string( $query ) || strlen( $query ) > 80 || ! function_exists( 'wc_get_products' ) ) { wp_send_json_success( array( 'products' => array() ) ); }
			$items = array();
			foreach ( wc_get_products( array( 'status' => 'publish', 'visibility' => 'visible', 'limit' => 3, 's' => $query ) ) as $product ) {
				if ( ! $product || ! $product->is_visible() ) { continue; }
				$items[] = array( 'name' => SANRO_AI_Catalog::display_text( $product->get_name(), 12 ), 'price' => SANRO_AI_Catalog::display_text( $product->get_price_html(), 12 ), 'stock' => SANRO_AI_Catalog::stock( $product->get_stock_status() ) );
			}
			wp_send_json_success( array( 'products' => $items ) );
		}
		if ( $task === 'knowledge' ) {
			$query = isset( $_POST['query'] ) && is_string( $_POST['query'] ) ? SANRO_AI_Input::text( wp_unslash( $_POST['query'] ) ) : '';
			if ( ! is_string( $query ) || $query === '' || strlen( $query ) > 160 ) { wp_send_json_error( array( 'message' => 'Pertanyaan tidak valid.' ), 400 ); }
			$result = SANRO_AI_Knowledge::native_answer( $query );
			wp_send_json_success( array( 'answer' => $result['answer'], 'source' => $result['source'], 'ai' => false ) );
		}
		wp_send_json_error( array( 'message' => 'Gunakan fixture sintetis QA untuk order, pembayaran, OTP dan tracking.' ), 400 );
	}
}
