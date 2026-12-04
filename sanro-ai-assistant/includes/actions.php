<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Actions {
	const NS = 'sanro-ai/v1';
	public static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'sanro_ai_rate'; }
	public static function install(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE $table (
            digest char(64) NOT NULL,
            expires bigint(20) unsigned NOT NULL,
            attempts int(10) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (digest),
            KEY expires (expires)
        ) $charset;"
		);
	}
	// Reserve an admitted slot atomically; a later SELECT can observe another request's increment.
	private static function reserve_rate( string $key, int $expires, int $max ): bool {
		global $wpdb;
		$table = self::table();
		if ( $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $table (digest,expires,attempts) VALUES (%s,%d,0)", $key, $expires ) ) === false ) {
			return false;
		}
		$allowed = $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=attempts+1 WHERE digest=%s AND attempts<%d", $key, $max ) ) === 1;
		$wpdb->query( $wpdb->prepare( "DELETE FROM $table WHERE expires<=%d LIMIT 100", time() ) );
		return $allowed;
	}
	// Atomic fixed window; count admitted slots rather than all denied attempts.
	public static function rate( string $bucket, string $subject, int $max, int $seconds = 60 ): bool {
		if ( $max < 1 || $seconds < 1 || ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) ) {
			return false;
		}
		$w   = intdiv( time(), $seconds );
		$key = hash_hmac( 'sha256', $bucket . ':' . $subject . ':' . $w, wp_salt( 'auth' ) );
		return self::reserve_rate( $key, ( $w + 2 ) * $seconds, $max );
	}
	// Calendar-month budget for settings explicitly described as monthly.
	public static function rate_month( string $bucket, string $subject, int $max ): bool {
		if ( $max < 1 || ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) ) {
			return false;
		}
		$date    = new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) );
		$month   = $date->format( 'Y-m' );
		$expires = $date->modify( 'first day of next month' )->setTime( 0, 0 )->getTimestamp() + 86400;
		$key     = hash_hmac( 'sha256', $bucket . ':' . $subject . ':' . $month, wp_salt( 'auth' ) );
		return self::reserve_rate( $key, $expires, $max );
	}
	public static function diagnostic( string $event ): void {
		if ( ! in_array( $event, array( 'provider_ok', 'provider_denied', 'provider_failed', 'provider_rate', 'provider_circuit', 'gemini_ok', 'gemini_failed', 'openai_ok', 'groq_ok', 'cloudflare_ok' ), true ) ) {
			return;
		}
		$items   = (array) get_option( 'sanro_ai_diag', array() );
		$items   = array_values( array_filter( $items, static fn( $e )=>is_array( $e ) && isset( $e['time'] ) && $e['time'] >= time() - 86400 ) );
		$items[] = array(
			'time'  => time(),
			'event' => $event,
		);
		update_option( 'sanro_ai_diag', array_slice( $items, -20 ), false );
	}
	public static function registry(): array {
		return array(
			'product_search'  => array(
				'description' => 'Search public catalog',
				'schema'      => array( 'query' => 'string' ),
				'handler'     => array( self::class, 'products' ),
				'public'      => true,
			),
			'studio_estimate' => array(
				'description' => 'Read-only custom print tariff estimate',
				'schema'      => array(
					'product_id' => 'integer',
					'size'       => 'string',
					'front'      => 'nullable category',
					'back'       => 'nullable category',
					'quantity'   => 'integer',
				),
				'handler'     => array( SANRO_AI_Catalog::class, 'estimate' ),
				'public'      => true,
			),
			'order_status'    => array(
				'description' => 'Read owned order',
				'schema'      => array( 'order_id' => 'integer' ),
				'handler'     => array( self::class, 'owned_order' ),
				'public'      => false,
			),
		);
	}
	public static function routes(): void {
		register_rest_route(
			self::NS,
			'/catalog',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'catalog_gate' ),
				'callback'            => array( self::class, 'catalog' ),
			)
		);
	}
	public static function catalog_gate() {
		if ( ! SANRO_AI_Settings::get()['enabled'] ) {
			return new WP_Error( 'sanro_unavailable', 'Layanan tidak tersedia.', array( 'status' => 403 ) );
		}
		if ( ! self::rate( 'catalog-global', 'all', 120 ) || ! self::rate( 'catalog-ip', SANRO_AI_Input::peer(), 12 ) ) {
			return new WP_Error( 'sanro_limit', 'Coba lagi nanti.', array( 'status' => 429 ) );
		}
		return true;
	}
	public static function catalog( $req ) {
		$body = $req->get_json_params();
		$q    = is_array( $body ) ? ( $body['query'] ?? null ) : null;
		if ( ! is_string( $q ) ) {
			return new WP_Error( 'sanro_invalid', 'Masukkan nama produk.', array( 'status' => 400 ) );
		}
		return self::products( $q );
	}
	public static function products( string $q ) {
		$q = SANRO_AI_Input::text( $q );
		if ( ! is_string( $q ) || strlen( $q ) < 2 ) {
			return new WP_Error( 'sanro_invalid', 'Masukkan nama produk.', array( 'status' => 400 ) );
		}
		if ( ! function_exists( 'wc_get_product' ) || ! function_exists( 'wc_get_product_visibility_term_ids' ) ) {
			return new WP_Error( 'sanro_unavailable', 'Katalog tidak tersedia.', array( 'status' => 503 ) );
		}
		$visibility = wc_get_product_visibility_term_ids();
		// This endpoint is a search action: omit only products explicitly hidden from search.
		$ids  = array_filter( array( $visibility['exclude-from-search'] ?? 0 ) );
		$args = array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'has_password'        => false,
			's'                   => $q,
			'posts_per_page'      => 5,
			'fields'              => 'ids',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		);
		if ( $ids ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => array_values( $ids ),
					'operator' => 'NOT IN',
				),
			);
		}
		$result = array();
		foreach ( array_slice( (array) ( new WP_Query( $args ) )->posts, 0, 5 ) as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p || $p->get_status() !== 'publish' || ! in_array( $p->get_catalog_visibility(), array( 'visible', 'search' ), true ) || get_post_field( 'post_password', $id ) !== '' ) {
				continue;
			}
			$price    = SANRO_AI_Catalog::price( $p );
			$url      = SANRO_AI_Catalog::public_url( $p->get_permalink() );
			$result[] = array(
				'product_id'   => (int) $id,
				'name'         => SANRO_AI_Catalog::display_text( $p->get_name(), 30 ),
				'stock'        => SANRO_AI_Catalog::stock( $p->get_stock_status() ),
				'url'          => $url,
				'variations'   => $price['price_type'] === 'woocommerce' ? SANRO_AI_Catalog::variations( $p ) : array(),
				'studio_sizes' => $price['price_type'] === 'studio_estimate' ? SANRO_AI_Catalog::studio_sizes( (int) $id ) : array(),
			) + $price;
		}
		SANRO_AI_Metrics::record( $result ? 'catalog_hit' : 'catalog_empty' );
		return array( 'products' => $result );
	}
	// Internal only. Never register an order endpoint until guest verification is implemented.
	public static function owned_order( int $id ) {
		$uid = (int) get_current_user_id();
		if ( ! $uid || $id < 1 || ! function_exists( 'wc_get_order' ) ) {
			return self::denied();
		}
		$order = wc_get_order( $id );
		if ( ! $order || ! is_a( $order, 'WC_Order' ) || $order->get_type() !== 'shop_order' || (int) $order->get_customer_id() !== $uid ) {
			return self::denied();
		}
		return self::snapshot( $order );
	}
	// HPOS-compatible discovery for the signed-in customer; expose only IDs and normalized states.
	public static function owned_recent_orders(): array {
		$uid = (int) get_current_user_id();
		if ( ! $uid || ! function_exists( 'wc_get_orders' ) ) {
			return array( 'orders' => array() );
		}
		$orders = wc_get_orders(
			array(
				'customer_id' => $uid,
				'limit'       => 5,
				'orderby'     => 'date',
				'order'       => 'DESC',
				'return'      => 'objects',
			)
		);
		$out    = array();
		foreach ( array_slice( (array) $orders, 0, 5 ) as $order ) {
			if ( ! is_a( $order, 'WC_Order' ) || $order->get_type() !== 'shop_order' || (int) $order->get_customer_id() !== $uid ) {
				continue;
			}
			$status  = self::order_status( (string) $order->get_status() );
			$payment = self::payment_status( $order, $status );
			$out[]   = array(
				'order_id'       => (int) $order->get_id(),
				'order_status'   => $status,
				'payment_status' => $payment,
			);
			if ( count( $out ) >= 5 ) {
				break;
			}
		}
		return array( 'orders' => $out );
	}
	public static function denied() {
		return new WP_Error( 'sanro_denied', 'Akses tidak tersedia.', array( 'status' => 403 ) ); }
	// Minimal snapshot adapted from CAB 0.1.4; no billing data or unverified shipping mapping.
	public static function snapshot( $order ): array {
		$status = self::order_status( (string) $order->get_status() );
		return array(
			'order_id'          => (int) $order->get_id(),
			'order_status'      => $status,
			'payment_status'    => self::payment_status( $order, $status ),
			'shipment'          => class_exists( 'SANRO_AI_Feature_QA' ) ? SANRO_AI_Feature_QA::shipment( $order ) : null,
			'production_status' => null,
		);
	}
	public static function payment_status( $order, string $status ): string {
		$refund = method_exists( $order, 'get_total_refunded' ) ? $order->get_total_refunded() : null;
		return $status === 'refunded' ? 'refunded' : ( $status === 'unavailable' ? 'unavailable' : ( is_numeric( $refund ) && (float) $refund > 0 ? 'partially_refunded' : ( $order->get_date_paid() ? 'payment_recorded' : ( $order->is_paid() ? 'paid_status_only' : 'not_marked_paid' ) ) ) );
	}
	public static function order_status( string $status ): string {
		return in_array( $status, array( 'pending', 'processing', 'on-hold', 'completed', 'cancelled', 'refunded', 'failed', 'checkout-draft' ), true ) ? $status : 'unavailable';
	}
	public static function no_cache( $response, $server, $request ) {
		if ( strpos( $request->get_route(), '/' . self::NS . '/' ) === 0 && method_exists( $response, 'header' ) ) {
			$response->header( 'Cache-Control', 'private, no-store, max-age=0' );
		}
		return $response;
	}
}
