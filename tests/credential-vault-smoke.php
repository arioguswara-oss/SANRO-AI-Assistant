<?php
define( 'ABSPATH', __DIR__ );
define( 'SANRO_AI_GROQ_KEY', 'legacy-server-key' );
function wp_salt( $scheme ) { return str_repeat( 'synthetic-auth-salt-', 4 ); }
function get_option( $key, $default = false ) { return $GLOBALS['options'][ $key ] ?? $default; }
function add_option( $key, $value, $deprecated = '', $autoload = 'yes' ) { $GLOBALS['options'][ $key ] = $value; $GLOBALS['autoload'][ $key ] = $autoload; return true; }
function update_option( $key, $value, $autoload = null ) { $GLOBALS['options'][ $key ] = $value; if ( $autoload !== null ) { $GLOBALS['autoload'][ $key ] = $autoload; } return true; }
function delete_option( $key ) { unset( $GLOBALS['options'][ $key ] ); return true; }
class SANRO_AI_Input { public static function credential( $value ): bool { return is_string( $value ) && preg_match( '/\A[\x21-\x7e]{1,512}\z/D', $value ) === 1; } }
require __DIR__ . '/../sanro-ai-assistant/includes/credential-vault.php';
function check_vault( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } echo "PASS $label\n"; }
$secret = 'synthetic-key-do-not-persist-in-source';
$cipher = SANRO_AI_Credential_Vault::encrypt( $secret, 'groq' );
check_vault( is_string( $cipher ) && $cipher !== $secret && ! str_contains( $cipher, $secret ), 'AES-GCM ciphertext hides plaintext' );
check_vault( SANRO_AI_Credential_Vault::decrypt( $cipher, 'groq' ) === $secret && SANRO_AI_Credential_Vault::decrypt( $cipher, 'openrouter' ) === null, 'authenticated decrypt is bound to provider' );
$tampered = substr( $cipher, 0, -2 ) . 'AA';
check_vault( SANRO_AI_Credential_Vault::decrypt( $tampered, 'groq' ) === null, 'tampered credential fails closed' );
check_vault( SANRO_AI_Credential_Vault::encrypt( "bad\ncredential", 'groq' ) === null, 'invalid credential rejected' );
$GLOBALS['options'] = array(); $GLOBALS['autoload'] = array();
check_vault( SANRO_AI_Credential_Vault::get( 'groq' ) === 'legacy-server-key', 'legacy server credential remains compatible until explicitly overridden' );
check_vault( SANRO_AI_Credential_Vault::save( 'groq', $secret ), 'credential saved' );
check_vault( SANRO_AI_Credential_Vault::stored( 'groq' ) !== $secret && $GLOBALS['autoload'][ SANRO_AI_Credential_Vault::PREFIX . 'groq' ] === false, 'credential isolated and non-autoload' );
check_vault( SANRO_AI_Credential_Vault::get( 'groq' ) === $secret && SANRO_AI_Credential_Vault::status()['groq'] === true, 'server can read; status exposes boolean only' );
check_vault( SANRO_AI_Credential_Vault::delete( 'groq' ) && SANRO_AI_Credential_Vault::stored( 'groq' ) === SANRO_AI_Credential_Vault::DISABLED && ! SANRO_AI_Credential_Vault::configured( 'groq' ), 'credential deletion suppresses legacy fallback without editing server configuration' );
