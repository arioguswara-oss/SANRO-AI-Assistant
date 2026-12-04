<?php
defined( 'ABSPATH' ) || exit;
interface SANRO_AI_License_Adapter {
	public function verify( string $site ): array;
}
final class SANRO_AI_License {
	public static function site(): string {
		$p = wp_parse_url( home_url( '/' ) );
		if ( ! is_array( $p ) || ! in_array( strtolower( $p['scheme'] ?? '' ), array( 'http', 'https' ), true ) || empty( $p['host'] ) || isset( $p['user'] ) || isset( $p['pass'] ) || isset( $p['query'] ) || isset( $p['fragment'] ) ) {
			return '';
		}
		$scheme = strtolower( (string) ( $p['scheme'] ?? '' ) );
		$host   = strtolower( rtrim( (string) $p['host'], '.' ) );
		$port   = isset( $p['port'] ) ? (int) $p['port'] : 0;
		if ( ( $scheme === 'https' && $port === 443 ) || ( $scheme === 'http' && $port === 80 ) ) {
			$port = 0;
		}
		$path = rtrim( (string) ( $p['path'] ?? '/' ), '/' );
		return $host . ( $port > 0 ? ':' . $port : '' ) . $path;
	}
	/** Internal protocol QA only: no activation, persistence, enforcement or default server exists. */
	public static function inspect( SANRO_AI_License_Adapter $adapter ): array {
		$pending = array( 'status' => 'pending_owner' );
		if ( ! defined( 'SANRO_AI_LICENSE_QA' ) || SANRO_AI_LICENSE_QA !== true || ! current_user_can( 'manage_options' ) ) {
			return $pending;
		}
		$site = self::site();
		if ( $site === '' ) {
			return array( 'status' => 'site_unavailable' );
		}
		try {
			$result = $adapter->verify( $site );
		} catch ( Throwable $error ) {
			return array( 'status' => 'unavailable' ); }
		if ( array_diff( array_keys( $result ), array( 'status', 'site', 'expires_at' ) ) || ! is_string( $result['status'] ?? null )
			|| ! in_array( $result['status'], array( 'valid', 'invalid', 'unavailable' ), true ) ) {
			return array( 'status' => 'unavailable' );
		}
		if ( $result['status'] !== 'valid' ) {
			return array( 'status' => $result['status'] );
		}
		if ( ! is_string( $result['site'] ?? null ) || ! hash_equals( $site, $result['site'] ) ) {
			return array( 'status' => 'site_mismatch' );
		}
		if ( ! is_int( $result['expires_at'] ?? null ) || $result['expires_at'] <= time() ) {
			return array( 'status' => 'expired' );
		}
		return array(
			'status'     => 'valid',
			'site'       => $site,
			'expires_at' => $result['expires_at'],
		);
	}
	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		echo '<div class="wrap"><h1>License — development foundation</h1><p>Identitas website: ' . esc_html( self::site() ) . '</p><p>Status: belum dikonfigurasi. Satu lisensi per website merupakan scope V1. License server, penerbitan, migrasi domain dan outage policy belum disetujui. Tidak ada aktivasi, validasi remote, biaya atau pembatasan baru. BYOK tetap terpisah.</p></div>';
	}
}

/** Offline candidate protocol, not an issuer or activation service. Explicit trusted public key only. */
final class SANRO_AI_Offline_License implements SANRO_AI_License_Adapter {
	private string $payload;
	private string $signature;
	private string $public_key;
	public function __construct( string $payload, string $signature, string $public_key ) {
		$this->payload    = $payload;
		$this->signature  = $signature;
		$this->public_key = $public_key;
	}
	public function verify( string $site ): array {
		$invalid = array( 'status' => 'invalid' );
		if ( ! function_exists( 'openssl_pkey_get_public' ) || ! function_exists( 'openssl_verify' ) ) {
			return array( 'status' => 'unavailable' );
		}
		if ( $site === '' || strlen( $this->payload ) > 2048 || strlen( $this->signature ) > 1400 || strlen( $this->public_key ) > 8192
			|| ! str_starts_with( $this->public_key, '-----BEGIN PUBLIC KEY-----' ) ) {
			return $invalid;
		}
		$signature = base64_decode( $this->signature, true );
		if ( $signature === false || base64_encode( $signature ) !== $this->signature ) {
			return $invalid;
		}
		$key = @openssl_pkey_get_public( $this->public_key );
		if ( $key === false ) {
			return $invalid;
		}
		$details = openssl_pkey_get_details( $key );
		if ( ! $details || $details['type'] !== OPENSSL_KEYTYPE_RSA || $details['bits'] < 2048
			|| @openssl_verify( $this->payload, $signature, $key, OPENSSL_ALGO_SHA256 ) !== 1 ) {
			return $invalid;
		}
		$data = json_decode( $this->payload, true, 4 );
		if ( ! is_array( $data ) || array_keys( $data ) !== array( 'version', 'site', 'expires_at' ) || $data['version'] !== 1
			|| ! is_string( $data['site'] ) || ! hash_equals( $site, $data['site'] )
			|| ! is_int( $data['expires_at'] ) || $data['expires_at'] <= time() ) {
			return $invalid;
		}
		// Canonical bytes reject duplicate keys, alternate encodings and ambiguous parsers.
		if ( json_encode( $data, JSON_UNESCAPED_SLASHES ) !== $this->payload ) {
			return $invalid;
		}
		return array(
			'status'     => 'valid',
			'site'       => $site,
			'expires_at' => $data['expires_at'],
		);
	}
}
