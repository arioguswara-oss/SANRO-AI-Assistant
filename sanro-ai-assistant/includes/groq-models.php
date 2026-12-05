<?php
defined( 'ABSPATH' ) || exit;
/** Allowlisted Groq models, model-bound approval and shared organization safety. No network. */
final class SANRO_AI_Groq_Models {
	const DEFAULT_MODEL = 'openai/gpt-oss-20b';
	const MODELS = array(
		'openai/gpt-oss-20b'=>'GPT-OSS 20B — model existing',
		'openai/gpt-oss-120b'=>'GPT-OSS 120B — kandidat evaluasi kualitas',
	);
	public static function valid( $model ): bool { return is_string($model) && isset(self::MODELS[$model]); }
	public static function selected( array $s ): string {
		$model=$s['groq_model']??self::DEFAULT_MODEL;
		return self::valid($model)?$model:'';
	}
	public static function verified( array $s ): bool {
		$model=self::selected($s);$bound=$s['groq_profile_model']??'';
		if(!$model||empty($s['ai_quota_verified'])||empty($s['groq_privacy_verified'])||empty($s['groq_no_cost_verified'])){return false;}
		// RC9 approvals were exclusively 20B. Preserve them in memory; no upgrade write or regrant.
		if($bound===''&&$model===self::DEFAULT_MODEL){return true;}
		if($bound!==$model){return false;}
		foreach(array('ai_account_rpm','ai_account_rpd','ai_account_tpm','ai_account_tpd') as $key){if(!is_numeric($s[$key]??null)||(int)$s[$key]<1){return false;}}
		return true;
	}
	public static function allowed( array $s ): bool {
		return self::selected($s)!=='' && ((self::selected($s)===self::DEFAULT_MODEL&&($s['groq_profile_model']??'')==='')||self::verified($s));
	}
	public static function blocked(): bool {
		// A model switch must not evade an existing pause on the same Groq organization/key.
		foreach(array_keys(self::MODELS) as $model){if(get_transient(SANRO_AI_Usage::circuit('groq:'.$model))){return true;}}
		return false;
	}
}
