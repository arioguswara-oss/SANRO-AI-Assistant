(() => {
  'use strict';
  // Progressively enhance existing text storage. An untouched form keeps its exact saved text.
  for (const [key, title, labels, limit] of [
    ['faq','FAQ',['Pertanyaan','Jawaban'],30],
    ['quick_actions','Quick Action',['Teks tombol','Jenis','Pertanyaan atau URL toko'],8]
  ]) {
    const source=document.getElementById('sa-'+key);
    if (!source) continue;
    const wrap=document.createElement('div'),rows=document.createElement('div'),add=document.createElement('button');
    wrap.className='sa-editor';wrap.setAttribute('aria-label','Editor '+title);
    let changed=false;
    const sync=()=>{
      changed=true;
      source.value=[...rows.children].map(row=>[...row.querySelectorAll('input,textarea,select')].map(e=>e.value.trim()).join('|')).join('\n');
      add.disabled=rows.children.length>=limit;
    };
    const append=(values=[])=>{
      const row=document.createElement('fieldset'),legend=document.createElement('legend');
      legend.textContent=title+' '+(rows.children.length+1);row.append(legend);
      labels.forEach((label,i)=>{
        const l=document.createElement('label');l.className='sa-field';l.textContent=label;
        let input;
        if (key==='quick_actions'&&i===1) {
          input=document.createElement('select');
          for (const [value,text] of [['question','Ajukan pertanyaan'],['faq','Buka FAQ tersimpan'],['link','Buka halaman toko']]) { const o=document.createElement('option');o.value=value;o.textContent=text;input.append(o); }
        } else input=document.createElement(key==='faq'&&i===1?'textarea':'input');
        input.value=values[i]||'';input.setAttribute('aria-label',label+' '+title+' '+(rows.children.length+1));
        input.addEventListener('input',()=>{input.setCustomValidity(/[|\r\n]/.test(input.value)?'Gunakan satu baris tanpa tanda |.':'');sync();});
        input.addEventListener('change',sync);l.append(input);row.append(l);
      });
      const remove=document.createElement('button');remove.type='button';remove.className='button sa-danger';remove.textContent='Hapus '+title;remove.addEventListener('click',()=>{row.remove();sync();});row.append(remove);rows.append(row);
      add.disabled=rows.children.length>=limit;
    };
    for (const line of source.value.split(/\r?\n/).filter(Boolean)) {
      const values=line.split('|');
      if (key==='faq') values.splice(1,values.length-1,values.slice(1).join('|'));
      append(values);
    }
    add.type='button';add.className='button';add.textContent='Tambah '+title;add.addEventListener('click',()=>{if(rows.children.length<limit){append();sync();rows.lastElementChild.querySelector('input').focus();}});
    const raw=source.closest('.sa-field');raw.hidden=true;
    wrap.append(rows,add);raw.before(wrap);
    source.form.addEventListener('submit',()=>{if(changed)sync();});
  }
  const quotaRecommendation=document.querySelector('[data-sanro-quota-recommendation]');
  if(quotaRecommendation){
    quotaRecommendation.addEventListener('click',()=>{
      const values={ai_rpm:20,ai_daily:800,ai_monthly:24000,ai_tpm:6000,ai_tpd:160000};
      for(const [key,value] of Object.entries(values)){
        const field=document.querySelector(`[name="settings[${key}]"]`);
        if(field){field.value=String(value);field.dispatchEvent(new Event('input',{bubbles:true}));}
      }
      quotaRecommendation.textContent='Rekomendasi terisi — tinjau lalu simpan';
    });
  }
  const select=document.getElementById('sa-setting-kb-pages');
  if (select) {
    const list=document.createElement('div');list.className='sa-kb-choices';select.after(list);select.hidden=true;
    const render=()=>{
      list.replaceChildren();
      for(const option of select.options){
        const label=document.createElement('label'),box=document.createElement('input'),text=document.createElement('span');
        label.className='sa-check';box.type='checkbox';box.checked=option.selected;text.textContent=option.textContent;
        box.addEventListener('change',()=>{option.selected=box.checked;});label.append(box,text);list.append(label);
      }
    };
    render();new MutationObserver(render).observe(select,{childList:true});
  }
})();
