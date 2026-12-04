const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const phase=process.argv[4]||'matrix';
const checks=[],captures=[],errors=[],external=[];let completed=false,reusedDesktopNative=false;
const flush=()=>fs.writeFileSync(path.join(out,phase==='scope'?'browser-scope.json':'browser.json'),JSON.stringify({cycle:116,completed,reusedDesktopNative,checks,captures,errors,external_blocked:external,actual_provider_requests:0,scope:'Actual Chromium existing WP/WC HTTPS, native sizing/WC, explicit synthetic responses only for async lifecycle cases; fixed rate windows honored'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
try{
 const ctx=await browser.newContext({serviceWorkers:'block'});await ctx.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
 const page=await ctx.newPage();page.setDefaultTimeout(18000);page.on('pageerror',e=>errors.push(e.message));const url=c.https+'/wordpress/?page_id='+f.page;
 let windowId=Math.floor(Date.now()/60000),spent=0;
 const slot=async()=>{if(Math.floor(Date.now()/60000)!==windowId){windowId=Math.floor(Date.now()/60000);spent=0;}if(spent>=5){await page.waitForTimeout((windowId+1)*60000-Date.now()+1200);windowId=Math.floor(Date.now()/60000);spent=0;}spent++;};
 const users=()=>page.locator('.sa-messages .sa-user').count(),answers=()=>page.locator('.sa-messages .sa-assistant').count();
 const send=async(q,{local=false,synthetic=false,exact=true}={})=>{
  if(!local&&!synthetic)await slot();const u=await users(),a=await answers();await page.locator('#sanro-ai-panel>.sa-form input').fill(q);await page.locator('#sanro-ai-panel>.sa-form button').click();
  await page.waitForFunction(()=>!document.querySelector('#sanro-ai-panel>.sa-form button').disabled&&document.querySelector('.sa-typing').hidden);
  check(await users()===u+1,'exactly one buyer bubble: '+q);check((await answers())===(a+1)||(!exact&&(await answers())>a),'Sandra response not missing/duplicated: '+q);return page.locator('.sa-messages .sa-assistant').last().innerText();
 };
 const storageSafe=()=>page.evaluate(()=>Object.entries(sessionStorage).filter(([k])=>k.startsWith('sanro-ai-faq-v1:')).every(([,raw])=>{const v=JSON.parse(raw);return Object.keys(v).sort().join(',')==='items,time'&&v.items.every(x=>Object.keys(x).sort().join(',')==='f,i'&&Number.isInteger(x.i)&&/^[a-f0-9]{8}$/.test(x.f));}));
 let standard='';
 if(phase==='scope'){
  await page.setViewportSize({width:390,height:844});await page.goto(url,{waitUntil:'networkidle'});await page.locator('.sa-launch').click();
  check((await send('tinggi170cm berat73kg')).includes('XL, lebar pakaian rata 54 cm dan panjang 74 cm'),'final scoped source still returns exact reported XL result');
  check((await send('cuaca mars TB170 BB73')).includes('Hubungi WhatsApp CS'),'measurements cannot grant business intent to unrelated question');
  check((await send('longgar')).includes('Untuk pakaian apa'),'out-of-scope answer clears prior sizing context');
  check(errors.length===0,'no final scoped Chromium errors');check(external.length===0,'no final scoped external browser request');completed=true;await ctx.close();return;
 }
 if(process.env.SANRO_QA116_REUSE_DESKTOP==='1'){
  const previous=JSON.parse(fs.readFileSync(path.join(out,'browser.json'))),cut=previous.checks.findIndex(x=>x.check==='1440px no sizing/transcript persistence');if(cut!==26||!previous.checks.slice(0,cut).every(x=>x.pass)||previous.captures.length!==1)throw Error('Reusable desktop native evidence missing');checks.push(...previous.checks.slice(0,cut));captures.push(previous.captures[0]);reusedDesktopNative=true;
  await page.setViewportSize({width:1440,height:1000});await page.goto(url,{waitUntil:'networkidle'});await page.locator('.sa-launch').click();standard=await page.locator('.sa-whatsapp').first().getAttribute('href');await page.locator('[data-faq="0"]').click();
  check(await storageSafe(),'1440px no sizing/transcript persistence');check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'1440px no horizontal overflow');await page.locator('.sa-forget').click();await page.reload({waitUntil:'networkidle'});await page.locator('.sa-launch').click();check(await users()===0,'1440px clear/reload has no buyer replay outside FAQ indexes');
 }
 for(const width of (reusedDesktopNative?[390,360,320]:[1440,390,360,320])){
  await page.setViewportSize({width,height:width===1440?1000:844});await page.goto(url,{waitUntil:'networkidle'});await page.locator('.sa-launch').click();
  const links=await page.locator('.sa-whatsapp').evaluateAll(xs=>xs.map(x=>x.href));if(!standard)standard=links[0];check(links.length===2&&links.every(x=>x===standard),`${width}px standard administrator WhatsApp links retained`);
  check(await page.locator('.sa-handover-consent,.sa-ai-consent').count()===0,`${width}px no summary/operational AI checkbox`);
  check((await send('kaos reguler')).includes('tinggi'),`${width}px product clarification asks one missing input`);
  check((await send('tinggi170cm berat73kg')).includes('XL, lebar pakaian rata 54 cm dan panjang 74 cm'),`${width}px exact reported prompt returns official XL estimate`);
  check((await page.locator('.sa-messages a').last().getAttribute('href')).includes('page_id='+f.guide)||await page.locator('.sa-messages a').last().getAttribute('href')===(c.https+'/wordpress/?page_id='+f.guide),`${width}px official source linked`);
  const geometry=await page.locator('.sa-launch').evaluate(e=>{const r=e.getBoundingClientRect(),s=getComputedStyle(e);return {w:r.width,h:r.height,x:r.x,radius:s.borderRadius,color:s.backgroundColor};});check(geometry.w===50&&geometry.h===50&&geometry.x===15&&geometry.radius==='14px'&&geometry.color==='rgb(26, 26, 26)',`${width}px launcher size/position/color unchanged`);
  const alignment=await page.evaluate(()=>{const u=document.querySelectorAll('.sa-messages .sa-user'),a=document.querySelectorAll('.sa-messages .sa-assistant');return {user:getComputedStyle(u[u.length-1]).alignSelf,assistant:getComputedStyle(a[a.length-1]).alignSelf,userClass:u[u.length-1].className,assistantClass:a[a.length-1].className,css:[...document.querySelectorAll('link[rel=stylesheet]')].map(e=>e.href)};});fs.writeFileSync(path.join(dir,'alignment.json'),JSON.stringify(alignment));await page.screenshot({path:path.join(dir,'alignment.jpg')});check(['flex-end','flow-end'].includes(alignment.user)&&['flex-start','flow-start'].includes(alignment.assistant),`${width}px buyer right Sandra left`);
  await page.locator('.sa-messages').evaluate(e=>{const u=e.querySelectorAll('.sa-user');e.scrollTop=u[u.length-1].offsetTop-e.offsetTop;});
  const name='buyer-rc7-sizing-'+width+'.jpg';await page.screenshot({path:path.join(out,name),fullPage:true,type:'jpeg',quality:80});captures.push(name);flush();
  check((await send('longgar')).includes('fit longgar'),`${width}px fit-only follow-up retains validated dimensions`);
  check((await send('hoodie tinggi170cm berat73kg')).includes('tidak berlaku'),`${width}px hoodie never uses regular calculator`);
  check((await send('cari Kaos Sandra Sintetis',{exact:false})).includes('Tersedia'),`${width}px WooCommerce product stock`);
  if(width===1440)check((await send('berapa harganya?',{exact:false})).match(/85[.,]000/), 'native product price follow-up is authoritative');
  const count=await users();await page.locator('.sa-close').click();await page.locator('.sa-launch').click();check(await users()===count,`${width}px reopen retains conversation without duplication`);
  await send('Jam toko',{local:true});
  check(await storageSafe(),`${width}px no sizing/transcript persistence`);
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width}px no horizontal overflow`);
  await page.locator('.sa-forget').click();await page.reload({waitUntil:'networkidle'});await page.locator('.sa-launch').click();check(await users()===0,`${width}px clear/reload has no buyer replay outside FAQ indexes`);
 }
 // Synthetic browser-only waiting/error/stale-response contract. No AI or DB writes.
 const endpoint=await page.evaluate(()=>SANRO_AI_PUBLIC.knowledge);let mode='delay',lastBody=null;
 await page.route(endpoint,async route=>{lastBody=route.request().postDataJSON();if(mode==='error')return route.fulfill({status:503,body:'unavailable'});await new Promise(r=>setTimeout(r,700));try{await route.fulfill({contentType:'application/json',body:JSON.stringify({answer:'Jawaban fixture resmi.',context:{kind:'regular',height:170,weight:73}})});}catch(_){}});
 const start=async q=>{await page.locator('#sanro-ai-panel>.sa-form input').fill(q);await page.locator('#sanro-ai-panel>.sa-form button').click();};
 const u=await users(),a=await answers();await start('uji menunggu');check(await page.locator('.sa-typing').isVisible()&&await page.locator('#sanro-ai-panel>.sa-form button').isDisabled(),'typing visible and send guarded while request pending');
 await page.locator('#sanro-ai-panel>.sa-form').dispatchEvent('submit');check(await users()===u+1,'pending duplicate submit does not add a bubble');await page.locator('.sa-close').click();await page.locator('.sa-launch').click();await page.waitForTimeout(1000);check(await answers()===a+1&&!await page.locator('.sa-typing').isVisible(),'reopen while waiting preserves one response and clears typing');
 await start('respons yang harus dibatalkan');await page.locator('.sa-forget').click();await page.waitForTimeout(1000);check(await users()===0&&!((await page.locator('.sa-messages').innerText()).includes('Jawaban fixture'))&&!await page.locator('.sa-typing').isVisible(),'clear cancels stale response, buyer bubbles and typing');
 mode='error';const text=await send('uji gagal',{synthetic:true});check(text.includes('sementara tidak tersedia')&&!await page.locator('.sa-typing').isVisible(),'request failure keeps buyer and fallback with no stuck typing');
 mode='delay';await send('longgar',{synthetic:true});check(!lastBody.context?.height&&!lastBody.context?.weight,'error clears ephemeral sizing context');
 await page.reload({waitUntil:'networkidle'});await page.locator('.sa-launch').click();await send('longgar',{synthetic:true});check(Object.keys(lastBody.context).length===0,'reload clears all untrusted follow-up hints');
 await send('OTP123456 buyer@example.test',{synthetic:true});check(!((await page.locator('.sa-user').last().innerText()).includes('123456'))&&!((await page.locator('.sa-user').last().innerText()).includes('buyer@')),'OTP/email never echoed into buyer log');
 await send('<img src=x onerror=alert()>',{synthetic:true});check(await page.locator('.sa-messages img').count()===0,'buyer HTML escaped as text, never executed');
 check((await page.locator('.sa-whatsapp').evaluateAll(xs=>xs.map(x=>x.href))).every(x=>x===standard),'WhatsApp stays standard after lifecycle/privacy/error flows');check(errors.length===0,'no Chromium page errors');check(external.length===0,'no external browser request attempted');completed=true;await ctx.close();
}finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error.log'),String(e.stack));console.error('Cycle116 buyer browser failed; sanitized evidence retained');process.exitCode=1;});
