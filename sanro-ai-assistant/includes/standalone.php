<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/groq-models.php';
/** Standalone dashboard controls and administrator-only private pilot. */
final class SANRO_AI_Standalone {
	public static function credential(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Akses ini memerlukan administrator dan HTTPS.', '', array( 'response' => 403 ) ); }
		$provider = isset( $_POST['provider'] ) && is_string( $_POST['provider'] ) ? sanitize_key( wp_unslash( $_POST['provider'] ) ) : '';
		if ( ! SANRO_AI_Credential_Vault::valid_provider( $provider ) ) { wp_die( 'Invalid provider', '', array( 'response' => 400 ) ); }
		check_admin_referer( 'sanro_ai_credential_' . $provider );
		$operation = isset( $_POST['operation'] ) && is_string( $_POST['operation'] ) ? sanitize_key( wp_unslash( $_POST['operation'] ) ) : 'save';
		if ( ! in_array( $operation, array( 'save', 'delete' ), true ) ) { wp_die( 'Operasi tidak valid.', '', array( 'response'=>400 ) ); }
		if ( $operation === 'delete' ) {
			SANRO_AI_Credential_Vault::delete( $provider );
		} else {
			$value = isset( $_POST['credential'] ) && is_string( $_POST['credential'] ) ? wp_unslash( $_POST['credential'] ) : '';
			if ( ! SANRO_AI_Credential_Vault::save( $provider, $value ) ) { wp_die( 'Credential tidak dapat disimpan dengan aman.', '', array( 'response' => 400 ) ); }
		}
		wp_safe_redirect( admin_url( 'admin.php?page=' . ( in_array( $provider, array( 'groq', 'openrouter' ), true ) ? 'sanro-ai-providers' : 'sanro-ai-advanced' ) . '&credential=' . ( $operation === 'delete' ? 'deleted' : 'saved' ) ) );
		exit;
	}
	/** Explicit provider only; a test never follows the selected public routing provider. */
	public static function connection_test(): void {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { wp_die( 'Akses ini memerlukan administrator dan HTTPS.', '', array( 'response' => 403 ) ); }
		$provider = isset( $_POST['provider'] ) && is_string( $_POST['provider'] ) ? sanitize_key( wp_unslash( $_POST['provider'] ) ) : '';
		if ( ! in_array( $provider, array( 'groq', 'openrouter' ), true ) ) { wp_die( 'Pilih tes pada panel Groq atau OpenRouter.', '', array( 'response'=>400 ) ); }
		check_admin_referer( 'sanro_ai_connection_test_' . $provider );
		$s = SANRO_AI_Settings::get();
		$result = self::test_provider( $provider, $s );
		$records = (array) get_option( SANRO_AI_Admin_UI::TEST_OPTION, array() );
		$records[ $provider ] = array( 'result'=>$result, 'time'=>time(), 'model'=>$provider==='groq'?SANRO_AI_Groq_Models::selected($s):($s['model']??''), 'fingerprint'=>SANRO_AI_Admin_UI::fingerprint( $provider, $s ) );
		update_option( SANRO_AI_Admin_UI::TEST_OPTION, $records, false );
		wp_safe_redirect( admin_url( 'admin.php?page=sanro-ai-providers#provider-' . $provider ) ); exit;
	}
	/** Local configuration simulation: this deliberately does not call HTTP, reserve quota or touch circuits. */
	public static function synthetic_configuration_status(string $provider,array $s): string {
		if(!in_array($provider,array('groq','openrouter'),true)){return 'provider';}
		if(empty($s['provider_test'])){return 'disabled';}
		if(!SANRO_AI_Input::credential(SANRO_AI_Credential_Vault::get($provider))){return 'credential';}
		if(empty($s[$provider.'_privacy_verified'])){return 'privacy';}
		if(empty($s[$provider.'_no_cost_verified'])){return 'cost';}
		$model=$provider==='groq'?($s['groq_model']??''):($s['model']??'');
		if($provider==='groq'?!SANRO_AI_Groq_Models::valid($model):!SANRO_AI_Usage::free_model($model)){return 'model';}
		if($provider==='groq'&&!SANRO_AI_Groq_Models::allowed($s)){return 'profile';}
		return 'synthetic_pass';
	}
	public static function synthetic_configuration_test(): void {
		if(!current_user_can('manage_options')||!is_ssl()){wp_die('Akses ini memerlukan administrator dan HTTPS.','',array('response'=>403));}
		$provider=isset($_POST['provider'])&&is_string($_POST['provider'])?sanitize_key(wp_unslash($_POST['provider'])):'';
		if(!in_array($provider,array('groq','openrouter'),true)){wp_die('Provider simulasi tidak didukung.','',array('response'=>400));}
		check_admin_referer('sanro_ai_synthetic_configuration_'.$provider);
		$s=SANRO_AI_Settings::get();$result=self::synthetic_configuration_status($provider,$s);$model=$provider==='groq'?SANRO_AI_Groq_Models::selected($s):($s['model']??'');
		$records=(array)get_option('sanro_ai_synthetic_config_v1',array());$records[$provider]=array('result'=>$result,'time'=>time(),'model'=>$model,'fingerprint'=>SANRO_AI_Admin_UI::fingerprint($provider,$s));update_option('sanro_ai_synthetic_config_v1',$records,false);
		wp_safe_redirect(admin_url('admin.php?page=sanro-ai-providers#provider-'.$provider));exit;
	}
	public static function test_provider( string $provider, array $s ): string {
		if ( ! current_user_can( 'manage_options' ) || ! is_ssl() ) { return 'provider'; }
		if ( ! in_array( $provider, array( 'groq', 'openrouter' ), true ) ) { return 'provider'; }
		if ( empty( $s['provider_test'] ) ) { return 'disabled'; }
		$key = SANRO_AI_Credential_Vault::get( $provider );
		if ( ! SANRO_AI_Input::credential( $key ) ) { return 'credential'; }
		if ( empty( $s[ $provider . '_privacy_verified' ] ) ) { return 'privacy'; }
		if ( empty( $s[ $provider . '_no_cost_verified' ] ) ) { return 'cost'; }
		$model = $provider === 'groq' ? (string) $s['groq_model'] : (string) $s['model'];
		if ( $provider === 'groq' ? !SANRO_AI_Groq_Models::valid($model) : ! SANRO_AI_Usage::free_model( $model ) ) { return 'model'; }
		if($provider==='groq'&&!SANRO_AI_Groq_Models::allowed($s)){return 'profile';}
		if ( ($provider==='groq'&&SANRO_AI_Groq_Models::blocked()) || get_transient( SANRO_AI_Usage::circuit( $provider . ':' . $model ) ) ) { return 'circuit'; }
		$url = $provider === 'groq' ? SANRO_AI_Groq_Knowledge::ENDPOINT : 'https://openrouter.ai/api/v1/chat/completions';
		if ( class_exists( 'WP_Http' ) && ( new WP_Http() )->block_request( $url ) ) { return 'outbound'; }
		if ( ! SANRO_AI_Actions::rate( 'private-provider-test', (string) get_current_user_id(), 1, 60 ) ) { return 'rate'; }
		if ( ! SANRO_AI_Usage::reserve( array_replace( $s, array( 'ai_provider'=>$provider ) ) ) ) { return 'budget'; }
		$ok = $provider === 'groq' ? SANRO_AI_Groq_Knowledge::admin_test( $key ) : ( new SANRO_AI_OpenRouter( $model, $key ) )->test_connection();
		if ( ! $ok && ! get_transient( SANRO_AI_Usage::circuit( $provider . ':' . $model ) ) ) { set_transient( SANRO_AI_Usage::circuit( $provider . ':' . $model ), 1, 300 ); }
		return $ok ? 'passed' : 'failed';
	}
	public static function pilot_page(): void { SANRO_AI_Private_Chat::page(); }
	public static function pilot(): void { SANRO_AI_Private_Chat::ajax(); }
}
