<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Provider_Plan {
    // Admin-only synthetic QA. Never use Gemini for public fallback.
    static function plan(array $s,bool $gemini_allowed): array {
        $models=SANRO_AI_Usage::models($s); $out=[];
        if (($s['qa_provider_order']??'openrouter')==='openrouter_gemini'&&$gemini_allowed&&SANRO_AI_Gemini::valid_model((string)($s['gemini_model']??''))) {
            if ($models) $out[]=['provider'=>'openrouter','model'=>$models[0]];
            $out[]=['provider'=>'gemini','model'=>$s['gemini_model']];
        } else foreach ($models as $m) $out[]=['provider'=>'openrouter','model'=>$m];
        return array_slice($out,0,2);
    }
    static function run(array $s,string $key): string {
        if (empty($s['provider_test'])) return 'provider_denied';
        $g=defined('SANRO_AI_GEMINI_FREE_QA')&&SANRO_AI_GEMINI_FREE_QA===true&&defined('SANRO_AI_CROSS_PROVIDER_QA')&&SANRO_AI_CROSS_PROVIDER_QA===true&&defined('SANRO_AI_GEMINI_KEY')&&current_user_can('manage_options');
        $gkey=$g?(string)SANRO_AI_GEMINI_KEY:''; $g=$g&&$gkey!==''&&!preg_match('/[\r\n]/',$gkey);
        $attempted=false;
        foreach (self::plan($s,$g) as $p) {
            $is_g=$p['provider']==='gemini'; $k=$is_g?$gkey:$key;
            if ($k===''||preg_match('/[\r\n]/',$k)) continue;
            $c=SANRO_AI_Usage::circuit($is_g?'gemini:'.$p['model']:$p['model']);
            if (get_transient($c)) continue;
            if (!SANRO_AI_Usage::reserve($s)) return 'provider_rate';
            $attempted=true;
            $adapter=$is_g?new SANRO_AI_Gemini($p['model'],$k):new SANRO_AI_OpenRouter($p['model'],$k);
            if ($adapter->test_connection()) {delete_transient($c);return $is_g?'gemini_ok':'provider_ok';}
            set_transient($c,1,300);
        }
        return $attempted?'provider_failed':'provider_denied';
    }
}
