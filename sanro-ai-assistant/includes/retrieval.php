<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Retrieval {
	const STOP = array( 'apa', 'apakah', 'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'saya', 'kami', 'kamu', 'anda', 'tolong', 'mohon', 'bisa', 'bagaimana', 'cara', 'gimana', 'dong', 'ya', 'ini', 'itu', 'tentang', 'mengenai', 'info', 'informasi', 'mau', 'ingin', 'ada', 'kah' );
	public static function tokens( string $s ): array {
		$s     = function_exists( 'mb_strtolower' ) ? mb_strtolower( $s, 'UTF-8' ) : strtolower( $s );
		$words = preg_split( '/[^\p{L}\p{N}]+/u', $s, -1, PREG_SPLIT_NO_EMPTY );
		if ( ! is_array( $words ) ) {
			$words = preg_split( '/[^a-z0-9]+/i', strtolower( $s ), -1, PREG_SPLIT_NO_EMPTY ) ?: array();
		}
		return array_values( array_unique( array_filter( $words, static fn( $w )=>strlen( $w ) >= 2 && ! in_array( $w, self::STOP, true ) ) ) );
	}
	public static function match( string $q, string $title ): bool {
		$query  = self::tokens( $q );
		$source = self::tokens( $title );
		if ( count( $query ) < 2 || count( $query ) > 12 ) {
			return false;
		}
		return count( array_diff( $query, $source ) ) === 0;
	}
	public static function matches_source( string $q, array $source ): bool {
		$query = self::tokens( $q );
		if ( count( $query ) < 2 || count( $query ) > 12 || ! is_string( $source['title'] ?? null ) || ! is_string( $source['answer'] ?? null ) || trim( $source['answer'] ) === '' ) {
			return false;
		}
		$text       = is_string( $source['search_text'] ?? null ) ? $source['search_text'] : $source['answer'];
		$vocabulary = array_unique( array_merge( self::tokens( $source['title'] ), self::tokens( $text ) ) );
		return count( array_diff( $query, $vocabulary ) ) === 0;
	}
	public static function title_score( string $q, array $source ): int {
		if ( ! is_string( $source['title'] ?? null ) ) {
			return 0;
		}
		return count( array_intersect( self::tokens( $q ), self::tokens( $source['title'] ) ) );
	}
	public static function candidates( string $q, array $sources ): array {
		$out = array();
		foreach ( $sources as $s ) {
			if ( ! is_array( $s ) || ! self::matches_source( $q, $s ) ) {
				continue;
			}
			$public = array_intersect_key( $s, array_flip( array( 'answer', 'source', 'title' ) ) );
			$out[]  = array(
				'source' => $public,
				'score'  => self::title_score( $q, $s ),
			);
		}
		// Prefer title-relevant approved pages over earlier pages in WordPress order.
		// Stable ties remain ambiguous and are handled conservatively downstream.
		usort( $out, static fn( $a, $b )=>$b['score'] <=> $a['score'] );
		return array_slice( array_column( $out, 'source' ), 0, 3 );
	}
}
