const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],phase=process.argv[4],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[];let completed=false;let reusedNativeMatrix=false;
const flush=()=>fs.writeFileSync(path.join(out,'browser-'+phase+'.json'),JSON.stringify({cycle:112,phase,completed,reusedNativeMatrix,checks,captures,errors,external_blocked:external,actual_provider_requests:0,scope:'Actual Chromium existing WP/WC HTTPS, synthetic provider and disposable accounting; public gates enabled only in isolated fixture phase'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const ctx=await browser.newContext({viewport:{width:390,height:844},serviceWorkers:'block'});
 const block=ctx=>ctx.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});await block(ctx);
 const page=await ctx.newPage();page.setDefaultTimeout(15000);page.on('pageerror',e=>errors.push(e.message));const base=c.https+'/wordpress/wp-admin/';
 const capture=async(name)=>{const file=name+'.jpg';await page.screenshot({path:path.join(out,file),fullPage:true,type:'jpeg',quality:80});captures.push(file);flush();};
 if(phase==='private'){
  const login=async(p,u)=>{await p.goto(c.https+'/wordpress/wp-login.php');await p.locator('#user_login').fill(u.login);await p.locator('#user_pass').fill(u.password);await p.locator('#wp-submit').click();await p.waitForURL(u=>!u.pathname.endsWith('wp-login.php'));};await login(page,f.administrator);
  const go=()=>page.goto(base+'admin.php?page=sanro-ai-private-pilot',{waitUntil:'networkidle'});
  let lastBody='';page.on('request',r=>{if(r.url().includes('admin-ajax.php')&&r.postData()?.includes('sanro_ai_private_pilot'))lastBody=r.postData();});
  const send=async(q)=>{const n=await page.locator('.sa-messages p').count();await page.locator('#sa-private-query').fill(q);await page.locator('#sa-private-form button').click();await page.waitForFunction(count=>document.querySelectorAll('.sa-messages p').length>count+1&&!document.querySelector('#sa-private-form button').disabled,n);};
  if(process.env.SANRO_QA112_REUSE_MATRIX==='1'){const previous=JSON.parse(fs.readFileSync(path.join(out,'browser-private.json')));const cut=previous.checks.findIndex(x=>x.check==='private deterministic KB before AI');if(cut<0||!previous.checks.slice(0,cut).every(x=>x.pass)||previous.captures.length<4)throw Error('Reusable matrix missing');checks.push(...previous.checks.slice(0,cut));captures.push(...previous.captures.slice(0,4));reusedNativeMatrix=true;}
  for(const width of (reusedNativeMatrix?[]:[1440,390,360,320])){
   await page.setViewportSize({width,height:width===1440?1000:844});const response=await go();check(response.status()===200&&/no-store/.test(response.headers()['cache-control']||''),`${width}px private no-store actual admin page`);
   check(await page.locator('#sa-private-consent,.sa-ai-consent,.sa-launch').count()===0,`${width}px no operational buyer checkbox or public launcher`);
   check(!/synthetic-qa112-[a-z]+-not-a-real-key/.test(await page.content()),`${width}px key absent from DOM`);
   await send('malam. kak');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('Selamat malam, Kak!')),`${width}px automatic local greeting`);
   await send('Jam toko');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('sembilan sampai lima')),`${width}px native FAQ before AI`);
   await send('cari Kaos Sandra Sintetis');check(await page.locator('.sa-messages').innerText().then(x=>/85[.,]000/.test(x)&&x.includes('Tersedia')),`${width}px automatic native product price/stock`);
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px no horizontal overflow`);
   check(!/provider|Groq|Native|pilihan AI|Izinkan AI/.test(await page.locator('.sa-private-stage').innerText()),`${width}px chat contains no technical provider or operational permission copy`);
   await capture('private-native-'+width);
  }
  await page.setViewportSize({width:390,height:844});await go();await send('Panduan Ukuran Kaos');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('kaos')),'private deterministic KB before AI');
  await send('panduan ukuran');check(await page.locator('#sa-private-diagnostic').textContent().then(x=>x.startsWith('Pilihan sumber AI')),'private AI automatically selected official source with no operational consent');
  check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('hoodie')&&!x.includes('pilihan AI')),'private buyer-like answer has official excerpt without technical AI prefix');
  check(!lastBody.includes('ai_consent'),'private request does not submit buyer operational permission');await capture('private-auto-ai-390');
  await page.locator('.sa-private-diagnostics summary').click();await capture('administrator-diagnostics-390');
  await send('cuaca mars');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('Informasi belum tersedia')),'out-of-business local WhatsApp fallback');
  await send('pesanan saya');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('verifikasi pelanggan')),'private administrator cannot bypass order ownership');
  await send('<img src=x onerror=alert()>');check(await page.locator('.sa-messages img').count()===0,'input HTML never executes');
  await page.locator('#sa-private-clear').click();check(await page.locator('.sa-messages p').count()===1,'clear erases in-memory private chat');
  const nonce=await page.evaluate(()=>SANRO_AI_PRIVATE.nonce),ajax=c.https+'/wordpress/wp-admin/admin-ajax.php';
  const post=async(form,origin=c.https)=>ctx.request.post(ajax,{headers:{Origin:origin},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran',...form}});
  check((await post({},'https://foreign.example')).status()===403,'foreign origin denied');check((await post({_ajax_nonce:'invalid'})).status()===403,'invalid nonce denied');
  const sub=await browser.newContext();await block(sub);const sp=await sub.newPage();await login(sp,f.subscriber);
  check((await sub.request.post(ajax,{headers:{Origin:c.https},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran'}})).status()===403,'subscriber cannot use administrator nonce');await sub.close();
  const anon=await browser.newContext();await block(anon);check((await anon.request.post(ajax,{headers:{Origin:c.https},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran'}})).status()===403,'anonymous private route denied');await anon.close();
  const pub=await ctx.request.post(c.https+'/wordpress/index.php?rest_route=/sanro-ai/v1/knowledge',{data:{query:'panduan ukuran',ai_consent:true,private:true}});check(pub.status()===403,'client private/consent flag cannot enable public route');
  await page.goto(base+'admin.php?page=sanro-ai-providers',{waitUntil:'networkidle'});
  check(await page.locator('[name="settings[ai_private_enabled]"]').isChecked()&&!await page.locator('[name="settings[ai_public_qa]"]').isChecked(),'administrator controls separate private and public grants');
  await page.getByRole('button',{name:'Simpan Groq',exact:true}).click();await page.waitForURL(/saved=1/);check(await page.locator('[name="settings[ai_private_enabled]"]').isChecked()&&!await page.locator('[name="settings[ai_public_qa]"]').isChecked(),'saving provider card preserves independent operational grants');await capture('administrator-ai-controls-390');
 }else{
  let lastReply=null,lastRequest='';page.on('response',async r=>{if(r.url().includes('rest_route=%2Fsanro-ai%2Fv1%2Fknowledge')||r.url().includes('/sanro-ai/v1/knowledge')){try{lastReply=await r.json();}catch(_){}}});
  page.on('request',r=>{if(r.postData()?.includes('"query"'))lastRequest=r.postData();});
  const send=async(q)=>{const n=await page.locator('.sa-messages p').count();await page.locator('#sanro-ai-panel>.sa-form input').fill(q);await page.locator('#sanro-ai-panel>.sa-form button').click();await page.waitForFunction(count=>document.querySelectorAll('.sa-messages p').length>count&&!document.querySelector('#sanro-ai-panel>.sa-form button').disabled,n);};
  if(process.env.SANRO_QA112_REUSE_PUBLIC_MATRIX==='1'){
   const previous=JSON.parse(fs.readFileSync(path.join(out,'browser-public.json'))),cut=previous.checks.findIndex(x=>x.check==='public automatic AI source selection returns official answer without technical prefix');
   if(cut!==27||!previous.checks.slice(0,cut).every(x=>x.pass)||previous.captures.length<4)throw Error('Reusable public native matrix missing');
   checks.push(...previous.checks.slice(0,cut));captures.push(...previous.captures.slice(0,4));reusedNativeMatrix=true;
   await page.goto(c.https+'/wordpress/?page_id='+f.pages[2],{waitUntil:'networkidle'});await page.locator('.sa-launch').click();
  }
  for(const width of (reusedNativeMatrix?[]:[1440,390,360,320])){
   await page.setViewportSize({width,height:width===1440?1000:844});await page.goto(c.https+'/wordpress/?page_id='+f.pages[2],{waitUntil:'networkidle'});await page.locator('.sa-launch').click();
   await send('malam. kak');check(await page.locator('.sa-messages').innerText().then(x=>x.includes('Selamat malam')) ,`${width}px anonymous public automatic greeting`);
   check(await page.locator('.sa-ai-consent,#sa-private-consent').count()===0,`${width}px public operational checkbox removed`);
   check(await page.locator('.sa-handover-consent').count()===1,`${width}px purpose-specific WhatsApp data consent retained`);
   check(!/Groq|provider|pilihan AI|Izinkan AI|Native/.test(await page.locator('#sanro-ai-widget').innerText()),`${width}px buyer sees no provider diagnostics`);
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px public no horizontal overflow`);
   const geometry=await page.locator('.sa-launch').evaluate(e=>{const r=e.getBoundingClientRect(),s=getComputedStyle(e);return {w:r.width,h:r.height,x:r.x,radius:s.borderRadius,color:s.backgroundColor};});
   check(geometry.w===50&&geometry.h===50&&geometry.x===15&&geometry.radius==='14px'&&geometry.color==='rgb(26, 26, 26)',`${width}px locked launcher size/color/position/radius preserved`);await capture('buyer-seamless-'+width);
  }
  if(!reusedNativeMatrix){
  await page.setViewportSize({width:390,height:844});await page.locator('[data-faq="0"]').click();check(await page.locator('.sa-messages').innerText().then(x=>x.includes('sembilan sampai lima')),'public FAQ remains immediate and local');
  await send('cari Kaos Sandra Sintetis');check(await page.locator('.sa-messages').innerText().then(x=>/85[.,]000/.test(x)&&x.includes('Tersedia')),'public text intent routes automatically to native WooCommerce');
  await send('Panduan Ukuran Kaos');check(await page.locator('.sa-messages').innerText().then(x=>x.includes('kaos sintetis')),'public deterministic Knowledge Base answer');
  // REST permission checks also consume the existing catalog limiter. Honor its next
  // fixed window before the AI turn; never reset or weaken the rate counter.
  await page.waitForTimeout((Math.floor(Date.now()/60000)+1)*60000-Date.now()+1100);
  }
  await send('panduan ukuran');check(await page.locator('.sa-messages').innerText().then(x=>x.includes('hoodie sintetis')&&!x.includes('pilihan AI')),'public automatic AI source selection returns official answer without technical prefix');
  check(!lastRequest.includes('ai_consent'),'public request contains no buyer operational permission');
  check(lastReply&&!('mode' in lastReply)&&!('reason' in lastReply)&&!('notice' in lastReply),'public response contains no provider diagnostic metadata');await capture('buyer-auto-ai-390');
  await send('cuaca mars');check(await page.locator('.sa-messages').innerText().then(x=>x.includes('Informasi belum tersedia')),'unsupported public question falls back locally');
  await send('pesanan saya');check(await page.locator('.sa-messages').innerText().then(x=>x.includes('verifikasi pelanggan')&&!x.includes('Chat privat')),'buyer order response uses ownership verification without private/admin bypass copy');
  check(errors.length===0,'no Chromium public page errors');
 }
 completed=true;await ctx.close();
}finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error-'+phase+'.log'),String(e.stack));console.error('Cycle112 chat QA failed; sanitized checks and private diagnostics retained');process.exitCode=1;});
