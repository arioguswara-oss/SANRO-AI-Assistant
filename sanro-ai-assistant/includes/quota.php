<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/groq-models.php';
/** One local accounting policy. Old day/month digests are intentionally retained. */
final class SANRO_AI_Quota {
	const ENVELOPE = 5500;
	private static ?array $pending = null;
	public static ?array $last_request=null;
	/** Conservative token reservation derived from the exact serialized API request. */
	public static function body_envelope( $body ): ?int {
		if(!is_string($body)||$body===''){return null;}$payload=json_decode($body,true);if(!is_array($payload)||!is_int($payload['max_completion_tokens']??null)||$payload['max_completion_tokens']<1){return null;}
		return strlen($body)+$payload['max_completion_tokens']+512;
	}
	public static function payload_envelope( array $payload ): ?int {
		$body=wp_json_encode($payload);return is_string($body)?self::body_envelope($body):null;
	}
	public static function defaults(): array {
		return array( 'groq_profile_model'=>'', 'ai_quota_verified'=>false, 'ai_rpm'=>3, 'ai_tpm'=>6000, 'ai_tpd'=>160000, 'ai_account_rpm'=>0, 'ai_account_rpd'=>0, 'ai_account_tpm'=>0, 'ai_account_tpd'=>0 );
	}
	public static function policy( array $s ): array {
		$verified = ( $s['ai_provider'] ?? '' ) === 'groq' && SANRO_AI_Groq_Models::verified($s);
		return array(
			'minute'=>max( 1, min( $verified ? (int) ( $s['ai_account_rpm'] ?? 0 ) : 3, (int) ( $s['ai_rpm'] ?? 3 ) ) ),
			'peer-minute'=>max( 1, min( 10, (int) ( $s['ai_rpm'] ?? 3 ) ) ),
			'day'=>max( 1, min( $verified ? (int) ( $s['ai_account_rpd'] ?? 0 ) : 3, (int) ( $s['ai_daily'] ?? 3 ) ) ),
			'month'=>max( 1, min( $verified ? 1000000 : 30, (int) ( $s['ai_monthly'] ?? 30 ) ) ),
			'token-minute'=>max( 1, min( $verified ? (int) ( $s['ai_account_tpm'] ?? 0 ) : 6000, (int) ( $s['ai_tpm'] ?? 6000 ) ) ),
			'token-day'=>max( 1, min( $verified ? (int) ( $s['ai_account_tpd'] ?? 0 ) : 160000, (int) ( $s['ai_tpd'] ?? 160000 ) ) ),
		);
	}
	public static function bucket( string $name ): array {
		if ( in_array( $name, array( 'day', 'month' ), true ) ) { return SANRO_AI_Usage::bucket( $name ); }
		$window = str_ends_with( $name, 'day' ) ? 86400 : 60;
		$n = intdiv( time(), $window );
		return array( hash_hmac( 'sha256', 'ai-quota:' . $name . ':' . ( $name === 'peer-minute' ? SANRO_AI_Input::peer() . ':' : '' ) . $n, wp_salt( 'auth' ) ), ( $n + 2 ) * $window );
	}
	public static function count( string $name ): int {
		global $wpdb;
		[$key] = self::bucket( $name ); $table = SANRO_AI_Actions::table();
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT attempts FROM $table WHERE digest=%s", $key ) );
	}
	public static function lock(): ?string {
		global $wpdb;
		$table = SANRO_AI_Actions::table();
		if ( ! preg_match( '/\A[a-zA-Z0-9_]+\z/D', $table ) || ! SANRO_AI_Schema::ready() ) { return null; }
		// Multi-counter transactions require a transactional existing table. Fail closed otherwise.
		$row = $wpdb->get_row( $wpdb->prepare( 'SHOW TABLE STATUS WHERE Name=%s', $table ), ARRAY_A );
		if ( ! is_array( $row ) || ( $row['Engine'] ?? '' ) !== 'InnoDB' ) { return null; }
		$lock = 'sanro-quota:' . substr( hash( 'sha256', $table ), 0, 40 );
		return (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,2)', $lock ) ) === '1' ? $lock : null;
	}
	public static function reserve( array $s, int $envelope=self::ENVELOPE ): bool {
		global $wpdb;
		self::$pending = null;
		if((($s['ai_provider']??'')==='groq'&&!SANRO_AI_Groq_Models::allowed($s))||$envelope<1||$envelope>self::ENVELOPE){return false;}
		$lock = self::lock(); if ( $lock === null ) { return false; }
		$table = SANRO_AI_Actions::table(); $rows = array();
		try {
			if ( $wpdb->query( 'START TRANSACTION' ) === false ) { return false; }
			foreach ( self::policy( $s ) as $period=>$cap ) {
				[$key,$expires] = self::bucket( $period ); $amount = str_starts_with( $period, 'token-' ) ? $envelope : 1;
				if ( $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $table (digest,expires,attempts) VALUES (%s,%d,0)", $key, $expires ) ) === false
					|| $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=attempts+%d WHERE digest=%s AND attempts<=%d", $amount, $key, $cap - $amount ) ) !== 1 ) { $wpdb->query( 'ROLLBACK' ); return false; }
				$rows[ $period ] = $key;
				if ( str_starts_with( $period, 'token-' ) ) { $rows[ str_replace('token-','actual-',$period) ] = self::bucket( str_replace('token-','actual-',$period) ); }
			}
			$id = hash_hmac( 'sha256', random_bytes( 32 ), wp_salt( 'auth' ) );
			if ( $wpdb->query( $wpdb->prepare( "INSERT INTO $table (digest,expires,attempts) VALUES (%s,%d,%d)", $id, time()+172800, $envelope ) ) !== 1 || $wpdb->query( 'COMMIT' ) === false ) { $wpdb->query( 'ROLLBACK' ); return false; }
			self::$pending = ( $s['ai_provider'] ?? '' ) === 'groq' ? array( 'id'=>$id, 'rows'=>$rows, 'envelope'=>$envelope, 'model'=>SANRO_AI_Groq_Models::selected($s) ) : null; return true;
		} finally { $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); }
	}
	public static function pause( $response ): int {
		$seconds=300;
		if(!function_exists('wp_remote_retrieve_header')){return $seconds;}
		foreach(array('retry-after','x-ratelimit-reset-requests','x-ratelimit-reset-tokens') as $header){
			$value=wp_remote_retrieve_header($response,$header);if(!is_string($value)||strlen($value)>32){continue;}
			if(is_numeric($value)){$seconds=max($seconds,(int)ceil((float)$value));}
			elseif(preg_match('/\A(?:(\d+)h)?(?:(\d+)m)?(?:(\d+(?:\.\d+)?)s)?\z/D',$value,$m)&&$value!==''){$seconds=max($seconds,(int)ceil((float)($m[1]??0)*3600+(float)($m[2]??0)*60+(float)($m[3]??0)));}
		}return min(86400,$seconds);
	}
	/** Called once at the Groq HTTP boundary; direct legacy calls cannot escape accounting. */
	public static function post( array $s, string $url, array $args, callable $send ) {
		if ( $url !== SANRO_AI_Groq_Knowledge::ENDPOINT || ! is_ssl() || ( $args['sslverify'] ?? null ) !== true || ( $args['redirection'] ?? null ) !== 0 ) { return new WP_Error( 'sanro_transport', 'Transport ditolak.' ); }
		self::$last_request=null;$model=SANRO_AI_Groq_Models::selected($s);
		$body = json_decode( $args['body'] ?? '', true );
		if(!$model||!is_array($body)||($body['model']??'')!==$model||!SANRO_AI_Groq_Models::allowed($s)){return new WP_Error('sanro_model_profile','Model atau profil Groq belum terverifikasi.');}
		$required=self::body_envelope($args['body']??null);if($required===null||$required>self::ENVELOPE){return new WP_Error('sanro_envelope','Konteks terlalu panjang.');}
		if ( SANRO_AI_Groq_Models::blocked() ) { return new WP_Error( 'sanro_circuit', 'Provider dijeda.' ); }
		// UTF-8 bytes conservatively bound input tokens; include completion/reasoning and framing margin.
		if ( self::$pending === null && ! self::reserve( $s, $required ) ) { return new WP_Error( 'sanro_budget', 'Batas penggunaan tercapai.' ); }
		$receipt = self::$pending; self::$pending = null;
		if(($receipt['model']??'')!==$model){return new WP_Error('sanro_model_receipt','Reservasi tidak sesuai model.');}
		self::$last_request=array('model'=>$model,'status'=>'attempted','http'=>null,'actual_tokens'=>null);
		$response = call_user_func( $send, $url, $args );
		if ( ! is_wp_error( $response ) ) {
			$code = wp_remote_retrieve_response_code( $response );self::$last_request['http']=(int)$code;self::$last_request['status']=$code===200?'received':'http_error';
			if ( $code !== 200 ) {
				// Quality/schema rejection is handled above this HTTP boundary. Only throttling
				// and provider/server outage statuses open the transport circuit.
				if ( $code === 429 || $code >= 500 ) {
					$pause = $code === 429 ? self::pause( $response ) : 60;
					set_transient( SANRO_AI_Usage::circuit( 'groq:' . $model ), time()+$pause, $pause );
				}
			} elseif ( is_array( $data = json_decode( (string) wp_remote_retrieve_body( $response ), true ) ) ) { self::reconcile( $receipt, $data['usage'] ?? null ); }
		} else { self::$last_request['status']='transport_error';set_transient( SANRO_AI_Usage::circuit( 'groq:' . $model ), time()+300, 300 ); }
		return $response;
	}
	private static function reconcile( array $receipt, $usage ): void {
		if ( ! is_array( $usage ) || ! is_int( $usage['prompt_tokens'] ?? null ) || ! is_int( $usage['completion_tokens'] ?? null ) || ! is_int( $usage['total_tokens'] ?? null )
			|| $usage['prompt_tokens'] < 1 || $usage['completion_tokens'] < 0 || $usage['total_tokens'] !== $usage['prompt_tokens'] + $usage['completion_tokens'] || $usage['total_tokens'] > ($receipt['envelope']??self::ENVELOPE) ) { return; }
		$envelope=$receipt['envelope']??self::ENVELOPE;
		global $wpdb; $lock = self::lock(); if ( $lock === null ) { return; } $table = SANRO_AI_Actions::table();
		try {
			$wpdb->query( 'START TRANSACTION' );
			if ( $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=0 WHERE digest=%s AND attempts=%d", $receipt['id'], $envelope ) ) !== 1 ) { $wpdb->query( 'ROLLBACK' ); return; }
			foreach ( array( 'token-minute', 'token-day' ) as $period ) {
				if ( $wpdb->query( $wpdb->prepare( "UPDATE $table SET attempts=attempts-%d WHERE digest=%s AND attempts>=%d", $envelope-$usage['total_tokens'], $receipt['rows'][ $period ], $envelope-$usage['total_tokens'] ) ) === false ) { $wpdb->query( 'ROLLBACK' ); return; }
			}
			foreach ( array( 'actual-minute', 'actual-day' ) as $period ) { [$key,$expires] = $receipt['rows'][$period]; if ( $wpdb->query( $wpdb->prepare( "INSERT INTO $table (digest,expires,attempts) VALUES (%s,%d,%d) ON DUPLICATE KEY UPDATE attempts=attempts+%d", $key,$expires,$usage['total_tokens'],$usage['total_tokens'] ) ) === false ) { $wpdb->query( 'ROLLBACK' ); return; } }
			if($wpdb->query( 'COMMIT' )!==false&&self::$last_request!==null){self::$last_request['actual_tokens']=$usage['total_tokens'];}
		} finally { $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); }
	}
}
