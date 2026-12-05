<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_Gemini implements SANRO_AI_Provider {
	private string $model;
	private string $key;
	public function __construct( string $model, string $key ) {
		$this->model = $model;
		$this->key   = $key;}
	public static function valid_model( string $model ): bool {
		return preg_match( '/\Agemini-[a-z0-9][a-z0-9.-]{1,80}\z/D', $model ) === 1;}
	public static function eligible( string $model, string $key ): bool {
		return defined( 'SANRO_AI_GEMINI_FREE_QA' ) && SANRO_AI_GEMINI_FREE_QA === true && defined( 'SANRO_AI_GEMINI_PRIVACY_VERIFIED' ) && SANRO_AI_GEMINI_PRIVACY_VERIFIED === true && defined( 'SANRO_AI_GEMINI_NO_COST_VERIFIED' ) && SANRO_AI_GEMINI_NO_COST_VERIFIED === true && function_exists( 'current_user_can' ) && current_user_can( 'manage_options' ) && self::valid_model( $model ) && SANRO_AI_Input::credential( $key );
	}
	public static function test_ready( array $s, string $key ): bool {
		return ! empty( $s['provider_test'] ) && self::eligible( (string) ( $s['gemini_model'] ?? '' ), $key );
	}
	public static function admin_ready( array $s ): bool {
		return defined( 'SANRO_AI_GEMINI_KEY' ) && self::test_ready( $s, ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) );
	}
	public static function response_selection( string $raw, array $sources ): ?array {
		if ( strlen( $raw ) > 65536 || count( $sources ) < 2 || count( $sources ) > 3 ) {
			return null;
		}
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) || ! empty( $data['promptFeedback']['blockReason'] ) || ! is_array( $data['candidates'] ?? null ) || count( $data['candidates'] ) !== 1 ) {
			return null;
		}
		$candidate = $data['candidates'][0] ?? null;
		$content   = is_array( $candidate ) ? ( $candidate['content'] ?? null ) : null;
		$parts     = is_array( $content ) ? ( $content['parts'] ?? null ) : null;
		if ( ! is_array( $content ) || ( $content['role'] ?? null ) !== 'model' || ( $candidate['finishReason'] ?? null ) !== 'STOP' || ! is_array( $parts ) || count( $parts ) !== 1 || ! is_array( $parts[0] ?? null ) || ! empty( $parts[0]['thought'] ) ) {
			return null;
		}
		$text = $parts[0]['text'] ?? null;
		if ( ! is_string( $text ) || strlen( $text ) > 128 ) {
			return null;
		}
		return SANRO_AI_Grounding::select( trim( $text ), $sources );
	}
	public function test_connection(): bool {
		// The API has no request-level zero-price cap; both explicit admin gates are required.
		if ( ! self::eligible( $this->model, $this->key ) ) {
			return false;
		}
		$fixture = SANRO_AI_Grounding::fixture();
		$prompt  = $fixture['question'] . "\nReturn only the number of the matching source.\n";
		foreach ( $fixture['sources'] as $i => $s ) {
			$prompt .= ( $i + 1 ) . '. ' . $s['answer'] . "\n";
		}
		$response = wp_safe_remote_post(
			'https://generativelanguage.googleapis.com/v1beta/models/' . $this->model . ':generateContent',
			array(
				'timeout'             => 12,
				'redirection'         => 0,
				'sslverify'           => true,
				'limit_response_size' => 65536,
				'headers'             => array(
					'x-goog-api-key' => $this->key,
					'Content-Type'   => 'application/json',
				),
				'body'                => wp_json_encode(
					array(
						'contents'         => array(
							array(
								'role'  => 'user',
								'parts' => array( array( 'text' => $prompt ) ),
							),
						),
						'generationConfig' => array(
							'temperature'     => 0,
							'maxOutputTokens' => 32,
						),
					)
				),
			)
		);
		if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
			return false;
		}
		return self::response_selection( (string) wp_remote_retrieve_body( $response ), $fixture['sources'] ) === $fixture['sources'][1];
	}
	public static function admin_test(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'sanro_ai_gemini_test' );
		$s     = SANRO_AI_Settings::get();
		$key   = defined( 'SANRO_AI_GEMINI_KEY' ) ? ( is_string( SANRO_AI_GEMINI_KEY ) ? SANRO_AI_GEMINI_KEY : '' ) : '';
		$model = (string) $s['gemini_model'];
		if ( ! self::test_ready( $s, $key ) ) {
			$event = 'provider_denied';
		} elseif ( ! SANRO_AI_Usage::reserve( array_replace( $s, array( 'ai_provider'=>'gemini' ) ) ) ) {
			$event = 'provider_rate';
		} else {
			$event = ( new self( $model, $key ) )->test_connection() ? 'gemini_ok' : 'gemini_failed';
		}
		SANRO_AI_Actions::diagnostic( $event );
		wp_safe_redirect( admin_url( 'admin.php?page=sanro-ai-settings' ) );
		exit;
	}
}
