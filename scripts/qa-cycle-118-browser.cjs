const fs=require('node:fs'),path=require('node:path'),crypto=require('node:crypto'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const scope=process.argv[4]==='context';const checks=[],captures=[],errors=[],external=[];let completed=false;
const flush=()=>fs.writeFileSync(path.join(out,scope?'browser-context.json':'browser.json'),JSON.stringify({cycle:118,completed,checks,captures,errors,external_blocked:external,actual_provider_requests:0},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const ctx=await browser.newContext({serviceWorkers:'block'});await ctx.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
 const page=await ctx.newPage();page.setDefaultTimeout(18000);page.on('pageerror',e=>errors.push(e.message));const url=c.https+'/wordpress/?page_id='+f.page;
 let windowId=Math.floor(Date.now()/60000),spent=0;
 const slot=async()=>{if(Math.floor(Date.now()/60000)!==windowId){windowId=Math.floor(Date.now()/60000);spent=0;}if(spent>=5){await page.waitForTimeout((windowId+1)*60000-Date.now()+1200);windowId=Math.floor(Date.now()/60000);spent=0;}spent++;};
 const send=async(q,{local=false,products=false}={})=>{if(!local)await slot();const user=page.locator('.sa-messages .sa-user'),assistant=page.locator('.sa-messages .sa-assistant');const u=await user.count(),a=await assistant.count();await page.locator('#sanro-ai-panel>.sa-form input').fill(q);await page.locator('#sanro-ai-panel>.sa-form button').click();await page.waitForFunction(()=>!document.querySelector('#sanro-ai-panel>.sa-form button').disabled&&document.querySelector('.sa-typing').hidden);check(await user.count()===u+1,'one buyer bubble: '+q);check(await assistant.count()===a+(products?2:1),'one Sandra answer: '+q);return assistant.nth(a).innerText();};
 for(const width of [1280,320,360,390]){
  await page.setViewportSize({width,height:width===1280?900:844});await page.goto(url,{waitUntil:'networkidle'});await page.locator('.sa-launch').click();await page.locator('.sa-forget').click();
  check(!(await page.locator('.sa-consent').count()),'no buyer operational AI checkbox '+width);
  if(scope&&width===320){await page.locator('[data-faq="0"]').click();check((await page.locator('.sa-messages .sa-assistant').last().innerText()).includes('Bisa'),'FAQ button seeds ephemeral topic');}
  else if(scope&&width===390){await page.locator('[data-faq-question]').first().click();check((await page.locator('.sa-messages .sa-assistant').last().innerText()).includes('Bisa'),'FAQ quick action seeds ephemeral topic');}
  else {check((await send('Bisa pesan kaos satuan?',{local:true})).includes('Bisa'),'single-piece native FAQ '+width);}

  check((await send('Bagaimana caranya, Kak?')).includes('checkout'),'actual FAQ shortcut keeps ephemeral topic for official order-method follow-up '+width);
  if(width===1280&&!scope){
   check((await send('bahan kaos')).includes('katun'),'content retrieval uses approved paragraph');
   check((await send('cari Kaos Sandra Sintetis',{products:true})).includes('produk'),'native WooCommerce products still render');
   check((await send('berapa harganya?',{products:true})).includes('produk'),'price follow-up reads WC');
   check(await page.locator('.sa-messages').innerText().then(s=>s.includes('85')),'actual WC current price shown');
  }
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'no document horizontal overflow '+width);
  check(await page.locator('#sanro-ai-panel').evaluate(el=>el.scrollWidth<=el.clientWidth+1),'no panel horizontal overflow '+width);
  check(await page.locator('#sanro-ai-panel>.sa-form button').isVisible()&&!await page.locator('#sanro-ai-panel>.sa-form button').isDisabled(),'locked send control remains usable '+width);
  check(await page.evaluate(()=>Object.entries(sessionStorage).filter(([k])=>k.startsWith('sanro-ai-faq-v1:')).every(([,raw])=>{const v=JSON.parse(raw);return Object.keys(v).sort().join(',')==='items,time'&&v.items.every(x=>Object.keys(x).sort().join(',')==='f,i');})),'context/transcript not persisted '+width);
  const name=(scope?'buyer-context-':'buyer-conversation-')+width+'.png';await page.screenshot({path:path.join(out,name),fullPage:true});captures.push(name);flush();
  await page.reload({waitUntil:'networkidle'});await page.locator('.sa-launch').click();await page.locator('.sa-forget').click();check(await page.locator('.sa-messages .sa-user').count()===0,'clear/reload cannot leak previous buyer transcript '+width);
 }
 if(!scope){
 const auth=JSON.parse(fs.readFileSync(path.join(dir,'browser-auth.json'))),hash=crypto.createHash('md5').update(c.https+'/wordpress').digest('hex');
 const admin=await browser.newContext({serviceWorkers:'block'});await admin.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());await admin.addCookies([{name:'wordpress_sec_'+hash,value:auth.secure,url:c.https+'/wordpress/',secure:true,httpOnly:true,sameSite:'Lax'},{name:'wordpress_logged_in_'+hash,value:auth.loggedin,url:c.https+'/wordpress/',secure:true,httpOnly:true,sameSite:'Lax'}]);
 const ap=await admin.newPage();ap.on('pageerror',e=>errors.push(e.message));
 for(const width of [1280,390]){await ap.setViewportSize({width,height:900});await ap.goto(c.https+'/wordpress/wp-admin/admin.php?page=sanro-ai-behavior',{waitUntil:'networkidle'});check(await ap.locator('h1').innerText()==='Instruksi & Perilaku AI','authenticated administrator behavior menu '+width);check(await ap.locator('#sa-ai_temperature').getAttribute('step')==='0.1','decimal temperature input valid '+width);check(await ap.locator('.sa-form').evaluate(el=>el.checkValidity()),'behavior form browser validation accepts existing settings '+width);check(await ap.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'no admin horizontal overflow '+width);const name='admin-behavior-'+width+'.png';await ap.screenshot({path:path.join(out,name),fullPage:true});captures.push(name);}
 await Promise.all([ap.waitForURL(/saved=1/),ap.locator('button[type=submit]').filter({hasText:'Simpan perilaku AI'}).click()]);check(await ap.locator('#sa-ai_instructions').inputValue()==='PRIVATE-INSTRUCTION ramah','actual nonce-protected scoped behavior form saves without losing instructions');
 const denied=await admin.request.post(c.https+'/wordpress/wp-admin/admin-post.php',{form:{action:'sanro_ai_section',section:'behavior','settings[ai_instructions]':'forged'}});check(denied.status()===403,'authenticated save without nonce denied');
 await ap.goto(c.https+'/wordpress/wp-admin/admin.php?page=sanro-ai-providers',{waitUntil:'networkidle'});check(await ap.locator('h2').filter({hasText:'Kuota operasional AI'}).count()===1,'actual operational request/token indicators render');check(!(await ap.content()).includes('synthetic-qa118-groq-not-a-real-key'),'credential never returned in admin HTML');await ap.screenshot({path:path.join(out,'admin-quota-390.png'),fullPage:true});captures.push('admin-quota-390.png');
 const deniedPage=await ctx.newPage();await deniedPage.goto(c.https+'/wordpress/wp-admin/admin.php?page=sanro-ai-behavior',{waitUntil:'domcontentloaded'});check(deniedPage.url().includes('wp-login.php'),'unauthenticated administrator menu requires login');await admin.close();
 }
 check(errors.length===0,'no browser JavaScript errors');completed=true;flush();
}finally{await browser.close();flush();}})().catch(e=>{console.error(e.message);process.exitCode=1;});
