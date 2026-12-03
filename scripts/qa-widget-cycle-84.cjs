// Renders actual wpqa HTML/assets without starting any server or making network requests.
const fs = require('node:fs');
const path = require('node:path');
const { chromium } = require('playwright');
const out = path.resolve(process.argv[2] || 'docs/evidence/cycle-84');
const html = fs.readFileSync(path.join(out, 'cycle-84-widget.html'), 'utf8');
(async () => {
  const browser = await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking']});
  const checks=[]; const errors=[]; let network=0;
  const check=(ok,name)=>{checks.push({check:name,pass:!!ok});if(!ok)throw Error(name);};
  try {
    for (const [name,width,height] of [['desktop',1440,900],['mobile',390,844],['mobile-small',320,568]]) {
      const context=await browser.newContext({viewport:{width,height},isMobile:name!=='desktop',hasTouch:name!=='desktop',serviceWorkers:'block'});
      await context.route('**/*',route=>{network++;return route.abort();});
      const page=await context.newPage(); page.on('pageerror',e=>errors.push(e.message));
      await page.setContent(html);
      const launch=page.locator('.sa-launch'), panel=page.locator('#sanro-ai-panel');
      check(await launch.isVisible() && !(await panel.isVisible()),`${name}: initialized and closed`);
      await launch.click(); check(await panel.isVisible() && await launch.getAttribute('aria-expanded')==='true',`${name}: launch opens panel`);
      check(await page.locator('.sa-close').evaluate(e=>e===document.activeElement),`${name}: focus moves to close`);
      await page.locator('[data-faq="0"]').click();
      check((await page.locator('.sa-messages').innerText()).includes('Buka pukul sembilan sintetis.'),`${name}: actual FAQ answers`);
      const box=await panel.boundingBox();
      check(box.x>=0 && box.y>=0 && box.x+box.width<=width+1 && box.y+box.height<=height+1,`${name}: panel fits viewport`);
      check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${name}: no horizontal overflow`);
      await page.screenshot({path:path.join(out,`cycle-84-${name}.png`),fullPage:true});
      await page.locator('.sa-search').click();
      check(await page.locator('.sa-form input[type="text"]').first().evaluate(e=>e===document.activeElement),`${name}: search focuses input`);
      await page.locator('.sa-forget').click();
      check(!(await page.locator('.sa-messages').innerText()).includes('Buka pukul sembilan sintetis.'),`${name}: clear history removes FAQ`);
      await page.keyboard.press('Escape');
      check(!(await panel.isVisible()) && await launch.evaluate(e=>e===document.activeElement),`${name}: Escape closes and restores focus`);
      await context.close();
    }
    check(errors.length===0,'no browser JavaScript errors');
    check(network===0,'zero browser network requests');
  } finally {
    fs.writeFileSync(path.join(out,'cycle-84-browser.json'),JSON.stringify({cycle:84,method:'Actual WordPress rendered widget and installed JS/CSS; Chromium setContent, all network blocked; no theme or HTTP transport claim',checks,errors,network,passed:checks.filter(c=>c.pass).length},null,2)+'\n');
    await browser.close();
  }
})().catch(e=>{console.error(e);process.exitCode=1;});
