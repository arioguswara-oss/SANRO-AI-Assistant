<?php
defined('ABSPATH')||exit;
$qa116=getenv('SANRO_QA116_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($qa116)||!str_starts_with($qa116,'/tmp/sanro-qa116-')||!is_dir($qa116))wp_die('Isolated QA required');
if(!defined('SANRO_AI_CONVERSATION_QA'))define('SANRO_AI_CONVERSATION_QA',true);
// Redirect only SANRO accounting SQL to a disposable schema-identical fixture table.
// No real quota/rate row is reset or refunded, and this file is never packaged.
add_filter('query',static function($sql)use($qa116){
 global $wpdb;$p=$qa116.'/accounting.json';if(!is_file($p))return $sql;
 $v=json_decode(file_get_contents($p),true);$table=$v['table']??'';
 if(!is_string($table)||!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa116_[a-f0-9]{10}\z/D',$table))wp_die('Invalid fixture accounting');
 return preg_replace('/(?<![a-zA-Z0-9_])'.preg_quote($wpdb->prefix.'sanro_ai_rate','/').'(?![a-zA-Z0-9_])/',$table,$sql);
});
add_filter('pre_http_request',static function($pre,$args,$url)use($qa116){
 $event=['event'=>'http_blocked'];
 if(is_file($qa116.'/accounting.json')&&$url==='https://api.groq.com/openai/v1/chat/completions'&&($args['headers']['Authorization']??'')==='Bearer synthetic-qa116-groq-not-a-real-key'){
  $b=json_decode($args['body']??'',true);$p=json_decode($b['messages'][1]['content']??'',true);
  $valid=is_array($p)&&array_keys($p)===['matched_terms','approved_titles']&&$p['matched_terms']===['panduan','ukuran']&&$p['approved_titles']===['Panduan Ukuran Kaos','Panduan Ukuran Hoodie']&&($args['sslverify']??null)===true&&($args['redirection']??null)===0&&($args['timeout']??null)===8&&($b['max_completion_tokens']??0)===128&&($b['reasoning_effort']??'')==='low'&&($b['include_reasoning']??null)===false;
  $event=['event'=>'synthetic_source_selection','payload_guard_pass'=>$valid,'matched_terms_only'=>true,'approved_titles_only'=>true,'tls_verify'=>true,'actual_network'=>false];
  file_put_contents($qa116.'/safety.jsonl',json_encode($event)."\n",FILE_APPEND|LOCK_EX);
  if(!$valid)return new WP_Error('qa116_fixture_contract','Synthetic payload contract failed');
  return ['response'=>['code'=>200],'headers'=>[],'body'=>'{"choices":[{"message":{"role":"assistant","content":"2"},"finish_reason":"stop"}]}','cookies'=>[]];
 }
 file_put_contents($qa116.'/safety.jsonl',json_encode($event)."\n",FILE_APPEND|LOCK_EX);return new WP_Error('qa116_no_network','All real outbound blocked');
},PHP_INT_MAX,3);
add_filter('pre_wp_mail',static function()use($qa116){file_put_contents($qa116.'/safety.jsonl',"{\"event\":\"mail_blocked\"}\n",FILE_APPEND|LOCK_EX);return false;},PHP_INT_MAX);
