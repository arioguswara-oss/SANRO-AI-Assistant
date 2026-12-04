const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[];let completed=false;
const flush=()=>fs.writeFileSync(path.join(out,'browser.json'),JSON.stringify({cycle:114,completed,checks,captures,errors,external_blocked:external,actual_provider_requests:0,scope:'Actual Chromium existing WP/WC HTTPS, synthetic fixture, provider blocked, no public listener'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const ctx=await browser.newContext({serviceWorkers:'block'});
 await ctx.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
 const page=await ctx.newPage();page.setDefaultTimeout(15000);page.on('pageerror',e=>errors.push(e.message));const url=c.https+'/wordpress/?page_id='+f.page;
 let knowledgeRequests=0;page.on('request',r=>{if(r.postData()?.includes('"query"'))knowledgeRequests++;});
 const links=()=>page.locator('#sanro-ai-widget .sa-whatsapp').evaluateAll(xs=>xs.map(x=>x.href));
 let standard='';
 const verifyLinks=async(label)=>{const a=await links();check(a.length===2&&a.every(x=>x===standard),label+' header and fallback retain exact standard URL');};
 const send=async(q)=>{const n=await page.locator('.sa-messages p').count();await page.locator('#sanro-ai-panel>.sa-form input').fill(q);await page.locator('#sanro-ai-panel>.sa-form button').click();await page.waitForFunction(count=>document.querySelectorAll('.sa-messages p').length>count&&!document.querySelector('#sanro-ai-panel>.sa-form button').disabled,n);};
 for(const width of [1440,390,360,320]){
  await page.setViewportSize({width,height:width===1440?1000:844});await page.goto(url,{waitUntil:'networkidle'});await page.locator('.sa-launch').click();
  const initial=await links();if(!standard)standard=initial[0];
  check(new URL(standard).origin==='https://wa.me'&&new URL(standard).searchParams.get('text')==='Halo CS, saya perlu bantuan standar & ukuran.',`${width}px exact administrator message including special characters`);
  check(await page.locator('.sa-handover-consent,.sa-ai-consent').count()===0,`${width}px no FAQ summary or operational AI checkbox`);
  check(await page.locator('.sa-review-consent').count()===1&&!await page.locator('.sa-review-consent').isChecked(),`${width}px separate review consent retained and unchecked`);
  const before=knowledgeRequests;await send('Jam toko');await page.locator('[data-faq="1"]').click();await page.locator('[data-faq-question="Jam toko"]').click();
  check((await page.locator('.sa-messages').innerText()).includes('sembilan sampai lima')&&(await page.locator('.sa-messages').innerText()).includes('panduan ukuran resmi'),`${width}px typed FAQ, FAQ button and quick action work`);
  check(knowledgeRequests===before,`${width}px FAQ interactions remain local with no REST/AI request`);await verifyLinks(`${width}px after FAQ`);
  const saved=await page.evaluate(()=>Object.values(sessionStorage).join(''));
  check(saved.includes('"items"')&&!saved.includes('Jam toko')&&!saved.includes('sembilan'),`${width}px local FAQ history stores indexes/fingerprints only`);
  await page.reload({waitUntil:'networkidle'});await page.locator('.sa-launch').click();check((await page.locator('.sa-messages').innerText()).includes('sembilan sampai lima'),`${width}px FAQ history survives reload`);await verifyLinks(`${width}px after reload`);
  await page.locator('.sa-forget').click();check(await page.evaluate(()=>Object.keys(sessionStorage).filter(k=>k.startsWith('sanro-ai-faq-v1:')).length)===0,`${width}px clear removes local FAQ history`);await verifyLinks(`${width}px after clear`);
  await send('cuaca mars');check((await page.locator('.sa-messages').innerText()).includes('Hubungi WhatsApp CS'),`${width}px actual REST unsupported query uses local WhatsApp fallback`);await verifyLinks(`${width}px after fallback`);
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px no horizontal overflow`);
  const name='buyer-rc6-'+width+'.jpg';await page.screenshot({path:path.join(out,name),fullPage:true,type:'jpeg',quality:80});captures.push(name);flush();
 }
 // Verify review submission UI separately, with synthetic browser response; no DB row.
 let body=null;const endpoint=await page.evaluate(()=>SANRO_AI_PUBLIC.knowledge);
 await page.route(endpoint,async route=>{body=route.request().postDataJSON();await route.fulfill({contentType:'application/json',body:JSON.stringify({answer:'Toko buka pukul sembilan sampai lima.',review_saved:false})});});
 await page.locator('.sa-review-consent').check();await send('Jam toko');check(body?.review_consent===true&&!Object.hasOwn(body,'ai_consent'), 'purpose-specific review consent remains separate from operational AI permission');
 check(!await page.locator('.sa-review-consent').isChecked(),'review consent resets after submit');await verifyLinks('after separate review submission');await ctx.close();
 const nojs=await browser.newContext({javaScriptEnabled:false,serviceWorkers:'block'});await nojs.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());const np=await nojs.newPage();await np.goto(url,{waitUntil:'networkidle'});
 check(await np.locator('.sa-fallback').isVisible()&&(await np.locator('.sa-fallback').getAttribute('href'))===standard,'no-JavaScript WhatsApp fallback retains exact standard administrator message');await nojs.close();
 check(errors.length===0,'no Chromium page errors');check(external.length===0,'no external browser request attempted');completed=true;
}finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error.log'),String(e.stack));console.error('Cycle114 targeted browser failed; sanitized evidence retained');process.exitCode=1;});
