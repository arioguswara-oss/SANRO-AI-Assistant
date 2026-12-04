const fs=require('node:fs'),path=require('node:path');
const {chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[],external=[];
const studioOnly=process.env.SANRO_QA92_STUDIO_ONLY==='true';
const keyboardOnly=process.env.SANRO_QA92_KEYBOARD_ONLY==='true';
const flush=()=>fs.writeFileSync(path.join(out,'browser.json'),JSON.stringify({cycle:92,checks,captures,errors,external_blocked:external,provider_requests:0,keyboard_safe_area:'synthetic visualViewport/CSS inset simulation; not physical-device acceptance',studio:'synthetic 70px toolbar; Studio source untouched, actual Studio unavailable'},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});
 try{
  const context=await browser.newContext({viewport:{width:1440,height:1000},serviceWorkers:'block'});
  await context.route('**/*',r=>{if(new URL(r.request().url()).origin===c.https)return r.continue();external.push(new URL(r.request().url()).origin);return r.abort();});
  const page=await context.newPage();page.setDefaultTimeout(12000);page.on('pageerror',e=>errors.push(e.message));
  await page.goto(c.https+'/wordpress/?page_id='+f.page);
  await page.locator('.sa-launch').waitFor({state:'visible'});
  check(await page.locator('script[src*="widget.js"][src*="ver=0.11.3-dev"]').count()===1,'actual V0.11.3 candidate loaded');
  check(await page.evaluate(()=>!SANRO_AI_PUBLIC.publicAi)&&await page.locator('.sa-ai-consent').count()===0,'public inference remains OFF');
  const capture=async(name)=>{
   const m=await page.evaluate(()=>{
    const root=document.querySelector('#sanro-ai-widget'),panel=root.querySelector('section'),launch=root.querySelector('.sa-launch');
    const rect=e=>{const b=e.getBoundingClientRect();return{x:b.x,y:b.y,width:b.width,height:b.height,right:b.right,bottom:b.bottom};};
    const inputs=[...root.querySelectorAll('.sa-order-form input:not([hidden])')].map(e=>{const css=getComputedStyle(e),canvas=document.createElement('canvas'),ctx=canvas.getContext('2d');ctx.font=css.font;return{...rect(e),placeholder:e.placeholder,text_width:ctx.measureText(e.placeholder).width,usable_width:e.clientWidth-parseFloat(css.paddingLeft)-parseFloat(css.paddingRight)};});
    return{focused:document.activeElement?.matches?.('.sa-order-form input')?rect(document.activeElement):null,content:rect(root.querySelector('.sa-content')),viewport:{width:innerWidth,height:innerHeight},launcher:rect(launch),radius:getComputedStyle(launch).borderRadius,color:getComputedStyle(launch).backgroundColor,panel:panel.hidden?null:rect(panel),whatsapp:panel.hidden?null:rect(panel.querySelector('header .sa-whatsapp')),header:panel.hidden?null:rect(panel.querySelector('header')),primary_input:panel.hidden?null:rect(panel.querySelector(':scope > .sa-form input')),inputs,content_scroll:root.querySelector('.sa-content').scrollHeight>root.querySelector('.sa-content').clientHeight,overflow:document.documentElement.scrollWidth>innerWidth};
   });
   const file=name+'.png';await page.screenshot({path:path.join(out,file),fullPage:false});captures.push({file,...m});flush();return m;
  };
  let m;
  if(!studioOnly&&!keyboardOnly){
  m=await capture('after-desktop-closed');
  check(m.launcher.width===50&&m.launcher.height===50&&m.radius==='14px'&&m.launcher.x===15&&m.launcher.bottom===985,'locked launcher dimensions radius color/placement preserved');
  check(await page.locator('.sa-launch svg path').count()===1,'launcher is a local vector, no missing-font glyph');
  await page.locator('.sa-launch').click();m=await capture('after-desktop-open');
  check(m.whatsapp.width===36&&m.whatsapp.height===36&&await page.getByRole('link',{name:'WhatsApp',exact:true}).isVisible(),'header WhatsApp icon has 36px accessible hit target');
  check(await page.locator('header .sa-whatsapp svg').count()===1&&await page.locator('header .sa-whatsapp').innerText()==='','header uses icon instead of visible WhatsApp text');
  await page.locator('[data-faq="0"]').click();await page.locator('.sa-messages').getByText(/Contoh sintetis: pilih produk/).waitFor();
  await page.locator('.sa-close').click();await page.locator('.sa-launch').click();check(await page.locator('.sa-messages').getByText(/Contoh sintetis: pilih produk/).isVisible(),'FAQ and minimize/reopen retained after scroll-container change');
  }
  if(!studioOnly){
  await page.setViewportSize({width:390,height:844});
  if(!keyboardOnly){await page.locator('.sa-close').click();await capture('after-mobile-closed');await page.locator('.sa-launch').click();m=await capture('after-mobile-open');}else{await page.locator('.sa-launch').click();m=await capture('after-mobile-open');}
  check(m.panel.height<=844*.75&&m.panel.y>=12&&m.panel.right<=390&&!m.overflow,'mobile outer panel meets 75% cap safe top and width');
  await page.locator('.sa-order').click();m=await capture('after-mobile-order-form');
  check(m.inputs.length===2&&m.inputs.every(i=>i.width>=330&&i.text_width<=i.usable_width)&&m.inputs[1].y>m.inputs[0].y,'mobile order fields stack and complete placeholders fit');
  await page.setViewportSize({width:320,height:640});m=await capture('after-mobile-narrow');check(m.inputs.every(i=>i.text_width<=i.usable_width)&&m.panel.right<=320&&!m.overflow,'320px viewport keeps placeholders readable without overflow');
  await page.setViewportSize({width:390,height:844});
  await page.evaluate(()=>{const v=visualViewport;Object.defineProperty(v,'height',{value:360,configurable:true});Object.defineProperty(v,'offsetTop',{value:0,configurable:true});document.querySelector('#sanro-ai-widget').style.setProperty('--sa-safe-top','20px');document.querySelector('#sanro-ai-widget').style.setProperty('--sa-safe-bottom','24px');v.dispatchEvent(new Event('resize'));const k=document.createElement('div');k.id='qa-keyboard';k.style.cssText='position:fixed;bottom:0;left:0;right:0;height:484px;background:#ddd;z-index:10000;padding:20px;font:14px system-ui';k.textContent='Simulasi keyboard / safe area QA — bukan perangkat fisik';document.body.append(k);});
  m=await capture('after-mobile-keyboard-insets');
  check(m.header.y>=32&&m.primary_input.bottom<=360&&m.panel.height<=270&&m.content_scroll&&m.focused&&m.focused.y>=m.content.y&&m.focused.bottom<=m.content.bottom,'keyboard/inset simulation keeps header primary input and focused order field visible; secondary forms scroll');
  }
  if(!keyboardOnly){
  await page.setViewportSize({width:390,height:844});
  await page.goto(c.https+'/wordpress/?page_id='+f.page+'&sanro_studio_editor=1');await page.locator('.sa-launch').waitFor({state:'visible'});
  await page.evaluate(()=>{const bar=document.createElement('div');bar.id='qa-studio-toolbar';bar.style.cssText='position:fixed;bottom:0;left:0;right:0;height:70px;box-sizing:border-box;background:#ddd;z-index:9995;display:flex;align-items:center;gap:12px;padding:12px';for(const name of ['Upload QA','Desain QA']){const b=document.createElement('button');b.textContent=name;b.addEventListener('click',()=>window.qaToolbarClicks=(window.qaToolbarClicks||0)+1);bar.append(b);}document.body.append(bar);});
  m=await capture('after-mobile-editor-closed');check(await page.locator('#qa-studio-toolbar').evaluate(e=>e.getBoundingClientRect().height===70)&&await page.locator('#qa-studio-toolbar').evaluate((e,bottom)=>e.getBoundingClientRect().top>=bottom,m.launcher.bottom),'editor launcher does not overlap exact 70px fixture toolbar');check(m.launcher.bottom===759,'editor marker applies 85px mobile clearance; normal preset remains 15px');
  await page.locator('.sa-launch').click();await capture('after-mobile-editor-open');await page.getByRole('button',{name:'Upload QA',exact:true}).click();await page.getByRole('button',{name:'Desain QA',exact:true}).click();
  check(await page.evaluate(()=>qaToolbarClicks===2),'synthetic editor upload/design controls remain clickable');
  await page.setViewportSize({width:844,height:390});m=await capture('after-landscape');check(m.panel.y>=12&&m.panel.right<=844&&!m.overflow,'landscape resize remains inside viewport');
  }
  check(errors.length===0,'no JavaScript page errors');check(captures.length===(keyboardOnly?4:(studioOnly?3:10)),'requested targeted after screenshots complete');
  await context.close();
 }finally{flush();await browser.close();}
})().catch(e=>{fs.writeFileSync(path.join(dir,'browser-error.log'),String(e.stack));console.error('Targeted visual regression failed; sanitized checks and private diagnostics retained');process.exitCode=1;});
