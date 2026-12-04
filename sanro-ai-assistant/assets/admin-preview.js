(() => {
  'use strict';
  const stage=document.getElementById('sa-preview-stage'),widget=document.getElementById('sa-preview-widget');
  if(!stage||!widget)return;
  const field=name=>document.getElementById('sa-setting-'+name);
  const panel=widget.querySelector('.sa-admin-preview-panel'),launch=widget.querySelector('.sa-admin-preview-launch'),toggle=document.querySelector('[data-preview-toggle]');
  const bounded=(name,min,max,fallback)=>{const n=Number.parseInt(field(name)?.value??'',10);return Number.isFinite(n)?Math.max(min,Math.min(max,n)):fallback;};
  const foreground=color=>{
    let hex=/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(color)?color.slice(1):'1a1a1a';
    if(hex.length===3)hex=hex.split('').map(x=>x+x).join('');
    const rgb=hex.match(/../g).map(x=>parseInt(x,16)/255),linear=rgb.map(x=>x<=0.04045?x/12.92:((x+0.055)/1.055)**2.4);
    const lum=0.2126*linear[0]+0.7152*linear[1]+0.0722*linear[2];
    return (lum+0.05)/0.05>1.05/(lum+0.05)?'#000000':'#ffffff';
  };
  const refresh=()=>{
    const color=field('color')?.value??'';
    stage.style.setProperty('--sa-preview-color',/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(color)?color:'#1a1a1a');
    stage.style.setProperty('--sa-preview-foreground',foreground(color));
    stage.style.setProperty('--sa-preview-size',bounded('size',40,72,50)+'px');
    stage.style.setProperty('--sa-preview-radius',bounded('radius',0,36,14)+'px');
    const desktopOffset=bounded('offset',8,80,15),mobileOffset=bounded('mobile_offset',8,150,15),mobileSideOffset=bounded('mobile_side_offset',8,80,15);
    stage.style.setProperty('--sa-preview-mobile',mobileOffset+'px');
    stage.style.setProperty('--sa-preview-mobile-side',mobileSideOffset+'px');
    stage.style.setProperty('--sa-preview-offset',desktopOffset+'px');
    stage.style.setProperty('--sa-preview-bottom',(stage.dataset.viewport==='mobile'?mobileOffset:desktopOffset)+'px');
    stage.style.setProperty('--sa-preview-side',(stage.dataset.viewport==='mobile'?mobileSideOffset:desktopOffset)+'px');
    widget.classList.toggle('sa-left',field('side')?.value==='left');
    widget.classList.toggle('sa-right',field('side')?.value!=='left');
    const name=field('name')?.value?.trim();
    const greeting=field('greeting')?.value?.trim();
    widget.querySelector('header strong').textContent=name||'SANRO Assistant';
    widget.querySelector('.sa-admin-preview-messages p').textContent=greeting||'Halo! Ada yang bisa kami bantu?';
    const avatar=field('avatar')?.value?.trim()??'';
    const saved=avatar!==''&&avatar===widget.dataset.avatarId?widget.dataset.avatar:'';
    launch.replaceChildren();
    if(saved){const img=document.createElement('img');img.src=saved;img.alt='';launch.append(img);}else {const icon=document.getElementById('sa-preview-launch-icon');if(icon?.content)launch.append(icon.content.cloneNode(true));}
  };
  document.querySelectorAll('[data-preview-viewport]').forEach(button=>button.addEventListener('click',()=>{
    stage.dataset.viewport=button.dataset.previewViewport;
    document.querySelectorAll('[data-preview-viewport]').forEach(other=>other.setAttribute('aria-pressed',String(other===button)));
    refresh();
  }));
  const setOpen=open=>{panel.hidden=!open;launch.setAttribute('aria-expanded',String(open));if(toggle)toggle.setAttribute('aria-expanded',String(open));};
  launch.addEventListener('click',()=>setOpen(panel.hidden));
  if(toggle)toggle.addEventListener('click',()=>setOpen(panel.hidden));
  document.querySelectorAll('#sa-setting-name,#sa-setting-greeting,#sa-setting-color,#sa-setting-size,#sa-setting-radius,#sa-setting-offset,#sa-setting-mobile_offset,#sa-setting-mobile_side_offset,#sa-setting-side,#sa-setting-avatar').forEach(input=>input.addEventListener('input',refresh));
  refresh();
})();
