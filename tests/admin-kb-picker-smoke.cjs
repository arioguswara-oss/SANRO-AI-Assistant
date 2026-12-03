const assert=require('node:assert/strict');
const fs=require('node:fs');
const vm=require('node:vm');
const listeners=new Map();
const search={value:'',attrs:{},addEventListener(type,fn){listeners.set(type,fn);},setAttribute(key,value){this.attrs[key]=value;},removeAttribute(key){delete this.attrs[key];}};
const status={textContent:''};
const select={options:[{value:'10',selected:false,textContent:'Existing page',dataset:{}}],append(option){option.remove=()=>{this.options=this.options.filter(x=>x!==option);};this.options.push(option);}};
const document={getElementById(id){return {'sa-kb-page-search':search,'sa-setting-kb-pages':select,'sa-kb-page-search-status':status}[id]||null;},createElement(){return {dataset:{},selected:false};}};
const cfg={ajaxUrl:'/wp-admin/admin-ajax.php',nonce:'synthetic-nonce'};let calls=0;
const fetch=async(url,options)=>{calls++;assert.equal(url,cfg.ajaxUrl);assert.equal(options.credentials,'same-origin');assert.equal(options.cache,'no-store');const params=new URLSearchParams(options.body);assert.equal(params.get('_ajax_nonce'),cfg.nonce);const query=params.get('query');return {ok:true,json:async()=>({success:true,data:{pages:query==='privacy'?[{id:10,title:'Existing title'},{id:20,title:'<b>Privacy policy</b>'}]:[{id:21,title:'Shipping guide'}]}})};};
vm.runInNewContext(fs.readFileSync(require.resolve('../sanro-ai-assistant/assets/admin-kb-picker.js'),'utf8'),{document,window:{SANRO_AI_KB_PICKER:cfg},fetch,URLSearchParams,setTimeout,clearTimeout});
const wait=()=>new Promise(resolve=>setTimeout(resolve,300));
async function main(){
  search.value='x';listeners.get('input')();await wait();assert.equal(calls,0,'short query sends no request');
  search.value='privacy';listeners.get('input')();await wait();assert.equal(calls,1);assert.equal(select.options.length,2);assert.equal(select.options[1].textContent,'<b>Privacy policy</b>','titles are inserted as text');assert.match(status.textContent,/hasil tambahan/);
  select.options[1].selected=true;search.value='shipping';listeners.get('input')();await wait();assert.equal(calls,2);assert.equal(select.options.length,3,'selected results are retained while adding more search results');assert.equal(select.options[2].value,'21');assert.equal(search.attrs['aria-busy'],undefined);
  console.log('PASS admin KB picker bounds local search requests, uses text nodes, and retains selected results');
}
main().catch(error=>{console.error(error);process.exitCode=1;});
