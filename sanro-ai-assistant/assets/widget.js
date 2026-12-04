(() => {
  'use strict';
  const root=document.getElementById('sanro-ai-widget'), cfg=window.SANRO_AI_PUBLIC;
  if(!root||!cfg) return;
  const visualViewport=window.visualViewport;
  if(visualViewport&&typeof visualViewport.addEventListener==='function'&&root.style&&typeof root.style.setProperty==='function'){
    const syncVisibleViewport=()=>{const height=Number(visualViewport.height),top=Number(visualViewport.offsetTop);if(Number.isFinite(height)&&height>0)root.style.setProperty('--sa-visible-height',`${Math.round(height)}px`);if(Number.isFinite(top)&&top>=0)root.style.setProperty('--sa-visible-top',`${Math.round(top)}px`);const focused=document.activeElement;if(focused?.closest?.('.sa-content')&&root.contains(focused)&&typeof focused.scrollIntoView==='function')focused.scrollIntoView({block:'nearest',inline:'nearest'});};
    syncVisibleViewport();visualViewport.addEventListener('resize',syncVisibleViewport);visualViewport.addEventListener('scroll',syncVisibleViewport);
  }
  const browserLanguage=typeof navigator!=='undefined'&&typeof navigator.language==='string'?navigator.language:'';
  const language=cfg.language==='auto'?(/^en(?:-|$)/i.test(browserLanguage)?'en':'id'):(cfg.language==='en'?'en':'id');
  const t=(id,en)=>language==='en'?en:id;
  const launch=root.querySelector('.sa-launch'), panel=root.querySelector('section'), close=root.querySelector('.sa-close'), log=root.querySelector('.sa-messages'), form=root.querySelector('form'), input=form.querySelector('input'), submit=form.querySelector('button');
  root.setAttribute('lang',language);root.setAttribute('aria-label',t('Bantuan toko','Store support'));launch.setAttribute('aria-label',t('Buka bantuan','Open help'));panel.setAttribute('aria-label',t('Percakapan','Conversation'));close.setAttribute('aria-label',t('Tutup bantuan','Close help'));
  root.querySelectorAll('[data-i18n]').forEach(x=>{const words={owned:['Pesanan akun saya','My orders'],order:['Cek pesanan','Check order'],search:['Cari produk','Find products'],forget:['Hapus riwayat','Clear history'],send:['Kirim','Send'],handover:['Sertakan FAQ yang dibuka pada sesi ini dalam pesan WhatsApp (tanpa chat bebas atau data pesanan).','Include FAQs viewed this session in the WhatsApp message (no free chat or order data).'],aiConsent:['Izinkan AI memilih sumber; kata kunci yang cocok dan judul halaman publik dikirim ke provider. Pertanyaan lengkap dan data pesanan tidak dikirim. Untuk pertanyaan ini saja.','Allow AI to select a source; matched keywords and public page titles are sent to the provider. The full question and order data are not sent. For this question only.']};const pair=words[x.dataset.i18n];if(pair)x.textContent=t(pair[0],pair[1]);});
  input.placeholder=t('Tulis pertanyaan…','Ask a question…');input.setAttribute('aria-label',t('Pertanyaan atau nama produk','Question or product name'));
  const reviewCopy=root.querySelector('.sa-review-consent-copy');if(reviewCopy)reviewCopy.textContent=t(`Simpan pertanyaan umum dan jawaban ini untuk evaluasi toko selama maksimal ${cfg.reviewDays} hari. Jangan masukkan data pribadi.`,`Save this general question and its answer for store review for up to ${cfg.reviewDays} days. Do not enter personal data.`);
  let searching=false, busy=false;
  const consent=root.querySelector('.sa-review-consent');
  const aiConsent=root.querySelector('.sa-ai-consent input');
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
  root.querySelectorAll('[data-faq]').forEach(b=>b.addEventListener('click',()=>{if(aiConsent)aiConsent.checked=false;remember(Number(b.dataset.faq));}));
  root.querySelectorAll('[data-faq-question]').forEach(b=>b.addEventListener('click',()=>{if(busy)return;if(aiConsent)aiConsent.checked=false;const i=cfg.faqs.findIndex(f=>f.q.toLowerCase()===b.dataset.faqQuestion.toLowerCase());if(i>=0){searching=false;remember(i);}}));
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
  root.querySelector('.sa-forget').addEventListener('click',()=>{history=[];if(handoverConsent)handoverConsent.checked=false;root.querySelectorAll('.sa-whatsapp').forEach(a=>{if(a.dataset.baseHref){a.href=a.dataset.baseHref;delete a.dataset.baseHref;}});try{sessionStorage.removeItem(storageKey);}catch(_){}log.replaceChildren();say(t('Riwayat tampilan dan FAQ tersimpan telah dihapus.','Viewed FAQ history has been cleared.'));});
  root.querySelectorAll('[data-question]').forEach(b=>b.addEventListener('click',()=>{if(busy)return;searching=false;input.value=b.dataset.question;form.requestSubmit();}));
  root.querySelector('.sa-search').addEventListener('click',()=>{searching=true;say(t('Masukkan nama produk. Jangan masukkan data pribadi.','Enter a product name. Do not enter personal data.'));input.focus();});
  const orderStatusText=value=>({pending:t('Menunggu pembayaran','Awaiting payment'),'on-hold':t('Ditahan / menunggu konfirmasi','On hold / awaiting confirmation'),processing:t('Diproses','Processing'),completed:t('Pesanan selesai (pengiriman belum terverifikasi)','Order completed (shipment not verified)'),cancelled:t('Dibatalkan','Cancelled'),failed:t('Gagal','Failed'),refunded:t('Dikembalikan','Refunded')}[value]||t('Tidak diketahui','Unknown'));
  const trackingTime=seconds=>{const date=new Date(seconds*1000);if(!Number.isFinite(date.getTime()))return '';try{return new Intl.DateTimeFormat(language,{dateStyle:'medium',timeStyle:'short'}).format(date);}catch(_){return date.toISOString();}};
  const showOrder=data=>{
    const payment={payment_recorded:t('Pembayaran tercatat','Payment recorded'),paid_status_only:t('Status WooCommerce menunjukkan dibayar','WooCommerce status indicates paid'),not_marked_paid:t('Belum ditandai dibayar','Not marked paid'),partially_refunded:t('Dikembalikan sebagian','Partially refunded'),refunded:t('Dikembalikan','Refunded')};
    const tracking={pre_transit:t('Resi dibuat','Label created'),in_transit:t('Dalam perjalanan','In transit'),out_for_delivery:t('Sedang diantar','Out for delivery'),delivered:t('Terkirim (status tersimpan)','Delivered (cached status)'),exception:t('Pengecualian pengiriman','Delivery exception'),unknown:t('Tidak diketahui','Unknown')};
    const lines=[t('Status pesanan: ','Order status: ')+orderStatusText(data.order_status),t('Pembayaran: ','Payment: ')+(payment[data.payment_status]||t('Tidak diketahui','Unknown'))];
    if(data.shipment&&data.shipment.awb&&data.shipment.carrier){lines.push(t('Kurir: ','Carrier: ')+String(data.shipment.carrier),t('Resi: ','Tracking number: ')+String(data.shipment.awb));if(tracking[data.shipment.status])lines.push(t('Status tracking tersimpan: ','Cached tracking status: ')+tracking[data.shipment.status]);else lines.push(t('Status kurir belum terverifikasi.','Carrier status is not verified.'));if(Array.isArray(data.shipment.history))data.shipment.history.slice(0,10).forEach(event=>{if(tracking[event?.status]&&Number.isSafeInteger(event?.occurred_at)&&event.occurred_at>0){const date=trackingTime(event.occurred_at);if(date)lines.push('• '+date+' — '+tracking[event.status]);}});}
    else lines.push(t('Resi belum tersedia.','Tracking number unavailable.'));
    say(lines.join('\n'));
    if(data.shipment?.tracking_url){try{const u=new URL(data.shipment.tracking_url);if(u.protocol==='https:'&&!u.username&&!u.password){const a=document.createElement('a');a.href=u.href;a.target='_blank';a.rel='noopener noreferrer';a.textContent=t('Buka tracking kurir','Open carrier tracking');log.append(a);}}catch(_){}}
  };
  const owned=root.querySelector('.sa-owned');
  if(owned&&cfg.owned&&cfg.session){
    const box=document.createElement('form');box.hidden=true;box.className='sa-form';
    const id=document.createElement('input');id.placeholder=t('Nomor pesanan','Order number');id.setAttribute('aria-label',t('Nomor pesanan akun; pilih dari lima pesanan terbaru atau masukkan nomor','Account order number; choose from the five latest orders or enter a number'));id.inputMode='numeric';id.maxLength=16;id.required=true;id.autocomplete='off';
    const suggestions=document.createElement('datalist');suggestions.id='sa-owned-order-suggestions';id.setAttribute('list',suggestions.id);box.append(id,suggestions);
    const go=document.createElement('button');go.type='submit';go.textContent=t('Cek','Check');box.append(go);const content=root.querySelector('.sa-content');if(content)content.append(box);else form.before(box);
    let pending=false;
    owned.addEventListener('click',async()=>{if(pending)return;box.hidden=!box.hidden;id.value='';suggestions.replaceChildren();if(box.hidden)return;if(!cfg.ownedList){id.focus();return;}pending=true;go.disabled=true;
      const c=new AbortController(),timer=setTimeout(()=>c.abort(),12000);
      try{const session=new URL(cfg.session,location.href),endpoint=new URL(cfg.ownedList,location.href);if(session.origin!==location.origin||endpoint.origin!==location.origin)throw Error('origin');
        const n=await fetch(session,{method:'POST',credentials:'same-origin',cache:'no-store',body:new URLSearchParams({action:'sanro_ai_session'}),signal:c.signal});if(!n.ok)throw Error('session');const token=await n.json();if(!token.success||typeof token.data?.nonce!=='string')throw Error('session');
        const r=await fetch(endpoint,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/json','X-WP-Nonce':token.data.nonce},body:'{}',signal:c.signal});if(!r.ok)throw Error('orders');const data=await r.json();if(!Array.isArray(data.orders))throw Error('orders');
        data.orders.slice(0,5).forEach(order=>{if(!/^[1-9][0-9]{0,15}$/.test(String(order?.order_id||'')))return;const option=document.createElement('option');option.value=String(order.order_id);option.label='#'+option.value+' — '+orderStatusText(order.order_status);suggestions.append(option);});
        if(suggestions.children.length)say(t('Pilih salah satu dari lima pesanan terbaru atau masukkan nomor pesanan Anda.','Choose one of your five latest orders or enter your order number.'));
        else say(t('Tidak ada pesanan terbaru untuk ditampilkan. Anda tetap dapat memasukkan nomor pesanan sendiri.','No recent orders to show. You can still enter your order number.'));
      }catch(_){say(t('Daftar pesanan terbaru tidak tersedia. Anda tetap dapat memasukkan nomor pesanan sendiri.','Recent orders are unavailable. You can still enter your order number.'));}
      finally{clearTimeout(timer);pending=false;go.disabled=false;id.focus();}});
    box.addEventListener('submit',async e=>{e.preventDefault();if(pending||!(/^[1-9][0-9]{0,15}$/).test(id.value.trim()))return;pending=true;go.disabled=true;
      const c=new AbortController(),timer=setTimeout(()=>c.abort(),12000),order_id=id.value.trim();id.value='';
      try{const session=new URL(cfg.session,location.href),endpoint=new URL(cfg.owned,location.href);if(session.origin!==location.origin||endpoint.origin!==location.origin)throw Error('origin');
        const n=await fetch(session,{method:'POST',credentials:'same-origin',cache:'no-store',body:new URLSearchParams({action:'sanro_ai_session'}),signal:c.signal});if(!n.ok)throw Error('session');const token=await n.json();if(!token.success||typeof token.data?.nonce!=='string')throw Error('session');
        const r=await fetch(endpoint,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/json','X-WP-Nonce':token.data.nonce},body:JSON.stringify({order_id}),signal:c.signal});if(!r.ok)throw Error('order');const data=await r.json();if(!data.order_status||!data.payment_status)throw Error('order');showOrder(data);box.hidden=true;
      }catch(_){say(t('Akses pesanan tidak tersedia. Masuk ke akun pembelian atau gunakan verifikasi guest.','Order access is unavailable. Sign in or use guest verification.'));if(cfg.account)link(cfg.account,t('Akun saya','My account'));}finally{clearTimeout(timer);pending=false;go.disabled=false;}
    });
  }
  const orderButton=root.querySelector('.sa-order');
  if(orderButton&&cfg.orderStart&&cfg.orderVerify){
    const box=document.createElement('form');box.hidden=true;box.className='sa-form sa-order-form';
    const field=(label,mode,max)=>{const x=document.createElement('input');x.setAttribute('aria-label',label);x.placeholder=label;x.inputMode=mode;x.maxLength=max;x.required=true;x.autocomplete='off';box.append(x);return x;};
    const id=field(t('Nomor pesanan','Order number'),'numeric',16), identifier=field(t('Email / WhatsApp pembelian','Purchase email / WhatsApp'),'text',254), otp=field(t('Kode OTP email','Email OTP code'),'numeric',6);otp.hidden=true;otp.disabled=true;otp.autocomplete='one-time-code';
    const go=document.createElement('button');go.type='submit';go.textContent=t('Kirim kode','Send code');const changeOrder=document.createElement('button');changeOrder.type='button';changeOrder.hidden=true;changeOrder.textContent=t('Gunakan pesanan lain','Use another order');box.append(go,changeOrder);const content=root.querySelector('.sa-content');if(content)content.append(box);else form.before(box);
    let challenge='',pending=false;
    const reset=()=>{challenge='';id.value='';identifier.value='';otp.value='';id.hidden=identifier.hidden=false;id.disabled=identifier.disabled=false;otp.hidden=otp.disabled=true;go.textContent=t('Kirim kode','Send code');changeOrder.hidden=true;};
    orderButton.addEventListener('click',()=>{if(pending)return;box.hidden=!box.hidden;reset();if(!box.hidden)id.focus();});
    changeOrder.addEventListener('click',()=>{if(pending)return;reset();id.focus();});
    box.addEventListener('submit',async e=>{e.preventDefault();if(pending)return;pending=true;go.disabled=true;
      try{if(!challenge){const data=await post(cfg.orderStart,{order_id:id.value.trim(),identifier:identifier.value.trim()});challenge=data.challenge;if(typeof challenge!=='string'||!(/^[a-f0-9]{64}$/).test(challenge)){reset();throw Error('invalid');}id.value=identifier.value='';id.hidden=identifier.hidden=id.disabled=identifier.disabled=true;otp.hidden=otp.disabled=false;changeOrder.hidden=false;go.textContent=t('Verifikasi','Verify');say(t('Jika data sesuai, kode dikirim ke email pembelian. Kode berlaku 5 menit.','If the details match, a code will be sent to the purchase email. It expires in 5 minutes.'));otp.focus();}
      else {const data=await post(cfg.orderVerify,{challenge,otp:otp.value.trim()});if(!data.order_status||!data.payment_status)throw Error('invalid');showOrder(data);reset();box.hidden=true;}}
      catch(_){say(t('Verifikasi tidak berhasil. Periksa kode atau hubungi WhatsApp CS.','Verification failed. Check the code or contact WhatsApp support.'));}finally{otp.value='';pending=false;go.disabled=false;}
    });
  }
  const stockText=s=>({instock:t('Tersedia','In stock'),outofstock:t('Stok habis','Out of stock'),onbackorder:t('Pesan di muka','On backorder')}[s]||t('Stok belum tersedia','Stock unavailable'));
  const idr=n=>'Rp '+new Intl.NumberFormat('id-ID').format(n);
  const showProduct=p=>{
    say(p.name+' — '+(p.price||t('Harga belum tersedia','Price unavailable'))+' — '+stockText(p.stock));link(p.url,t('Lihat produk','View product'));
    if(Array.isArray(p.variations)&&p.variations.length){
      const details=document.createElement('details'),summary=document.createElement('summary');summary.textContent=t('Lihat variasi (maks. 20)','View variations (max. 20)');details.append(summary);
      p.variations.slice(0,20).forEach(v=>{const line=document.createElement('p');line.textContent=Object.entries(v.attributes||{}).map(([k,x])=>k.replace(/^attribute_(pa_)?/,'')+': '+(x||t('Semua','Any'))).join(', ')+' — '+(v.price||t('Harga belum tersedia','Price unavailable'))+' — '+stockText(v.stock);details.append(line);});log.append(details);
    }
    if(p.price_type!=='studio_estimate'||!cfg.estimate||!Array.isArray(p.studio_sizes)||!p.studio_sizes.length||!Number.isSafeInteger(p.product_id))return;
    const details=document.createElement('details'),summary=document.createElement('summary');summary.textContent=t('Estimasi harga custom','Custom price estimate');details.append(summary);
    const f=document.createElement('form');f.className='sa-estimate';
    const select=(label,values)=>{const l=document.createElement('label');l.textContent=label;const x=document.createElement('select');values.forEach(v=>{const o=document.createElement('option');o.value=v;o.textContent=v||t('Tidak dicetak','No print');x.append(o);});l.append(x);f.append(l);return x;};
    const size=select(t('Ukuran pakaian','Garment size'),p.studio_sizes.map(String)),front=select(t('Cetak depan','Front print'),['','A6','A5','A4','A3','A3+']),back=select(t('Cetak belakang','Back print'),['','A6','A5','A4','A3','A3+']);front.value='A5';
    const label=document.createElement('label');label.textContent=t('Jumlah','Quantity');const qty=document.createElement('input');qty.type='number';qty.min='1';qty.max='999';qty.step='1';qty.value='1';qty.required=true;label.append(qty);f.append(label);
    const button=document.createElement('button');button.type='submit';button.textContent=t('Hitung estimasi','Calculate estimate');f.append(button);
    const result=document.createElement('p');result.setAttribute('role','status');f.append(result);details.append(f);log.append(details);
    let pending=false;f.addEventListener('submit',async e=>{e.preventDefault();if(pending)return;const quantity=Number(qty.value);if(!Number.isInteger(quantity)||quantity<1||quantity>999||(!front.value&&!back.value)){result.textContent=t('Pilih sisi cetak dan jumlah yang valid.','Choose a print side and a valid quantity.');return;}
      pending=true;button.disabled=true;result.textContent=t('Menghitung…','Calculating…');
      try{const q=await post(cfg.estimate,{product_id:p.product_id,size:size.value,front:front.value||null,back:back.value||null,quantity});if(q.currency!=='IDR'||q.price_type!=='studio_estimate'||!Number.isSafeInteger(q.unit_price)||!Number.isSafeInteger(q.total)||q.quantity!==quantity)throw Error('invalid');result.textContent=idr(q.unit_price)+' / pcs × '+quantity+' = '+idr(q.total)+'. '+t('Estimasi SANRO Studio, bukan harga checkout; desain, warna, stok, diskon, dan ongkir belum divalidasi.','SANRO Studio estimate, not checkout price; design, color, stock, discounts, and shipping are not validated.');}
      catch(_){result.textContent=t('Estimasi tidak tersedia. Gunakan editor desain atau WhatsApp CS.','Estimate unavailable. Use the design editor or contact WhatsApp support.');}finally{pending=false;button.disabled=false;}
    });
  };
  form.addEventListener('submit',async e=>{
    e.preventDefault();if(busy)return;const q=input.value.trim();if(!q)return;input.value='';const reviewConsent=!!(consent&&consent.checked&&!searching);if(consent)consent.checked=false;
    if(!searching){const i=cfg.faqs.findIndex(x=>x.q.toLowerCase()===q.toLowerCase());if(i>=0&&!reviewConsent){if(aiConsent)aiConsent.checked=false;remember(i);}else {busy=true;submit.disabled=true;try{const data=await post(cfg.knowledge,{query:q,review_consent:reviewConsent,ai_consent:aiConsent?.checked===true});if(data.answer){say(data.answer);if(data.source)link(data.source,data.title||t('Sumber informasi','Information source'));}else if(i>=0)say(cfg.faqs[i].a);else say(cfg.refusal_custom?cfg.refusal:t('Informasi belum tersedia dalam sumber toko. Hubungi WhatsApp CS.','This information is not available in our store sources. Contact WhatsApp support.'));if(reviewConsent)say(data.review_saved?t('Catatan evaluasi disimpan.','Review note saved.'):t('Catatan evaluasi tidak disimpan.','Review note was not saved.'));}catch(_){if(i>=0){say(cfg.faqs[i].a);if(reviewConsent)say(t('Catatan evaluasi tidak disimpan.','Review note was not saved.'));}else say(t('Informasi sementara tidak tersedia. Hubungi WhatsApp CS.','Information is temporarily unavailable. Contact WhatsApp support.'));}finally{busy=false;submit.disabled=false;if(aiConsent)aiConsent.checked=false;}}return;}
    searching=false;busy=true;submit.disabled=true;
    const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),12000);
    try{
      const res=await fetch(cfg.catalog,{method:'POST',credentials:'omit',cache:'no-store',headers:{'Content-Type':'application/json'},body:JSON.stringify({query:q}),signal:controller.signal});
      if(!res.ok)throw Error('unavailable');
      const data=await res.json();if(!Array.isArray(data.products))throw Error('invalid');
      if(!data.products.length)say(t('Produk tidak ditemukan.','No products found.'));
      data.products.forEach(showProduct);
    }catch(_){say(t('Katalog sementara tidak tersedia. Hubungi WhatsApp CS.','Catalog is temporarily unavailable. Contact WhatsApp support.'));}
    finally{clearTimeout(timer);busy=false;submit.disabled=false;}
  });
  launch.hidden=false;const fallback=root.querySelector('.sa-fallback');if(fallback)fallback.hidden=true;
})();
