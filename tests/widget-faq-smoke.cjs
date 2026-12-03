const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const handlers = new Map();
const element = id => ({
  id, hidden: false, disabled: false, value: '', checked: false, children: [], attributes: {},
  addEventListener(type, callback) { handlers.set(`${id}:${type}`, callback); },
  setAttribute(name, value) { this.attributes[name] = value; },
  append(child) { this.children.push(child); },
  replaceChildren(...children) { this.children = children; },
  focus() {},
});
const root=element('root'),launch=element('launch'),panel=element('panel'),close=element('close'),log=element('log'),form=element('form'),input=element('input'),submit=element('submit'),consent=element('consent'),forget=element('forget'),search=element('search');
const quickFaq=element('quick-faq');quickFaq.dataset={faqQuestion:'Jam operasional?'};
const handover=element('handover');handover.checked=false;
const whatsapp=element('whatsapp');whatsapp.href='https://wa.me/6281234567890?text=Halo%20CS';whatsapp.dataset={};
log.scrollHeight=0;form.querySelector=selector=>selector==='input'?input:submit;
root.querySelector=selector=>({'.sa-launch':launch,'section':panel,'.sa-close':close,'.sa-messages':log,'form':form,'.sa-review-consent':consent,'.sa-handover-consent input':handover,'.sa-forget':forget,'.sa-search':search,'.sa-owned':null,'.sa-order':null}[selector]??null);
root.querySelectorAll=selector=>selector==='[data-faq-question]'?[quickFaq]:selector==='.sa-whatsapp'?[whatsapp]:[];
const document={getElementById:id=>id==='sanro-ai-widget'?root:null,createElement:tag=>element(tag)};
const faq={q:'Jam operasional?',a:'Toko buka pukul sembilan.'};
const window={SANRO_AI_PUBLIC:{site:'https://shop.example/',faqs:[faq],refusal:'Tidak tersedia.'}};
let stored='';
const sessionStorage={getItem:()=>null,setItem:(key,value)=>{stored=value;},removeItem(){stored='';}};
let fetchResult={ok:false};
let fetchCalls=0;
const fetch=async()=>{fetchCalls++;return fetchResult;};
const source=fs.readFileSync(require.resolve('../sanro-ai-assistant/assets/widget.js'),'utf8');
vm.runInNewContext(source,{document,window,sessionStorage,fetch,AbortController,setTimeout,clearTimeout,URL,location:{href:'https://shop.example/',origin:'https://shop.example'}});
async function main(){
  input.value=faq.q;
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),[faq.q,faq.a]);assert.equal(fetchCalls,0);
  log.replaceChildren();handlers.get('quick-faq:click')();assert.deepEqual(log.children.map(item=>item.textContent),[faq.q,faq.a]);assert.equal(fetchCalls,0);
  handlers.get('whatsapp:click')();assert.equal(decodeURIComponent(whatsapp.href).includes('Ringkasan FAQ'),false);
  handover.checked=true;handlers.get('whatsapp:click')();const handoverText=new URL(whatsapp.href).searchParams.get('text');assert.equal(handoverText.includes('Ringkasan FAQ sesi:\nJam operasional?: Toko buka pukul sembilan.'),true);assert.equal(handoverText.match(/Jam operasional\?/g).length,1);assert.equal(fetchCalls,0);
  handover.checked=false;handlers.get('whatsapp:click')();assert.equal(whatsapp.href,'https://wa.me/6281234567890?text=Halo%20CS');
  const history=JSON.parse(stored);assert.equal(history.items[0].i,0);assert.match(history.items[0].f,/^[0-9a-f]{8}$/);assert.equal(stored.includes(faq.q)||stored.includes(faq.a),false);
  log.replaceChildren();consent.checked=true;input.value=faq.q;
  await handlers.get('form:submit')({preventDefault(){}});
  const messages=log.children.map(item=>item.textContent);
  assert.deepEqual(messages,['Toko buka pukul sembilan.','Catatan evaluasi tidak disimpan.']);
  assert.equal(submit.disabled,false);
  log.replaceChildren();consent.checked=true;input.value=faq.q;fetchResult={ok:true,json:async()=>({answer:null,review_saved:false})};
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),['Toko buka pukul sembilan.','Catatan evaluasi tidak disimpan.']);
  log.replaceChildren();input.value='Pertanyaan umum';consent.checked=false;fetchResult={ok:false};
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),['Informasi sementara tidak tersedia. Hubungi WhatsApp CS.']);
  handover.checked=true;handlers.get('whatsapp:click')();handlers.get('forget:click')();assert.equal(handover.checked,false);assert.equal(whatsapp.href,'https://wa.me/6281234567890?text=Halo%20CS');assert.equal(stored,'');
  console.log('PASS matched local FAQ remains available when review storage fails or returns no answer');
}
main().catch(error=>{console.error(error);process.exitCode=1;});
