<?php
define( 'ABSPATH', __DIR__ );
$GLOBALS['admin'] = true;
$GLOBALS['ssl'] = true;
$GLOBALS['nonce_ok'] = true;
$GLOBALS['vault_writes'] = 0;
function current_user_can( $cap ) { return $GLOBALS['admin'] && $cap === 'manage_options'; }
function is_ssl() { return $GLOBALS['ssl']; }
function nocache_headers() { $GLOBALS['no_cache'] = true; }
function check_ajax_referer( $action ) { if ( $action !== 'sanro_ai_private_pilot' || ! $GLOBALS['nonce_ok'] ) { throw new RuntimeException( 'nonce denied' ); } }
function check_admin_referer( $action ) { if ( $action !== 'sanro_ai_credential_groq' || ! $GLOBALS['nonce_ok'] ) { throw new RuntimeException( 'nonce denied' ); } }
function wp_die( $message = '', $title = '', $args = array() ) { throw new RuntimeException( 'HTTP_' . ( $args['response'] ?? 500 ) ); }
function wp_send_json_error( $data, $status = 400 ) { throw new RuntimeException( 'JSON_' . $status ); }
function wp_send_json_success( $data ) { throw new RuntimeException( 'JSON_200'); }
function wp_unslash( $value ) { return $value; }
function sanitize_key( $value ) { return preg_replace( '/[^a-z0-9_-]/', '', strtolower( $value ) ); }
class SANRO_AI_Credential_Vault {
    const DISABLED = 'disabled:v1';
    static function valid_provider( $provider ) { return $provider === 'groq'; }
    static function save( $provider, $value ) { ++$GLOBALS['vault_writes']; return true; }
    static function delete( $provider ) { ++$GLOBALS['vault_writes']; return true; }
}
require __DIR__ . '/../sanro-ai-assistant/includes/standalone.php';
function expect_throw( $callback, $message, $expected ) {
    try { $callback(); } catch ( RuntimeException $error ) { if ( $error->getMessage() === $expected ) { $GLOBALS['test_passes'][] = $message; return; } throw $error; }
    throw new RuntimeException( 'Expected denial: ' . $message );
}
$_POST = array( 'task' => 'order', 'query' => 'synthetic-only' );
$GLOBALS['admin'] = false;
expect_throw( array( SANRO_AI_Standalone::class, 'pilot' ), 'Private Pilot requires administrator capability', 'JSON_403' );
$GLOBALS['admin'] = true;
$GLOBALS['nonce_ok'] = false;
expect_throw( array( SANRO_AI_Standalone::class, 'pilot' ), 'Private Pilot rejects invalid nonce before tasks', 'nonce denied' );
$GLOBALS['nonce_ok'] = true;
expect_throw( array( SANRO_AI_Standalone::class, 'pilot' ), 'Private Pilot rejects order/customer lookup outside synthetic QA', 'JSON_400' );
$_POST = array( 'provider' => 'groq', 'credential' => 'synthetic-key' );
$GLOBALS['admin'] = false;
expect_throw( array( SANRO_AI_Standalone::class, 'credential' ), 'Credential mutation requires administrator capability', 'HTTP_403' );
$GLOBALS['admin'] = true;
$GLOBALS['nonce_ok'] = false;
expect_throw( array( SANRO_AI_Standalone::class, 'credential' ), 'Credential mutation rejects invalid nonce', 'nonce denied' );
if ( $GLOBALS['vault_writes'] !== 0 ) { throw new RuntimeException( 'Denied credential request mutated the vault' ); }
$GLOBALS['test_passes'][] = 'denied credential requests never write vault';
foreach ( $GLOBALS['test_passes'] as $message ) { echo "PASS $message\n"; }
