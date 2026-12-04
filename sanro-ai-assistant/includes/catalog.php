<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Catalog {
	public static function utf8_prefix( string $value, int $bytes ): string {
		$value = substr( $value, 0, max( 0, $bytes ) );
		while ( $value !== '' && preg_match( '//u', $value ) !== 1 ) {
			$value = substr( $value, 0, -1 );
		}
		return $value;
	}
	public static function display_text( $value, int $words = 30 ): string {
		if ( ! is_string( $value ) || $value === '' ) {
			return '';
		}
		$plain = html_entity_decode( wp_strip_all_tags( self::utf8_prefix( $value, 4096 ) ), ENT_QUOTES, 'UTF-8' );
		return wp_trim_words( sanitize_text_field( $plain ), max( 1, min( 60, $words ) ), '…' );
	}
	public static function stock( $value ): string {
		return is_string( $value ) && in_array( $value, array( 'instock', 'outofstock', 'onbackorder' ), true ) ? $value : 'unknown';
	}
	public static function origin( $url ): string {
		if ( ! is_string( $url ) || strlen( $url ) > 2048 ) {
			return '';
		}
		$p = wp_parse_url( $url );
		if ( ! is_array( $p ) || ! in_array( strtolower( $p['scheme'] ?? '' ), array( 'http', 'https' ), true ) || empty( $p['host'] ) || isset( $p['user'] ) || isset( $p['pass'] ) ) {
			return '';
		}
		$scheme = strtolower( $p['scheme'] );
		return $scheme . '://' . strtolower( $p['host'] ) . ':' . ( $p['port'] ?? ( $scheme === 'https' ? 443 : 80 ) );
	}
	public static function public_url( $url ): string {
		if ( self::origin( $url ) === '' || self::origin( $url ) !== self::origin( home_url( '/' ) ) ) {
			return '';
		}
		return esc_url_raw( $url );
	}
	public static function public_product( int $id ) {
		if ( $id < 1 || ! function_exists( 'wc_get_product' ) ) {
			return null;
		}
		$p = wc_get_product( $id );
		if ( ! $p || $p->get_status() !== 'publish' || ! in_array( $p->get_catalog_visibility(), array( 'visible', 'catalog', 'search' ), true ) || get_post_field( 'post_password', $id ) !== '' ) {
			return null;
		}
		return $p;
	}
	public static function studio_config( int $id ): ?array {
		if ( ! function_exists( 'sanro_studio_public_editor_config' ) ) {
			return null;
		}
		$c = sanro_studio_public_editor_config( $id );
		return is_array( $c ) && ! empty( $c['valid'] ) ? $c : null;
	}
	public static function price( $p ): array {
		$c = self::studio_config( (int) $p->get_id() );
		if ( $c !== null ) {
			$min = function_exists( 'sanro_studio_minimum_configured_price' ) ? sanro_studio_minimum_configured_price( $c ) : null;
			return array(
				'price'      => is_int( $min ) && $min > 0 ? 'Mulai dari Rp ' . number_format( $min, 0, ',', '.' ) : 'Harga custom belum tersedia',
				'price_type' => 'studio_estimate',
			);
		}
		if ( function_exists( 'sanro_studio_catalog_status' ) && sanro_studio_catalog_status( $p->get_id() ) === 'active' ) {
			return array(
				'price'      => 'Harga custom belum tersedia',
				'price_type' => 'studio_unavailable',
			);
		}
		return array(
			'price'      => self::display_text( $p->get_price_html(), 30 ),
			'price_type' => 'woocommerce',
		);
	}
	public static function estimate( int $id, string $size, ?string $front, ?string $back, int $quantity ): ?array {
		if ( $quantity < 1 || $quantity > 999 || strlen( $size ) > 40 || ( $front === null && $back === null ) ) {
			return null;
		}
		foreach ( array( $front, $back ) as $category ) {
			if ( $category !== null && ! in_array( $category, array( 'A6', 'A5', 'A4', 'A3', 'A3+' ), true ) ) {
				return null;
			}
		}
		$p = self::public_product( $id );
		if ( ! $p || ! $p->is_purchasable() || ! function_exists( 'get_woocommerce_currency' ) || get_woocommerce_currency() !== 'IDR' || ! function_exists( 'sanro_studio_profile_unit_price' ) ) {
			return null;
		}
		$c = self::studio_config( $id );
		if ( ! $c || ! is_array( $c['pricing'] ?? null ) ) {
			return null;
		}
		$profile          = $c['pricing'];
		$profile['valid'] = true;
		$q                = sanro_studio_profile_unit_price( $profile, $size, $front, $back );
		if ( empty( $q['valid'] ) || ( $q['currency'] ?? null ) !== 'IDR' || ! is_int( $q['unit_price'] ?? null ) || $q['unit_price'] < 1 || $q['unit_price'] > intdiv( PHP_INT_MAX, $quantity ) ) {
			return null;
		}
		return array(
			'price_type' => 'studio_estimate',
			'currency'   => 'IDR',
			'unit_price' => $q['unit_price'],
			'quantity'   => $quantity,
			'total'      => $q['unit_price'] * $quantity,
			'notice'     => 'Estimasi tarif cetak, bukan harga checkout. Desain, warna, stok, diskon dan ongkir belum divalidasi.',
		);
	}
	public static function routes(): void {
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/studio/estimate',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( SANRO_AI_Actions::class, 'catalog_gate' ),
				'callback'            => array( self::class, 'request_estimate' ),
			)
		);
	}
	public static function request_estimate( $req ) {
		$b = $req->get_json_params();
		if ( ! is_array( $b ) || ! is_int( $b['product_id'] ?? null ) || ! is_string( $b['size'] ?? null ) || ! is_int( $b['quantity'] ?? null ) ) {
			return new WP_Error( 'sanro_invalid', 'Estimasi tidak tersedia.', array( 'status' => 400 ) );
		}
		foreach ( array( 'front', 'back' ) as $side ) {
			if ( isset( $b[ $side ] ) && ! is_string( $b[ $side ] ) ) {
				return new WP_Error( 'sanro_invalid', 'Estimasi tidak tersedia.', array( 'status' => 400 ) );
			}
		}
		$r = self::estimate( $b['product_id'], $b['size'], $b['front'] ?? null, $b['back'] ?? null, $b['quantity'] );
		SANRO_AI_Metrics::record( $r ? 'estimate_ok' : 'estimate_unavailable' );
		return $r ?? new WP_Error( 'sanro_unavailable', 'Estimasi tidak tersedia. Gunakan editor desain atau WhatsApp.', array( 'status' => 422 ) );
	}
	public static function variations( $p ): array {
		if ( ! $p->is_type( 'variable' ) ) {
			return array();
		}
		$out = array();
		$ids = get_posts(
			array(
				'post_type'              => 'product_variation',
				'post_status'            => 'publish',
				'post_parent'            => (int) $p->get_id(),
				'posts_per_page'         => 20,
				'fields'                 => 'ids',
				'orderby'                => 'menu_order ID',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'suppress_filters'       => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		foreach ( array_slice( (array) $ids, 0, 20 ) as $id ) {
			$v = wc_get_product( $id );
			if ( ! $v || $v->get_status() !== 'publish' || (int) $v->get_parent_id() !== (int) $p->get_id() || ! $v->variation_is_visible() ) {
				continue;
			}
			$attributes = array();
			foreach ( array_slice( (array) $v->get_variation_attributes(), 0, 12, true ) as $key => $value ) {
				if ( ! is_string( $key ) || ! preg_match( '/\Aattribute_[a-z0-9_-]{1,80}\z/iD', $key ) || ! is_string( $value ) ) {
					continue;
				}
				$attribute = substr( $key, 10 );
				$label     = function_exists( 'wc_attribute_label' ) ? wc_attribute_label( $attribute, $p ) : ucwords( str_replace( array( 'pa_', '_', '-' ), array( '', ' ', ' ' ), $attribute ) );
				$label     = self::display_text( is_string( $label ) ? $label : '', 8 );
				if ( $label === '' ) {
					continue;
				}
				$display = self::display_text( $value, 8 );
				if ( strpos( $attribute, 'pa_' ) === 0 && function_exists( 'get_term_by' ) ) {
					$term = get_term_by( 'slug', $value, $attribute );
					if ( is_object( $term ) && is_string( $term->name ?? null ) ) {
						$display = self::display_text( $term->name, 8 );
					}
				}
				if ( $display === '' ) {
					continue;
				}
				$base   = $label;
				$suffix = 2;
				while ( array_key_exists( $label, $attributes ) ) {
					$label = $base . ' (' . $suffix++ . ')';
				}
				$attributes[ $label ] = $display;
			}
			$out[] = array(
				'attributes' => $attributes,
				'price'      => self::display_text( $v->get_price_html(), 30 ),
				'stock'      => self::stock( $v->get_stock_status() ),
			);
		}
		return $out;
	}
	public static function studio_sizes( int $product_id ): array {
		$config = self::studio_config( $product_id );
		$table  = $config['pricing']['table'] ?? null;
		if ( ! is_array( $table ) ) {
			return array();
		}
		$sizes = array();
		foreach ( array_slice( array_keys( $table ), 0, 30 ) as $size ) {
			if ( ! is_string( $size ) ) {
				continue;
			}
			$size = self::display_text( $size, 5 );
			if ( $size !== '' && strlen( $size ) <= 120 ) {
				$sizes[] = $size;
			}
		}
		return array_values( array_unique( $sizes ) );
	}
}
