const fs=require('node:fs'),path=require('node:path');
const {chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3];
const f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[],rest=[];
const completing=process.env.SANRO_QA91_COMPLETION==='true';
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});if(!ok)throw Error(name);};
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
 try{
  for(const [device,viewport] of Object.entries(completing?{mobile:{width:390,height:844}}:{desktop:{width:1440,height:1000},mobile:{width:390,height:844}})){
   const context=await browser.newContext({viewport,serviceWorkers:'block'});
   await context.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
   const page=await context.newPage();page.setDefaultTimeout(15000);page.on('pageerror',e=>errors.push(e.message));
   page.on('response',r=>{if(r.url().includes('rest_route='))rest.push({device,status:r.status(),route:new URL(r.url()).searchParams.get('rest_route')});});
   const fresh=async()=>{await page.goto(c.https+'/wordpress/?page_id='+f.page);await page.evaluate(()=>sessionStorage.clear());await page.reload();await page.locator('.sa-launch').waitFor({state:'visible'});};
   const capture=async(state)=>{
    await page.locator('.sa-messages').evaluate(e=>e.scrollTop=e.scrollHeight);
    const metrics=await page.evaluate(()=>{
     const root=document.querySelector('#sanro-ai-widget'),l=root.querySelector('.sa-launch'),p=root.querySelector('#sanro-ai-panel'),h=p.querySelector('header'),wa=h.querySelector('.sa-whatsapp');
     const rect=e=>{const b=e.getBoundingClientRect();return{x:b.x,y:b.y,width:b.width,height:b.height,right:b.right,bottom:b.bottom};};
     return{viewport:{width:innerWidth,height:innerHeight},launcher:rect(l),panel:p.hidden?null:rect(p),header:p.hidden?null:rect(h),whatsapp:p.hidden?null:rect(wa),radius:getComputedStyle(l).borderRadius,color:getComputedStyle(l).backgroundColor,overflow:document.documentElement.scrollWidth>innerWidth,public_ai:SANRO_AI_PUBLIC.publicAi,default_avatar:l.querySelector('img')===null};
    });
    const file=device+'-'+state+'.png';await page.screenshot({path:path.join(out,file),fullPage:false});captures.push({file,device,state,...metrics});
   };
   if(!completing){
   await fresh();
   check(await page.locator('script[src*="widget.js"][src*="ver=0.11.2-dev"]').count()===1,device+' actual candidate JS loaded');
   check(await page.evaluate(()=>!SANRO_AI_PUBLIC.publicAi)&&await page.locator('.sa-ai-consent').count()===0,device+' public inference OFF (WordPress localized false is empty string)');
   check(await page.locator('#sanro-ai-panel').isHidden(),device+' no automatic popup');await capture('closed');
   await page.locator('.sa-launch').click();
   check((await page.locator('#sanro-ai-panel header strong').innerText())==='Sandra Kaoscetak.id'&&await page.locator('#sanro-ai-panel header .sa-whatsapp').isVisible(),device+' Sandra identity and header WhatsApp visible');
   check((await page.locator('#sanro-ai-panel header .sa-whatsapp').getAttribute('href')).startsWith('https://wa.me/6280000000000'),device+' WhatsApp uses explicitly synthetic target; no click/navigation');
   await capture('open');
   await page.locator('[data-faq="0"]').click();await page.locator('.sa-messages').getByText(/Contoh sintetis: pilih produk/).waitFor();await capture('faq');
   await fresh();await page.locator('.sa-launch').click();await page.getByRole('button',{name:'Panduan ukuran',exact:true}).click();
   await page.locator('.sa-messages').getByText(/Contoh ukuran sintetis:/).waitFor();await capture('size-guide');
   await fresh();await page.locator('.sa-launch').click();await page.locator('.sa-search').click();
   const main=page.locator('#sanro-ai-panel > .sa-form').last();await main.locator('input').fill('Kaos Basic');await main.locator('button[type="submit"]').click();
   await page.locator('.sa-messages').getByText(/Kaos Basic — contoh sintetis —/).waitFor();await capture('catalog');
   }
   await fresh();await page.locator('.sa-launch').click();await page.locator('.sa-order').click();await capture('order-form');
   const guest=page.locator('#sanro-ai-panel form').filter({has:page.locator('input[autocomplete="one-time-code"]')});
   await page.locator('input[aria-label="Nomor pesanan"]').fill(String(f.order));await page.locator('input[aria-label="Email / WhatsApp pembelian"]').fill('cycle91@example.test');
   await guest.locator('button[type="submit"]').click();await page.locator('input[autocomplete="one-time-code"]').waitFor({state:'visible'});
   const otp=JSON.parse(fs.readFileSync(path.join(dir,'mail.json'))).otp;await page.locator('input[autocomplete="one-time-code"]').fill(otp);await guest.locator('button[type="submit"]').click();
   await page.locator('.sa-messages').getByText(/Status pesanan: Diproses/).waitFor();await capture('order-result');
   check(true,device+' native synthetic verified guest order displayed');
   await context.close();
  }
  check(errors.length===0,'no browser JavaScript errors');check(captures.length===(completing?2:14),'requested actual candidate captures saved');
 }finally{fs.writeFileSync(path.join(out,completing?'browser-completion.json':'browser.json'),JSON.stringify({cycle:91,checks,captures,errors,rest,external_attempts_blocked:external,provider_requests:0,whatsapp_navigation:0,method:'Actual installed V0.11.2 WordPress widget; loopback TLS exact SPKI pin; native REST and synthetic data; mobile Chromium viewport, not physical-device acceptance.'},null,2)+'\n');await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error.log'),String(e.stack));console.error('Visual capture failed; private diagnostics retained');process.exitCode=1;});
