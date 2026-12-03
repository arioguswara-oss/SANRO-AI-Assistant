const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const handlers = new Map();
const viewportHandlers=new Map();const viewport={height:720,offsetTop:0,addEventListener(type,fn){viewportHandlers.set(type,fn);}};
let formId=0;
const element = id => ({
  id, _id:++formId, hidden: false, disabled: false, value: '', checked: false, children: [], attributes: {}, eventHandlers:{},style:{properties:{},setProperty(key,value){this.properties[key]=value;}},
  addEventListener(type, callback) { this.eventHandlers[type]=callback;handlers.set(`${id}:${type}`, callback);handlers.set(`${id}:${type}:${this._id}`,callback); },
  setAttribute(name, value) { this.attributes[name] = value; },
  append(...children) { this.children.push(...children); },
  replaceChildren(...children) { this.children = children; },
  focus() {},
});
const root=element('root'),launch=element('launch'),panel=element('panel'),close=element('close'),log=element('log'),form=element('form'),input=element('input'),submit=element('submit'),consent=element('consent'),forget=element('forget'),search=element('search'),owned=element('owned'),orderButton=element('order');
const quickFaq=element('quick-faq');quickFaq.dataset={faqQuestion:'Jam operasional?'};
const handover=element('handover');handover.checked=false;
const handoverCopy=element('handover-copy');handoverCopy.dataset={i18n:'handover'};
const aiConsent=element('ai-consent'),aiConsentCopy=element('ai-consent-copy');aiConsentCopy.dataset={i18n:'aiConsent'};
const whatsapp=element('whatsapp');whatsapp.href='https://wa.me/6281234567890?text=Halo%20CS';whatsapp.dataset={};
search.dataset={i18n:'search'};forget.dataset={i18n:'forget'};submit.dataset={i18n:'send'};
log.scrollHeight=0;form.querySelector=selector=>selector==='input'?input:submit;form.before=child=>{root.ownedForm=child;};
root.querySelector=selector=>({'.sa-launch':launch,'section':panel,'.sa-close':close,'.sa-messages':log,'form':form,'.sa-review-consent':consent,'.sa-ai-consent input':aiConsent,'.sa-handover-consent input':handover,'.sa-forget':forget,'.sa-search':search,'.sa-owned':owned,'.sa-order':orderButton}[selector]??null);
root.forms=[];form.before=child=>{root.forms.push(child);if(root.forms.length===1)root.ownedForm=child;};
root.querySelectorAll=selector=>selector==='[data-faq-question]'?[quickFaq]:selector==='.sa-whatsapp'?[whatsapp]:selector==='[data-i18n]'?[search,forget,submit,handoverCopy,aiConsentCopy]:[];
const document={getElementById:id=>id==='sanro-ai-widget'?root:null,createElement:tag=>element(tag)};
const faq={q:'Jam operasional?',a:'Toko buka pukul sembilan.'};
const window={visualViewport:viewport,SANRO_AI_PUBLIC:{site:'https://shop.example/',faqs:[faq],refusal:'Tidak tersedia.',refusal_custom:false,language:'auto',reviewDays:0,owned:'https://shop.example/wp-json/sanro-ai/v1/order/owned',ownedList:'https://shop.example/wp-json/sanro-ai/v1/orders/owned',orderStart:'https://shop.example/wp-json/sanro-ai/v1/order/start',orderVerify:'https://shop.example/wp-json/sanro-ai/v1/order/verify',session:'https://shop.example/wp-admin/admin-ajax.php'}};
let stored='';
const sessionStorage={getItem:()=>null,setItem:(key,value)=>{stored=value;},removeItem(){stored='';}};
let fetchResult={ok:false};
let fetchCalls=0;const fetchOptions=[];
const fetch=async(url,options)=>{fetchCalls++;fetchOptions.push(options);if(String(url).endsWith('admin-ajax.php'))return {ok:true,json:async()=>({success:true,data:{nonce:'synthetic-nonce'}})};if(String(url).endsWith('/orders/owned'))return {ok:true,json:async()=>({orders:[{order_id:123,order_status:'processing',payment_status:'payment_recorded'},{order_id:456,order_status:'custom_internal_status'}]})};if(String(url).endsWith('/order/start'))return {ok:true,json:async()=>({challenge:'a'.repeat(64)})};if(String(url).endsWith('/order/verify'))return {ok:true,json:async()=>({order_status:'processing',payment_status:'payment_recorded',shipment:{awb:'SYN123456',carrier:'Synthetic Carrier',status:'in_transit',history:[{status:'in_transit',occurred_at:1700000000}]}})};return fetchResult;};
const dateTimeCalls=[];const IntlStub={DateTimeFormat:function(locale,options){dateTimeCalls.push([locale,options]);return {format(){return `LOCALIZED ${locale}`;}};},NumberFormat:Intl.NumberFormat};
const source=fs.readFileSync(require.resolve('../sanro-ai-assistant/assets/widget.js'),'utf8');
vm.runInNewContext(source,{document,window,sessionStorage,fetch,AbortController,setTimeout,clearTimeout,URL,URLSearchParams,Intl:IntlStub,navigator:{language:'en-US'},location:{href:'https://shop.example/',origin:'https://shop.example'}});
async function main(){
  assert.equal(root.style.properties['--sa-visible-height'],'720px');viewport.height=340;viewport.offsetTop=20;viewportHandlers.get('resize')();assert.equal(root.style.properties['--sa-visible-height'],'340px');assert.equal(root.style.properties['--sa-visible-top'],'20px');
  assert.equal(root.attributes.lang,'en');assert.equal(root.attributes['aria-label'],'Store support');assert.equal(launch.attributes['aria-label'],'Open help');assert.equal(panel.attributes['aria-label'],'Conversation');assert.equal(close.attributes['aria-label'],'Close help');assert.equal(search.textContent,'Find products');assert.equal(submit.textContent,'Send');assert.equal(input.placeholder,'Ask a question…');assert.match(handoverCopy.textContent,/no free chat or order data/);assert.match(aiConsentCopy.textContent,/matched keywords and public page titles/);
  await handlers.get('order:click')();const guestOrderForm=root.forms[1];guestOrderForm.children[0].value='123';guestOrderForm.children[1].value='buyer@example.test';await guestOrderForm.eventHandlers.submit({preventDefault(){}});assert.equal(guestOrderForm.children[4].hidden,false);assert.match(log.children.at(-1).textContent,/expires in 5 minutes/);guestOrderForm.children[4].eventHandlers.click();assert.equal(guestOrderForm.children[0].hidden,false);assert.equal(guestOrderForm.children[2].hidden,true);guestOrderForm.children[0].value='123';guestOrderForm.children[1].value='buyer@example.test';await guestOrderForm.eventHandlers.submit({preventDefault(){}});guestOrderForm.children[2].value='123456';await guestOrderForm.eventHandlers.submit({preventDefault(){}});assert.match(log.children.at(-1).textContent,/• LOCALIZED en — In transit/);assert.equal(dateTimeCalls[0][0],'en');assert.equal(dateTimeCalls[0][1].dateStyle,'medium');assert.equal(dateTimeCalls[0][1].timeStyle,'short');
  await handlers.get('owned:click')();assert.equal(root.ownedForm.children[0].attributes.list,'sa-owned-order-suggestions');assert.equal(root.ownedForm.children[1].children[0].value,'123');assert.equal(root.ownedForm.children[1].children[0].label,'#123 — Processing');assert.equal(root.ownedForm.children[1].children[1].label,'#456 — Unknown');log.replaceChildren();const callsAfterOwned=fetchCalls;
  input.value=faq.q;
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),[faq.q,faq.a]);assert.equal(fetchCalls,callsAfterOwned);
  log.replaceChildren();handlers.get('quick-faq:click')();assert.deepEqual(log.children.map(item=>item.textContent),[faq.q,faq.a]);assert.equal(fetchCalls,callsAfterOwned);
  handlers.get('whatsapp:click')();assert.equal(decodeURIComponent(whatsapp.href).includes('Ringkasan FAQ'),false);
  handover.checked=true;handlers.get('whatsapp:click')();const handoverText=new URL(whatsapp.href).searchParams.get('text');assert.equal(handoverText.includes('Ringkasan FAQ sesi:\nJam operasional?: Toko buka pukul sembilan.'),true);assert.equal(handoverText.match(/Jam operasional\?/g).length,1);assert.equal(fetchCalls,callsAfterOwned);
  handover.checked=false;handlers.get('whatsapp:click')();assert.equal(whatsapp.href,'https://wa.me/6281234567890?text=Halo%20CS');
  const history=JSON.parse(stored);assert.equal(history.items[0].i,0);assert.match(history.items[0].f,/^[0-9a-f]{8}$/);assert.equal(stored.includes(faq.q)||stored.includes(faq.a),false);
  log.replaceChildren();consent.checked=true;input.value=faq.q;
  await handlers.get('form:submit')({preventDefault(){}});
  const messages=log.children.map(item=>item.textContent);
  assert.deepEqual(messages,['Toko buka pukul sembilan.','Review note was not saved.']);
  assert.equal(submit.disabled,false);
  log.replaceChildren();consent.checked=true;input.value=faq.q;fetchResult={ok:true,json:async()=>({answer:null,review_saved:false})};
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),['Toko buka pukul sembilan.','Review note was not saved.']);
  log.replaceChildren();input.value='Pertanyaan umum';consent.checked=false;aiConsent.checked=true;fetchResult={ok:false};
  await handlers.get('form:submit')({preventDefault(){}});
  assert.deepEqual(log.children.map(item=>item.textContent),['Information is temporarily unavailable. Contact WhatsApp support.']);assert.equal(JSON.parse(fetchOptions.at(-1).body).ai_consent,true);assert.equal(aiConsent.checked,false);
  handover.checked=true;handlers.get('whatsapp:click')();handlers.get('forget:click')();assert.equal(handover.checked,false);assert.equal(whatsapp.href,'https://wa.me/6281234567890?text=Halo%20CS');assert.equal(stored,'');
  console.log('PASS matched local FAQ remains available when review storage fails or returns no answer');
}
main().catch(error=>{console.error(error);process.exitCode=1;});
