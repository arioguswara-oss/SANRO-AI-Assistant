(() => {
  'use strict';
  const search=document.getElementById('sa-kb-page-search'),select=document.getElementById('sa-setting-kb-pages'),status=document.getElementById('sa-kb-page-search-status'),cfg=window.SANRO_AI_KB_PICKER;
  if(!search||!select||!status||!cfg||!cfg.ajaxUrl||!cfg.nonce)return;
  let timer=0,request=0;
  const removeOldResults=()=>Array.from(select.options).forEach(option=>{if(option.dataset.searchResult==='1'&&!option.selected)option.remove();});
  search.addEventListener('input',()=>{
    clearTimeout(timer);const current=++request,query=search.value.trim();
    if(Array.from(query).length<2){removeOldResults();status.textContent='Masukkan minimal 2 karakter.';return;}
    timer=setTimeout(async()=>{
      status.textContent='Mencari halaman…';search.setAttribute('aria-busy','true');
      try{
        const body=new URLSearchParams({action:'sanro_ai_search_kb_pages',_ajax_nonce:cfg.nonce,query});
        const response=await fetch(cfg.ajaxUrl,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:body.toString()});
        if(!response.ok)throw Error('unavailable');
        const data=await response.json();const pages=data?.success&&Array.isArray(data.data?.pages)?data.data.pages:[];
        if(current!==request)return;
        removeOldResults();let added=0;
        pages.slice(0,20).forEach(page=>{
          if(!page||!Number.isInteger(page.id)||page.id<1||typeof page.title!=='string'||page.title.length>120)return;
          const existing=Array.from(select.options).find(option=>Number(option.value)===page.id);
          if(existing)return;
          const option=document.createElement('option');option.value=String(page.id);option.textContent=page.title;option.dataset.searchResult='1';select.append(option);added++;
        });
        status.textContent=added?`${added} hasil tambahan. Pilih judul untuk menambahkan sumber.`:'Tidak ada judul baru yang cocok.';
      }catch(_){if(current===request)status.textContent='Pencarian gagal. Coba lagi.';}
      finally{if(current===request)search.removeAttribute('aria-busy');}
    },250);
  });
})();
