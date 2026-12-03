(() => {
  'use strict';
  const root=document.getElementById('sanro-ai-widget'), cfg=window.SANRO_AI_PUBLIC;
  if(!root||!cfg) return;
  const launch=root.querySelector('.sa-launch'), panel=root.querySelector('section'), close=root.querySelector('.sa-close'), log=root.querySelector('.sa-messages'), form=root.querySelector('form'), input=form.querySelector('input'), submit=form.querySelector('button');
  let searching=false, busy=false;
  const consent=root.querySelector('.sa-review-consent');
  const post=async(url,data)=>{const c=new AbortController(),t=setTimeout(()=>c.abort(),12000);try{const r=await fetch(url,{method:'POST',credentials:'omit',cache:'no-store',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),signal:c.signal});if(!r.ok)throw Error('unavailable');return await r.json();}finally{clearTimeout(t);}};
  const link=(value,title)=>{try{const u=new URL(value,location.href);if(u.origin===location.origin){const a=document.createElement('a');a.href=u.href;a.textContent=title;log.append(a);}}catch(_){}};
  const say=(text)=>{const p=document.createElement('p');p.textContent=text;log.append(p);while(log.children.length>60)log.firstElementChild.remove();log.scrollTop=log.scrollHeight;};
  const toggle=(open)=>{panel.hidden=!open;launch.setAttribute('aria-expanded',String(open));if(open)close.focus();else launch.focus();};
  launch.addEventListener('click',()=>toggle(panel.hidden));
  close.addEventListener('click',()=>toggle(false));
  root.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)toggle(false);});
  // Store only indexes and short FAQ fingerprints, never question/order inputs or price snapshots.
  const storageKey='sanro-ai-faq-v1:'+String(cfg.site||location.origin);
  let history=[];
  const fingerprint=f=>{let h=2166136261;for(const c of `${f.q}\u0000${f.a}`){h^=c.codePointAt(0);h=Math.imul(h,16777619);}return (h>>>0).toString(16).padStart(8,'0');};
  try {
    const saved=JSON.parse(sessionStorage.getItem(storageKey)||'null');
    if(saved&&Number.isFinite(saved.time)&&Date.now()-saved.time>=0&&Date.now()-saved.time<1800000&&Array.isArray(saved.items)){
      history=saved.items.slice(-10).filter(x=>Number.isInteger(x.i)&&cfg.faqs[x.i]&&x.f===fingerprint(cfg.faqs[x.i]));
      history.forEach(x=>{const f=cfg.faqs[x.i];say(f.q);say(f.a);});
    }
  }catch(_){}
  const remember=(i)=>{const f=cfg.faqs[i];if(!f)return;say(f.q);say(f.a);history.push({i,f:fingerprint(f)});history=history.slice(-10);try{sessionStorage.setItem(storageKey,JSON.stringify({time:Date.now(),items:history}));}catch(_){}};
  root.querySelectorAll('[data-faq]').forEach(b=>b.addEventListener('click',()=>remember(Number(b.dataset.faq))));
  root.querySelectorAll('[data-faq-question]').forEach(b=>b.addEventListener('click',()=>{if(busy)return;const i=cfg.faqs.findIndex(f=>f.q.toLowerCase()===b.dataset.faqQuestion.toLowerCase());if(i>=0){searching=false;remember(i);}}));
  const handoverConsent=root.querySelector('.sa-handover-consent input');
  if(handoverConsent)root.querySelectorAll('.sa-whatsapp').forEach(a=>a.addEventListener('click',()=>{
    try{
      const base=a.dataset.baseHref||a.href,u=new URL(base);
      if(u.origin!=='https://wa.me')return;
      a.dataset.baseHref=base;
      if(!handoverConsent.checked||!history.length){a.href=base;return;}
      const seen=new Set(),recent=history.slice().reverse().filter(item=>{if(seen.has(item.i))return false;seen.add(item.i);return true;}).slice(0,3).reverse();
      const summary=recent.map(item=>{const f=cfg.faqs[item.i];if(!f||fingerprint(f)!==item.f)return '';const clean=x=>String(x).replace(/[\u0000-\u001f\u007f]/g,' ').replace(/\s+/g,' ').trim();return clean(f.q).slice(0,160)+': '+clean(f.a).slice(0,240);}).filter(Boolean).join('\n');
      if(summary)u.searchParams.set('text',((u.searchParams.get('text')||'').slice(0,300)+'\n\nRingkasan FAQ sesi:\n'+summary).slice(0,1000));
      a.href=u.href;
    }catch(_){}
  }));
  root.querySelector('.sa-forget').addEventListener('click',()=>{history=[];if(handoverConsent)handoverConsent.checked=false;root.querySelectorAll('.sa-whatsapp').forEach(a=>{if(a.dataset.baseHref){a.href=a.dataset.baseHref;delete a.dataset.baseHref;}});try{sessionStorage.removeItem(storageKey);}catch(_){}log.replaceChildren();say('Riwayat tampilan dan FAQ tersimpan telah dihapus.');});
  root.querySelectorAll('[data-question]').forEach(b=>b.addEventListener('click',()=>{if(busy)return;searching=false;input.value=b.dataset.question;form.requestSubmit();}));
  root.querySelector('.sa-search').addEventListener('click',()=>{searching=true;say('Masukkan nama produk. Jangan masukkan data pribadi.');input.focus();});
  const showOrder=data=>{const status={pending:'Menunggu pembayaran','on-hold':'Ditahan / menunggu konfirmasi',processing:'Diproses',completed:'Pesanan selesai (pengiriman belum terverifikasi)',cancelled:'Dibatalkan',failed:'Gagal',refunded:'Dikembalikan'};const payment={payment_recorded:'Pembayaran tercatat',paid_status_only:'Status WooCommerce menunjukkan dibayar',not_marked_paid:'Belum ditandai dibayar',refunded:'Dikembalikan'};say('Status pesanan: '+(status[data.order_status]||'Tidak diketahui')+'\nPembayaran: '+(payment[data.payment_status]||'Tidak diketahui')+(data.shipment&&data.shipment.awb&&data.shipment.carrier?'\nKurir: '+String(data.shipment.carrier)+'\nResi: '+String(data.shipment.awb)+'\nStatus kurir belum terverifikasi.':'\nResi belum tersedia.'));if(data.shipment?.tracking_url){try{const u=new URL(data.shipment.tracking_url);if(u.protocol==='https:'&&!u.username&&!u.password){const a=document.createElement('a');a.href=u.href;a.target='_blank';a.rel='noopener noreferrer';a.textContent='Buka tracking kurir';log.append(a);}}catch(_){}}};
  const owned=root.querySelector('.sa-owned');
  if(owned&&cfg.owned&&cfg.session){
    const box=document.createElement('form');box.hidden=true;box.className='sa-form';
    const id=document.createElement('input');id.placeholder='Nomor pesanan';id.setAttribute('aria-label','Nomor pesanan akun');id.inputMode='numeric';id.maxLength=16;id.required=true;id.autocomplete='off';box.append(id);
    const go=document.createElement('button');go.type='submit';go.textContent='Cek';box.append(go);form.before(box);
    let pending=false;
    owned.addEventListener('click',()=>{if(!pending){box.hidden=!box.hidden;id.value='';if(!box.hidden)id.focus();}});
    box.addEventListener('submit',async e=>{e.preventDefault();if(pending||!(/^[1-9][0-9]{0,15}$/).test(id.value.trim()))return;pending=true;go.disabled=true;
      const c=new AbortController(),timer=setTimeout(()=>c.abort(),12000),order_id=id.value.trim();id.value='';
      try{const session=new URL(cfg.session,location.href),endpoint=new URL(cfg.owned,location.href);if(session.origin!==location.origin||endpoint.origin!==location.origin)throw Error('origin');
        const n=await fetch(session,{method:'POST',credentials:'same-origin',cache:'no-store',body:new URLSearchParams({action:'sanro_ai_session'}),signal:c.signal});if(!n.ok)throw Error('session');const token=await n.json();if(!token.success||typeof token.data?.nonce!=='string')throw Error('session');
        const r=await fetch(endpoint,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/json','X-WP-Nonce':token.data.nonce},body:JSON.stringify({order_id}),signal:c.signal});if(!r.ok)throw Error('order');const data=await r.json();if(!data.order_status||!data.payment_status)throw Error('order');showOrder(data);box.hidden=true;
      }catch(_){say('Akses pesanan tidak tersedia. Masuk ke akun pembelian atau gunakan verifikasi guest.');if(cfg.account)link(cfg.account,'Akun saya');}finally{clearTimeout(timer);pending=false;go.disabled=false;}
    });
  }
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
      else {const data=await post(cfg.orderVerify,{challenge,otp:otp.value.trim()});if(!data.order_status||!data.payment_status)throw Error('invalid');showOrder(data);reset();box.hidden=true;}}
      catch(_){say('Verifikasi tidak berhasil. Periksa kode atau hubungi WhatsApp CS.');}finally{otp.value='';pending=false;go.disabled=false;}
    });
  }
  const stockText=s=>({instock:'Tersedia',outofstock:'Stok habis',onbackorder:'Backorder'}[s]||'Stok belum tersedia');
  const idr=n=>'Rp '+new Intl.NumberFormat('id-ID').format(n);
  const showProduct=p=>{
    say(p.name+' — '+(p.price||'Harga belum tersedia')+' — '+stockText(p.stock));link(p.url,'Lihat produk');
    if(Array.isArray(p.variations)&&p.variations.length){
      const details=document.createElement('details'),summary=document.createElement('summary');summary.textContent='Lihat variasi (maks. 20)';details.append(summary);
      p.variations.slice(0,20).forEach(v=>{const line=document.createElement('p');line.textContent=Object.entries(v.attributes||{}).map(([k,x])=>k.replace(/^attribute_(pa_)?/,'')+': '+(x||'Semua')).join(', ')+' — '+(v.price||'Harga belum tersedia')+' — '+stockText(v.stock);details.append(line);});log.append(details);
    }
    if(p.price_type!=='studio_estimate'||!cfg.estimate||!Array.isArray(p.studio_sizes)||!p.studio_sizes.length||!Number.isSafeInteger(p.product_id))return;
    const details=document.createElement('details'),summary=document.createElement('summary');summary.textContent='Estimasi harga custom';details.append(summary);
    const f=document.createElement('form');f.className='sa-estimate';
    const select=(label,values)=>{const l=document.createElement('label');l.textContent=label;const x=document.createElement('select');values.forEach(v=>{const o=document.createElement('option');o.value=v;o.textContent=v||'Tidak dicetak';x.append(o);});l.append(x);f.append(l);return x;};
    const size=select('Ukuran pakaian',p.studio_sizes.map(String)),front=select('Cetak depan',['','A6','A5','A4','A3','A3+']),back=select('Cetak belakang',['','A6','A5','A4','A3','A3+']);front.value='A5';
    const label=document.createElement('label');label.textContent='Jumlah';const qty=document.createElement('input');qty.type='number';qty.min='1';qty.max='999';qty.step='1';qty.value='1';qty.required=true;label.append(qty);f.append(label);
    const button=document.createElement('button');button.type='submit';button.textContent='Hitung estimasi';f.append(button);
    const result=document.createElement('p');result.setAttribute('role','status');f.append(result);details.append(f);log.append(details);
    let pending=false;f.addEventListener('submit',async e=>{e.preventDefault();if(pending)return;const quantity=Number(qty.value);if(!Number.isInteger(quantity)||quantity<1||quantity>999||(!front.value&&!back.value)){result.textContent='Pilih sisi cetak dan jumlah yang valid.';return;}
      pending=true;button.disabled=true;result.textContent='Menghitung…';
      try{const q=await post(cfg.estimate,{product_id:p.product_id,size:size.value,front:front.value||null,back:back.value||null,quantity});if(q.currency!=='IDR'||q.price_type!=='studio_estimate'||!Number.isSafeInteger(q.unit_price)||!Number.isSafeInteger(q.total)||q.quantity!==quantity)throw Error('invalid');result.textContent=idr(q.unit_price)+' / pcs × '+quantity+' = '+idr(q.total)+'. '+String(q.notice||'Estimasi, bukan harga checkout.');}
      catch(_){result.textContent='Estimasi tidak tersedia. Gunakan editor desain atau WhatsApp CS.';}finally{pending=false;button.disabled=false;}
    });
  };
  form.addEventListener('submit',async e=>{
    e.preventDefault();if(busy)return;const q=input.value.trim();if(!q)return;input.value='';const reviewConsent=!!(consent&&consent.checked&&!searching);if(consent)consent.checked=false;
    if(!searching){const i=cfg.faqs.findIndex(x=>x.q.toLowerCase()===q.toLowerCase());if(i>=0&&!reviewConsent){remember(i);}else {busy=true;submit.disabled=true;try{const data=await post(cfg.knowledge,{query:q,review_consent:reviewConsent});if(data.answer){say(data.answer);if(data.source)link(data.source,data.title||'Sumber informasi');}else if(i>=0)say(cfg.faqs[i].a);else say(cfg.refusal||'Informasi belum tersedia. Silakan gunakan FAQ, Cari produk atau WhatsApp CS.');if(reviewConsent)say(data.review_saved?'Catatan evaluasi disimpan.':'Catatan evaluasi tidak disimpan.');}catch(_){if(i>=0){say(cfg.faqs[i].a);if(reviewConsent)say('Catatan evaluasi tidak disimpan.');}else say('Informasi sementara tidak tersedia. Hubungi WhatsApp CS.');}finally{busy=false;submit.disabled=false;}}return;}
    searching=false;busy=true;submit.disabled=true;
    const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),12000);
    try{
      const res=await fetch(cfg.catalog,{method:'POST',credentials:'omit',cache:'no-store',headers:{'Content-Type':'application/json'},body:JSON.stringify({query:q}),signal:controller.signal});
      if(!res.ok)throw Error('unavailable');
      const data=await res.json();if(!Array.isArray(data.products))throw Error('invalid');
      if(!data.products.length)say('Produk tidak ditemukan.');
      data.products.forEach(showProduct);
    }catch(_){say('Katalog sementara tidak tersedia. Hubungi WhatsApp CS.');}
    finally{clearTimeout(timer);busy=false;submit.disabled=false;}
  });
  launch.hidden=false;const fallback=root.querySelector('.sa-fallback');if(fallback)fallback.hidden=true;
})();
