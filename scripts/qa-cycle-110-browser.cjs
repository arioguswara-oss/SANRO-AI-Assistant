const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],phase=process.argv[4],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[];let completed=false;
const flush=()=>fs.writeFileSync(path.join(out,'browser-'+phase+'.json'),JSON.stringify({cycle:110,phase,completed,checks,captures,errors,external_blocked:external,actual_provider_requests:0,scope:'Actual Chromium desktop and Android-sized viewports on existing WordPress HTTPS; synthetic fixtures/transport; not physical-device acceptance'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const ctx=await browser.newContext({viewport:{width:390,height:844},serviceWorkers:'block'});
 const block=ctx=>ctx.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});await block(ctx);
 const page=await ctx.newPage();page.setDefaultTimeout(15000);page.on('pageerror',e=>errors.push(e.message));const base=c.https+'/wordpress/wp-admin/';
 const login=async(p,u)=>{await p.goto(c.https+'/wordpress/wp-login.php');await p.locator('#user_login').fill(u.login);await p.locator('#user_pass').fill(u.password);await p.locator('#wp-submit').click();await p.waitForURL(u=>!u.pathname.endsWith('wp-login.php'));check((await p.context().cookies()).some(x=>x.name.startsWith('wordpress_logged_in_')),'synthetic authenticated session established');};
 await login(page,f.administrator);
 const go=()=>page.goto(base+'admin.php?page=sanro-ai-private-pilot',{waitUntil:'networkidle'});
 const capture=async(name)=>{const file=name+'.jpg';await page.screenshot({path:path.join(out,file),fullPage:true,type:'jpeg',quality:80});captures.push(file);flush();};
 if(phase==='before'){
  await go();await page.locator('#sanro-pilot-query').fill('malam. kak');await page.getByRole('button',{name:'Tanya SANRO',exact:true}).click();await page.locator('#sanro-pilot-result').filter({hasText:'"ai": false'}).waitFor();await capture('before-private-json-390');check(await page.locator('#sanro-pilot-result').innerText().then(x=>x.includes('"answer": null')),'RC3 actual reproduction: greeting displays null JSON without AI');
 }else{
  const send=async(q,allow=false)=>{
   const n=await page.locator('.sa-messages p').count();await page.locator('#sa-private-query').fill(q);if(allow)await page.locator('#sa-private-consent').check();await page.locator('#sa-private-form button').click();
   await page.waitForFunction(count=>document.querySelectorAll('.sa-messages p').length>count+1&&!document.querySelector('#sa-private-form button').disabled,n);
  };
  for(const width of [1440,390,360,320]){
   await page.setViewportSize({width,height:width===1440?1000:844});const response=await go();
   check(response.status()===200&&/private/.test(response.headers()['cache-control'])&&/no-store/.test(response.headers()['cache-control']),`${width}px private no-store actual admin page`);
   check(await page.locator('#sanro-ai-widget.sa-private').count()===1&&await page.locator('.sa-launch,script[src*="/widget.js"]').count()===0,`${width}px locked widget CSS mounted privately, no public launcher/script`);
   check(!/synthetic-qa110-[a-z]+-not-a-real-key/.test(await page.content()),`${width}px key absent from DOM`);
   await capture('after-private-open-'+width);
   await send('malam. kak');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('Selamat malam, Kak!')),`${width}px natural local greeting`);
   await send('Jam toko');check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('sembilan sampai lima')),`${width}px approved native FAQ`);
   await page.locator('#sa-private-products').click();await send('Kaos Sandra Sintetis');
   check(await page.locator('.sa-messages').innerText().then(x=>x.includes('85,000')||x.includes('85.000')),`${width}px WooCommerce authoritative native price`);
   check(await page.locator('.sa-messages').innerText().then(x=>x.includes('Tersedia')),`${width}px native stock status`);
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px no horizontal overflow`);
   const r=await page.locator('#sanro-ai-panel').boundingBox();check(r.x>=0&&r.x+r.width<=width&&r.width<=360,`${width}px Sandra panel stays within locked width and viewport`);
   check(await page.locator('#sa-private-query').evaluate(e=>parseFloat(getComputedStyle(e).fontSize)>=16&&e.getBoundingClientRect().height>=44),`${width}px readable input and accessible send row`);
   await capture('after-private-conversation-'+width);
  }
  await page.setViewportSize({width:390,height:844});await go();
  await send('panduan ukuran');check(await page.locator('#sa-private-notice').innerText().then(x=>x.includes('Belum memakai AI')), 'ambiguous query without consent remains native');
  await send('panduan ukuran',true);check(await page.locator('#sa-private-notice').innerText().then(x=>x.startsWith('Pilihan sumber AI')), 'actual browser consent turn invokes source selection rather than connection probe');
  check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('hoodie')&&x.includes('Sumber terkait')),'AI-assisted answer is official selected Hoodie excerpt');
  check(await page.locator('.sa-messages a').filter({hasText:'Baca sumber resmi'}).last().getAttribute('href').then(x=>new URL(x).searchParams.get('page_id')===String(f.pages[1])||x.includes('/'+f.pages[1])),'grounded source link matches approved selected page');
  check(!await page.locator('#sa-private-consent').isChecked(),'consent checkbox resets after each send');await capture('after-private-ai-selected-390');
  await send('panduan ukuran');check(await page.locator('#sa-private-notice').innerText().then(x=>x.includes('Belum memakai AI')),'next question receives no carried AI consent');
  await send('cuaca mars',true);check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('Informasi belum tersedia')),'out-of-business query declines without invention');await capture('after-private-fallback-390');
  await send('pesanan saya',true);check(await page.locator('.sa-assistant').last().innerText().then(x=>x.includes('verifikasi pelanggan')),'private administrator chat cannot bypass order ownership');
  await send('<img src=x onerror=alert()>',true);check(await page.locator('.sa-messages img').count()===0,'user HTML rendered as text and never executes');
  await page.locator('#sa-private-clear').click();check(await page.locator('.sa-messages p').count()===1&&await page.locator('#sa-private-query').inputValue()===''&&!await page.locator('#sa-private-consent').isChecked(),'clear removes in-memory dialogue and consent');
  check(await page.evaluate(()=>!Object.keys(sessionStorage).some(x=>x.includes('sanro'))&&!Object.keys(localStorage).some(x=>x.includes('sanro'))),'no private chat transcript in browser storage');
  const nonce=await page.evaluate(()=>SANRO_AI_PRIVATE.nonce),ajax=c.https+'/wordpress/wp-admin/admin-ajax.php';
  const post=async(form,origin=c.https)=>ctx.request.post(ajax,{headers:{Origin:origin},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran',ai_consent:'1',...form}});
  const forbidden=await post({},'https://foreign.example');check(forbidden.status()===403&&/no-store/.test(forbidden.headers()['cache-control']||''),'foreign-origin actual AJAX denied with no-store');
  check((await post({_ajax_nonce:'invalid'})).status()===403,'invalid nonce actual AJAX denied');
  check((await post({query:'x'.repeat(161)})).status()===400,'oversized input actual AJAX rejected');
  check((await post({'query[]':'malformed'})).status()===400,'array query actual AJAX rejected');
  const sub=await browser.newContext();await block(sub);const sp=await sub.newPage();await login(sp,f.subscriber);
  const sr=await sub.request.post(ajax,{headers:{Origin:c.https},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran',ai_consent:'1'}});check(sr.status()===403,'subscriber denied despite administrator nonce');await sub.close();
  const anon=await browser.newContext();await block(anon);const ar=await anon.request.post(ajax,{headers:{Origin:c.https},form:{action:'sanro_ai_private_pilot',_ajax_nonce:nonce,query:'panduan ukuran',ai_consent:'1'}});check(ar.status()===403,'anonymous private chat AJAX denied');await anon.close();
  const publicReply=await ctx.request.post(c.https+'/wordpress/index.php?rest_route=/sanro-ai/v1/knowledge',{data:{query:'panduan ukuran',ai_consent:true,private:true}});check(publicReply.status()===403,'public REST cannot authorize private inference with a client flag');
  await page.goto(base+'admin.php?page=sanro-ai',{waitUntil:'networkidle'});check(await page.getByText('Widget publik: Nonaktif',{exact:true}).isVisible()&&await page.getByText('Inference publik: Nonaktif',{exact:true}).isVisible(),'private dialogue leaves both public gates OFF');
  check(errors.length===0,'no Chromium page errors');
 }
 completed=true;await ctx.close();
}finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error-'+phase+'.log'),String(e.stack));console.error('Private chat QA failed; sanitized checks and private diagnostics retained');process.exitCode=1;});
