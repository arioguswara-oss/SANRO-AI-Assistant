<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Customer {
	const TTL = 300;
	public static function enabled(): bool {
		$s = SANRO_AI_Settings::get();
		$enabled = ! empty( $s['guest_verification'] ) || ( defined( 'SANRO_AI_GUEST_QA' ) && SANRO_AI_GUEST_QA === true );
		return $enabled && is_ssl();
	}
	public static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'sanro_ai_otp'; }
	public static function install(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE $table (
            challenge char(64) NOT NULL,
            proof char(64) NOT NULL,
            billing char(64) NOT NULL,
            order_id bigint(20) unsigned NOT NULL,
            expires bigint(20) unsigned NOT NULL,
            attempts int(10) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (challenge),
            KEY expires (expires)
        ) $charset;"
		);
	}
	public static function digest( string $purpose, string $value ): string {
		return hash_hmac( 'sha256', $purpose . ':' . $value, wp_salt( 'auth' ) );
	}
	public static function email( string $email ): string {
		$email = strtolower( trim( $email ) );
		return is_email( $email ) ? $email : '';
	}
	public static function matches( string $identifier, string $email, string $phone ): bool {
		$e       = self::email( $identifier );
		$billing = self::email( $email );
		if ( $e !== '' ) {
			return $billing !== '' && hash_equals( $billing, $e );
		}
		$p = SANRO_AI_Settings::phone( $identifier );
		$b = SANRO_AI_Settings::phone( $phone );
		return $p !== '' && $b !== '' && hash_equals( $b, $p );
	}
	public static function order( int $id ) {
		if ( $id < 1 || ! function_exists( 'wc_get_order' ) ) {
			return null;
		}
		$order = wc_get_order( $id );
		return $order && is_a( $order, 'WC_Order' ) && $order->get_type() === 'shop_order' ? $order : null;
	}
	public static function gate() {
		if ( ! self::enabled() || ( class_exists( 'SANRO_AI_Schema' ) && ! SANRO_AI_Schema::ready() ) ) {
			return SANRO_AI_Actions::denied();
		}
		return true;
	}
	public static function routes(): void {
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/order/start',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'gate' ),
				'callback'            => array( self::class, 'start' ),
			)
		);
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/order/verify',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'gate' ),
				'callback'            => array( self::class, 'verify' ),
			)
		);
	}
	public static function rate( string $bucket, string $subject, int $max, int $seconds ): bool {
		return SANRO_AI_Actions::rate( 'otp-' . $bucket, $subject, $max, $seconds );
	}
	public static function limited() {
		return new WP_Error( 'sanro_limit', 'Coba lagi nanti.', array( 'status' => 429 ) ); }
	public static function start( $req ) {
		global $wpdb;
		$b          = $req->get_json_params();
		$id         = is_array( $b ) ? ( $b['order_id'] ?? null ) : null;
		$identifier = is_array( $b ) ? ( $b['identifier'] ?? null ) : null;
		if ( ! is_string( $id ) || ! preg_match( '/\A[1-9][0-9]{0,15}\z/D', $id ) || ! is_string( $identifier ) || strlen( $identifier ) > 254 ) {
			return SANRO_AI_Actions::denied();
		}
		$ip = SANRO_AI_Input::peer();
		if ( ! self::rate( 'start-global', 'all', 60, 3600 ) || ! self::rate( 'start-ip', $ip, 5, 600 ) || ! self::rate( 'start-order', $id, 3, 900 ) ) {
			return self::limited();
		}
		$token     = bin2hex( random_bytes( 32 ) );
		$challenge = self::digest( 'challenge', $token );
		$result    = array(
			'challenge' => $token,
			'message'   => 'Jika data sesuai, kode dikirim ke email pembelian.',
		);
		$table     = self::table();
		$wpdb->query( $wpdb->prepare( "DELETE FROM $table WHERE expires<=%d LIMIT 100", time() ) );
		$order = self::order( (int) $id );
		if ( ! $order || ! self::matches( $identifier, (string) $order->get_billing_email(), (string) $order->get_billing_phone() ) ) {
			return $result;
		}
		$email = self::email( (string) $order->get_billing_email() );
		if ( ! $email || ! self::rate( 'mail', $email, 3, 900 ) ) {
			return $result;
		}
		$otp = (string) random_int( 100000, 999999 );
		$ok  = $wpdb->insert(
			$table,
			array(
				'challenge' => $challenge,
				'proof'     => self::digest( 'otp', $token . ':' . $otp ),
				'billing'   => self::digest( 'billing', $email ),
				'order_id'  => (int) $id,
				'expires'   => time() + self::TTL,
				'attempts'  => 0,
			),
			array( '%s', '%s', '%s', '%d', '%d', '%d' )
		);
		if ( $ok === 1 && ! wp_mail( $email, 'Kode verifikasi pesanan', 'Kode verifikasi: ' . $otp . '. Berlaku 5 menit. Jangan bagikan kode ini.' ) ) {
			$wpdb->delete( $table, array( 'challenge' => $challenge ), array( '%s' ) );
		}
		return $result;
	}
	public static function verify( $req ) {
		global $wpdb;
		$b     = $req->get_json_params();
		$token = is_array( $b ) ? ( $b['challenge'] ?? null ) : null;
		$otp   = is_array( $b ) ? ( $b['otp'] ?? null ) : null;
		if ( ! is_string( $token ) || ! preg_match( '/\A[a-f0-9]{64}\z/D', $token ) || ! is_string( $otp ) || ! preg_match( '/\A[0-9]{6}\z/D', $otp ) ) {
			return SANRO_AI_Actions::denied();
		}
		if ( ! self::rate( 'verify-global', 'all', 300, 3600 ) || ! self::rate( 'verify-ip', SANRO_AI_Input::peer(), 20, 600 ) ) {
			return self::limited();
		}
		$table     = self::table();
		$challenge = self::digest( 'challenge', $token );
		$now       = time();
		$n         = $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=attempts+1 WHERE challenge=%s AND expires>%d AND attempts<5", $challenge, $now ) );
		if ( $n !== 1 ) {
			return SANRO_AI_Actions::denied();
		}
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT proof,billing,order_id FROM $table WHERE challenge=%s AND expires>%d", $challenge, $now ), ARRAY_A );
		if ( ! $row || ! hash_equals( $row['proof'], self::digest( 'otp', $token . ':' . $otp ) ) ) {
			return SANRO_AI_Actions::denied();
		}
		// Delete atomically before disclosure; concurrent verification cannot replay.
		if ( $wpdb->query( $wpdb->prepare( "DELETE FROM $table WHERE challenge=%s AND expires>%d AND proof=%s", $challenge, time(), $row['proof'] ) ) !== 1 ) {
			return SANRO_AI_Actions::denied();
		}
		$order = self::order( (int) $row['order_id'] );
		if ( ! $order || ! hash_equals( $row['billing'], self::digest( 'billing', self::email( (string) $order->get_billing_email() ) ) ) ) {
			return SANRO_AI_Actions::denied();
		}
		return SANRO_AI_Actions::snapshot( $order );
	}
}
