<?php
// Temporary QA MU guard: no mail, and at most one exact synthetic Groq request.
defined('ABSPATH') || exit;
$dir=getenv('SANRO_QA88_STATE');
if (DB_NAME!=='sanro_ai_qa'||realpath(ABSPATH)!=='/home/sanro/sanro-ai-qa/wordpress'||!is_string($dir)||!str_starts_with($dir,'/tmp/sanro-qa88-')||!is_dir($dir)) wp_die('Cycle 88 isolated QA context required');
$GLOBALS['qa88_http']=['allowed'=>0,'blocked'=>0];
add_filter('pre_wp_mail','__return_false',PHP_INT_MAX);
add_filter('pre_http_request',static function ($pre,$args,$url) use ($dir) {
    $body=json_decode($args['body']??'',true);
    $valid=($GLOBALS['qa88_allow']??false)===true && $url==='https://api.groq.com/openai/v1/chat/completions'
        && defined('SANRO_AI_GROQ_KEY') && hash_equals('Bearer '.SANRO_AI_GROQ_KEY,$args['headers']['Authorization']??'')
        && ($args['sslverify']??null)===true && ($args['redirection']??null)===0 && ($args['timeout']??null)===8 && ($args['limit_response_size']??null)===65536
        && is_array($body) && ($body['model']??null)==='openai/gpt-oss-20b' && ($body['max_completion_tokens']??null)===128
        && ($body['reasoning_effort']??null)==='low' && ($body['include_reasoning']??null)===false
        && !isset($body['tools']) && !isset($body['reasoning_format']) && count($body['messages']??[])===2
        && json_decode($body['messages'][1]['content']??'',true)===['matched_terms'=>['synthetic','size'],'approved_titles'=>['Synthetic Shipping','Synthetic Size Guide']];
    if (!$valid || $GLOBALS['qa88_http']['allowed']!==0) {
        $GLOBALS['qa88_http']['blocked']++;return new WP_Error('qa88_blocked','QA outbound denied');
    }
    // Persistent one-shot marker is consumed before transport, even on timeout/failure.
    $marker=@fopen('/home/sanro/sanro-ai-qa/run/cycle-88-groq.requested','x');
    if ($marker===false) { $GLOBALS['qa88_http']['blocked']++;return new WP_Error('qa88_once','Single request already consumed'); }
    fwrite($marker,gmdate('c')." synthetic WordPress Groq attempt\n");fclose($marker);
    $GLOBALS['qa88_http']['allowed']++;
    $GLOBALS['qa88_request']=['model'=>$body['model'],'max_completion_tokens'=>128,'reasoning_effort'=>'low','include_reasoning'=>false,'timeout'=>8,'redirection'=>0,'sslverify'=>true,'payload_sha256'=>hash('sha256',$args['body'])];
    return false;
},PHP_INT_MAX,3);
add_action('http_api_debug',static function ($response,$context,$class,$args,$url) {
    if ($url!=='https://api.groq.com/openai/v1/chat/completions') return;
    $data=is_wp_error($response)?null:json_decode(wp_remote_retrieve_body($response),true);
    $usage=[];foreach (['prompt_tokens','completion_tokens','total_tokens'] as $name) if (is_int($data['usage'][$name]??null)) $usage[$name]=$data['usage'][$name];
    $selection=is_array($data)?SANRO_AI_Chat_Completion::content(wp_remote_retrieve_body($response)):null;
    $GLOBALS['qa88_response']=['status'=>is_wp_error($response)?0:wp_remote_retrieve_response_code($response),'wp_error'=>is_wp_error($response)?'http_error':null,'selection'=>in_array($selection,['0','1','2'],true)?$selection:null,'reasoning_field_present'=>isset($data['choices'][0]['message']['reasoning']),'usage'=>$usage];
},PHP_INT_MAX,5);
