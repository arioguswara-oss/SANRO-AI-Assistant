const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const listeners = new Map();
const attributes = {};
const style = new Map();
const makeElement = (id, value = '') => ({
  id, value, dataset: {}, hidden: false, textContent: '', children: [], classes: new Set(),
  addEventListener(type, fn) { listeners.set(`${id}:${type}`, fn); },
  setAttribute(name, val) { attributes[`${id}:${name}`] = val; },
  replaceChildren(...children) { this.children = children; },
  append(child) { this.children.push(child); },
  classList: {
    toggle(name, on) { on ? this.owner.classes.add(name) : this.owner.classes.delete(name); },
  },
  querySelector(selector) { return this.parts[selector]; },
});

const stage = makeElement('sa-preview-stage');stage.dataset.viewport='desktop';stage.style={setProperty:(key,value)=>style.set(key,value)};
const panel=makeElement('panel'), launch=makeElement('launch'), toggle=makeElement('toggle');
const name=makeElement('name'), greeting=makeElement('greeting'), color=makeElement('color','#1a1a1a');
const size=makeElement('size','50'), radius=makeElement('radius','14'), offset=makeElement('offset','15'), mobile=makeElement('mobile_offset','85'),mobileSide=makeElement('mobile_side_offset','45');
const side=makeElement('side','right'), avatar=makeElement('avatar','0');
const strong=makeElement('strong'), greetingText=makeElement('greeting-text');
const widget=makeElement('sa-preview-widget');widget.classes=new Set(['sa-right']);widget.classList.owner=widget;
widget.dataset.avatar='';widget.dataset.avatarId='0';widget.parts={'.sa-admin-preview-panel':panel,'.sa-admin-preview-launch':launch,'header strong':strong,'.sa-admin-preview-messages p':greetingText};
const viewportButtons=['desktop','mobile'].map(value=>{const el=makeElement(value);el.dataset.previewViewport=value;return el;});
const fields=[name,greeting,color,size,radius,offset,mobile,mobileSide,side,avatar];
const document={
  getElementById(id){return {'sa-preview-stage':stage,'sa-preview-widget':widget,'sa-setting-name':name,'sa-setting-greeting':greeting,'sa-setting-color':color,'sa-setting-size':size,'sa-setting-radius':radius,'sa-setting-offset':offset,'sa-setting-mobile_offset':mobile,'sa-setting-mobile_side_offset':mobileSide,'sa-setting-side':side,'sa-setting-avatar':avatar}[id]||null;},
  querySelector(selector){return selector==='[data-preview-toggle]'?toggle:null;},
  querySelectorAll(selector){return selector==='[data-preview-viewport]'?viewportButtons:selector.startsWith('#sa-setting-')?fields:[];},
  createElement(tag){return {tag,src:'',alt:''};},
};
const source=fs.readFileSync(require.resolve('../sanro-ai-assistant/assets/admin-preview.js'),'utf8');
vm.runInNewContext(source,{document});
name.value='SANRO Assistant';greeting.value='Halo';listeners.get('mobile:click')();
assert.equal(stage.dataset.viewport,'mobile');assert.equal(attributes['mobile:aria-pressed'],'true');assert.equal(style.get('--sa-preview-offset'),'15px');assert.equal(style.get('--sa-preview-bottom'),'85px');
mobile.value='120';listeners.get('mobile_offset:input')();assert.equal(style.get('--sa-preview-offset'),'15px');assert.equal(style.get('--sa-preview-bottom'),'120px');assert.equal(style.get('--sa-preview-mobile'),'120px');assert.equal(style.get('--sa-preview-side'),'45px');mobileSide.value='70';listeners.get('mobile_side_offset:input')();assert.equal(style.get('--sa-preview-side'),'70px');assert.equal(style.get('--sa-preview-mobile-side'),'70px');
offset.value='120';listeners.get('desktop:click')();assert.equal(style.get('--sa-preview-offset'),'80px');assert.equal(style.get('--sa-preview-bottom'),'80px');
side.value='left';listeners.get('side:input')();assert.equal(widget.classes.has('sa-left'),true);assert.equal(widget.classes.has('sa-right'),false);
color.value='invalid';listeners.get('color:input')();assert.equal(style.get('--sa-preview-color'),'#1a1a1a');
assert.equal(style.get('--sa-preview-foreground'),'#ffffff');
color.value='#fff';listeners.get('color:input')();assert.equal(style.get('--sa-preview-foreground'),'#000000');
name.value='<img src=x onerror=alert(1)>';listeners.get('name:input')();assert.equal(strong.textContent,name.value);assert.equal(strong.children.length,0);
listeners.get('toggle:click')();assert.equal(panel.hidden,true);assert.equal(attributes['toggle:aria-expanded'],'false');
listeners.get('launch:click')();assert.equal(panel.hidden,false);assert.equal(attributes['launch:aria-expanded'],'true');
console.log('PASS admin preview viewport, setting updates, safe text, color fallback, and panel toggle');
