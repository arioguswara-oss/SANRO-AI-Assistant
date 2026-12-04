<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Review {
	// Admin-curated questions only. No automatic transcript collection.
	const OPTION = 'sanro_ai_review_v1';
	public static function can_add(): bool {
		return SANRO_AI_Conversation::days( SANRO_AI_Settings::get() ) > 0; }
	public static function rows(): array {
		$rows   = (array) get_option( self::OPTION, array() );
		$valid  = array_values( array_filter( $rows, static fn( $x )=>is_array( $x ) && isset( $x['id'], $x['question'], $x['created'] ) && is_string( $x['question'] ) ) );
		$active = SANRO_AI_Experience::review_active( $valid, (int) ( SANRO_AI_Settings::get()['review_days'] ?? 0 ), time() );
		if ( $active !== $rows ) {
			update_option( self::OPTION, $active, false );
		}
		return $active;
	}
	public static function save(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'sanro_ai_review' );
		$rows   = self::rows();
		$delete = $_POST['delete'] ?? null;
		if ( is_string( $delete ) && preg_match( '/\A[a-f0-9]{32}\z/D', $delete ) ) {
			$rows = array_values( array_filter( $rows, static fn( $x )=>$x['id'] !== $delete ) );
		} else {
			if ( ! self::can_add() ) {
				wp_die( 'Atur retensi review lebih dari 0 hari sebelum menambah catatan.' );
			}
			$q = $_POST['question'] ?? null;
			if ( ! is_string( $q ) || strlen( $q ) > 400 ) {
				wp_die( 'Pertanyaan tidak valid.' );
			}
			$q = trim( sanitize_text_field( wp_unslash( $q ) ) );
			// Conservative rejection, not a comprehensive PII detector.
			if ( $q === '' || preg_match( '/[@0-9]/', $q ) || empty( $_POST['confirm_public'] ) ) {
				wp_die( 'Gunakan pertanyaan umum tanpa identitas, nomor pesanan, nomor telepon atau email.' );
			}
			if ( count( $rows ) >= 100 ) {
				wp_die( 'Hapus pertanyaan lama terlebih dahulu.' );
			}
			$rows[] = array(
				'id'       => bin2hex( random_bytes( 16 ) ),
				'question' => $q,
				'created'  => time(),
			);
		}
		update_option( self::OPTION, $rows, false );
		wp_safe_redirect( admin_url( 'admin.php?page=sanro-ai-review' ) );
		exit;
	}
	public static function page( bool $embedded = false ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		echo '<div class="wrap"><' . ( $embedded ? 'h2' : 'h1' ) . '>Percakapan — daftar evaluasi manual</' . ( $embedded ? 'h2' : 'h1' ) . '><p>Catatan manual terpisah dari interaksi KB yang disetujui pelanggan. Catat hanya pertanyaan umum yang telah dihapus identitasnya. Tidak ada jawaban otomatis yang dimasukkan ke Knowledge Base. Hapus catatan setelah review. Retensi opsional diproses saat daftar dibuka, disimpan, dan WP-Cron harian.</p>';
		if ( self::can_add() ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sanro_ai_review">';
			wp_nonce_field( 'sanro_ai_review' );
			echo '<p><textarea name="question" maxlength="400" rows="3" class="large-text" required></textarea></p><p><label><input type="checkbox" name="confirm_public" required> Tidak mengandung data pribadi atau transaksi.</label></p>';
			submit_button( 'Tambah pertanyaan' );
			echo '</form>'; } else {
			echo '<p>Penambahan catatan dinonaktifkan karena retensi disetel 0 hari. Atur retensi positif di Pengaturan bila penyimpanan manual disetujui.</p>';
			}
			foreach ( self::rows() as $row ) {
				echo '<p>' . esc_html( $row['question'] ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sanro_ai_review"><input type="hidden" name="delete" value="' . esc_attr( $row['id'] ) . '">';
				wp_nonce_field( 'sanro_ai_review' );
				submit_button( 'Hapus setelah review', 'secondary', 'submit', false );
				echo '</form>';
			}
			SANRO_AI_Conversation::render();
			echo '</div>';
	}
}
