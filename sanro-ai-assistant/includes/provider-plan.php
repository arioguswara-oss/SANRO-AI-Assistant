<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Provider_Plan {
	// Admin-only synthetic QA. Never use Gemini for public fallback.
	public static function openai_ready( array $s ): bool {
		if ( empty( $s['provider_test'] ) || ! defined( 'SANRO_AI_OPENAI_QA' ) || SANRO_AI_OPENAI_QA !== true || ! defined( 'SANRO_AI_OPENAI_PRIVACY_VERIFIED' ) || SANRO_AI_OPENAI_PRIVACY_VERIFIED !== true || ! defined( 'SANRO_AI_OPENAI_NO_COST_VERIFIED' ) || SANRO_AI_OPENAI_NO_COST_VERIFIED !== true || ! defined( 'SANRO_AI_OPENAI_KEY' ) || ! defined( 'SANRO_AI_OPENAI_TRANSPORT' ) || ! is_callable( SANRO_AI_OPENAI_TRANSPORT ) || ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
			return false;
		}
		$key   = ( is_string( SANRO_AI_OPENAI_KEY ) ? SANRO_AI_OPENAI_KEY : '' );
		$model = (string) ( $s['openai_model'] ?? '' );
		return SANRO_AI_Input::credential( $key ) && preg_match( '/\A[a-z0-9][a-z0-9._-]{0,79}\z/iD', $model ) === 1;
	}
	public static function plan( array $s, bool $gemini_allowed, bool $openai_allowed = false ): array {
		$models = SANRO_AI_Usage::models( $s );
		$out    = array();
		if ( ( $s['qa_provider_order'] ?? 'openrouter' ) === 'openrouter_gemini' && $gemini_allowed && SANRO_AI_Gemini::valid_model( (string) ( $s['gemini_model'] ?? '' ) ) ) {
			if ( $models ) {
				$out[] = array(
					'provider' => 'openrouter',
					'model'    => $models[0],
				);
			}
			$out[] = array(
				'provider' => 'gemini',
				'model'    => $s['gemini_model'],
			);
		} elseif ( ( $s['qa_provider_order'] ?? 'openrouter' ) === 'openrouter_openai' && $openai_allowed && preg_match( '/\A[a-z0-9][a-z0-9._-]{0,79}\z/iD', (string) ( $s['openai_model'] ?? '' ) ) ) {
			if ( $models ) {
				$out[] = array(
					'provider' => 'openrouter',
					'model'    => $models[0],
				);
			}
			$out[] = array(
				'provider' => 'openai',
				'model'    => $s['openai_model'],
			);
		} else {
			foreach ( $models as $m ) {
				$out[] = array(
					'provider' => 'openrouter',
					'model'    => $m,
				);
			}
		}
		return array_slice( $out, 0, 2 );
	}
	/** Admin-only read-only preview; never reserves budget or performs a provider request. */
	public static function preview( array $s, string $openrouter_key ): array {
		if ( ( $s['qa_provider_order'] ?? '' ) === 'writer_free' ) {
			return class_exists( 'SANRO_AI_Writer_Providers' ) ? SANRO_AI_Writer_Providers::preview( $s ) : array();
		}
		if ( empty( $s['provider_test'] ) ) {
			return array();
		}
		$gemini_allowed = defined( 'SANRO_AI_CROSS_PROVIDER_QA' ) && SANRO_AI_CROSS_PROVIDER_QA === true
			&& defined( 'SANRO_AI_GEMINI_KEY' ) && SANRO_AI_Gemini::test_ready( $s, ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) );
		$openai_allowed = self::openai_ready( $s );
		$steps          = array();
		foreach ( self::plan( $s, $gemini_allowed, $openai_allowed ) as $p ) {
			$is_g     = $p['provider'] === 'gemini';
			$is_o     = $p['provider'] === 'openai';
			$key      = $is_g ? ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) : ( $is_o ? ( is_string( SANRO_AI_OPENAI_KEY ) ? SANRO_AI_OPENAI_KEY : '' ) : $openrouter_key );
			$circuit  = SANRO_AI_Usage::circuit( ( $is_g ? 'gemini:' : ( $is_o ? 'openai:' : '' ) ) . $p['model'] );
			$verified = $is_g || $is_o
				|| ( ( ! empty( $s['openrouter_privacy_verified'] ) || ( defined( 'SANRO_AI_OPENROUTER_PRIVACY_VERIFIED' ) && SANRO_AI_OPENROUTER_PRIVACY_VERIFIED === true ) )
					&& ( ! empty( $s['openrouter_no_cost_verified'] ) || ( defined( 'SANRO_AI_OPENROUTER_NO_COST_VERIFIED' ) && SANRO_AI_OPENROUTER_NO_COST_VERIFIED === true ) ) );
			$state    = ! SANRO_AI_Input::credential( $key ) ? 'key_missing' : ( ! $verified ? 'verification_missing' : ( get_transient( $circuit ) ? 'circuit_open' : 'ready' ) );
			$steps[]  = array(
				'provider' => $p['provider'],
				'model'    => $p['model'],
				'state'    => $state,
			);
		}
		return $steps;
	}
	public static function run( array $s, string $key ): string {
		if ( ( $s['qa_provider_order'] ?? '' ) === 'writer_free' ) {
			return class_exists( 'SANRO_AI_Writer_Providers' ) ? SANRO_AI_Writer_Providers::run( $s ) : 'provider_denied';
		}
		if ( empty( $s['provider_test'] ) ) {
			return 'provider_denied';
		}
		$g         = defined( 'SANRO_AI_CROSS_PROVIDER_QA' ) && SANRO_AI_CROSS_PROVIDER_QA === true && defined( 'SANRO_AI_GEMINI_KEY' ) && SANRO_AI_Gemini::test_ready( $s, ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) );
		$gkey      = $g ? ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) : '';
		$o         = self::openai_ready( $s );
		$okey      = $o ? ( is_string( SANRO_AI_OPENAI_KEY ) ? SANRO_AI_OPENAI_KEY : '' ) : '';
		$o         = $o && SANRO_AI_Input::credential( $okey );
		$attempted = false;
		foreach ( self::plan( $s, $g, $o ) as $p ) {
			$is_g = $p['provider'] === 'gemini';
			$is_o = $p['provider'] === 'openai';
			$k    = $is_g ? $gkey : ( $is_o ? $okey : $key );
			if ( ! SANRO_AI_Input::credential( $k ) ) {
				continue;
			}
			$c = SANRO_AI_Usage::circuit( $is_g ? 'gemini:' . $p['model'] : ( $is_o ? 'openai:' . $p['model'] : $p['model'] ) );
			if ( get_transient( $c ) ) {
				continue;
			}
			if ( ! SANRO_AI_Usage::reserve( array_replace( $s, array( 'ai_provider'=>$p['provider'] ) ) ) ) {
				return 'provider_rate';
			}
			$attempted = true;
			$adapter   = $is_g ? new SANRO_AI_Gemini( $p['model'], $k ) : ( $is_o ? new SANRO_AI_OpenAI_Compatible( $p['model'], $k, SANRO_AI_OPENAI_TRANSPORT ) : new SANRO_AI_OpenRouter( $p['model'], $k ) );
			try {
				$success = $adapter->test_connection();
			} catch ( Throwable $error ) {
				$success = false; }
			if ( $success ) {
				delete_transient( $c );
				return $is_g ? 'gemini_ok' : ( $is_o ? 'openai_ok' : 'provider_ok' );}
			set_transient( $c, 1, 300 );
		}
		return $attempted ? 'provider_failed' : 'provider_denied';
	}
}
