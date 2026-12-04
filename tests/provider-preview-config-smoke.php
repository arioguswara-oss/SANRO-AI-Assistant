<?php
define( 'ABSPATH', __DIR__ );
require_once __DIR__ . '/../sanro-ai-assistant/includes/input.php';
function get_transient( $key ) { return false; }
final class SANRO_AI_Usage {
    static function models( array $settings ) { return array( 'vendor/model:free' ); }
    static function circuit( string $model ) { return $model; }
}
final class SANRO_AI_Gemini {
    static function test_ready( array $settings, string $key ) { return false; }
    static function valid_model( string $model ) { return false; }
}
require __DIR__ . '/../sanro-ai-assistant/includes/provider-plan.php';
function check_preview( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } echo "PASS $label\n"; }
$settings = array( 'provider_test' => true, 'qa_provider_order' => 'openrouter', 'model' => 'vendor/model:free', 'openrouter_privacy_verified' => true, 'openrouter_no_cost_verified' => true );
$preview = SANRO_AI_Provider_Plan::preview( $settings, 'synthetic-key' );
check_preview( $preview[0]['state'] === 'ready', 'standalone privacy/no-cost gates expose read-only configured preview' );
$settings['openrouter_no_cost_verified'] = false;
$preview = SANRO_AI_Provider_Plan::preview( $settings, 'synthetic-key' );
check_preview( $preview[0]['state'] === 'verification_missing', 'missing standalone no-cost verification keeps provider preview blocked' );
