<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Knowledge_URL {
	const OPTION = 'sanro_ai_kb_urls_v1';
	public static function origin( array $p ): string {
		$scheme = strtolower( $p['scheme'] ?? '' );
		$host   = strtolower( $p['host'] ?? '' );
		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) || $host === '' || isset( $p['user'] ) || isset( $p['pass'] ) ) {
			return '';
		}
		return $scheme . '://' . $host . ':' . ( $p['port'] ?? ( $scheme === 'https' ? 443 : 80 ) );
	}
	public static function resolve( string $url ): int {
		if ( strlen( $url ) > 2048 || preg_match( '/[\x00-\x20\x7f]/', $url ) ) {
			return 0;
		}
		$p    = wp_parse_url( $url );
		$home = wp_parse_url( home_url( '/' ) );
		if ( ! is_array( $p ) || ! is_array( $home ) || isset( $p['query'] ) || isset( $p['fragment'] ) || self::origin( $p ) === '' || self::origin( $p ) !== self::origin( $home ) ) {
			return 0;
		}
		// Native URL resolution only: no outbound HTTP, no redirect following.
		$id   = (int) url_to_postid( $url );
		$post = $id ? get_post( $id ) : null;
		if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post', 'product' ), true ) || $post->post_status !== 'publish' || $post->post_password !== '' ) {
			return 0;
		}
		$canonical = wp_parse_url( get_permalink( $id ) );
		if ( ! is_array( $canonical ) || self::origin( $canonical ) !== self::origin( $p ) || rtrim( $canonical['path'] ?? '/', '/' ) !== rtrim( $p['path'] ?? '/', '/' ) ) {
			return 0;
		}
		return $id;
	}
	public static function approved(): array {
		return array_slice( array_values( array_unique( array_filter( array_map( 'absint', (array) get_option( self::OPTION, array() ) ) ) ) ), 0, 30 );
	}
	public static function parse( string $input ): array {
		$ids      = array();
		$rejected = 0;
		foreach ( array_slice( preg_split( '/\R/', substr( $input, 0, 16384 ) ), 0, 30 ) as $url ) {
			$url = trim( $url );
			if ( $url === '' ) {
				continue;
			}
			$id = self::resolve( $url );
			if ( $id ) {
				$ids[] = $id;
			} else {
				$rejected++;
			}
		}
		return array(
			'ids'      => array_values( array_unique( $ids ) ),
			'rejected' => $rejected,
		);
	}
}
