(() => {
  'use strict';
  const root=document.getElementById('sanro-ai-widget'), cfg=window.SANRO_AI_PUBLIC;
  if(!root||!cfg) return;
  const launch=root.querySelector('.sa-launch'), panel=root.querySelector('section'), close=root.querySelector('.sa-close'), log=root.querySelector('.sa-messages'), form=root.querySelector('form'), input=form.querySelector('input'), submit=form.querySelector('button');
  let searching=false, busy=false;
  const say=(text)=>{const p=document.createElement('p');p.textContent=text;log.append(p);while(log.children.length>60)log.firstElementChild.remove();log.scrollTop=log.scrollHeight;};
  const toggle=(open)=>{panel.hidden=!open;launch.setAttribute('aria-expanded',String(open));if(open)close.focus();else launch.focus();};
  launch.addEventListener('click',()=>toggle(panel.hidden));
  close.addEventListener('click',()=>toggle(false));
  root.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)toggle(false);});
  root.querySelectorAll('[data-faq]').forEach(b=>b.addEventListener('click',()=>{const f=cfg.faqs[Number(b.dataset.faq)];if(f){say(f.q);say(f.a);}}));
  root.querySelector('.sa-search').addEventListener('click',()=>{searching=true;say('Masukkan nama produk. Jangan masukkan data pribadi.');input.focus();});
  form.addEventListener('submit',async e=>{
    e.preventDefault();if(busy)return;const q=input.value.trim();if(!q)return;input.value='';
    if(!searching){const f=cfg.faqs.find(x=>x.q.toLowerCase()===q.toLowerCase());if(f){say(f.q);say(f.a);}else say('Informasi belum tersedia. Silakan gunakan FAQ, Cari produk atau WhatsApp CS.');return;}
    searching=false;busy=true;submit.disabled=true;
    const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),12000);
    try{
      const res=await fetch(cfg.catalog,{method:'POST',credentials:'omit',cache:'no-store',headers:{'Content-Type':'application/json'},body:JSON.stringify({query:q}),signal:controller.signal});
      if(!res.ok)throw Error('unavailable');
      const data=await res.json();if(!Array.isArray(data.products))throw Error('invalid');
      if(!data.products.length)say('Produk tidak ditemukan.');
      data.products.forEach(p=>{say(p.name+' — '+(p.price||'Harga belum tersedia')+' — '+({instock:'Tersedia',outofstock:'Stok habis',onbackorder:'Backorder'}[p.stock]||'Stok belum tersedia'));try{const url=new URL(p.url,location.href);if(url.origin===location.origin){const a=document.createElement('a');a.href=url.href;a.textContent='Lihat produk';log.append(a);}}catch(_){}});
    }catch(_){say('Katalog sementara tidak tersedia. Hubungi WhatsApp CS.');}
    finally{clearTimeout(timer);busy=false;submit.disabled=false;}
  });
  launch.hidden=false;const fallback=root.querySelector('.sa-fallback');if(fallback)fallback.hidden=true;
})();
