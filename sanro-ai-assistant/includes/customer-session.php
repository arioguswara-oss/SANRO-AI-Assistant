<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Customer_Session {
	public static function enabled(): bool {
		$s = SANRO_AI_Settings::get();
		$enabled = ! empty( $s['order_lookup'] ) || ( defined( 'SANRO_AI_LOGIN_QA' ) && SANRO_AI_LOGIN_QA === true );
		return $enabled && is_ssl();
	}
	public static function nonce(): void {
		nocache_headers();
		if ( ! self::enabled() || ! is_user_logged_in() || ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
			wp_send_json_error( array( 'message' => 'Akses tidak tersedia.' ), 403 );
		}
		$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
		if ( ! is_string( $origin ) || strlen( $origin ) > 2048 || str_contains( $origin, '\\' ) || preg_match( '/[\x00-\x20\x7f]/', $origin ) ) {
			wp_send_json_error( array( 'message' => 'Akses tidak tersedia.' ), 403 );
		}
		$origin = wp_unslash( $origin );
		if ( $origin !== '' && ( ! is_array( $parsed = wp_parse_url( $origin ) ) || ! is_array( $home = wp_parse_url( home_url( '/' ) ) ) || isset( $parsed['user'] ) || isset( $parsed['pass'] ) || isset( $parsed['query'] ) || isset( $parsed['fragment'] ) || ! empty( $parsed['path'] ) || SANRO_AI_Knowledge_URL::origin( $parsed ) !== SANRO_AI_Knowledge_URL::origin( $home ) ) ) {
			wp_send_json_error( array( 'message' => 'Akses tidak tersedia.' ), 403 );
		}
		wp_send_json_success( array( 'nonce' => wp_create_nonce( 'wp_rest' ) ) );
	}
	public static function gate( $req ) {
		if ( ! self::enabled() || ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) || ! is_user_logged_in() || ! wp_verify_nonce( (string) $req->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
			return SANRO_AI_Actions::denied();
		}
		if ( ! SANRO_AI_Actions::rate( 'owned-order', (string) get_current_user_id(), 10, 60 ) ) {
			return SANRO_AI_Customer::limited();
		}
		return true;
	}
	public static function routes(): void {
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/order/owned',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'gate' ),
				'callback'            => array( self::class, 'lookup' ),
			)
		);
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/orders/owned',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'gate' ),
				'callback'            => array( self::class, 'recent' ),
			)
		);
	}
	public static function recent( $req ) {
		return SANRO_AI_Actions::owned_recent_orders(); }
	public static function lookup( $req ) {
		$b  = $req->get_json_params();
		$id = is_array( $b ) ? ( $b['order_id'] ?? null ) : null;
		if ( ! is_string( $id ) || ! preg_match( '/\A[1-9][0-9]{0,15}\z/D', $id ) ) {
			return SANRO_AI_Actions::denied();
		}
		return SANRO_AI_Actions::owned_order( (int) $id );
	}
}
