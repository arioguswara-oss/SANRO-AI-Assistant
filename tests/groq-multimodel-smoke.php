<?php
// Production generator/selector contracts; all WordPress and HTTP responses are synthetic.
require __DIR__.'/sales-agent-smoke.php';
$settings['ai_public_qa']=true;$settings['ai_query_sharing_approved']=true;$settings['groq_privacy_verified']=true;$settings['groq_no_cost_verified']=true;$settings['ai_quota_verified']=true;
$settings=array_replace($settings,['ai_account_rpm'=>30,'ai_account_rpd'=>1000,'ai_account_tpm'=>8000,'ai_account_tpd'=>200000]);
$settings['ai_excerpt_review']=SANRO_AI_Intelligence::review();
foreach(array_keys(SANRO_AI_Groq_Models::MODELS) as $model){
 $settings['groq_model']=$model;$settings['groq_profile_model']=$model;
 $selector=json_decode(SANRO_AI_Groq_Knowledge::request_body(['synthetic','size'],['Synthetic Shipping','Synthetic Size Guide'],$model),true);
 check($selector['model']===$model&&$selector['reasoning_effort']==='low'&&$selector['include_reasoning']===false&&$selector['max_completion_tokens']===128,'selector payload uses selected model with unchanged supported controls '.$model);
 foreach(['Kak, apa kelebihan sablon DTF dibanding sablon biasa? Kalau dicuci berkali-kali apakah mudah rusak?','Saya mau bikin kaos komunitas mancing, tapi belum punya desain. Bisa dibantu? Saya cuma mau pesan satu dulu.','Kalau sudah selesai desain, bagaimana cara pesan dan bayarnya? Bisa pakai QRIS?'] as $q){
  $r=synthetic_sales($q);check(count($groq_public_calls)===1,'one bounded synthetic generation '.$model);$b=json_decode($groq_public_calls[0][1][0]['body'],true);
  check($b['model']===$model&&$b['reasoning_effort']==='low'&&$b['include_reasoning']===false&&$b['temperature']===0.2&&$b['max_completion_tokens']===768&&$b['response_format']===['type'=>'json_object'],'generator model and API controls '.$model);
  check(!str_contains($groq_public_calls[0][1][0]['body'],$q),'raw question absent for both models');
 }
 $r=synthetic_sales('Tinggi badan saya 170 cm dan berat badan 73 kg. Kira-kira cocok pakai kaos ukuran apa?');check(str_contains($r['answer'],'XL')&&$groq_public_calls===[],'native sizing unchanged with '.$model);
 $r=synthetic_sales('Kalau saya lebih suka yang agak longgar bagaimana?',$r['context']);check(str_contains($r['answer'],'longgar')&&$groq_public_calls===[],'native contextual fit unchanged with '.$model);
}
$settings['groq_profile_model']='openai/gpt-oss-20b';$r=synthetic_sales('Jelaskan bahan dan bantuan desain');check($groq_public_calls===[]&&SANRO_AI_Intelligence::$reason==='profile','120B rejects stale 20B model approval before HTTP');
$settings['groq_profile_model']='openai/gpt-oss-120b';reset_private();$circuits['groq:openai/gpt-oss-20b']=1;$r=SANRO_AI_Knowledge::answer('Jelaskan bahan dan bantuan desain');check($groq_public_calls===[]&&SANRO_AI_Intelligence::$reason==='circuit','120B honors pre-existing 20B circuit without clearing it');
check(SANRO_AI_Groq_Knowledge::request_body(['synthetic','size'],['Synthetic Shipping','Synthetic Size Guide'],'unknown/model')===null,'unsupported model cannot produce a selector request');
reset_private();$settings['ai_public_qa']=false;$public_primary_response=completion('2');
check(SANRO_AI_Groq_Knowledge::admin_test('synthetic-groq'),'120B admin connection adapter uses existing key with synthetic transport');
check(json_decode($groq_public_calls[0][1][0]['body'],true)['model']==='openai/gpt-oss-120b','120B Test Connection request follows saved model');
