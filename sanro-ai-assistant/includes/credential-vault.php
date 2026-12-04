<?php
defined( 'ABSPATH' ) || exit;
/** Encrypted server-only API credentials, stored outside the public settings option. */
final class SANRO_AI_Credential_Vault {
	const PREFIX = 'sanro_ai_credential_v1_';
	const DISABLED = 'disabled:v1';
	private static function name( string $provider ): string {
		return self::PREFIX . $provider;
	}
	private static function key(): ?string {
		if ( ! function_exists( 'wp_salt' ) || ! function_exists( 'openssl_encrypt' ) || ! function_exists( 'openssl_decrypt' ) ) {
			return null;
		}
		$salt = wp_salt( 'auth' );
		return is_string( $salt ) && strlen( $salt ) >= 32 ? hash_hmac( 'sha256', 'sanro-ai-credential-v1', $salt, true ) : null;
	}
	public static function valid_provider( string $provider ): bool {
		return in_array( $provider, array( 'groq', 'openrouter', 'gemini', 'openai' ), true );
	}
	public static function encrypt( string $credential, string $provider ): ?string {
		$key = self::key();
		if ( $key === null || ! self::valid_provider( $provider ) || ! SANRO_AI_Input::credential( $credential ) ) {
			return null;
		}
		try { $iv = random_bytes( 12 ); $tag = ''; $cipher = openssl_encrypt( $credential, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, self::name( $provider ), 16 ); } catch ( Throwable $error ) { return null; }
		return is_string( $cipher ) && strlen( $tag ) === 16 ? 'v1:' . base64_encode( $iv . $tag . $cipher ) : null;
	}
	public static function decrypt( string $envelope, string $provider ): ?string {
		$key = self::key();
		if ( $key === null || ! self::valid_provider( $provider ) || ! str_starts_with( $envelope, 'v1:' ) ) {
			return null;
		}
		$raw = base64_decode( substr( $envelope, 3 ), true );
		if ( ! is_string( $raw ) || strlen( $raw ) < 29 ) {
			return null;
		}
		$value = openssl_decrypt( substr( $raw, 28 ), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr( $raw, 0, 12 ), substr( $raw, 12, 16 ), self::name( $provider ) );
		return is_string( $value ) && SANRO_AI_Input::credential( $value ) ? $value : null;
	}
	public static function get( string $provider ): string {
		if ( ! self::valid_provider( $provider ) ) {
			return '';
		}
		$stored = get_option( self::name( $provider ), '' );
		if ( $stored === self::DISABLED ) { return ''; }
		$decrypted = is_string( $stored ) ? self::decrypt( $stored, $provider ) : null;
		if ( $decrypted !== null ) {
			return $decrypted;
		}
		$legacy = array( 'groq' => 'SANRO_AI_GROQ_KEY', 'openrouter' => 'SANRO_AI_OPENROUTER_KEY', 'gemini' => 'SANRO_AI_GEMINI_KEY', 'openai' => 'SANRO_AI_OPENAI_KEY' );
		$name = $legacy[ $provider ];
		$value = defined( $name ) ? constant( $name ) : '';
		return SANRO_AI_Input::credential( $value ) ? $value : '';
	}
	public static function stored( string $provider ): string {
		if ( ! self::valid_provider( $provider ) ) { return ''; }
		$value = get_option( self::name( $provider ), '' );
		return is_string( $value ) ? $value : '';
	}
	public static function save( string $provider, string $credential ): bool {
		if ( ! self::valid_provider( $provider ) ) {
			return false;
		}
		$envelope = self::encrypt( $credential, $provider );
		if ( $envelope === null ) {
			return false;
		}
		$name = self::name( $provider );
		if ( get_option( $name, null ) === null ) {
			return add_option( $name, $envelope, '', false );
		}
		return update_option( $name, $envelope, false );
	}
	public static function delete( string $provider ): bool {
		if ( ! self::valid_provider( $provider ) ) { return false; }
		$name = self::name( $provider );
		return get_option( $name, null ) === null ? add_option( $name, self::DISABLED, '', false ) : update_option( $name, self::DISABLED, false );
	}
	public static function configured( string $provider ): bool {
		return self::get( $provider ) !== '';
	}
	public static function status(): array {
		$out = array();
		foreach ( array( 'groq', 'openrouter', 'gemini', 'openai' ) as $provider ) {
			$out[ $provider ] = self::configured( $provider );
		}
		return $out;
	}
}
