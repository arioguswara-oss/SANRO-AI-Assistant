const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],phase=process.argv[4],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[];
const flush=()=>fs.writeFileSync(path.join(out,'browser-'+phase+'.json'),JSON.stringify({cycle:108,phase,checks,captures,errors,external_blocked:external,provider_requests:0,scope:'Actual Chromium on loopback HTTPS WordPress admin; synthetic users, settings and keys only'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const context=await browser.newContext({viewport:{width:1440,height:1000},serviceWorkers:'block'});
 await context.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
 const page=await context.newPage();page.setDefaultTimeout(15000);page.on('pageerror',e=>errors.push(e.message));
 const base=c.https+'/wordpress/wp-admin/';
 const go=slug=>page.goto(base+'admin.php?page='+slug,{waitUntil:'networkidle'});
 const login=async(p,user)=>{await p.goto(c.https+'/wordpress/wp-login.php');await p.locator('#user_login').fill(user.login);await p.locator('#user_pass').fill(user.password);await p.locator('#wp-submit').click();await p.waitForURL(url=>!url.pathname.endsWith('wp-login.php'));if(!(await p.context().cookies()).some(x=>x.name.startsWith('wordpress_logged_in_')))throw Error('Synthetic login missing authenticated cookie');};
 await login(page,f.administrator);
 if(phase==='security'){
  const sub=await browser.newContext({viewport:{width:390,height:844},serviceWorkers:'block'});await sub.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());const sp=await sub.newPage();await login(sp,f.subscriber);
  const denied=await sp.goto(base+'admin.php?page=sanro-ai-providers');check(denied.status()===403||(!sp.url().includes('/wp-admin/')&&await sp.locator('.sa-admin').count()===0),'actual WordPress provider UI denies subscriber (including WooCommerce account redirect)');
  const deniedPost=await sub.request.post(base+'admin-post.php',{form:{action:'sanro_ai_section',section:'appearance',_wpnonce:'invalid','settings[name]':'MUST NOT SAVE'}});check(deniedPost.status()===403,'actual WordPress section handler denies subscriber');await sub.close();
  const anon=await browser.newContext();await anon.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());const ap=await anon.newPage();await ap.goto(base+'admin.php?page=sanro-ai-providers');check(ap.url().includes('wp-login.php'),'anonymous admin access requires WordPress login');await anon.close();
  await go('sanro-ai');check(await page.getByText('Widget publik: Nonaktif',{exact:true}).isVisible()&&await page.getByText('Inference publik: Nonaktif',{exact:true}).isVisible(),'all wizard and settings actions keep public gates OFF');
  check(errors.length===0,'no Chromium JavaScript page errors');await context.close();return;
 }
 const capture=async(name)=>{const file=name+'.jpg';await page.screenshot({path:path.join(out,file),fullPage:true,type:'jpeg',quality:76});captures.push(file);flush();};
 if(phase==='before'){
  for(const width of [1440,320,360,390]){await page.setViewportSize({width,height:width===1440?1000:844});await go('sanro-ai-settings');await capture('before-settings-'+width);}
  check(captures.length===4,'actual RC2 before captures desktop / 320 / 360 / 390');
 }else{
  const menus=['sanro-ai','sanro-ai-settings','sanro-ai-providers','sanro-ai-knowledge','sanro-ai-actions','sanro-ai-orders','sanro-ai-whatsapp','sanro-ai-review','sanro-ai-advanced'];
  for(const width of [1440,320,360,390]){
   await page.setViewportSize({width,height:width===1440?1000:844});
   for(const slug of menus){
    const response=await go(slug);
    check(response.status()===200&&await page.locator('.sa-heading h1').count()===1,`${width}px ${slug}: authorized page renders`);
    check(/no-store/.test(response.headers()['cache-control']||''),`${width}px ${slug}: private no-store response`);
    check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px ${slug}: no horizontal overflow`);
    check(await page.locator('.sa-nav a[aria-current="page"]').count()===1&&await page.locator('.sa-nav a').count()===9,`${width}px ${slug}: navigation and current location`);
    const metrics=await page.locator('.sa-admin .button:visible, .sa-admin .sa-nav a:visible').evaluateAll(es=>es.map(e=>{const r=e.getBoundingClientRect();return {w:r.width,h:r.height};}));
    check(metrics.every(e=>e.w>=44&&e.h>=44),`${width}px ${slug}: buttons and navigation have 44px targets`);
    check(!/synthetic-qa108-[a-z]+-not-a-real-key/.test(await page.content()),`${width}px ${slug}: saved keys absent from DOM`);
    if(slug==='sanro-ai-knowledge')check(await page.locator('.sa-editor fieldset').count()===7&&await page.locator('.sa-kb-choices input:checked').count()===14,`${width}px knowledge: 7 friendly FAQ rows / 14 titled sources`);
    if(slug==='sanro-ai-actions')check(await page.locator('.sa-editor fieldset').count()===4,`${width}px actions: 4 friendly action rows`);
    if(slug==='sanro-ai-providers')check(await page.locator('input[name=credential]').evaluateAll(es=>es.length===2&&es.every(e=>e.value===''))&&await page.locator('.sa-card>p').filter({hasText:'Belum terverifikasi untuk konfigurasi ini'}).count()===2,`${width}px provider: saved key distinguished from connection success`);
    await capture('after-'+slug+'-'+width);
   }
  }
  await page.setViewportSize({width:390,height:844});await go('sanro-ai');
  check(await page.locator('#toplevel_page_sanro-ai .wp-submenu a[href*="license"]').count()===0,'commercial license hidden from everyday WordPress menu');
  check(await page.locator('.sa-steps li').count()===5&&await page.getByText('Perlu tinjauan Anda',{exact:true}).isVisible(),'five resumable setup stages do not claim automatic activation');
  // Native UI isolated saves, including untouched encrypted credentials.
  await go('sanro-ai-whatsapp');await page.locator('#sa-wa_message').fill('Pesan hasil simpan bagian WhatsApp.');await page.getByRole('button',{name:'Simpan WhatsApp',exact:true}).click();await page.waitForURL(/saved=1/);
  await go('sanro-ai-settings');await page.locator('#sa-name').fill('Sandra QA sementara');await page.getByRole('button',{name:'Simpan tampilan',exact:true}).click();await page.waitForURL(/saved=1/);
  await go('sanro-ai-whatsapp');check(await page.locator('#sa-wa_message').inputValue()==='Pesan hasil simpan bagian WhatsApp.','appearance save preserves separately saved WhatsApp');
  await go('sanro-ai-settings');await page.locator('#sa-name').fill('Sandra Kaoscetak.id');await page.getByRole('button',{name:'Simpan tampilan',exact:true}).click();await page.waitForURL(/saved=1/);
  await go('sanro-ai-knowledge');await page.getByRole('button',{name:'Simpan pengetahuan',exact:true}).click();await page.waitForURL(/saved=1/);
  check(await page.locator('.sa-editor fieldset').count()===7&&await page.locator('.sa-kb-choices input:checked').count()===14,'native knowledge save preserves 7 FAQ and 14 selected pages');
  await go('sanro-ai-actions');await page.getByRole('button',{name:'Simpan Quick Actions',exact:true}).click();await page.waitForURL(/saved=1/);check(await page.locator('.sa-editor fieldset').count()===4,'native Quick Actions save preserves 4 rows');
  await go('sanro-ai-providers');await page.getByRole('button',{name:'Simpan Groq',exact:true}).click();await page.waitForURL(/saved=1/);
  check(await page.locator('#provider-groq').getByText(/tersedia di server/).count()===1,'empty replacement field preserves existing Groq key');
  await page.getByRole('button',{name:'Test Connection Groq',exact:true}).click();await page.waitForURL(/#provider-groq/);
  check(await page.locator('#provider-groq .sa-feedback').innerText().then(x=>x.includes('Tes koneksi belum diizinkan')),'Groq named test identifies disabled gate');
  await page.getByRole('button',{name:'Test Connection OpenRouter',exact:true}).click();await page.waitForURL(/#provider-openrouter/);
  check(await page.locator('#provider-openrouter .sa-feedback').innerText().then(x=>x.includes('Tes koneksi belum diizinkan')),'OpenRouter named test stays on OpenRouter despite selected Groq');
  await page.locator('input[name="settings[provider_test]"]').check();await page.getByRole('button',{name:'Simpan pilihan AI',exact:true}).click();await page.waitForURL(/saved=1/);
  await page.getByRole('button',{name:'Test Connection Groq',exact:true}).click();await page.waitForURL(/#provider-groq/);
  check(await page.locator('#provider-groq .sa-feedback').innerText().then(x=>x.includes('Hosting memblokir koneksi keluar')),'Groq outbound denial is actionable without spending provider budget');
  await capture('after-groq-readable-denial-390');
  await page.getByRole('button',{name:'Test Connection OpenRouter',exact:true}).click();await page.waitForURL(/#provider-openrouter/);
  check(await page.locator('#provider-openrouter .sa-feedback').innerText().then(x=>x.includes('Konfirmasi privasi belum lengkap')),'OpenRouter privacy denial does not test Groq');
  const bad=await context.request.post(base+'admin-post.php',{form:{action:'sanro_ai_section',section:'appearance',_wpnonce:'invalid','settings[name]':'MUST NOT SAVE'}});check(bad.status()===403,'actual HTTP save rejects invalid nonce');
  const wrong=await page.locator('#provider-openrouter form input[name=_wpnonce]').first().inputValue();
  const cross=await context.request.post(base+'admin-post.php',{form:{action:'sanro_ai_connection_test',provider:'groq',_wpnonce:wrong}});check(cross.status()===403,'actual HTTP provider binding rejects wrong provider nonce');
  await go('sanro-ai-private-pilot');await page.locator('#sanro-pilot-query').fill('Pertanyaan toko 1');await page.getByRole('button',{name:'Tanya SANRO',exact:true}).click();await page.locator('#sanro-pilot-result').filter({hasText:'Jawaban sintetis toko 1.'}).waitFor();check(true,'existing private pilot returns deterministic FAQ without AI');
  await capture('after-private-pilot-390');
  const sub=await browser.newContext({viewport:{width:390,height:844},serviceWorkers:'block'});await sub.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());const sp=await sub.newPage();await login(sp,f.subscriber);
  const denied=await sp.goto(base+'admin.php?page=sanro-ai-providers');check(denied.status()===403||(!sp.url().includes('/wp-admin/')&&await sp.locator('.sa-admin').count()===0),'actual WordPress provider UI denies subscriber (including WooCommerce account redirect)');
  const deniedPost=await sub.request.post(base+'admin-post.php',{form:{action:'sanro_ai_section',section:'appearance',_wpnonce:'invalid','settings[name]':'MUST NOT SAVE'}});check(deniedPost.status()===403,'actual WordPress section handler denies subscriber');await sub.close();
  const anon=await browser.newContext();await anon.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());const ap=await anon.newPage();await ap.goto(base+'admin.php?page=sanro-ai-providers');check(ap.url().includes('wp-login.php'),'anonymous admin access requires WordPress login');await anon.close();
  await go('sanro-ai');check(await page.getByText('Widget publik: Nonaktif',{exact:true}).isVisible()&&await page.getByText('Inference publik: Nonaktif',{exact:true}).isVisible(),'all wizard and settings actions keep public gates OFF');
  check(errors.length===0,'no Chromium JavaScript page errors');
 }
 await context.close();
}finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error-'+phase+'.log'),String(e.stack));console.error('Admin visual QA failed; sanitized checks and private diagnostics retained');process.exitCode=1;});
