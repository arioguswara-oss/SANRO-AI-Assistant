<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Schema {
	const OPTION  = 'sanro_ai_schema_version';
	const VERSION = 1;
	public static function ready(): bool {
		return (int) get_option( self::OPTION, 0 ) === self::VERSION; }
	public static function tables(): array {
		return array(
			SANRO_AI_Actions::table()      => array( 'digest', 'expires', 'attempts' ),
			SANRO_AI_Customer::table()     => array( 'challenge', 'proof', 'billing', 'order_id', 'expires', 'attempts' ),
			SANRO_AI_Conversation::table() => array( 'id', 'created', 'expires', 'question', 'answer' ),
		);
	}
	public static function verify(): bool {
		global $wpdb;
		foreach ( self::tables() as $table => $required ) {
			if ( ! preg_match( '/\A[a-zA-Z0-9_]+\z/D', $table ) || $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) {
				return false;
			}
			$columns = $wpdb->get_col( "SHOW COLUMNS FROM `$table`", 0 );
			if ( ! is_array( $columns ) || array_diff( $required, $columns ) ) {
				return false;
			}
			$keys = $wpdb->get_results( "SHOW INDEX FROM `$table` WHERE Key_name='PRIMARY'", ARRAY_A );
			if ( count( (array) $keys ) !== 1 || ( $keys[0]['Column_name'] ?? null ) !== $required[0] ) {
				return false;
			}
			$expiry = $wpdb->get_results( "SHOW INDEX FROM `$table` WHERE Key_name='expires'", ARRAY_A );
			if ( count( (array) $expiry ) !== 1 || ( $expiry[0]['Column_name'] ?? null ) !== 'expires' ) {
				return false;
			}
		}
		return true;
	}
	public static function release_lock( string $value ): void {
		global $wpdb;
		if ( $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s", 'sanro_ai_schema_lock', $value ) ) === 1 ) {
			wp_cache_delete( 'sanro_ai_schema_lock', 'options' );
		}
	}
	public static function migrate(): bool {
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}
		// Never downgrade a database marker written by a newer plugin.
		if ( (int) get_option( self::OPTION, 0 ) > self::VERSION ) {
			return false;
		}
		if ( self::ready() && self::verify() ) {
			return true;
		}
		$lease = bin2hex( random_bytes( 16 ) ) . ':' . ( time() + 120 );
		if ( ! add_option( 'sanro_ai_schema_lock', $lease, '', 'no' ) ) {
			$old = get_option( 'sanro_ai_schema_lock', '' );
			if ( ! is_string( $old ) || ! preg_match( '/\A[a-f0-9]{32}:([0-9]+)\z/D', $old, $m ) || (int) $m[1] >= time() ) {
				return false;
			}
			self::release_lock( $old );
			if ( ! add_option( 'sanro_ai_schema_lock', $lease, '', 'no' ) ) {
				return false;
			}
		}
		try {
			// Recheck after acquisition and invalidate readiness before any repair.
			if ( (int) get_option( self::OPTION, 0 ) > self::VERSION ) {
				return false;
			}
			update_option( self::OPTION, 0, false );
			SANRO_AI_Actions::install();
			SANRO_AI_Customer::install();
			SANRO_AI_Conversation::install();
			if ( ! self::verify() || get_option( 'sanro_ai_schema_lock', '' ) !== $lease || (int) substr( $lease, 33 ) <= time() ) {
				return false;
			}
			update_option( self::OPTION, self::VERSION, false );
			return self::ready();
		} catch ( Throwable $error ) {
			return false;
		} finally {
			self::release_lock( $lease );
		}
	}
	public static function setup(): void {
		if ( self::migrate() ) {
			SANRO_AI_Conversation::setup();
		}
	}
	public static function notice(): void {
		if ( current_user_can( 'manage_options' ) && ! self::ready() ) {
			echo '<div class="notice notice-error"><p>SANRO AI: skema database belum siap. Endpoint pelanggan dan tes AI diblokir. Periksa database sebelum melanjutkan.</p></div>';
		}
	}
}
