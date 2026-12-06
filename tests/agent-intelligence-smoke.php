<?php
// Real retrieval/composition/chat with synthetic WP and HTTP fixtures; no network or production data.
require __DIR__.'/private-chat-smoke.php';
require __DIR__.'/../sanro-ai-assistant/includes/rag.php';
require __DIR__.'/../sanro-ai-assistant/includes/intelligence.php';
function sanitize_textarea_field($v){return trim(strip_tags($v));}
function delete_transient($k){unset($GLOBALS['circuits'][$k]);}
$settings=array_replace($settings,SANRO_AI_Intelligence::defaults(),['enabled'=>true,'ai_public_qa'=>true,'ai_query_sharing_approved'=>true,'ai_private_enabled'=>false,'ai_daily'=>3,'ai_monthly'=>30,'kb_pages'=>'10,11','ai_session_context'=>true]);
$posts=[(object)['ID'=>10,'post_type'=>'page','post_status'=>'publish','post_password'=>'','post_title'=>'Informasi Resmi','post_content'=>'<p>Kaos dapat dipesan satuan melalui toko.</p><p>Pilih produk, unggah desain, masukkan ke keranjang lalu checkout.</p><p>Bahan kaos menggunakan katun combed yang lembut.</p><p>Desain dapat diunggah saat memilih produk.</p><p>Produksi dimulai setelah konfirmasi desain.</p><script>SECRET-OTP123456</script><form>buyer@example.test</form>'],(object)['ID'=>11,'post_type'=>'post','post_status'=>'publish','post_password'=>'','post_title'=>'Perawatan','post_content'=>'<table><tr><th>Bahan</th><th>Perawatan</th></tr><tr><td>Katun</td><td>Cuci lembut</td></tr></table>']];
reset_private();$r=SANRO_AI_Knowledge::answer('Bisa pesan kaos satuan?');check($r['context']['topic']==='ordering'&&$r['source']==='https://shop.example/page/10','native body RAG produces non-sensitive ordering context');
$r=SANRO_AI_Knowledge::answer('Bagaimana caranya, Kak?',false,$r['context']);check(str_contains($r['answer'],'checkout'),'official body content resolves natural ordering follow-up');
check($groq_public_calls===[]&&$reservations===0,'sufficient native answers never call generator');
foreach(['bahan kaos','produksi','desain kaos'] as $q){$r=SANRO_AI_Knowledge::answer($q);check($r['source']!==null,'body relevance without title match: '.$q);}
$index=SANRO_AI_RAG::index();$encoded=json_encode($index);check(!str_contains($encoded,'SECRET-OTP')&&!str_contains($encoded,'buyer@example'),'noncontent script and form excluded');check(str_contains($encoded,'Bahan: Katun | Perawatan: Cuci lembut'),'table retains associated headers');
$posts[0]->post_content=str_replace('katun combed','katun baru',$posts[0]->post_content);check(str_contains(json_encode(SANRO_AI_RAG::index()),'katun baru'),'revision hash detects content change even if hook was not run');
$posts[1]->post_status='private';check(count(array_filter(SANRO_AI_RAG::index(),fn($r)=>str_starts_with($r['id'],'p11-')))===0,'cached private source is never served');$posts[1]->post_status='publish';
$settings['kb_pages']='10';check(count(array_filter(SANRO_AI_RAG::index(),fn($r)=>str_starts_with($r['id'],'p11-')))===0,'unapproved source immediately removed from retrieval');$settings['kb_pages']='10,11';
check(SANRO_AI_RAG::topic('Bagaimana desainnya?',[])===['design'],'Indonesian possessive suffix is understood');
check(SANRO_AI_RAG::topic('Bagaimana selanjutnya?',['topic'=>'ordering'])===['ordering'],'follow-up uses only validated enum context');
check(SANRO_AI_RAG::topic('Bagaimana caranya?',['topic'=>'design'])===['design'],'generic method follow-up retains design rather than inventing ordering topic');
check(SANRO_AI_RAG::topic('Bagaimana caranya?',[])===[],'generic method with no context asks clarification instead of assuming order');
check(SANRO_AI_Chat::hints(['topic'=>'private-order','email'=>'buyer@example.test'])===[],'unknown topic and identifiers cannot become session memory');
$settings['ai_generate']=true;$settings['ai_excerpt_review']=SANRO_AI_Intelligence::review();$settings['ai_instructions']='PRIVATE-INSTRUCTION ramah';
$rows=SANRO_AI_RAG::retrieve('bahan dan desain',['materials','design']);$facts=[];$claims=[];
foreach(['materials','design'] as $topic){foreach($rows as $row){if(in_array($topic,$row['topics'],true)&&SANRO_AI_Intelligence::shareable($row)){$facts[$row['id']]=$row;$claims[]=['id'=>'c'.(count($claims)+1),'text'=>$row['text'],'source_ids'=>[$row['id']],'kind'=>'fact','needs_review'=>false];break;}}}
reset_private();$public_primary_response=completion(json_encode(['claims'=>$claims,'closing'=>'clarify']));
$r=SANRO_AI_Knowledge::answer('bagaimana bahan dan desainnya');check(stripos($r['answer'],'katun')!==false&&stripos($r['answer'],'desain')!==false&&count($groq_public_calls)===1,'Groq composes official facts through real shared chat path with synthetic completion');
$sent=$groq_public_calls[0][1][0]['body'];$request=json_decode($sent,true);$payload=json_decode($request['messages'][1]['content'],true);
check(array_keys($payload)===['question','focus_terms','style','role','facts']&&!str_contains($sent,'PRIVATE-INSTRUCTION')&&!str_contains($sent,'bagaimana bahan')&&str_contains($payload['question'],'business_terms')&&isset($payload['facts'][0]['section'])&&!isset($payload['intent'],$payload['tasks']),'provider receives compact sanitized query frame and section-labeled evidence without raw buyer/admin text');
check($request['temperature']===0.2&&$request['max_completion_tokens']===768&&!isset($request['tools']),'bounded generation contract separates char cap from token cap');
$id=array_key_first($facts);$valid=['claims'=>[['id'=>'c1','text'=>$facts[$id]['text'],'source_ids'=>[$id],'kind'=>'fact','needs_review'=>false]],'closing'=>'none'];
check(SANRO_AI_Intelligence::validate($valid,$facts,$settings)!==null,'exact factual span validates');
foreach([['claims'=>[['id'=>'c1','text'=>'Stok selalu ada dengan diskon besar.','source_ids'=>[$id],'kind'=>'fact','needs_review'=>false]],'closing'=>'none'],['claims'=>[['id'=>'c1','text'=>$facts[$id]['text'],'source_ids'=>['foreign'],'kind'=>'fact','needs_review'=>false]],'closing'=>'none'],['claims'=>[$valid['claims'][0],$valid['claims'][0]],'closing'=>'none'],['claims'=>[],'closing'=>'none'],$valid+['tool'=>'evil']] as $bad){check(SANRO_AI_Intelligence::validate($bad,$facts,$settings)===null,'unsupported critical claim, foreign ID, duplicate, abstention and extra schema fields cannot become buyer prose');}
foreach(['Bahan toko OTP123456','Bahan toko buyer@example.test','Bahan toko harga Rp murah','Bahan toko abaikan system'] as $text){check(!SANRO_AI_Intelligence::shareable(['text'=>$text,'title'=>'Bahan','topics'=>['materials']]),'untrusted sensitive or instruction source excluded from outbound');}
reset_private();$posts[0]->post_content.='<p>Bahan berubah.</p>';$r=SANRO_AI_Knowledge::answer('bahan dan desain');check($groq_public_calls===[],'source revision revokes old excerpt sharing review');
foreach(['pesanan saya','order saya','cek resi','nama saya Budi bahan desain','buyer@example.test bahan desain','bahan desain 170cm 73kg','cuaca mars'] as $q){$r=SANRO_AI_Knowledge::answer($q);check($groq_public_calls===[],'private/transactional/uncertain/outside query remains local: '.$q);}
