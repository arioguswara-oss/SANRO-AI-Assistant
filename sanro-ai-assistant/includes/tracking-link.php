<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Tracking_Link {
	public static function host( $v ): string {
		if ( ! is_string( $v ) ) {
			return '';
		}
		$v = strtolower( trim( $v ) );
		if ( strlen( $v ) > 253 || ! preg_match( '/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}\z/D', $v ) || preg_match( '/\.(?:local|internal|localhost|test|invalid|example)$/D', $v ) ) {
			return '';
		}
		return $v;
	}
	public static function url( $value, $allowed ): ?string {
		$host = self::host( $allowed );
		if ( $host === '' || ! is_string( $value ) || strlen( $value ) > 500 || preg_match( '/[\x00-\x20\x7f\\\\]/', $value ) ) {
			return null;
		}
		$p = wp_parse_url( $value );
		if ( ! is_array( $p ) || ( $p['scheme'] ?? '' ) !== 'https' || strtolower( $p['host'] ?? '' ) !== $host || isset( $p['user'] ) || isset( $p['pass'] ) || isset( $p['fragment'] ) || ( isset( $p['port'] ) && (int) $p['port'] !== 443 ) ) {
			return null;
		}
		return $value;
	}
	public static function metadata( $order, array $settings ): ?string {
		$key = SANRO_AI_Feature_QA::meta_key( $settings['shipment_url_key'] ?? null, 'url' );
		if ( $key === '' || $key === ( $settings['shipment_awb'] ?? null ) || $key === ( $settings['shipment_carrier'] ?? null ) ) {
			return null;
		}
		return self::url( $order->get_meta( $key, true ), $settings['shipment_url_host'] ?? null );
	}
}
