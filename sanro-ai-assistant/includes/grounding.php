<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Grounding {
	// The provider may select a source, never invent or rewrite business data.
	public static function select( string $output, array $sources ): ?array {
		$value = trim( $output );
		if ( ! preg_match( '/\A[1-3]\z/D', $value ) ) {
			return null;
		}
		$source = $sources[ (int) $value - 1 ] ?? null;
		if ( ! is_array( $source ) || ! is_string( $source['answer'] ?? null ) || trim( $source['answer'] ) === '' ) {
			return null;
		}
		return $source;
	}
	public static function fixture(): array {
		return array(
			'question' => 'Which fictional shop offers pickup?',
			'sources'  => array(
				array( 'answer' => 'Synthetic shop A offers delivery only.' ),
				array( 'answer' => 'Synthetic shop B offers pickup.' ),
				array( 'answer' => 'Synthetic shop C is closed.' ),
			),
		);
	}
}
