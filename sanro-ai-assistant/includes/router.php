<?php
defined( 'ABSPATH' ) || exit;
/** Source-selection router. It never accepts raw questions, order data or generated answers. */
final class SANRO_AI_Router {
	private array $steps;
	private $reserve;
	private $is_open;
	private $failed;
	public function __construct( array $steps, callable $reserve, callable $is_open, callable $failed ) {
		$this->steps   = array_slice( array_values( $steps ), 0, 2 );
		$this->reserve = $reserve;
		$this->is_open = $is_open;
		$this->failed  = $failed;
	}
	public function ranker( array $gates = array() ): callable {
		return function ( array $terms, array $titles ) use ( $gates ): ?string {
			return $this->select( $terms, $titles, $gates );
		};
	}
	public function select( array $terms, array $titles, array $gates = array() ): ?string {
		foreach ( array( 'enabled', 'privacy', 'no_cost', 'consent' ) as $gate ) {
			if ( ( $gates[ $gate ] ?? false ) !== true ) {
				return null;
			}
		}
		if ( ! SANRO_AI_OpenRouter::valid_selection_input( $terms, $titles ) ) {
			return null;
		}
		$seen = array();
		foreach ( $this->steps as $step ) {
			if ( ! is_array( $step ) || ! is_string( $step['id'] ?? null ) || strlen( $step['id'] ) > 160 || ! is_callable( $step['select'] ?? null ) || isset( $seen[ $step['id'] ] ) ) {
				continue;
			}
			$seen[ $step['id'] ] = true;
			try {
				if ( call_user_func( $this->is_open, $step['id'] ) ) {
					continue;
				}
				if ( call_user_func( $this->reserve, $step['id'] ) !== true ) {
					return null;
				}
				$selection = call_user_func( $step['select'], $terms, $titles );
				if ( $selection === '0' ) {
					return null; // An explicit abstention never triggers fallback.
				}
				if ( is_string( $selection ) && preg_match( '/\A[1-3]\z/D', $selection ) && (int) $selection <= count( $titles ) ) {
					return $selection;
				}
			} catch ( Throwable $error ) {
				// No exception text, keys, response bodies or customer input enters diagnostics.
			}
			try {
				call_user_func( $this->failed, $step['id'] );
			} catch ( Throwable $error ) {
				return null; }
		}
		return null;
	}
}
