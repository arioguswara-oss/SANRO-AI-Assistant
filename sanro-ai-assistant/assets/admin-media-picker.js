(() => {
  'use strict';
  const idField=document.getElementById('sa-setting-avatar'),preview=document.getElementById('sa-avatar-preview');
  const select=document.querySelector('[data-sa-avatar-select]'),reset=document.querySelector('[data-sa-avatar-reset]');
  if(!idField||!preview||!select||!reset||!window.wp?.media)return;
  const showDefault=()=>{idField.value='0';preview.replaceChildren(document.createTextNode('Ikon bawaan SANRO'));};
  let frame;
  select.addEventListener('click',()=>{
    if(!frame){frame=window.wp.media({title:'Pilih logo asisten',button:{text:'Gunakan gambar'},library:{type:'image'},multiple:false});frame.on('select',()=>{
      const item=frame.state().get('selection').first()?.toJSON();
      if(!item||!Number.isInteger(Number(item.id))||Number(item.id)<1||typeof item.url!=='string')return;
      idField.value=String(Number(item.id));const image=document.createElement('img');image.src=item.sizes?.thumbnail?.url||item.url;image.alt='Pratinjau logo';preview.replaceChildren(image);
    });}
    frame.open();
  });
  reset.addEventListener('click',showDefault);
})();
