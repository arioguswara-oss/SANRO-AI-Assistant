<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Widget {
	public static function visible(): bool {
		if ( ! SANRO_AI_Settings::get()['enabled'] || is_admin() ) {
			return false;
		}
		if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'is_account_page' ) && is_account_page() ) ) {
			return false;
		}
		// No Studio source/API dependency; malformed editor markers remain excluded.
		if ( isset( $_GET['sanro_studio_editor'] ) && $_GET['sanro_studio_editor'] !== '1' ) {
			return false;
		}
		return SANRO_AI_Experience::page_allowed( SANRO_AI_Settings::get(), is_singular() ? (int) get_queried_object_id() : 0 );
	}
	public static function assets(): void {
		if ( ! self::visible() ) {
			return;
		}
		wp_enqueue_style( 'sanro-ai-widget', plugins_url( 'assets/widget.css', SANRO_AI_FILE ), array(), SANRO_AI_VERSION );
		wp_enqueue_script( 'sanro-ai-widget', plugins_url( 'assets/widget.js', SANRO_AI_FILE ), array(), SANRO_AI_VERSION, true );
		$settings = SANRO_AI_Settings::get();
		wp_localize_script(
			'sanro-ai-widget',
			'SANRO_AI_PUBLIC',
			array(
				'refusal'        => SANRO_AI_Experience::refusal( $settings ),
				'refusal_custom' => trim( (string) $settings['refusal'] ) !== '',
				'language'       => $settings['language'],
				'reviewDays'     => SANRO_AI_Conversation::days( $settings ),
				'site'           => home_url( '/' ),
				'owned'          => SANRO_AI_Customer_Session::enabled() ? rest_url( SANRO_AI_Actions::NS . '/order/owned' ) : '',
				'ownedList'      => SANRO_AI_Customer_Session::enabled() ? rest_url( SANRO_AI_Actions::NS . '/orders/owned' ) : '',
				'session'        => SANRO_AI_Customer_Session::enabled() ? admin_url( 'admin-ajax.php' ) : '',
				'account'        => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '',
				'reviewConsent'  => SANRO_AI_Conversation::enabled( $settings ),
				'publicAi'       => SANRO_AI_Feature_QA::public_ai_ready( $settings ),
				'catalog'        => rest_url( SANRO_AI_Actions::NS . '/catalog' ),
				'estimate'       => rest_url( SANRO_AI_Actions::NS . '/studio/estimate' ),
				'knowledge'      => rest_url( SANRO_AI_Actions::NS . '/knowledge' ),
				'orderStart'     => SANRO_AI_Customer::enabled() ? rest_url( SANRO_AI_Actions::NS . '/order/start' ) : '',
				'orderVerify'    => SANRO_AI_Customer::enabled() ? rest_url( SANRO_AI_Actions::NS . '/order/verify' ) : '',
				'faqs'           => SANRO_AI_Settings::faqs(),
			)
		);
	}
	public static function render(): void {
		if ( ! self::visible() ) {
			return;
		}
		$s      = SANRO_AI_Settings::get();
		$wa     = SANRO_AI_Settings::whatsapp();
		$avatar = $s['avatar'] ? wp_get_attachment_image_url( $s['avatar'], 'thumbnail' ) : '';
		$style  = sprintf( '--sa-color:%s;--sa-foreground:%s;--sa-size:%dpx;--sa-radius:%dpx;--sa-offset:%dpx;--sa-mobile:%dpx;--sa-mobile-side:%dpx', sanitize_hex_color( $s['color'] ) ?: '#1a1a1a', SANRO_AI_Settings::foreground( (string) $s['color'] ), (int) $s['size'], (int) $s['radius'], (int) $s['offset'], (int) $s['mobile_offset'], (int) $s['mobile_side_offset'] );
		echo '<aside id="sanro-ai-widget" class="sa-' . esc_attr( $s['side'] ) . ( ( $_GET['sanro_studio_editor'] ?? null ) === '1' ? ' sa-editor' : '' ) . '" style="' . esc_attr( $style ) . '" aria-label="Bantuan toko">';
		if ( $wa ) {
			echo '<a class="sa-fallback sa-whatsapp" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer">WhatsApp CS</a>';
		}
		echo '<button class="sa-launch" type="button" hidden aria-expanded="false" aria-controls="sanro-ai-panel" aria-label="' . esc_attr( SANRO_AI_Experience::label( $s, 'Buka bantuan', 'Open help' ) ) . '">';
		if ( $avatar ) {
			echo '<img src="' . esc_url( $avatar ) . '" alt="">';
		} else {
			echo SANRO_AI_Icons::svg( 'chat' );
		}
		echo '</button><section id="sanro-ai-panel" hidden aria-label="' . esc_attr( SANRO_AI_Experience::label( $s, 'Percakapan', 'Conversation' ) ) . '"><header><strong>' . esc_html( $s['name'] ) . '</strong>';
		if ( $wa ) {
			echo '<a class="sa-whatsapp" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">' . SANRO_AI_Icons::svg( 'whatsapp' ) . '</a>';
		}
		echo '<button type="button" class="sa-close" aria-label="Tutup bantuan">×</button></header><div class="sa-content"><div class="sa-messages" role="log" aria-live="polite"><p>' . esc_html( $s['greeting'] ) . '</p></div><div class="sa-quick">';
		if ( $s['show_faq_buttons'] ) {
			foreach ( SANRO_AI_Settings::faqs() as $i => $faq ) {
				echo '<button type="button" data-faq="' . esc_attr( (string) $i ) . '">' . esc_html( $faq['q'] ) . '</button>';
			}
		}
		foreach ( SANRO_AI_Experience::quick( $s ) as $action ) {
			if ( $action['type'] === 'link' ) {
				echo '<a href="' . esc_url( $action['value'] ) . '">' . esc_html( $action['label'] ) . '</a>';
			} elseif ( $action['type'] === 'faq' ) {
				echo '<button type="button" data-faq-question="' . esc_attr( $action['value'] ) . '">' . esc_html( $action['label'] ) . '</button>';
			} else {
				echo '<button type="button" data-question="' . esc_attr( $action['value'] ) . '">' . esc_html( $action['label'] ) . '</button>';
			}
		}
		if ( SANRO_AI_Customer_Session::enabled() ) {
			echo '<button type="button" class="sa-owned" data-i18n="owned">Pesanan akun saya</button>';
		}
		if ( SANRO_AI_Customer::enabled() ) {
			echo '<button type="button" class="sa-order" data-i18n="order">' . esc_html( SANRO_AI_Experience::label( $s, 'Cek pesanan', 'Check order' ) ) . '</button>';
		}
		echo '<button type="button" class="sa-search" data-i18n="search">' . esc_html( SANRO_AI_Experience::label( $s, 'Cari produk', 'Find products' ) ) . '</button><button type="button" class="sa-forget" data-i18n="forget">' . esc_html( SANRO_AI_Experience::label( $s, 'Hapus riwayat', 'Clear history' ) ) . '</button></div>';
		if ( $wa ) {
			echo '<label class="sa-handover-consent"><input type="checkbox"><span data-i18n="handover">' . esc_html( SANRO_AI_Experience::label( $s, 'Sertakan FAQ yang dibuka pada sesi ini dalam pesan WhatsApp (tanpa chat bebas atau data pesanan).', 'Include FAQs viewed this session in the WhatsApp message (no free chat or order data).' ) ) . '</span></label>';
		}
		if ( SANRO_AI_Feature_QA::public_ai_ready( $s ) ) {
			echo '<label class="sa-ai-consent"><input type="checkbox"><span data-i18n="aiConsent">Izinkan AI memilih sumber; kata kunci yang cocok dan judul halaman publik dikirim ke provider. Pertanyaan lengkap dan data pesanan tidak dikirim. Untuk pertanyaan ini saja.</span></label>';
		}
		echo '</div><form class="sa-form"><input type="text" maxlength="160" aria-label="' . esc_attr( SANRO_AI_Experience::label( $s, 'Pertanyaan atau nama produk', 'Question or product name' ) ) . '" placeholder="' . esc_attr( SANRO_AI_Experience::label( $s, 'Tulis pertanyaan…', 'Ask a question…' ) ) . '" required><button type="submit" data-i18n="send">' . esc_html( SANRO_AI_Experience::label( $s, 'Kirim', 'Send' ) ) . '</button></form>';
		if ( SANRO_AI_Conversation::enabled( $s ) ) {
			echo '<label class="sa-consent"><input type="checkbox" class="sa-review-consent"><span class="sa-review-consent-copy">' . esc_html( SANRO_AI_Experience::label( $s, 'Simpan pertanyaan umum dan jawaban ini untuk evaluasi toko selama maksimal ' . SANRO_AI_Conversation::days( $s ) . ' hari. Jangan masukkan data pribadi.', 'Save this general question and its answer for store review for up to ' . SANRO_AI_Conversation::days( $s ) . ' days. Do not enter personal data.' ) ) . '</span></label>';
		}
		echo '<small>Powered by Sanrotech.com</small></section></aside>';
	}
}
