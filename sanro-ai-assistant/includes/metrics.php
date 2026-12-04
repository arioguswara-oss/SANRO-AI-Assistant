<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Metrics {
	const EVENTS = array( 'faq_hit', 'page_hit', 'no_match', 'catalog_hit', 'catalog_empty', 'estimate_ok', 'estimate_unavailable' );
	public static function key( string $event, string $day ): string {
		return hash_hmac( 'sha256', 'metric:' . $event . ':' . $day, wp_salt( 'auth' ) );
	}
	public static function record( string $event ): void {
		if ( ! in_array( $event, self::EVENTS, true ) || empty( SANRO_AI_Settings::get()['metrics_enabled'] ) ) {
			return;
		}
		if ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) {
			return;
		}
		global $wpdb;
		$table = SANRO_AI_Actions::table();
		$key   = self::key( $event, gmdate( 'Y-m-d' ) );
		$wpdb->query( $wpdb->prepare( "INSERT INTO $table (digest,expires,attempts) VALUES (%s,%d,1) ON DUPLICATE KEY UPDATE attempts=attempts+1", $key, time() + 8 * 86400 ) );
	}
	public static function report(): array {
		$result = array_fill_keys( self::EVENTS, 0 );
		if ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) {
			return $result;
		}
		global $wpdb;
		$table = SANRO_AI_Actions::table();
		foreach ( self::EVENTS as $event ) {
			$key              = self::key( $event, gmdate( 'Y-m-d' ) );
			$result[ $event ] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT attempts FROM $table WHERE digest=%s AND expires>%d", $key, time() ) );
		}
		return $result;
	}
}
