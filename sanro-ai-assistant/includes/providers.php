<?php
defined('ABSPATH') || exit;
interface SANRO_AI_Provider {
    public function test_connection(): bool;
}
final class SANRO_AI_OpenRouter implements SANRO_AI_Provider {
    private string $model;
    private string $key;
    public function __construct(string $model,string $key) { $this->model=$model; $this->key=$key; }
    public function test_connection(): bool {
        if (!preg_match('~\A[a-z0-9._-]+/[a-z0-9._-]+:free\z~D',$this->model)||$this->key===''||preg_match('/[\r\n]/',$this->key)) return false;
        // Synthetic-only test; no public messages or customer data may enter this adapter yet.
        $response=wp_safe_remote_post('https://openrouter.ai/api/v1/chat/completions',[
            'timeout'=>12,'redirection'=>0,'sslverify'=>true,'limit_response_size'=>65536,
            'headers'=>['Authorization'=>'Bearer '.$this->key,'Content-Type'=>'application/json'],
            'body'=>wp_json_encode(['model'=>$this->model,'messages'=>[['role'=>'user','content'=>'Reply with OK. This is a synthetic connectivity test.']],
                'max_tokens'=>32,'temperature'=>0,'provider'=>['allow_fallbacks'=>false,'max_price'=>['prompt'=>0,'completion'=>0]]])
        ]);
        if (is_wp_error($response)||wp_remote_retrieve_response_code($response)!==200) return false;
        $body=json_decode(wp_remote_retrieve_body($response),true);
        $text=$body['choices'][0]['message']['content']??null;
        return is_string($text)&&trim($text)!==''&&empty($body['error']);
    }
}
final class SANRO_AI_Providers {
    static function test(): void {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        check_admin_referer('sanro_ai_test');
        $s=SANRO_AI_Settings::get(); $key=defined('SANRO_AI_OPENROUTER_KEY')?(string)SANRO_AI_OPENROUTER_KEY:'';
        if (!$s['provider_test']||!$s['model']||!$key) SANRO_AI_Actions::diagnostic('provider_denied');
        elseif (!SANRO_AI_Actions::rate('provider-test','all',3,86400)) SANRO_AI_Actions::diagnostic('provider_rate');
        else {
            $provider=new SANRO_AI_OpenRouter($s['model'],$key);
            SANRO_AI_Actions::diagnostic($provider->test_connection()?'provider_ok':'provider_failed');
        }
        wp_safe_redirect(admin_url('admin.php?page=sanro-ai')); exit;
    }
}
