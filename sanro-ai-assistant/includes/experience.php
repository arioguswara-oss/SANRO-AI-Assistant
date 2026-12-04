<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Experience {
	public static function defaults(): array {
		return array(
			'visibility'       => 'all',
			'visible_pages'    => '',
			'language'         => 'id',
			'tone'             => 'neutral',
			'refusal'          => '',
			'quick_actions'    => '',
			'show_faq_buttons' => true,
			'review_days'      => 0,
		);
	}
	public static function clean( array $v ): array {
		$d = self::defaults();
		foreach ( array(
			'visibility' => array( 'all', 'selected' ),
			'language'   => array( 'id', 'en', 'auto' ),
			'tone'       => array( 'neutral', 'friendly', 'formal' ),
		) as $k => $allowed ) {
			$d[ $k ] = in_array( $v[ $k ] ?? null, $allowed, true ) ? $v[ $k ] : $d[ $k ];
		}
		$d['visible_pages']    = implode( ',', SANRO_AI_Knowledge::ids( $v['visible_pages'] ?? '' ) );
		$d['refusal']          = is_string( $v['refusal'] ?? null ) ? sanitize_text_field( substr( $v['refusal'], 0, 500 ) ) : '';
		$d['quick_actions']    = is_string( $v['quick_actions'] ?? null ) ? sanitize_textarea_field( substr( $v['quick_actions'], 0, 4000 ) ) : '';
		$d['show_faq_buttons'] = ! empty( $v['show_faq_buttons'] );
		$days                  = $v['review_days'] ?? 0;
		$d['review_days']      = is_scalar( $days ) ? max( 0, min( 90, (int) $days ) ) : 0;
		return $d;
	}
	public static function page_allowed( array $s, int $id ): bool {
		return ( $s['visibility'] ?? 'all' ) === 'all' || ( $id > 0 && in_array( $id, SANRO_AI_Knowledge::ids( $s['visible_pages'] ?? '' ), true ) );
	}
	public static function label( array $s, string $id, string $en ): string {
		return ( $s['language'] ?? 'id' ) === 'en' ? $en : $id; }
	public static function refusal( array $s ): string {
		if ( is_string( $s['refusal'] ?? null ) && trim( $s['refusal'] ) !== '' ) {
			return $s['refusal'];
		}
		$texts = array(
			'neutral'  => array( 'Informasi belum tersedia dalam sumber toko. Hubungi WhatsApp CS.', 'This information is not available in our store sources. Please contact WhatsApp support.' ),
			'friendly' => array( 'Maaf, belum ada informasi itu di sumber toko. Yuk hubungi WhatsApp CS.', 'Sorry, we do not have that information yet. Please contact us on WhatsApp.' ),
			'formal'   => array( 'Mohon maaf, informasi tersebut tidak tersedia dalam sumber resmi toko. Silakan hubungi layanan pelanggan.', 'We apologize; this information is not available in the approved store sources. Please contact customer service.' ),
		);
		$pair  = $texts[ $s['tone'] ?? 'neutral' ] ?? $texts['neutral'];
		return self::label( $s, $pair[0], $pair[1] );
	}
	public static function quick( array $s ): array {
		$out  = array();
		$home = wp_parse_url( home_url( '/' ) );
		if ( ! is_array( $home ) ) {
			return array();
		}
		foreach ( preg_split( '/\R/', (string) ( $s['quick_actions'] ?? '' ) ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line, 3 ) );
			if ( count( $p ) !== 3 || $p[0] === '' || strlen( $p[0] ) > 80 || $p[2] === '' ) {
				continue;
			}
			if ( $p[1] === 'question' && strlen( $p[2] ) <= 160 ) {
				$out[] = array(
					'label' => $p[0],
					'type'  => 'question',
					'value' => $p[2],
				);
			} elseif ( $p[1] === 'faq' && strlen( $p[2] ) <= 160 && class_exists( 'SANRO_AI_Settings' ) ) {
				foreach ( SANRO_AI_Settings::faqs() as $faq ) {
					if ( strcasecmp( $faq['q'], $p[2] ) === 0 ) {
						$out[] = array(
							'label' => $p[0],
							'type'  => 'faq',
							'value' => $faq['q'],
						);
						break; }
				}
			} elseif ( $p[1] === 'link' && strlen( $p[2] ) <= 500 && ! preg_match( '/[\x00-\x20\x7f\\\\]/', $p[2] ) ) {
				$url = wp_parse_url( $p[2] );
				if ( is_array( $url ) && ! isset( $url['query'] ) && ! isset( $url['fragment'] ) && SANRO_AI_Knowledge_URL::origin( $url ) !== '' && SANRO_AI_Knowledge_URL::origin( $url ) === SANRO_AI_Knowledge_URL::origin( $home ) ) {
					$out[] = array(
						'label' => $p[0],
						'type'  => 'link',
						'value' => $p[2],
					);
				}
			}
			if ( count( $out ) >= 8 ) {
				break;
			}
		}
		return $out;
	}
	public static function review_active( array $rows, int $days, int $now ): array {
		if ( $days <= 0 ) {
			return array();
		}
		return array_values( array_filter( $rows, static fn( $r )=>isset( $r['created'] ) && (int) $r['created'] >= $now - min( 90, $days ) * 86400 ) );
	}
	public static function fields( array $s, string $o ): void {
		echo '<h2>Widget experience</h2><p>Strict Business Context: ON (fixed). Language applies to core widget labels and fallback, not source text.</p>';
		foreach ( array(
			'visibility' => array(
				'all'      => 'Semua halaman aman',
				'selected' => 'Hanya ID halaman yang dipilih',
			),
			'language'   => array(
				'id'   => 'Indonesia',
				'en'   => 'English',
				'auto' => 'Deteksi bahasa browser (Indonesia/English)',
			),
			'tone'       => array(
				'neutral'  => 'Netral',
				'friendly' => 'Ramah',
				'formal'   => 'Formal',
			),
		) as $k => $choices ) {
			echo '<p><label>' . esc_html( $k ) . ' <select name="' . esc_attr( $o . '[' . $k . ']' ) . '">';
			foreach ( $choices as $v => $label ) {
				echo '<option value="' . esc_attr( $v ) . '" ' . selected( $s[ $k ], $v, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select></label></p>';
		}
		foreach ( array(
			'visible_pages' => 'ID halaman yang diizinkan (koma)',
			'refusal'       => 'Pesan jika sumber tidak tersedia (opsional)',
		) as $k => $label ) {
			echo '<p><label>' . esc_html( $label ) . '<br><input id="sa-setting-' . esc_attr( $k ) . '" class="regular-text" name="' . esc_attr( $o . '[' . $k . ']' ) . '" value="' . esc_attr( (string) $s[ $k ] ) . '"></label></p>';
		}
		echo '<p><label><input id="sa-setting-show_faq_buttons" type="checkbox" name="' . esc_attr( $o . '[show_faq_buttons]' ) . '" value="1" ' . checked( $s['show_faq_buttons'], true, false ) . '> Tampilkan tombol FAQ</label></p><p><label>Quick actions (maks. 8; Label | faq | pertanyaan FAQ persis, Label | question | pertanyaan, atau Label | link | URL website sendiri)<br><textarea rows="5" class="large-text" name="' . esc_attr( $o . '[quick_actions]' ) . '">' . esc_textarea( $s['quick_actions'] ) . '</textarea></label></p>';
	}
}
