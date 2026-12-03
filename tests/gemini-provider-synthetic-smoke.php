<?php
// Adapter fixture: injected WordPress transport is a local stub, never network.
define('ABSPATH',__DIR__);define('SANRO_AI_GEMINI_FREE_QA',true);define('SANRO_AI_GEMINI_NO_COST_VERIFIED',true);
final class SANRO_AI_Grounding {
    static function fixture(){return ['question'=>'Which synthetic store offers pickup?','sources'=>[['answer'=>'Store A delivers.'],['answer'=>'Store B offers pickup.'],['answer'=>'Store C is closed.']]];}
    static function select(string $text,array $sources): ?array{return preg_match('/\A[1-3]\z/D',trim($text))?($sources[(int)trim($text)-1]??null):null;}
}
class WP_Error {}
function current_user_can($cap){return $cap==='manage_options';}function wp_safe_remote_post($url,$args){$GLOBALS['requests'][]=[$url,$args];return ['status'=>200,'body'=>json_encode(['candidates'=>[['content'=>['parts'=>[['text'=>'2']]]]]])];}
function wp_json_encode($v){return json_encode($v);}function is_wp_error($v){return $v instanceof WP_Error;}function wp_remote_retrieve_response_code($v){return $v['status'];}function wp_remote_retrieve_body($v){return $v['body'];}
require __DIR__.'/../sanro-ai-assistant/includes/providers.php';require __DIR__.'/../sanro-ai-assistant/includes/gemini.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$GLOBALS['requests']=[];$adapter=new SANRO_AI_Gemini('gemini-test','synthetic-key');
check($adapter->test_connection(),'verified synthetic Gemini adapter response accepted');
[$url,$args]=$GLOBALS['requests'][0];$body=json_decode($args['body'],true);
check($url==='https://generativelanguage.googleapis.com/v1beta/models/gemini-test:generateContent','fixed Gemini endpoint');
check($args['timeout']===12&&$args['redirection']===0&&$args['sslverify']===true&&$args['limit_response_size']===65536,'bounded verified HTTP options');
check(str_contains($body['contents'][0]['parts'][0]['text'],'synthetic')&&!str_contains($body['contents'][0]['parts'][0]['text'],'customer'),'synthetic fixture only');
check(SANRO_AI_Gemini::eligible('gemini-test','synthetic-key'),'eligibility reflects both explicit gates and admin capability');
