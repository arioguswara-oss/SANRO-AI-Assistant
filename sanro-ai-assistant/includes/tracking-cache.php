<?php
defined( 'ABSPATH' ) || exit;
/** Local infrastructure only. It never calls a carrier API or maps carrier metadata. */
final class SANRO_AI_Tracking_Cache {
	const TTL           = 300;
	const DELIVERED_TTL = 7776000;
	const LOCK_TTL      = 30;
	const STATES        = array( 'pre_transit', 'in_transit', 'out_for_delivery', 'delivered', 'exception', 'unknown' );
	public static function key( int $order_id, array $shipment ): string {
		$awb     = $shipment['awb'] ?? null;
		$carrier = $shipment['carrier'] ?? null;
		if ( $order_id < 1 || ! is_string( $awb ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9-]{5,63}\z/D', $awb ) || ! is_string( $carrier ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9 ._-]{0,59}\z/D', $carrier ) ) {
			return '';
		}
		return hash_hmac( 'sha256', 'tracking-cache:' . $order_id . ':' . strtolower( $carrier ) . ':' . $awb, wp_salt( 'auth' ) );
	}
	public static function cache_name( string $key ): string {
		return $key !== '' ? 'sanro_ai_track_' . substr( $key, 0, 48 ) : ''; }
	public static function lock_name( string $key ): string {
		return $key !== '' ? 'sanro_ai_track_lock_' . substr( $key, 0, 48 ) : ''; }
	public static function delivered_name( string $key ): string {
		return $key !== '' ? 'sanro_ai_track_delivered_' . substr( $key, 0, 48 ) : ''; }
	public static function cached( string $key ): ?array {
		if ( ! preg_match( '/\A[a-f0-9]{64}\z/D', $key ) ) {
			return null;
		}
		$delivered = get_transient( self::delivered_name( $key ) );
		if ( self::delivered( is_array( $delivered ) ? $delivered : null ) && is_int( $delivered['cached_at'] ?? null ) ) {
			$clean = self::normalize( $delivered );
			return $clean === null ? null : array(
				'status'    => $clean['status'],
				'events'    => $clean['events'],
				'cached_at' => $delivered['cached_at'],
			);
		}
		$value = get_transient( self::cache_name( $key ) );
		if ( $value === false ) {
			return null;
		}
		if ( ! is_array( $value ) || ! is_int( $value['cached_at'] ?? null ) || $value['cached_at'] < 1 ) {
			return null;
		}
		$clean = self::normalize( $value );
		return $clean === null ? null : array(
			'status'    => $clean['status'],
			'events'    => $clean['events'],
			'cached_at' => $value['cached_at'],
		);
	}
	public static function for_order( int $order_id, array $shipment ): ?array {
		$key = self::key( $order_id, $shipment );
		return $key !== '' ? self::cached( $key ) : null;
	}
	public static function delivered( ?array $cached ): bool {
		if ( ! is_array( $cached ) ) {
			return false;
		}
		if ( ( $cached['status'] ?? null ) === 'delivered' ) {
			return true;
		}
		foreach ( (array) ( $cached['events'] ?? array() ) as $event ) {
			if ( is_array( $event ) && ( $event['status'] ?? null ) === 'delivered' ) {
				return true;
			}
		}
		return false;
	}
	public static function normalize( array $value ): ?array {
		$status = $value['status'] ?? null;
		if ( ! is_string( $status ) || ! in_array( $status, self::STATES, true ) ) {
			return null;
		}
		$events    = array();
		$seen      = array();
		$delivered = $status === 'delivered';
		foreach ( array_slice( (array) ( $value['events'] ?? array() ), 0, 50 ) as $event ) {
			if ( ! is_array( $event ) || ! in_array( $event['status'] ?? null, self::STATES, true ) || ! is_int( $event['occurred_at'] ?? null ) || $event['occurred_at'] < 1 || $event['occurred_at'] > time() + 300 ) {
				continue;
			}
			if ( $event['status'] === 'delivered' ) {
				$delivered = true;
			}
			$identity = $event['status'] . ':' . $event['occurred_at'];
			if ( isset( $seen[ $identity ] ) ) {
				continue;
			}
			$seen[ $identity ] = true;
			$events[]          = array(
				'status'      => $event['status'],
				'occurred_at' => $event['occurred_at'],
			);
		}
		usort( $events, static fn( $a, $b )=>( $a['occurred_at'] <=> $b['occurred_at'] ) ?: strcmp( $a['status'], $b['status'] ) );
		$events = array_slice( $events, -10 );
		if ( $delivered ) {
			$status = 'delivered';
		}
		return array(
			'status'    => $status,
			'events'    => $events,
			'cached_at' => time(),
		);
	}
	public static function limits(): ?array {
		if ( ! defined( 'SANRO_AI_TRACKING_QA' ) || SANRO_AI_TRACKING_QA !== true || ! defined( 'SANRO_AI_TRACKING_DAILY_BUDGET' ) || ! defined( 'SANRO_AI_TRACKING_MONTHLY_BUDGET' ) ) {
			return null;
		}
		$day   = (int) SANRO_AI_TRACKING_DAILY_BUDGET;
		$month = (int) SANRO_AI_TRACKING_MONTHLY_BUDGET;
		if ( $day < 1 || $day > 100 || $month < $day || $month > 2000 ) {
			return null;
		}
		return array( $day, $month );
	}
	/** Serialize lease acquisition and writes across DB connections, including external object caches. */
	private static function guarded( string $key, callable $work, $denied ) {
		if ( ! preg_match( '/\A[a-f0-9]{64}\z/D', $key ) ) {
			return $denied;
		}
		global $wpdb;
		$name = 'sanro_track_' . substr( $key, 0, 48 );
		if ( (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,0)', $name ) ) !== '1' ) {
			return $denied;
		}
		try {
			return $work(); } finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $name ) ); }
	}
	public static function acquire( int $order_id, array $shipment ): ?array {
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) || self::limits() === null || ! class_exists( 'SANRO_AI_Schema' ) || ! SANRO_AI_Schema::ready() ) {
			return null;
		}
		$key = self::key( $order_id, $shipment );
		return self::guarded( $key, static fn()=>self::acquire_locked( $order_id, $shipment ), null );
	}
	private static function acquire_locked( int $order_id, array $shipment ): ?array {
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'SANRO_AI_Schema' ) || ! SANRO_AI_Schema::ready() ) {
			return null;
		}
		$key = self::key( $order_id, $shipment );
		if ( $key === '' ) {
			return null;
		}
		$cached = self::cached( $key );
		if ( self::delivered( $cached ) || $cached !== null ) {
			return null;
		}
		$limits = self::limits();
		if ( $limits === null ) {
			return null;
		}
		$name  = self::lock_name( $key );
		$token = bin2hex( random_bytes( 16 ) );
		$value = $token . ':' . ( time() + self::LOCK_TTL );
		if ( ! add_option( $name, $value, '', 'no' ) ) {
			$old = get_option( $name, false );
			if ( ! is_string( $old ) || ! preg_match( '/\A[a-f0-9]{32}:([0-9]+)\z/D', $old, $m ) || (int) $m[1] >= time() ) {
				return null;
			}
			global $wpdb;
			if ( ! isset( $wpdb->options ) || $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s", $name, $old ) ) !== 1 ) {
				return null;
			}
			if ( function_exists( 'wp_cache_delete' ) ) {
				wp_cache_delete( $name, 'options' );
			}
			if ( ! add_option( $name, $value, '', 'no' ) ) {
				return null;
			}
		}
		$allowed = SANRO_AI_Actions::rate( 'tracking-daily', 'all', $limits[0], 86400 )
			&& SANRO_AI_Actions::rate_month( 'tracking-monthly', 'all', $limits[1] )
			&& SANRO_AI_Actions::rate( 'tracking-order', $key, 3, 3600 );
		if ( ! $allowed ) {
			self::release( $key, $value );
			return null; }
		return array(
			'key'   => $key,
			'lease' => $value,
		);
	}
	public static function store( array $lease, array $payload ): bool {
		$key = $lease['key'] ?? null;
		if ( ! is_string( $key ) ) {
			return false;
		}
		return self::guarded( $key, static fn()=>self::store_locked( $lease, $payload ), false );
	}
	private static function store_locked( array $lease, array $payload ): bool {
		$key   = $lease['key'] ?? null;
		$token = $lease['lease'] ?? null;
		if ( ! is_string( $key ) || ! preg_match( '/\A[a-f0-9]{64}\z/D', $key ) || ! is_string( $token ) || ! preg_match( '/\A[a-f0-9]{32}:([0-9]+)\z/D', $token, $m ) || (int) $m[1] <= time() ) {
			return false;
		}
		global $wpdb;
		// Bypass a potentially stale persistent option-cache entry when fencing the writer.
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name=%s", self::lock_name( $key ) ) ) !== $token ) {
			return false;
		}
		$clean = self::normalize( $payload );
		if ( $clean === null ) {
			return false;
		}
		// Terminal history must survive conflicting later writes under the same lease.
		$terminal = get_transient( self::delivered_name( $key ) );
		if ( is_array( $terminal ) && self::delivered( $terminal ) ) {
			return true;
		}
		if ( self::delivered( $clean ) ) {
			$ok = set_transient( self::delivered_name( $key ), $clean, self::DELIVERED_TTL );
			if ( $ok === false && ! self::delivered( get_transient( self::delivered_name( $key ) ) ) ) {
				return false;
			}
		}
		$stored = set_transient( self::cache_name( $key ), $clean, self::TTL );
		return $stored !== false || self::cached( $key ) !== null;
	}
	public static function release( string $key, string $lease ): bool {
		$name = self::lock_name( $key );
		if ( $name === '' || ! preg_match( '/\A[a-f0-9]{32}:[0-9]+\z/D', $lease ) ) {
			return false;
		}
		global $wpdb;
		$deleted = $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s", $name, $lease ) );
		if ( $deleted === 1 && function_exists( 'wp_cache_delete' ) ) {
			wp_cache_delete( $name, 'options' );
		}
		return $deleted === 1;
	}
}
