<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/agenwebsite-tracking.php';
final class SANRO_AI_Feature_QA {
	public static function enabled( string $constant ): bool {
		return defined( $constant ) && constant( $constant ) === true;
	}
	public static function public_ai_ready( array $s ): bool {
		if ( class_exists( 'SANRO_AI_Chat' ) ) { return SANRO_AI_Chat::can_select( false, $s ); }
		if ( class_exists( 'SANRO_AI_Groq_Knowledge' ) && ( $s['ai_provider'] ?? 'openrouter' ) === 'groq' ) {
			return SANRO_AI_Groq_Knowledge::public_ready( $s );
		}
	$key = class_exists( 'SANRO_AI_Credential_Vault' ) ? SANRO_AI_Credential_Vault::get( 'openrouter' ) : ( defined( 'SANRO_AI_OPENROUTER_KEY' ) && is_string( SANRO_AI_OPENROUTER_KEY ) ? SANRO_AI_OPENROUTER_KEY : '' );
		$privacy = ! empty( $s['openrouter_privacy_verified'] ) || self::enabled( 'SANRO_AI_OPENROUTER_PRIVACY_VERIFIED' );
		$no_cost = ! empty( $s['openrouter_no_cost_verified'] ) || self::enabled( 'SANRO_AI_OPENROUTER_NO_COST_VERIFIED' );
		return $privacy && $no_cost && ! empty( $s['ai_public_qa'] ) && ! empty( $s['enabled'] ) && is_ssl() && SANRO_AI_Usage::models( $s ) !== array() && SANRO_AI_Input::credential( $key );
	}
	public static function meta_key( $value, string $kind ): string {
		if ( ! is_string( $value ) || ! preg_match( '/\A[a-zA-Z0-9_.-]{1,100}\z/D', $value ) ) {
			return '';
		}
		$pattern = $kind === 'awb' ? '/awb|resi|track/i' : ( $kind === 'url' ? '/track.*(?:url|link)|(?:url|link).*track/i' : '/courier|kurir|carrier/i' );
		if ( preg_match( '/billing|address|phone|email|token|secret|password|customer/i', $value ) || ! preg_match( $pattern, $value ) ) {
			return '';
		}
		return $value;
	}
	public static function response_index( string $raw, int $labels ): ?string {
		if ( $labels < 2 || $labels > 3 ) {
			return null;
		}
		$text = SANRO_AI_Chat_Completion::content( $raw );
		if ( $text === null ) {
			return null;
		}
		return $text === '0' || ( preg_match( '/\A[1-3]\z/D', $text ) && (int) $text <= $labels ) ? $text : null;
	}
	public static function shipment( $order ): ?array {
		$s = SANRO_AI_Settings::get();
		if ( empty( $s['shipment_verified'] ) && ! self::enabled( 'SANRO_AI_SHIPMENT_QA' ) ) { return null; }
		if ( empty( $s['shipment_verified'] ) || ! is_object( $order ) || ! method_exists( $order, 'get_meta' ) ) {
			return null;
		}
		$a = self::meta_key( $s['shipment_awb'] ?? null, 'awb' );
		$c = self::meta_key( $s['shipment_carrier'] ?? null, 'carrier' );
		// Select the verified vendor contract without duplicating courier settings.
		if ( ( $s['shipment_awb'] ?? '' ) === '' && ( $s['shipment_carrier'] ?? '' ) === '' && defined( 'AW_SHIPPING_VERSION' ) && AW_SHIPPING_VERSION === '9.3.0' ) {
			return SANRO_AI_AgenWebsite_Tracking::read( $order, $s );
		}
		if ( $a === '' || $c === '' || $a === $c ) {
			return null;
		}
		if ( $a === SANRO_AI_AgenWebsite_Tracking::AWB && $c === SANRO_AI_AgenWebsite_Tracking::CARRIER ) {
			return SANRO_AI_AgenWebsite_Tracking::read( $order, $s );
		}
		$awb     = $order->get_meta( $a, true );
		$carrier = $order->get_meta( $c, true );
		if ( ! is_string( $awb ) || ! is_string( $carrier ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9-]{5,63}\z/D', $awb ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9 ._-]{0,59}\z/D', $carrier ) ) {
			return null;
		}
		$result = array(
			'awb'     => $awb,
			'carrier' => $carrier,
			'status'  => null,
		);
		$url    = class_exists( 'SANRO_AI_Tracking_Link' ) ? SANRO_AI_Tracking_Link::metadata( $order, $s ) : null;
		if ( $url !== null ) {
			$result['tracking_url'] = $url;
		}
		$cached = class_exists( 'SANRO_AI_Tracking_Cache' ) && method_exists( $order, 'get_id' ) ? SANRO_AI_Tracking_Cache::for_order( (int) $order->get_id(), $result ) : null;
		if ( $cached !== null ) {
			$result['status']  = $cached['status'];
			$result['history'] = $cached['events']; }
		return $result;
	}
	public static function ranker( array $s ): ?callable {
		// Groq owns its context/privacy/rate gates in Knowledge; never create an alternate lane.
		if ( ( $s['ai_provider'] ?? 'openrouter' ) === 'groq' || self::enabled( 'SANRO_AI_PUBLIC_GROQ_QA' ) ) {
			return null;
		}
		if ( ( $s['ai_provider'] ?? 'openrouter' ) === 'groq' || ! self::public_ai_ready( $s ) ) {
			return null;
		}
		$key   = class_exists( 'SANRO_AI_Credential_Vault' ) ? SANRO_AI_Credential_Vault::get( 'openrouter' ) : ( is_string( SANRO_AI_OPENROUTER_KEY ) ? SANRO_AI_OPENROUTER_KEY : '' );
		$steps = array();
		foreach ( SANRO_AI_Usage::models( $s ) as $model ) {
			$adapter = new SANRO_AI_OpenRouter( $model, $key );
			$steps[] = array(
				'id'     => $model,
				'select' => array( $adapter, 'rank_source' ),
			);
		}
		$router = new SANRO_AI_Router(
			$steps,
			static fn()=>SANRO_AI_Usage::reserve( $s ),
			static fn( $id )=> (bool) get_transient( SANRO_AI_Usage::circuit( $id ) ),
			static function ( $id ): void {
				set_transient( SANRO_AI_Usage::circuit( $id ), 1, 300 ); }
		);
		// Creation is already gated. Consent remains per-turn in Knowledge::answer.
		return $router->ranker(
			array(
				'enabled' => true,
				'privacy' => true,
				'no_cost' => true,
				'consent' => true,
			)
		);
	}
}
