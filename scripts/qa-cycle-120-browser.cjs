const fs=require('node:fs'),path=require('node:path'),crypto=require('node:crypto'),{chromium}=require('playwright');
const dir=process.argv[2],out=process.argv[3],f=JSON.parse(fs.readFileSync(path.join(dir,'fixtures.json'))),c=JSON.parse(fs.readFileSync(path.join(dir,'browser-config.json')));
const checks=[],captures=[],errors=[];let completed=false;
const flush=()=>fs.writeFileSync(path.join(out,'browser.json'),JSON.stringify({cycle:120,completed,checks,captures,errors,actual_provider_requests:0},null,2)+'\n');
const check=(ok,name)=>{checks.push({check:name,pass:!!ok});flush();if(!ok)throw Error(name);};
(async()=>{const browser=await chromium.launch({executablePath:process.env.SANRO_TEST_CHROMIUM,headless:true,args:['--disable-background-networking','--ignore-certificate-errors-spki-list='+c.spki]});try{
 const ctx=await browser.newContext({serviceWorkers:'block'});await ctx.route('**/*',r=>new URL(r.request().url()).origin===c.https?r.continue():r.abort());
 const auth=JSON.parse(fs.readFileSync(path.join(dir,'browser-auth.json'))),hash=crypto.createHash('md5').update(c.https+'/wordpress').digest('hex');
 await ctx.addCookies([{name:'wordpress_sec_'+hash,value:auth.secure,url:c.https+'/wordpress/',secure:true,httpOnly:true,sameSite:'Lax'},{name:'wordpress_logged_in_'+hash,value:auth.loggedin,url:c.https+'/wordpress/',secure:true,httpOnly:true,sameSite:'Lax'}]);
 const page=await ctx.newPage();page.on('pageerror',e=>errors.push(e.message));const url=c.https+'/wordpress/wp-admin/admin.php?page=sanro-ai-providers';await page.setViewportSize({width:1280,height:900});await page.goto(url,{waitUntil:'networkidle'});
 const panel=page.locator('#provider-groq'),form=panel.locator('form').first();
 check(await page.locator('#sa-groq_model').inputValue()==='openai/gpt-oss-20b','upgrade UI retains existing 20B selection');check(await page.locator('#sa-groq_model option').count()===2,'Groq selector has exactly two approved models');
 check((await panel.innerText()).includes('Berhasil pada tes terakhir untuk konfigurasi ini'),'20B connection fixture matches its model fingerprint');
 await page.screenshot({path:path.join(out,'admin-model-20b-1280.png'),fullPage:true});captures.push('admin-model-20b-1280.png');
 await page.locator('#sa-groq_model').selectOption('openai/gpt-oss-120b');await Promise.all([page.waitForURL(/saved=1/),page.getByRole('button',{name:'Simpan Groq',exact:true}).click()]);
 check(await page.locator('#sa-groq_model').inputValue()==='openai/gpt-oss-120b','actual nonce-protected form saves 120B');check((await panel.innerText()).includes('Belum terverifikasi untuk konfigurasi ini'),'20B connection does not claim success for 120B');
 check((await page.content()).includes('Profil operasional belum terverifikasi lengkap'),'model change requires fresh relevant profile');
 const quota=page.locator('form').filter({has:page.locator('[name="section"][value="quota"]')});
 check(await quota.locator('[name="settings[profile_model]"]').inputValue()==='openai/gpt-oss-120b','verification form is bound to displayed active model');
 const qnonce=await quota.locator('[name="_wpnonce"]').inputValue();const stale=await ctx.request.post(c.https+'/wordpress/wp-admin/admin-post.php',{form:{action:'sanro_ai_section',section:'quota',_wpnonce:qnonce,'settings[ai_quota_verified]':'1','settings[profile_model]':'openai/gpt-oss-20b'}});check(stale.status()===400&&(await stale.text()).includes('model aktif'),'stale 20B quota form rejects verification of current 120B');
 const gnonce=await form.locator('[name="_wpnonce"]').inputValue();const bad=await ctx.request.post(c.https+'/wordpress/wp-admin/admin-post.php',{form:{action:'sanro_ai_section',section:'groq',_wpnonce:gnonce,'settings[groq_model]':'other/paid-model'}});check(bad.status()===400&&(await bad.text()).includes('20B atau 120B'),'unsupported model receives a field-specific rejection');
 await page.setViewportSize({width:390,height:900});await page.screenshot({path:path.join(out,'admin-model-120b-pending-390.png'),fullPage:true});captures.push('admin-model-120b-pending-390.png');
 await quota.locator('[name="settings[ai_quota_verified]"]').check();await Promise.all([page.waitForURL(/saved=1/),quota.getByRole('button',{name:'Simpan batas terverifikasi',exact:true}).click()]);
 check((await page.content()).includes('Profil akun terverifikasi digunakan'),'explicit account/profile approval is saved for 120B');check(await page.locator('#sa-ai_daily').first().inputValue()==='3','verification does not automatically apply larger daily preset');
 for(const width of [1280,390]){await page.setViewportSize({width,height:900});check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'provider page no horizontal overflow '+width);const n='admin-model-120b-verified-'+width+'.png';await page.screenshot({path:path.join(out,n),fullPage:true});captures.push(n);}
 check((await page.content()).includes('Model Groq aktif:')&&(await page.content()).includes('model request: openai/gpt-oss-120b'),'diagnostics show active and requested model');check(!(await page.content()).includes('synthetic-qa120-groq-not-a-real-key'),'existing API key never returned to admin HTML');
 const denied=await ctx.request.post(c.https+'/wordpress/wp-admin/admin-post.php',{form:{action:'sanro_ai_section',section:'groq','settings[groq_model]':'openai/gpt-oss-20b'}});check(denied.status()===403,'model change without nonce denied');
 check(errors.length===0,'no browser JavaScript errors');completed=true;flush();
}finally{await browser.close();flush();}})().catch(e=>{console.error(e.message);process.exitCode=1;});
