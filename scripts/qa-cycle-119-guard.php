<?php
defined('ABSPATH')||exit;
$state=getenv('SANRO_QA119_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($state)||!str_starts_with($state,'/tmp/sanro-qa119-')||!is_dir($state))wp_die('Isolated QA required');
add_filter('query',static function($sql)use($state){
 global $wpdb;if(!is_file($state.'/accounting.json'))return $sql;
 $v=json_decode(file_get_contents($state.'/accounting.json'),true);$table=$v['table']??'';
 if(!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa119_[a-f0-9]{10}\z/D',$table))wp_die('Invalid fixture accounting');
 $sql=preg_replace('/(?<![a-zA-Z0-9_])'.preg_quote($wpdb->prefix.'sanro_ai_rate','/').'(?![a-zA-Z0-9_])/',$table,$sql);
 return str_replace('sanro_ai_circuit_','sanro_ai_qa119_circuit_',$sql);
});
add_filter('pre_http_request',static function($pre,$args,$url)use($state){
 $event=['event'=>'http_blocked'];
 if(is_file($state.'/accounting.json')&&$url==='https://api.groq.com/openai/v1/chat/completions'&&($args['headers']['Authorization']??'')==='Bearer synthetic-qa119-groq-not-a-real-key'){
  $b=json_decode($args['body']??'',true);$p=json_decode($b['messages'][count($b['messages'])-1]['content']??'',true);
  $valid=is_array($p)&&array_keys($p)===['intent','tasks','focus_terms','style','role','facts']&&($args['sslverify']??null)===true&&($args['redirection']??null)===0&&($args['timeout']??null)===8&&($b['model']??'')==='openai/gpt-oss-20b'&&($b['max_completion_tokens']??0)===768&&($b['reasoning_effort']??'')==='low'&&($b['include_reasoning']??null)===false&&($b['temperature']??null)===0.2;
  $private=false;foreach(['buyer@example.test','170cm','73kg','OTP123456','nama saya','Bagaimana','bagaimana bahan','PRIVATE-INSTRUCTION'] as $needle){if(str_contains($args['body']??'',$needle))$private=true;}
  $valid=$valid&&!$private&&!isset($b['tools']);$event=['event'=>'synthetic_generation','payload_guard_pass'=>$valid,'no_raw_query_history_pii'=>$private===false,'tls_verify'=>true,'actual_network'=>false];file_put_contents($state.'/safety.jsonl',json_encode($event)."\n",FILE_APPEND|LOCK_EX);
  if(!$valid)return new WP_Error('qa119_contract','Synthetic payload contract failed');
  $mode=is_file($state.'/response-mode')?trim(file_get_contents($state.'/response-mode')):'good';
  if($mode==='429')return ['response'=>['code'=>429],'headers'=>['retry-after'=>'900'],'body'=>'{}','cookies'=>[]];
  if($mode==='error')return new WP_Error('synthetic_timeout','Synthetic only');
  $parts=[];foreach(array_slice($p['facts'],0,6) as $fact){$parts[]=$fact;}if($mode==='invented')$parts[0]['text']='Harga pasti satu rupiah dan stok selalu tersedia.';
  $text=json_encode(['parts'=>$parts,'closing'=>'clarify']);
  return ['response'=>['code'=>200],'headers'=>[],'body'=>json_encode(['choices'=>[['message'=>['role'=>'assistant','content'=>$text],'finish_reason'=>'stop']],'usage'=>['prompt_tokens'=>120,'completion_tokens'=>80,'total_tokens'=>200]]),'cookies'=>[]];
 }
 file_put_contents($state.'/safety.jsonl',json_encode($event)."\n",FILE_APPEND|LOCK_EX);return new WP_Error('qa119_no_network','All real outbound blocked');
},PHP_INT_MAX,3);
add_filter('pre_wp_mail',static function()use($state){file_put_contents($state.'/safety.jsonl',"{\"event\":\"mail_blocked\"}\n",FILE_APPEND|LOCK_EX);return false;},PHP_INT_MAX);
