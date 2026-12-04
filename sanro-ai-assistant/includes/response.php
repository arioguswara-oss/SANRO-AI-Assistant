<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Response {
	/** One grounded response path for native FAQ, KB retrieval and optional source selection. */
	static function answer( string $query, array $faqs, array $sources, ?callable $ranker = null ): array {
		foreach ( $faqs as $faq ) {
			if ( is_array( $faq ) && is_string( $faq['q'] ?? null ) && is_string( $faq['a'] ?? null )
				&& SANRO_AI_Knowledge::normalize( $faq['q'] ) === SANRO_AI_Knowledge::normalize( $query ) ) {
				return [
					'answer' => $faq['a'],
					'source' => null
				];
			}
		}
		foreach ( $sources as $source ) {
			if ( is_array( $source ) && is_string( $source['title'] ?? null ) && is_string( $source['answer'] ?? null )
				&& SANRO_AI_Knowledge::normalize( $query ) === SANRO_AI_Knowledge::normalize( $source['title'] ) ) {
				return array_intersect_key( $source, array_flip( [ 'answer','source','title' ] ) );
			}
		}
		$native = self::resolve( $query, $sources );
		if ($native !== null) return $native;
		if ( $ranker !== null ) {
			$selected = self::resolve( $query, $sources, $ranker );
			if ( $selected !== null ) {
				$selected['answer'] = 'Sumber terkait (pilihan AI, silakan periksa): ' . $selected['answer'];
				return $selected;
			}
		}
		return [
			'answer' => null,
			'source' => null
		];
	}
	static function resolve( string $query, array $sources, ?callable $ranker = null ): ?array {
		$c = SANRO_AI_Retrieval::candidates( $query, $sources );
		if (count( $c ) === 1) return $c[0];
		if ( ! $c) return null;
		// A uniquely title-relevant source is deterministic and needs no model.
		// Require at least half the query vocabulary in its title and a strict lead.
		$query_tokens                     = SANRO_AI_Retrieval::tokens( $query );
$scores                                   = [];
		foreach ($c as $source) $scores[] = SANRO_AI_Retrieval::title_score( $query, $source );
		$minimum                          = (int)ceil( count( $query_tokens ) / 2 );
		if (( $scores[0] ?? 0 ) >= $minimum && ( $scores[0] ?? 0 ) > ( $scores[1] ?? 0 )) return $c[0];
		if ($ranker === null) return null;
		// Only vocabulary already present in approved titles may leave the native process.
		$terms                    = [];
		foreach ($c as $s) $terms = array_merge( $terms, SANRO_AI_Retrieval::tokens( $s['title'] ) );
		$safe                     = array_values( array_intersect( SANRO_AI_Retrieval::tokens( $query ), array_unique( $terms ) ) );
		$labels                   = array_map( static fn( $s )=>$s['title'], $c );
		$output                   = $ranker( $safe, $labels );
		return is_string( $output ) ? SANRO_AI_Grounding::select( $output, $c ) : null;
	}
	// Public inference intentionally not wired. This interface is for controlled QA
	// until model privacy, terms, scope classification and rate enforcement pass.
}
