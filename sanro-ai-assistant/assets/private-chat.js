(() => {
  'use strict';
  const root=document.querySelector('#sanro-ai-widget.sa-private'),cfg=window.SANRO_AI_PRIVATE;
  if(!root||!cfg)return;
  const form=root.querySelector('#sa-private-form'),input=root.querySelector('#sa-private-query'),log=root.querySelector('.sa-messages'),consent=root.querySelector('#sa-private-consent'),notice=root.querySelector('#sa-private-notice');
  const greeting=log.firstElementChild.textContent;
  let busy=false,searching=false,controller=null,generation=0;
  const say=(text,role='assistant')=>{const p=document.createElement('p');p.className='sa-'+role;p.textContent=text;log.append(p);while(log.children.length>60)log.firstElementChild.remove();log.scrollTop=log.scrollHeight;return p;};
  const link=(url,label,external=false)=>{try{const u=new URL(url,location.href);if(u.origin!==location.origin&&!(external&&u.origin==='https://wa.me'&&!u.username&&!u.password))return;const a=document.createElement('a');a.href=u.href;a.textContent=label;a.target='_blank';a.rel='noopener noreferrer';log.append(a);}catch(_){}};
  const send=async()=>{
    const query=input.value.trim();if(busy||!query)return;
    busy=true;form.querySelector('button').disabled=true;input.value='';say(query,'user');
    const allow=consent.checked;consent.checked=false;notice.textContent='Sandra sedang memeriksa sumber toko…';
    const epoch=++generation;controller=new AbortController();const timer=setTimeout(()=>controller?.abort(),12000);
    try{
      const endpoint=new URL(cfg.ajax,location.href);if(endpoint.origin!==location.origin)throw Error('origin');
      const data=new URLSearchParams({action:'sanro_ai_private_pilot',_ajax_nonce:cfg.nonce,query,ai_consent:allow?'1':'0',products:searching?'1':'0'});
      const r=await fetch(endpoint,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:data.toString(),signal:controller.signal});
      const j=await r.json();if(epoch!==generation)return;
      if(!r.ok||!j.success||typeof j.data?.answer!=='string')throw Error('unavailable');
      const d=j.data;say(d.answer);notice.textContent=(d.mode==='ai'?'Pilihan sumber AI · ':'Native · ')+String(d.notice||'');
      if(typeof d.source==='string')link(d.source,'Baca sumber resmi');
      if(Array.isArray(d.products))for(const p of d.products.slice(0,5)){
        const stock={instock:'Tersedia',outofstock:'Stok habis',onbackorder:'Dapat dipesan'}[p.stock]||'Status stok belum tersedia';
        say(String(p.name||'Produk')+'\n'+String(p.price||'Harga belum tersedia')+' · '+stock);if(typeof p.url==='string')link(p.url,'Lihat produk');
      }
      if(typeof d.whatsapp==='string'&&d.whatsapp)link(d.whatsapp,'Hubungi WhatsApp CS',true);
    }catch(_){if(epoch===generation){say('Maaf, chat privat belum tersedia. Muat ulang halaman atau gunakan WhatsApp CS.');notice.textContent='Belum ada jawaban AI yang terverifikasi.';}}
    finally{clearTimeout(timer);if(epoch===generation){busy=false;searching=false;form.querySelector('button').disabled=false;input.focus();}}
  };
  form.addEventListener('submit',e=>{e.preventDefault();send();});
  root.querySelectorAll('[data-question]').forEach(b=>b.addEventListener('click',()=>{if(busy)return;searching=false;consent.checked=false;input.value=b.dataset.question;send();}));
  root.querySelector('#sa-private-products').addEventListener('click',()=>{if(busy)return;searching=true;consent.checked=false;say('Silakan tulis nama produk yang ingin dicari. Harga dan stok dibaca dari WooCommerce.');input.focus();});
  root.querySelector('#sa-private-clear').addEventListener('click',()=>{generation++;controller?.abort();busy=false;searching=false;consent.checked=false;input.value='';form.querySelector('button').disabled=false;log.replaceChildren();say(greeting);notice.textContent='Percakapan pada halaman ini sudah dihapus.';});
  if(window.visualViewport){const sync=()=>root.style.setProperty('--sa-private-height',Math.max(220,Math.min(600,visualViewport.height-100))+'px');sync();visualViewport.addEventListener('resize',sync);}
})();
