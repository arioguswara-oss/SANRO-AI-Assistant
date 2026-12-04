<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Conversation {
	const CRON = 'sanro_ai_daily_cleanup';
	public static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'sanro_ai_conversation'; }
	public static function install(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE $table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            created bigint(20) unsigned NOT NULL,
            expires bigint(20) unsigned NOT NULL,
            question text NOT NULL,
            answer text NOT NULL,
            PRIMARY KEY  (id),
            KEY expires (expires)
        ) $charset;"
		);
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) === $table ) {
			update_option( 'sanro_ai_conversation_schema', 1, false );
		}
	}
	public static function setup(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( (int) get_option( 'sanro_ai_conversation_schema', 0 ) !== 1 ) {
			self::install();
		}
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_event( time() + 3600, 'daily', self::CRON );
		}
	}
	public static function settings_updated( $old, $new ): void {
		if ( ! is_array( $new ) || ( is_array( $old ) && self::days( $old ) === self::days( $new ) ) ) {
			return;
		}
		// Retention reductions and zero-retention changes must apply without waiting for WP-Cron.
		self::cleanup();
	}
	public static function enabled( array $s ): bool {
		return defined( 'SANRO_AI_CONVERSATION_QA' ) && SANRO_AI_CONVERSATION_QA === true && ! empty( $s['enabled'] ) && ! empty( $s['conversation_qa'] ) && self::days( $s ) > 0 && is_ssl() && (int) get_option( 'sanro_ai_conversation_schema', 0 ) === 1;
	}
	public static function days( array $s ): int {
		return max( 0, min( 90, (int) ( $s['review_days'] ?? 0 ) ) ); }
	public static function safe_question( string $q ): bool {
		return strlen( $q ) >= 4 && strlen( $q ) <= 160 && preg_match( '/\A[\p{L} ?!.,\-]+\z/uD', $q ) === 1 && ! preg_match( '/\b(?:email|alamat|password|sandi|otp|token|nomor|telepon|rekening|resi|pesanan|order|wa|whatsapp)\b/iu', $q );
	}
	public static function record( string $q, array $result, $consent ): bool {
		$s = SANRO_AI_Settings::get();
		if ( $consent !== true || ! self::enabled( $s ) || ! self::safe_question( $q ) ) {
			return false;
		}
		if ( ! SANRO_AI_Actions::rate( 'review-global', 'all', 100, 86400 ) || ! SANRO_AI_Actions::rate( 'review-ip', SANRO_AI_Input::peer(), 5, 3600 ) ) {
			return false;
		}
		global $wpdb;
		$now    = time();
		$answer = $result['answer'] ?? null;
		$answer = is_string( $answer ) ? wp_trim_words( $answer, 100, '…' ) : '';
		return $wpdb->insert(
			self::table(),
			array(
				'created'  => $now,
				'expires'  => $now + self::days( $s ) * 86400,
				'question' => $q,
				'answer'   => $answer,
			),
			array( '%d', '%d', '%s', '%s' )
		) === 1;
	}
	public static function cleanup(): void {
		if ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) {
			return;
		}
		global $wpdb;
		$now   = time();
		$table = self::table();
		$days  = self::days( SANRO_AI_Settings::get() );
		if ( $days > 0 ) {
			$wpdb->query( $wpdb->prepare( "DELETE FROM $table WHERE expires<=%d OR created<%d", $now, $now - $days * 86400 ) );
		} else {
			$wpdb->query( "DELETE FROM $table" );
		}
		$otp  = SANRO_AI_Customer::table();
		$rate = SANRO_AI_Actions::table();
		$wpdb->query( $wpdb->prepare( "DELETE FROM $otp WHERE expires<=%d", $now ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM $rate WHERE expires<=%d", $now ) );
		SANRO_AI_Review::rows();
	}
	public static function delete(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'sanro_ai_delete_conversation' );
		$id = $_POST['id'] ?? null;
		if ( ! is_string( $id ) || ! preg_match( '/\A[1-9][0-9]{0,15}\z/D', $id ) ) {
			wp_die( 'Invalid record' );
		}
		global $wpdb;
		$wpdb->delete( self::table(), array( 'id' => (int) $id ), array( '%d' ) );
		wp_safe_redirect( admin_url( 'admin.php?page=sanro-ai-review' ) );
		exit;
	}
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) {
			echo '<p>Database belum siap.</p>';
			return; }
		self::cleanup();
		global $wpdb;
		$table = self::table();
		$rows  = $wpdb->get_results( "SELECT id,created,question,answer FROM $table ORDER BY id DESC LIMIT 100", ARRAY_A );
		echo '<h2>Interaksi Knowledge Base yang disetujui pelanggan</h2><p>QA default OFF. Satu pertanyaan umum dan jawaban sumber per catatan; tanpa identitas sesi, pesanan atau OTP. Maksimal 100 catatan terbaru. Retensi melalui WP-Cron (bergantung pada eksekusi cron website). Jangan masukkan data pribadi.</p>';
		foreach ( (array) $rows as $row ) {
			echo '<p><strong>' . esc_html( $row['question'] ) . '</strong><br>' . esc_html( $row['answer'] !== '' ? $row['answer'] : 'Belum terjawab' ) . '<br>' . esc_html( gmdate( 'Y-m-d H:i', (int) $row['created'] ) . ' UTC' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sanro_ai_delete_conversation"><input type="hidden" name="id" value="' . esc_attr( (string) $row['id'] ) . '">';
			wp_nonce_field( 'sanro_ai_delete_conversation' );
			submit_button( 'Hapus', 'secondary', 'submit', false );
			echo '</form>';
		}
	}
}
