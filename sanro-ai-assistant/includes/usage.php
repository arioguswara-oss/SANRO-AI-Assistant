<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Usage {
	public static function free_model( $v ): bool {
		return is_string( $v ) && preg_match( '~\A[a-z0-9._-]+/[a-z0-9._-]+:free\z~D', trim( $v ) ) === 1;
	}
	public static function models( array $s ): array {
		$models = array();
		$keys = array( 'model' );
		if ( ( $s['ai_provider'] ?? 'openrouter' ) === 'openrouter' && ( $s['ai_fallback'] ?? 'none' ) === 'openrouter-free' ) { $keys[] = 'fallback_model'; }
		foreach ( $keys as $k ) {
			$v = $s[ $k ] ?? null;
			if ( self::free_model( $v ) ) {
				$models[] = trim( $v );
			}
		}
		return array_values( array_unique( $models ) );
	}
	public static function bucket( string $period ): array {
		$date = new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) );
		if ( $period === 'day' ) {
			$label = $date->format( 'Y-m-d' );
			$end   = $date->modify( 'tomorrow' )->setTime( 0, 0 ); } elseif ( $period === 'month' ) {
			$label = $date->format( 'Y-m' );
			$end   = $date->modify( 'first day of next month' )->setTime( 0, 0 ); } else {
				throw new InvalidArgumentException( 'Invalid period' );
			}
			return array( hash_hmac( 'sha256', 'ai-usage:' . $period . ':' . $label, wp_salt( 'auth' ) ), $end->getTimestamp() + 86400 );
	}
	public static function reserve_period( string $period, int $cap ): bool {
		global $wpdb;
		if ( $cap < 1 || ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) ) {
			return false;
		}
		[$key, $expires] = self::bucket( $period );
		$table           = SANRO_AI_Actions::table();
		$ok              = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $table (digest,expires,attempts) VALUES (%s,%d,0)", $key, $expires ) );
		if ( $ok === false ) {
			return false;
		}
		// Atomic conditional increment. Only an acquired slot may initiate a request.
		return $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=attempts+1 WHERE digest=%s AND attempts<%d", $key, $cap ) ) === 1;
	}
	public static function reserve( array $s ): bool {
		// Conservative accounting: a daily reservation is not refunded if monthly cap rejects it.
		return self::reserve_period( 'day', max( 1, min( 3, (int) ( $s['ai_daily'] ?? 3 ) ) ) )
			&& self::reserve_period( 'month', max( 1, min( 30, (int) ( $s['ai_monthly'] ?? 30 ) ) ) );
	}
	public static function count( string $period ): int {
		if ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) {
			return 0;
		}
		global $wpdb;
		[$key] = self::bucket( $period );
		$table = SANRO_AI_Actions::table();
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT attempts FROM $table WHERE digest=%s", $key ) );
	}
	public static function circuit( string $model ): string {
		return 'sanro_ai_circuit_' . hash( 'sha256', $model );
	}
	public static function run( array $s, string $key ): string {
		if ( empty( $s['provider_test'] ) || ! SANRO_AI_Input::credential( $key ) || ! self::models( $s ) ) {
			return 'provider_denied';
		}
		$attempted = false;
		foreach ( self::models( $s ) as $model ) {
			if ( get_transient( self::circuit( $model ) ) ) {
				continue;
			}
			if ( ! self::reserve( $s ) ) {
				return 'provider_rate';
			}
			$attempted = true;
			$provider  = new SANRO_AI_OpenRouter( $model, $key );
			if ( $provider->test_connection() ) {
				delete_transient( self::circuit( $model ) );
				return 'provider_ok'; }
			set_transient( self::circuit( $model ), 1, 300 );
		}
		return $attempted ? 'provider_failed' : 'provider_circuit';
	}
}
