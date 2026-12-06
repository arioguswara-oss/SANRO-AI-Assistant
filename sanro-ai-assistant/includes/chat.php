<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/groq-models.php';
/** Shared native-first chat. Operational AI grants are administrator settings, not buyer input. */
final class SANRO_AI_Chat {
	public static function provider_reason( array $s, bool $check_usage = true, bool $private = true ): string {
		$p = $s['ai_provider'] ?? '';
		if ( ! in_array( $p, array( 'groq', 'openrouter' ), true ) ) { return 'provider'; }
		if ( ( $s[ $private ? 'ai_private_enabled' : 'ai_public_qa' ] ?? false ) !== true ) { return 'disabled'; }
		if ( ! $private && ! empty( $s['ai_customer_consent_required'] ) && apply_filters( 'sanro_ai_customer_data_consent', false ) !== true ) { return 'data_consent'; }
		if ( ! SANRO_AI_Input::credential( SANRO_AI_Credential_Vault::get( $p ) ) ) { return 'credential'; }
		if ( empty( $s[ $p . '_privacy_verified' ] ) ) { return 'privacy'; }
		if ( empty( $s[ $p . '_no_cost_verified' ] ) ) { return 'cost'; }
		$model = $p === 'groq' ? ( $s['groq_model'] ?? '' ) : ( $s['model'] ?? '' );
		if ( $p === 'groq' ? !SANRO_AI_Groq_Models::valid($model) : ! SANRO_AI_Usage::free_model( $model ) ) { return 'model'; }
		if($p==='groq'&&!SANRO_AI_Groq_Models::allowed($s)){return 'profile';}
		if ( ($p==='groq'&&SANRO_AI_Groq_Models::blocked()) || get_transient( SANRO_AI_Usage::circuit( $p . ':' . $model ) ) ) { return 'circuit'; }
		$policy = SANRO_AI_Quota::policy( $s );
		if ( ! is_int( $s['ai_daily'] ?? null ) || $s['ai_daily'] < 1 || ! is_int( $s['ai_monthly'] ?? null ) || $s['ai_monthly'] < 1 ) { return 'budget'; }
		if ( $check_usage && ( SANRO_AI_Usage::count( 'day' ) >= $policy['day'] || SANRO_AI_Usage::count( 'month' ) >= $policy['month'] ) ) { return 'budget'; }
		return 'ready';
	}
	public static function notice( string $reason ): string {
		$messages = array(
			'ready'=>'Routing AI otomatis diizinkan administrator; hanya jika sumber native belum menjawab.',
			'disabled'=>'Izin AI pada konteks ini belum diaktifkan administrator.',
			'data_consent'=>'Persetujuan pemrosesan data pelanggan yang diwajibkan situs belum terverifikasi. Layanan native tetap tersedia.',
			'native'=>'Jawaban native dari sumber toko; tanpa request AI.',
			'ai'=>'Groq menyusun jawaban dari cuplikan sumber resmi yang ditinjau; tanpa pertanyaan atau riwayat mentah.',
			'outbound_contract'=>'Pengiriman ringkasan pertanyaan AI belum disetujui administrator; Sandra tetap memakai sumber toko lokal.',
			'scope'=>'Informasi itu belum dapat saya jawab dari sumber resmi toko. Silakan hubungi WhatsApp CS.',
			'ownership'=>'Informasi pesanan memerlukan akun pembelian atau jalur verifikasi pelanggan untuk pesanan, pembayaran, OTP dan resi.',
			'rate'=>'Batas frekuensi AI tercapai. Tunggu sebelum mencoba pertanyaan lain.',
			'failed'=>'Pemilihan sumber AI belum berhasil. Tidak ada retry otomatis. Silakan gunakan sumber toko atau WhatsApp CS.',
			'abstain'=>'AI belum dapat memilih sumber yang sesuai. Saya tidak akan mengarang jawaban. Silakan hubungi WhatsApp CS.',
		);
		return $messages[ $reason ] ?? ( SANRO_AI_Admin_UI::messages()[ $reason ] ?? 'AI privat belum tersedia; jawaban native tetap dapat digunakan.' );
	}
	private static function result( ?string $answer, string $reason, ?string $source = null, ?string $kind=null ): array {
		if ( is_string( $answer ) && str_starts_with( $answer, 'Sumber terkait (pilihan AI, silakan periksa): ' ) ) { $answer = substr( $answer, strlen( 'Sumber terkait (pilihan AI, silakan periksa): ' ) ); }
		if(class_exists('SANRO_AI_Intelligence')){if($kind!==null){SANRO_AI_Intelligence::$source=$kind;}SANRO_AI_Intelligence::diagnostic($reason,$source);}
		return array( 'answer'=>$answer ?? self::unknown(), 'source'=>$source, 'mode'=>$reason === 'ai' ? 'ai' : 'native', 'reason'=>$reason, 'notice'=>self::notice( $reason ), 'whatsapp'=>SANRO_AI_Settings::whatsapp() );
	}
	private static function unknown(): string { $s=SANRO_AI_Settings::get(); return !empty($s['ai_unknown']) ? $s['ai_unknown'] . (!empty($s['ai_clarify']) ? ' Boleh jelaskan kebutuhan Kakak sebelum saya arahkan ke WhatsApp CS?' : ' Silakan hubungi WhatsApp CS.') : SANRO_AI_Experience::refusal($s); }
	public static function greeting( string $q ): ?string {
		$v = strtolower( trim( preg_replace( '/[\s.!?,]+/u', ' ', $q ) ) );
		if ( ! preg_match( '/\A(?:halo|hai|hi|hello|assalamualaikum|(?:selamat )?(pagi|siang|sore|malam))(?: (?:kak|kakak|min|admin|sandra))?\z/uD', $v, $m ) ) { return null; }
		$salute = ! empty( $m[1] ) ? 'Selamat ' . $m[1] : 'Halo';
		return $salute . ', Kak! Saya ' . SANRO_AI_Settings::get()['name'] . '. Ada yang bisa saya bantu tentang produk atau informasi toko?';
	}
	public static function can_select( bool $private, array $s ): bool {
		return is_ssl() && ( $private ? SANRO_AI_Private_Chat::authorized() : ( $s['enabled'] ?? false ) === true ) && self::provider_reason( $s, false, $private ) === 'ready';
	}
	public static function private_answer( string $query, bool $products = false, $context = array() ): array {
		if ( ! SANRO_AI_Private_Chat::authorized() ) { return self::result( null, 'scope' ); }
		return self::conversation( $query, $products, true, self::hints( $context ) );
	}
	public static function public_answer( string $query, $context = array() ): array {
		if ( ( SANRO_AI_Settings::get()['enabled'] ?? false ) !== true ) { return array( 'answer'=>null, 'source'=>null ); }
		$r = self::conversation( $query, false, false, self::hints( $context ) );
		// Provider usage and diagnostics belong exclusively to authenticated administration.
		return array_intersect_key( $r, array_flip( array( 'answer', 'source', 'products', 'whatsapp', 'context' ) ) );
	}
	public static function hints( $value ): array {
		if ( ! is_array( $value ) || count( $value ) > 7 ) { return array(); }
		$out = class_exists( 'SANRO_AI_Sizing' ) ? SANRO_AI_Sizing::context( array_intersect_key($value,array_flip(array('kind','fit','height','weight'))) ) : array();
		if ( is_string( $value['catalog'] ?? null ) && strlen( $value['catalog'] ) <= 80 && preg_match( '/\A[\p{L}\p{N} .-]{2,80}\z/uD', $value['catalog'] ) && ! preg_match( '/\b(?:order|pesanan|otp|resi|email|alamat|token|password)\b/i', $value['catalog'] ) ) { $out['catalog'] = $value['catalog']; }
		if ( class_exists( 'SANRO_AI_RAG' ) && isset( SANRO_AI_RAG::topics()[ $value['topic'] ?? '' ] ) ) { $out['topic'] = $value['topic']; }
		return $out;
	}
	private static function business_query( string $q ): string {
		return trim( preg_replace( '/\s+/u', ' ', preg_replace( '/\b(?:kak|kakak|min|dong|sih|tolong|mohon|boleh|tahu|jelaskan|jelasin|sebenarnya)\b[,.!?]*/iu', '', $q ) ) );
	}
	private static function conversation( string $query, bool $products, bool $private, array $context = array() ): array {
		$q = SANRO_AI_Input::text( $query );
		if(property_exists('SANRO_AI_Quota','last_request')){SANRO_AI_Quota::$last_request=null;}
		if(class_exists('SANRO_AI_Intelligence')){SANRO_AI_Intelligence::$reason='not_needed';SANRO_AI_Intelligence::$source='Native';SANRO_AI_Intelligence::$actualTokens=null;}
		if ( $q === null || $q === '' ) { return self::result( 'Silakan tulis pertanyaan singkat tentang toko.', 'scope' ); }
		if ( $hello = self::greeting( $q ) ) { return self::result( $hello, 'native' ); }
		$s=SANRO_AI_Settings::get();if(($s['ai_session_context']??true)===false){$context=array();}
		// These requests stay wholly local; no order discovery or customer identifiers enter AI.
		if ( preg_match( '/\b(?:sudah|telah)\s+(?:bayar|membayar)|\bbukti\s+transfer|\b(?:pesanan|resi|tracking|otp|rekening)(?:\b|(?=[0-9]))|\border\s*(?:saya|aku|kami|[0-9])|\b(?:cek|status|lacak)\s+order\b|\border[?! .]*\z|\b(?:pembayaran|bayar)\s*(?:saya|aku|kami|[0-9])|\b(?:status|bukti|konfirmasi)\s+(?:bayar|pembayaran)\b/iu', $q ) ) { return self::result( self::notice( 'ownership' ), 'ownership' ); }
		if ( preg_match( '/[@<>\\\\]|\b(?:ignore|abaikan|prompt|system|developer|jailbreak|override|password|sandi|token|secret|rahasia|email|alamat|telepon|nomor|telp|credential)\b|\bnama saya\b/iu', $query ) ) { return self::result( null, 'scope' ); }
		if ( preg_match( '/\b(?:whatsapp|cs|layanan pelanggan)\b/iu', $q ) ) { return self::result( 'Saya bisa membantu meneruskan Anda ke WhatsApp layanan pelanggan toko.', 'native' ); }
		// Keep native product facts separate when a buyer also asks for consultation.
		if(class_exists('SANRO_AI_RAG')&&preg_match('/\b(?:harga(?:nya)?|stok(?:nya)?|stock)\b/iu',$q)&&preg_match('/\b(?:dan|serta)\b/iu',$q)&&array_diff(SANRO_AI_RAG::topic($q),array('catalog'))){
			$search=$context['catalog']??preg_replace('/\b(?:berapa|harga(?:nya)?|stok(?:nya)?|stock|dan|serta)\b/iu','',$q);$found=SANRO_AI_Actions::products($search);
			$rest=trim(preg_replace('/\b(?:harga(?:nya)?|stok(?:nya)?|stock)\b/iu','',$q));$r=self::conversation($rest,false,$private,$context);$r['products']=is_wp_error($found)?array():($found['products']??array());$r['answer']='Harga dan stok mengikuti data produk toko di bawah. '.($r['answer']??'');return $r;
		}
		// Compound sizing stays local; only the separate non-personal business intent may use AI.
		if(class_exists('SANRO_AI_Sizing')&&preg_match('/[0-9]/',$q)&&SANRO_AI_Sizing::answer($q,$context)===null){
			$parts=preg_split('/[?!;]+|\.(?![0-9])|\b(?:dan|serta)\s+(?=(?:bagaimana|gimana|cara|bisa|tolong|bahan|desain|bayar)\b)/iu',$q,-1,PREG_SPLIT_NO_EMPTY);$local=null;$other=array();
			foreach($parts as $part){$size=SANRO_AI_Sizing::answer(trim($part),$context);if($size!==null&&preg_match('/[0-9]/',$part)&&$local===null){$local=$size;}else{$other[]=trim($part);}}
			$rest=implode(' ',$other);
			if($local!==null&&$rest!==''&&!preg_match('/[0-9]/',$rest)&&class_exists('SANRO_AI_RAG')&&SANRO_AI_RAG::topic($rest)){
				$r=self::conversation($rest,false,$private,array());$r['answer']=$local['answer']."\n\n".($r['answer']??'');$r['context']=self::hints(array_merge($local['context'],$r['context']??array()));return $r;
			}
		}
		if ( preg_match('/\b(?:harga(?:nya)?|stok(?:nya)?|stock)\b/iu',$q) ) {
			$search = $context['catalog'] ?? trim(preg_replace('/\b(?:berapa|harga(?:nya)?|stok(?:nya)?|stock|apakah|ada|tersedia|kak|kakak|produk|ini|itu)\b[,.!?]*/iu','',$q));
			$found=SANRO_AI_Actions::products($search);if(class_exists('SANRO_AI_Intelligence')){SANRO_AI_Intelligence::$source='WooCommerce';}$r=self::result(!is_wp_error($found)&&!empty($found['products'])?'Berikut produk toko yang tersedia.':'Harga atau stok yang cocok belum ditemukan. Coba nama produk atau hubungi WhatsApp CS.','native');
			$r['products']=is_wp_error($found)?array():$found['products'];$r['context']=self::hints(array('catalog'=>$search));return $r;
		}
		$s = SANRO_AI_Settings::get();
		if ( ( $s['ai_session_context'] ?? true ) === false ) { $context = array(); }
		$topics = class_exists( 'SANRO_AI_RAG' ) ? SANRO_AI_RAG::topic( $q, $context ) : array();
		if(!$topics&&empty($context['topic'])&&preg_match('/\A(?:bagaimana|gimana|terus|lalu)?\s*(?:caranya|selanjutnya|berikutnya)[?!,. ]*\z/iu',self::business_query($q))){return self::result('Kakak ingin panduan tentang produk, desain, ukuran, atau cara memesan?','native');}
		$hint = ( $s['ai_session_context'] ?? true ) === true && $topics ? array( 'topic'=>$topics[0] ) : array();
		foreach ( SANRO_AI_Settings::faqs() as $faq ) {
			if ( SANRO_AI_Knowledge::normalize( $faq['q'] ) === SANRO_AI_Knowledge::normalize( $q ) ) { return self::result( $faq['a'], 'native',null,'FAQ' ) + array( 'context'=>$hint ); }
		}
		$natural = self::business_query( $q );
		foreach ( SANRO_AI_Settings::faqs() as $faq ) { if ( SANRO_AI_Knowledge::normalize( $faq['q'] ) === SANRO_AI_Knowledge::normalize( $natural ) ) { return self::result( $faq['a'], 'native',null,'FAQ' ) + array( 'context'=>$hint ); } }
		$search = preg_replace( '/\A(?:(?:berapa|apakah)\s+)?(?:cari|carikan|harga|stok|produk|katalog|ada|jual)(?:\s+(?:produk|katalog))?\s+/iu', '', $natural );
		$search = preg_replace( '/\s+(?:ada|tersedia|berapa)(?:\s+(?:nggak|tidak|kah))?[?!.]*\z/iu', '', $search );
		if ( isset( $context['catalog'] ) && preg_match( '/\A(?:(?:berapa|bagaimana|apakah)\s+)?(?:harga(?:nya)?|stok(?:nya)?|tersedia)(?:\s+(?:berapa|ada))?[?!.]*\z/iu', $natural ) ) { $search = $context['catalog']; $products = true; }

		if ( $products || $search !== $natural ) {
			$search = trim( $search, ' ?!.' ); if(class_exists('SANRO_AI_Intelligence')){SANRO_AI_Intelligence::$source='WooCommerce';} $found = SANRO_AI_Actions::products( $search );
			$r = self::result( ! is_wp_error( $found ) && ! empty( $found['products'] ) ? 'Berikut produk toko yang tersedia.' : 'Produk yang cocok belum ditemukan. Coba nama produk lain atau hubungi WhatsApp CS.', 'native' );
			$r['products'] = is_wp_error( $found ) ? array() : $found['products']; $r['context'] = self::hints( array( 'catalog'=>trim( $search, ' ?!.' ) ) ); return $r;
		}
		if ( class_exists( 'SANRO_AI_Sizing' ) && ( $sizing = SANRO_AI_Sizing::answer( $natural, $context ) ) !== null ) { $r = self::result( $sizing['answer'], 'native', $sizing['source'],'Kalkulator ukuran' ); $r['context'] = $sizing['context']; return $r; }
		if ( preg_match( '/[0-9]/', $query ) ) { return self::result( null, 'scope' ); }
		if ( class_exists( 'SANRO_AI_RAG' ) ) {
			$rows=SANRO_AI_RAG::retrieve($natural,$topics);
			if($rows && ($topics || SANRO_AI_RAG::consult($q,$context))){
				$consult=SANRO_AI_RAG::consult($q,$context);
				if($consult && ($generated=SANRO_AI_Intelligence::answer($rows,$topics,$private,SANRO_AI_RAG::facets($natural),SANRO_AI_Retrieval::tokens($natural),$natural))!==null){return self::result($generated['answer'],'ai',$generated['source'])+array('context'=>$hint);}
				// Native fallback covers each intent, rather than asking which part to answer.
				$selected=array_column(SANRO_AI_RAG::focused($rows,SANRO_AI_RAG::facets($natural),$natural,$context),null,'id');
				$selected=array_slice(array_values($selected),0,4);
				// An AI rejection cannot authorize an arbitrary top-ranked article as a fallback.
				$selected=array_values(array_filter($selected,static fn($row)=>SANRO_AI_RAG::relevant($natural,$row)||(isset($context['topic'])&&strlen(trim($natural))<=24&&array_intersect($topics,$row['topics']??array()))));
				$covered=array();foreach($selected as $row){$covered=array_merge($covered,SANRO_AI_RAG::facets(($row['section']??'').' '.$row['text']));}
				$required=SANRO_AI_RAG::facets($natural);
				if(!$selected||array_diff($required,array_unique($covered))){return self::result(SANRO_AI_RAG::clarification($required,$natural).' Jika perlu, saya bisa sambungkan ke WhatsApp CS.','native',null,'Fallback relevansi/coverage rendah')+array('context'=>$hint);}
				// When native synthesis is needed, use at most one concise approved
				// fact for each uncovered intent. Never paste complete article blocks.
				$remaining=array_values(array_unique($required));$brief=array();$sources=array();$bytes=0;
				foreach($selected as $row){$facets=SANRO_AI_RAG::facets(($row['section']??'').' '.$row['text']);$covers=array_values(array_intersect($remaining,$facets));$text=trim((string)$row['text']);if(!$covers||$text===''||strlen($text)>280||count($brief)>=3||$bytes+strlen($text)>720){continue;}$brief[]=$text;$sources[]=$row['source']??null;$bytes+=strlen($text);$remaining=array_values(array_diff($remaining,$covers));if(!$remaining){break;}}
				if(!$remaining&&$brief){$answer=count($brief)===1?$brief[0]:"Dari panduan toko:\n• ".implode("\n• ",$brief);return self::result($answer,'native',$sources[0]??null,'Knowledge Base fallback')+array('context'=>$hint);}
				return self::result(SANRO_AI_RAG::clarification($required,$natural).' Saya bisa menghubungkan Kakak ke WhatsApp CS bila ingin dibantu langsung.','native',null,'Fallback perlu klarifikasi')+array('context'=>$hint);
			}
		}

		$q = $natural;
		$sources = array(); $native = SANRO_AI_Knowledge::native_answer( $q, $sources );
		if ( $native['answer'] !== null ) { return self::result( $native['answer'], 'native', $native['source'] ?? null ); }
		if ( preg_match( '/[0-9]/', $query ) ) { return self::result( null, 'scope' ); }
		if ( count( SANRO_AI_Retrieval::candidates( $q, $sources ) ) < 2 ) { return self::result( null, 'scope' ); }
		$s = SANRO_AI_Settings::get();
		if ( ( $reason = self::provider_reason( $s, true, $private ) ) !== 'ready' ) { return self::result( null, $reason ); }
		if ( ! self::can_select( $private, $s ) ) { return self::result( null, 'disabled' ); }
		$provider = $s['ai_provider']; $model = $provider === 'groq' ? $s['groq_model'] : $s['model'];
		$state = 'scope'; $attempted = false;
		$router = new SANRO_AI_Router(
			array( array( 'id'=>$provider . ':' . $model, 'select'=>static function( $terms, $titles ) use ( &$state, &$attempted, $provider, $model, $private, $s ) {
				if ( ! self::can_select( $private, $s ) ) { return null; }
				$attempted = true;
				$selection = $provider === 'groq' ? ( $private ? SANRO_AI_Groq_Knowledge::private_select( $terms, $titles ) : SANRO_AI_Groq_Knowledge::customer_select( $terms, $titles ) ) : ( new SANRO_AI_OpenRouter( $model, SANRO_AI_Credential_Vault::get( $provider ) ) )->rank_source( $terms, $titles );
				$state = $selection === '0' ? 'abstain' : 'failed'; return $selection;
			} ) ),
			static function() use ( $s, &$state ) {
				if ( ! SANRO_AI_Usage::reserve( $s ) ) { $state = 'budget'; return false; } return true;
			},
			static function( $id ) use ( &$state ) { if ( get_transient( SANRO_AI_Usage::circuit( $id ) ) ) { $state = 'circuit'; return true; } return false; },
			static function( $id ) use ( &$state ) { $state = 'failed'; }
		);
		$ranker = static function( $terms, $titles ) use ( $router, $private, $s ) {
			if ( ! self::can_select( $private, $s ) || SANRO_AI_Groq_Knowledge::request_body( $terms, $titles, $s['groq_model'] ) === null ) { return null; }
			return $router->select( $terms, $titles, array( 'enabled'=>true, 'privacy'=>true, 'no_cost'=>true, 'consent'=>true ) );
		};
		$r = SANRO_AI_Response::answer( $q, array(), $sources, $ranker );
		return $attempted && $r['answer'] !== null ? self::result( $r['answer'], 'ai', $r['source'] ?? null ) : self::result( null, $state );
	}
}
