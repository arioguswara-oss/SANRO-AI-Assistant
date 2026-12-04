<?php
defined( 'ABSPATH' ) || exit;
/** Normalize bounded public text without treating UTF-8 bytes as user characters. */
final class SANRO_AI_Input {
	/** Credentials are opaque printable ASCII, never trimmed, persisted or logged. */
	public static function credential( $value ): bool {
		return is_string( $value ) && preg_match( '/\A[\x21-\x7e]{1,512}\z/D', $value ) === 1;
	}
	/** Trust only the server peer; forwarded headers never create a new rate identity. */
	public static function peer(): string {
		$raw = $_SERVER['REMOTE_ADDR'] ?? null;
		if ( ! is_string( $raw ) || strlen( $raw ) > 45 || str_contains( $raw, '\\' ) ) {
			return 'unknown';
		}
		$ip = filter_var( wp_unslash( $raw ), FILTER_VALIDATE_IP );
		if ( ! is_string( $ip ) ) {
			return 'unknown';
		}
		$packed = inet_pton( $ip );
		return $packed === false ? 'unknown' : ( inet_ntop( $packed ) ?: 'unknown' );
	}
	public static function text( $value, int $max_characters = 160 ): ?string {
		if ( ! is_string( $value ) || $max_characters < 1 || strlen( $value ) > $max_characters * 4 || preg_match( '//u', $value ) !== 1 ) {
			return null;
		}
		$clean = sanitize_text_field( $value );
		if ( ! is_string( $clean ) || preg_match( '//u', $clean ) !== 1 ) {
			return null;
		}
		if ( function_exists( 'mb_strlen' ) ) {
			$length = mb_strlen( $clean, 'UTF-8' );
		} else {
			$length = preg_match_all( '/./us', $clean, $matches );
			if ( ! is_int( $length ) ) {
				return null;
			}
		}
		return $length <= $max_characters ? $clean : null;
	}
}
