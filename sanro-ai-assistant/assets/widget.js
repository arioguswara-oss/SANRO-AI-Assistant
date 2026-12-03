(() => {
  'use strict';
  const root=document.getElementById('sanro-ai-widget'), cfg=window.SANRO_AI_PUBLIC;
  if(!root||!cfg) return;
  const launch=root.querySelector('.sa-launch'), panel=root.querySelector('section'), close=root.querySelector('.sa-close'), log=root.querySelector('.sa-messages'), form=root.querySelector('form'), input=form.querySelector('input'), submit=form.querySelector('button');
  let searching=false, busy=false;
  const post=async(url,data)=>{const c=new AbortController(),t=setTimeout(()=>c.abort(),12000);try{const r=await fetch(url,{method:'POST',credentials:'omit',cache:'no-store',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),signal:c.signal});if(!r.ok)throw Error('unavailable');return await r.json();}finally{clearTimeout(t);}};
  const link=(value,title)=>{try{const u=new URL(value,location.href);if(u.origin===location.origin){const a=document.createElement('a');a.href=u.href;a.textContent=title;log.append(a);}}catch(_){}};
  const say=(text)=>{const p=document.createElement('p');p.textContent=text;log.append(p);while(log.children.length>60)log.firstElementChild.remove();log.scrollTop=log.scrollHeight;};
  const toggle=(open)=>{panel.hidden=!open;launch.setAttribute('aria-expanded',String(open));if(open)close.focus();else launch.focus();};
  launch.addEventListener('click',()=>toggle(panel.hidden));
  close.addEventListener('click',()=>toggle(false));
  root.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)toggle(false);});
  root.querySelectorAll('[data-faq]').forEach(b=>b.addEventListener('click',()=>{const f=cfg.faqs[Number(b.dataset.faq)];if(f){say(f.q);say(f.a);}}));
  root.querySelector('.sa-search').addEventListener('click',()=>{searching=true;say('Masukkan nama produk. Jangan masukkan data pribadi.');input.focus();});
  const orderButton=root.querySelector('.sa-order');
  if(orderButton&&cfg.orderStart&&cfg.orderVerify){
    const box=document.createElement('form');box.hidden=true;box.className='sa-form';box.style.flexWrap='wrap';
    const field=(label,mode,max)=>{const x=document.createElement('input');x.setAttribute('aria-label',label);x.placeholder=label;x.inputMode=mode;x.maxLength=max;x.required=true;x.autocomplete='off';box.append(x);return x;};
    const id=field('Nomor pesanan','numeric',16), identifier=field('Email / WhatsApp pembelian','text',254), otp=field('Kode OTP email','numeric',6);otp.hidden=true;otp.disabled=true;otp.autocomplete='one-time-code';
    const go=document.createElement('button');go.type='submit';go.textContent='Kirim kode';box.append(go);form.before(box);
    let challenge='',pending=false;
    const reset=()=>{challenge='';id.value='';identifier.value='';otp.value='';id.hidden=identifier.hidden=false;id.disabled=identifier.disabled=false;otp.hidden=otp.disabled=true;go.textContent='Kirim kode';};
    orderButton.addEventListener('click',()=>{if(pending)return;box.hidden=!box.hidden;reset();if(!box.hidden)id.focus();});
    box.addEventListener('submit',async e=>{e.preventDefault();if(pending)return;pending=true;go.disabled=true;
      try{if(!challenge){const data=await post(cfg.orderStart,{order_id:id.value.trim(),identifier:identifier.value.trim()});challenge=data.challenge;if(typeof challenge!=='string'||!(/^[a-f0-9]{64}$/).test(challenge)){reset();throw Error('invalid');}id.value=identifier.value='';id.hidden=identifier.hidden=id.disabled=identifier.disabled=true;otp.hidden=otp.disabled=false;go.textContent='Verifikasi';say('Jika data sesuai, kode dikirim ke email pembelian.');otp.focus();}
      else {const data=await post(cfg.orderVerify,{challenge,otp:otp.value.trim()});if(!data.order_status||!data.payment_status)throw Error('invalid');const status={pending:'Menunggu pembayaran','on-hold':'Ditahan / menunggu konfirmasi',processing:'Diproses',completed:'Pesanan selesai (pengiriman belum terverifikasi)',cancelled:'Dibatalkan',failed:'Gagal',refunded:'Dikembalikan'};const payment={payment_recorded:'Pembayaran tercatat',paid_status_only:'Status WooCommerce menunjukkan dibayar',not_marked_paid:'Belum ditandai dibayar',refunded:'Dikembalikan'};say('Status pesanan: '+(status[data.order_status]||'Tidak diketahui')+'\nPembayaran: '+(payment[data.payment_status]||'Tidak diketahui')+'\nResi belum tersedia.');reset();box.hidden=true;}}
      catch(_){say('Verifikasi tidak berhasil. Periksa kode atau hubungi WhatsApp CS.');}finally{otp.value='';pending=false;go.disabled=false;}
    });
  }
  form.addEventListener('submit',async e=>{
    e.preventDefault();if(busy)return;const q=input.value.trim();if(!q)return;input.value='';
    if(!searching){const f=cfg.faqs.find(x=>x.q.toLowerCase()===q.toLowerCase());if(f){say(f.q);say(f.a);}else {busy=true;submit.disabled=true;try{const data=await post(cfg.knowledge,{query:q});if(data.answer){say(data.answer);if(data.source)link(data.source,data.title||'Sumber informasi');}else say('Informasi belum tersedia. Silakan gunakan FAQ, Cari produk atau WhatsApp CS.');}catch(_){say('Informasi sementara tidak tersedia. Hubungi WhatsApp CS.');}finally{busy=false;submit.disabled=false;}}return;}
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
