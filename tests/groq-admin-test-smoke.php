<?php
require_once __DIR__.'/selector-quota-fixture.php';
define( 'ABSPATH', __DIR__ );
class SANRO_AI_Usage {static function circuit($id){return $id;}}
function get_transient($key){return false;}
function current_user_can( $cap ) { return $cap === 'manage_options'; }
function is_ssl() { return true; }
function wp_json_encode( $value ) { return json_encode( $value ); }
function is_wp_error( $value ) { return isset( $value['error'] ); }
function wp_remote_retrieve_response_code( $response ) { return $response['status']; }
function wp_remote_retrieve_body( $response ) { return $response['body']; }
class SANRO_AI_Settings { public static function get() { return array( 'provider_test' => true, 'ai_public_qa' => false, 'groq_privacy_verified' => true, 'groq_no_cost_verified' => true, 'groq_model' => 'openai/gpt-oss-20b' ); } }
class SANRO_AI_Input { public static function credential( $value ) { return is_string( $value ) && $value === 'synthetic-key'; } }
class SANRO_AI_OpenRouter { public static function valid_selection_input( $terms, $titles ) { return count( $terms ) === 2 && count( $titles ) === 2; } }
class SANRO_AI_Feature_QA { public static function response_index( $raw, $count ) { return $raw === 'synthetic-response' && $count === 2 ? '2' : null; } }
class SANRO_AI_Knowledge { public static function tokens( $text ) { return array( 'synthetic', 'size', 'shipping', 'guide' ); } }
class SANRO_AI_Retrieval { public static function tokens( $text ) { return array( 'synthetic', 'size', 'shipping', 'guide' ); } }
class SANRO_AI_Chat_Completion { public static function content( $raw ) { return $raw === 'synthetic-response' ? '2' : null; } }
class SANRO_AI_Grounding {}
require __DIR__ . '/../sanro-ai-assistant/includes/groq-knowledge.php';
function check_groq( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } echo "PASS $label\n"; }
$calls = 0;
$transport = static function ( $url, $args ) use ( &$calls ) { ++$calls; $body = json_decode( $args['body'], true ); $GLOBALS['request'] = array( 'url' => $url, 'args' => $args, 'body' => $body ); return array( 'status' => 200, 'body' => 'synthetic-response' ); };
check_groq( SANRO_AI_Groq_Knowledge::admin_test( 'synthetic-key', $transport ), 'explicit admin adapter test accepts synthetic grounded selection' );
check_groq( $calls === 1 && $GLOBALS['request']['url'] === SANRO_AI_Groq_Knowledge::ENDPOINT, 'single exact Groq endpoint call through injected transport' );
check_groq( $GLOBALS['request']['args']['sslverify'] === true && $GLOBALS['request']['args']['redirection'] === 0 && $GLOBALS['request']['args']['timeout'] === 8, 'TLS, no redirects and timeout enforced' );
check_groq( $GLOBALS['request']['body']['model'] === 'openai/gpt-oss-20b' && $GLOBALS['request']['body']['reasoning_effort'] === 'low' && $GLOBALS['request']['body']['include_reasoning'] === false, 'fixed model and bounded reasoning controls' );
check_groq( ! str_contains( $GLOBALS['request']['args']['body'], 'synthetic-key' ), 'credential excluded from request body' );
