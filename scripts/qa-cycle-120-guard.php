<?php
defined('ABSPATH')||exit;
$state=getenv('SANRO_QA120_STATE');
if(DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($state)||!str_starts_with($state,'/tmp/sanro-qa120-')||!is_dir($state))wp_die('Isolated QA required');
add_filter('query',static function($sql)use($state){
 global $wpdb;if(!is_file($state.'/accounting.json'))return $sql;
 $v=json_decode(file_get_contents($state.'/accounting.json'),true);$table=$v['table']??'';
 if(!preg_match('/\A[a-zA-Z0-9_]+sanro_ai_rate_qa120_[a-f0-9]{10}\z/D',$table))wp_die('Invalid fixture accounting');
 $sql=preg_replace('/(?<![a-zA-Z0-9_])'.preg_quote($wpdb->prefix.'sanro_ai_rate','/').'(?![a-zA-Z0-9_])/',$table,$sql);
 return str_replace('sanro_ai_circuit_','sanro_ai_qa120_circuit_',$sql);
});
add_filter('pre_http_request',static function($pre,$args,$url)use($state){
 if(is_file($state.'/accounting.json')&&$url==='https://api.groq.com/openai/v1/chat/completions'&&($args['headers']['Authorization']??'')==='Bearer synthetic-qa120-groq-not-a-real-key'){
  $b=json_decode($args['body']??'',true);$p=json_decode($b['messages'][count($b['messages'])-1]['content']??'',true);$select=is_array($p)&&array_keys($p)===['matched_terms','approved_titles'];
  $model=$b['model']??'';$valid=SANRO_AI_Groq_Models::valid($model)&&$model===SANRO_AI_Groq_Models::selected(SANRO_AI_Settings::get())&&($args['sslverify']??null)===true&&($args['redirection']??null)===0&&($args['timeout']??null)===8&&($b['max_completion_tokens']??0)===($select?128:768)&&($b['reasoning_effort']??'')==='low'&&($b['include_reasoning']??null)===false&&!isset($b['reasoning_format'])&&!isset($b['tools']);
  if(!$select){$valid=$valid&&is_array($p)&&array_keys($p)===['intent','tasks','focus_terms','style','role','facts']&&($b['response_format']??null)===['type'=>'json_object']&&($b['temperature']??null)===0.2;}
  foreach(['buyer@example.test','170cm','73kg','OTP123456','nama saya','bagaimana bahan'] as $needle){if(str_contains($args['body']??'',$needle))$valid=false;}
  file_put_contents($state.'/safety.jsonl',wp_json_encode(['event'=>'synthetic_generation','model'=>$model,'payload_guard_pass'=>$valid,'actual_network'=>false,'kind'=>$select?'connection_selector':'generator'])."\n",FILE_APPEND|LOCK_EX);
  if(!$valid)return new WP_Error('qa120_contract','Synthetic payload contract failed');
  if(is_file($state.'/response-429'))return ['response'=>['code'=>429],'headers'=>['retry-after'=>'900'],'body'=>'{}','cookies'=>[]];
  $parts=[];if(!$select){foreach($p['facts'] as $fact){$parts[]=$fact;}}
  $text=$select?'2':wp_json_encode(['parts'=>$parts,'closing'=>'none']);
  return ['response'=>['code'=>200],'headers'=>[],'body'=>wp_json_encode(['model'=>$model,'choices'=>[['message'=>['role'=>'assistant','content'=>$text],'finish_reason'=>'stop']],'usage'=>['prompt_tokens'=>120,'completion_tokens'=>80,'total_tokens'=>200]]),'cookies'=>[]];
 }
 file_put_contents($state.'/safety.jsonl',"{\"event\":\"http_blocked\"}\n",FILE_APPEND|LOCK_EX);return new WP_Error('qa120_no_network','All real outbound blocked');
},PHP_INT_MAX,3);
add_filter('pre_wp_mail',static function()use($state){file_put_contents($state.'/safety.jsonl',"{\"event\":\"mail_blocked\"}\n",FILE_APPEND|LOCK_EX);return false;},PHP_INT_MAX);
