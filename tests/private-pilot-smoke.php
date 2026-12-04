<?php
define( 'ABSPATH', __DIR__ );
$GLOBALS['pilot_admin'] = true;
function current_user_can( $cap ) { return $GLOBALS['pilot_admin'] && $cap === 'manage_options'; }
function is_ssl() { return true; }
function nocache_headers() { $GLOBALS['nocache'] = true; }
function check_ajax_referer( $action ) { if ( $action !== 'sanro_ai_private_pilot' ) { throw new RuntimeException( 'bad nonce action' ); } }
function wp_unslash( $value ) { return $value; }
function sanitize_key( $value ) { return preg_replace( '/[^a-z0-9_-]/', '', strtolower( $value ) ); }
function wp_send_json_success( $data ) { throw new RuntimeException( 'RESULT:' . json_encode( array( 'success' => true, 'data' => $data ) ) ); }
function wp_send_json_error( $data, $status = 400 ) { throw new RuntimeException( 'RESULT:' . json_encode( array( 'success' => false, 'status' => $status, 'data' => $data ) ) ); }
function wp_create_nonce( $action ) { return 'synthetic-nonce-' . $action; }
function wp_json_encode( $data ) { return json_encode( $data ); }
class SANRO_AI_Settings { public static function whatsapp() { return 'https://wa.me/62000000000?text=Synthetic'; } }
class SANRO_AI_Input { public static function text( $text ) { return is_string( $text ) && strlen( $text ) <= 160 ? $text : null; } }
class SANRO_AI_Knowledge { public static function native_answer( $query ) { return array( 'answer' => 'Synthetic grounded answer', 'source' => null ); } }
require __DIR__ . '/../sanro-ai-assistant/includes/standalone.php';
function run_pilot( $task, $query = '' ) { $_POST = array( 'task' => $task, 'query' => $query ); try { SANRO_AI_Standalone::pilot(); } catch ( RuntimeException $e ) { return json_decode( substr( $e->getMessage(), 7 ), true ); } throw new RuntimeException( 'no response' ); }
function check_pilot( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } $GLOBALS['pilot_checks'][] = $label; }
$html = ''; ob_start(); SANRO_AI_Standalone::pilot_page(); $html = ob_get_clean();
check_pilot( str_contains( $html, 'Private Pilot' ) && str_contains( $html, 'manage_options' ) === false && str_contains( $html, 'synthetic-nonce-sanro_ai_private_pilot' ), 'private screen includes nonce and no customer identifier field' );
$faq = run_pilot( 'knowledge', 'Synthetic FAQ' );
check_pilot( $faq['success'] && $faq['data']['answer'] === 'Synthetic grounded answer' && $faq['data']['ai'] === false && $GLOBALS['nocache'], 'knowledge pilot uses native deterministic answer and no-cache' );
$wa = run_pilot( 'whatsapp' );
check_pilot( $wa['success'] && $wa['data'] === array( 'available' => true, 'channel' => 'WhatsApp' ), 'WhatsApp pilot returns status only' );
$order = run_pilot( 'order', '123' );
check_pilot( ! $order['success'] && $order['status'] === 400, 'order data is reserved for synthetic QA fixtures' );
$GLOBALS['pilot_admin'] = false;
$denied = run_pilot( 'whatsapp' );
check_pilot( ! $denied['success'] && $denied['status'] === 403, 'non-admin pilot access denied' );
foreach ( $GLOBALS['pilot_checks'] as $label ) { echo "PASS $label\n"; }
