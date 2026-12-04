<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Knowledge {
	public static function ids( $value ): array {
		if ( ! is_string( $value ) ) {
			return array();
		}
		return array_slice( array_values( array_unique( array_filter( array_map( 'absint', preg_split( '/[\s,]+/', trim( $value ) ) ) ) ) ), 0, 30 );
	}
	public static function configured_ids(): array {
		return array_slice( array_values( array_unique( array_merge( self::ids( SANRO_AI_Settings::get()['kb_pages'] ?? '' ), SANRO_AI_Knowledge_URL::approved() ) ) ), 0, 60 );
	}
	public static function public_page_ids(): array {
		$ids = self::configured_ids();
		if ( ! $ids ) {
			return array();
		}
		$found  = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => 'publish',
				'post__in'               => $ids,
				'posts_per_page'         => count( $ids ),
				'fields'                 => 'ids',
				'orderby'                => 'post__in',
				'has_password'           => false,
				'no_found_rows'          => true,
				'suppress_filters'       => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$public = array_values( array_intersect( $ids, array_map( 'absint', (array) $found ) ) );
		if ( ! class_exists( 'SANRO_AI_Catalog' ) ) {
			return array();
		}
		return array_values( array_filter( $public, static fn( $id )=>SANRO_AI_Catalog::public_url( get_permalink( $id ) ) !== '' ) );
	}
	public static function normalize( string $value ): string {
		return strtolower( trim( preg_replace( '/\s+/', ' ', $value ) ) );
	}
	public static function matches( string $query, string $title ): bool {
		$q = self::normalize( $query );
		$t = self::normalize( $title );
		return strlen( $q ) >= 4 && ( $q === $t || ( strlen( $q ) >= 8 && strpos( $t, $q ) !== false ) );
	}
	public static function prefix( string $text, int $limit = 12000 ): string {
		$text = substr( $text, 0, max( 0, $limit ) );
		while ( $text !== '' && preg_match( '//u', $text ) !== 1 ) {
			$text = substr( $text, 0, -1 );
		}
		return $text;
	}
	public static function routes(): void {
		register_rest_route(
			SANRO_AI_Actions::NS,
			'/knowledge',
			array(
				'methods'             => 'POST',
				'permission_callback' => array( SANRO_AI_Actions::class, 'catalog_gate' ),
				'callback'            => array( self::class, 'lookup' ),
			)
		);
	}
	public static function lookup( $req ) {
		$body = $req->get_json_params();
		$q    = is_array( $body ) ? ( $body['query'] ?? null ) : null;
		$q    = SANRO_AI_Input::text( $q );
		if ( ! is_string( $q ) ) {
			return new WP_Error( 'sanro_invalid', 'Permintaan tidak valid.', array( 'status' => 400 ) );
		}
		$result = self::answer( $q, ( $body['ai_consent'] ?? false ) === true );
		if ( ( $body['review_consent'] ?? false ) === true ) {
			$result['review_saved'] = SANRO_AI_Conversation::record( $q, $result, true );
		}
		return $result;
	}
	public static function excerpt( string $plain, string $query ): string {
		$plain      = self::prefix( trim( $plain ) );
		$normalized = preg_replace( '/\s+/u', ' ', $plain );
		if ( ! is_string( $normalized ) ) {
			$normalized = preg_replace( '/\s+/', ' ', $plain ) ?: $plain;
		}
		$plain = trim( $normalized );
		if ( $plain === '' ) {
			return '';
		}
		$parts = preg_split( '/(?<=[.!?])\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY );
		if ( ! is_array( $parts ) ) {
			$parts = preg_split( '/(?<=[.!?])\s+/', $plain, -1, PREG_SPLIT_NO_EMPTY ) ?: array( $plain );
		}
		$parts      = array_values( array_filter( array_map( 'trim', $parts ) ) );
		$tokens     = SANRO_AI_Retrieval::tokens( $query );
		$best       = '';
		$best_score = 0;
		foreach ( array_slice( $parts, 0, 100 ) as $part ) {
			$score = count( array_intersect( $tokens, SANRO_AI_Retrieval::tokens( $part ) ) );
			if ( $score > $best_score ) {
				$best       = $part;
				$best_score = $score; }
		}
		if ( $best === '' && $tokens ) {
			return '';
		}
		return wp_trim_words( $best !== '' ? $best : $plain, 100, '…' );
	}
	public static function sources( string $query = '' ): array {
		$ids = self::configured_ids();
		if ( ! $ids ) {
			return array();
		}
		$posts   = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => 'publish',
				'post__in'               => $ids,
				'posts_per_page'         => count( $ids ),
				'orderby'                => 'post__in',
				'has_password'           => false,
				'no_found_rows'          => true,
				'suppress_filters'       => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$sources = array();
		foreach ( (array) $posts as $p ) {
			if ( ! $p || ! isset( $p->ID ) || ( $p->post_type ?? null ) !== 'page' || ( $p->post_status ?? null ) !== 'publish' || ( $p->post_password ?? '' ) !== '' ) {
				continue;
			}
			$id = (int) $p->ID;
			if ( ! in_array( $id, $ids, true ) ) {
				continue;
			}
			$plain = trim( wp_strip_all_tags( strip_shortcodes( (string) $p->post_content ), false ) );
			if ( $plain === '' ) {
				continue;
			}
			$bounded    = self::prefix( $plain );
			$source_url = class_exists( 'SANRO_AI_Catalog' ) ? SANRO_AI_Catalog::public_url( get_permalink( $id ) ) : '';
			if ( $source_url === '' ) {
				continue;
			}
			$title  = (string) $p->post_title;
			$answer = self::excerpt( $plain, $query );
			if ( $answer === '' && self::normalize( $query ) === self::normalize( $title ) ) {
				$answer = self::excerpt( $plain, '' );
			}
			if ( $answer === '' ) {
				continue;
			}
			$sources[] = array(
				'answer'      => $answer,
				'source'      => $source_url,
				'title'       => $title,
				'search_text' => $bounded,
			);
		}
		return $sources;
	}
	public static function public_source( array $source ): array {
		unset( $source['search_text'] );
		return $source; }
	/** Native-only resolution; source context stays in-process for controlled selectors. */
	public static function native_answer( string $q, ?array &$sources = null ): array {
		$sources = array();
		foreach ( SANRO_AI_Settings::faqs() as $f ) {
			if ( self::normalize( $f['q'] ) === self::normalize( $q ) ) {
				SANRO_AI_Metrics::record( 'faq_hit' );
				return array(
					'answer' => $f['a'],
					'source' => null,
				); }
		}
		$sources = self::sources( $q );
		$answer  = SANRO_AI_Response::answer( $q, array(), $sources );
		if ( $answer['answer'] !== null ) {
			SANRO_AI_Metrics::record( 'page_hit' );
			return $answer; }
		return array(
			'answer' => null,
			'source' => null,
		);
	}
	public static function answer( string $q, bool $ai_consent = false ): array {
		// A selected Groq lane fails closed; never falls through to another provider.
		if ( class_exists( 'SANRO_AI_Groq_Knowledge' ) && ( SANRO_AI_Settings::get()['ai_provider'] ?? 'groq' ) === 'groq' && ! empty( SANRO_AI_Settings::get()['ai_public_qa'] ) ) {
			$result = SANRO_AI_Groq_Knowledge::public_answer( $q, $ai_consent );
			if ( $result['answer'] === null ) {
				SANRO_AI_Metrics::record( 'no_match' );
			}
			return $result;
		}
		$sources = array();
		$answer  = self::native_answer( $q, $sources );
		if ( $answer['answer'] !== null ) {
			return $answer;
		}
		$ranker = $ai_consent ? SANRO_AI_Feature_QA::ranker( SANRO_AI_Settings::get() ) : null;
		if ( $ranker !== null ) {
			$related = SANRO_AI_Response::answer( $q, array(), $sources, $ranker );
			if ( $related['answer'] !== null ) {
				SANRO_AI_Metrics::record( 'page_hit' );
				return $related; }
		}
		SANRO_AI_Metrics::record( 'no_match' );
		return array(
			'answer' => null,
			'source' => null,
		);
	}
}
