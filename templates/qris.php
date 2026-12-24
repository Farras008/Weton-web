<?php /** Jendela pembayaran QRIS, dipakai pembacaan weton lengkap dan kecocokan jodoh. $qrisHarga: harga awal sebelum pesanan dibuat. */ ?>
<div class="qris-modal" data-qris-modal hidden role="dialog" aria-modal="true" aria-labelledby="qris-title"><div class="qris-modal-card"><button type="button" class="qris-close" data-qris-close aria-label="Tutup">×</button><p class="eyebrow">Pembayaran aman</p><h2 id="qris-title">Scan QRIS untuk membuka laporan</h2><div data-qris-image class="qris-image" aria-label="Kode QRIS"></div><p>Nominal <strong data-qris-amount><?= htmlspecialchars($qrisHarga, ENT_QUOTES, 'UTF-8') ?></strong></p><button type="button" class="qris-paid-button" data-qris-paid>Saya Sudah Bayar</button><p class="payment-note">Order: <span data-qris-order></span> · Berlaku <span data-qris-countdown></span></p><p data-qris-status aria-live="polite">Menunggu pembayaran…</p></div></div>
<script>
(() => {
 const form=document.querySelector('[data-kasera-payment-form]'); if(!form)return;
 const modal=document.querySelector('[data-qris-modal]'), image=document.querySelector('[data-qris-image]'), status=document.querySelector('[data-qris-status]'), close=document.querySelector('[data-qris-close]'), paidButton=document.querySelector('[data-qris-paid]'), submit=form.querySelector('button'); let poll,timer,activeOrder='',checkingPayment=false,terakhir='',habis=0;
 const dateInputs=form.querySelectorAll('[data-date-digits]');
 const limitNumeric=(input)=>{const value=input.value.replace(/\D/g,'').slice(0,Number(input.dataset.dateDigits));if(input.value!==value)input.value=value;};
 dateInputs.forEach(input=>input.addEventListener('input',()=>limitNumeric(input)));
 const validBirthDate=(day,month,year)=>{if(!/^\d{1,2}$/.test(day)||!/^\d{4}$/.test(year)||!/^\d{1,2}$/.test(month))return false;const d=Number(day),m=Number(month),y=Number(year);return y>=1900&&y<=2100&&m>=1&&m<=12&&d>=1&&d<=new Date(y,m,0).getDate();};
 // Data yang dikirim: pasangan sudah diperiksa server, kalkulator utama diperiksa di sini.
 const bacaForm=()=>{const f=new FormData(form);if(form.dataset.produk==='jodoh')return Object.fromEntries(f);const hari=String(f.get('tanggal')),bulan=String(f.get('bulan')),tahun=String(f.get('tahun')),kolom=form.querySelector('#tanggal');if(!validBirthDate(hari,bulan,tahun)){kolom.setCustomValidity('Masukkan tanggal lahir yang valid.');form.reportValidity();kolom.setCustomValidity('');return null;}if(!f.get('waktu_lahir'))return null;return{csrf:f.get('csrf'),birth_date:tahun+'-'+bulan.padStart(2,'0')+'-'+hari.padStart(2,'0'),birth_time:f.get('waktu_lahir')};};
 const stop=()=>{clearInterval(poll);clearInterval(timer)}; close.onclick=()=>{modal.hidden=true;submit.disabled=false;};
 const applyPaymentStatus=(payment)=>{if(payment.paid&&payment.resultUrl){stop();location.assign(payment.resultUrl);return true;}if(payment.status==='PENDING'){status.textContent='Pembayaran belum terdeteksi. Tunggu sebentar lalu coba lagi.';return false;}if(['EXPIRED','FAILED'].includes(payment.status)){stop();habis=0;status.textContent='Pembayaran '+payment.status.toLowerCase()+'.';return true;}status.textContent='Status pembayaran tidak dapat dikenali.';return false;};
 const fetchPaymentStatus=async(order)=>{const response=await fetch('/payment/kasera-status.php?order='+encodeURIComponent(order),{credentials:'same-origin',headers:{'Accept':'application/json'}});if(!response.ok)throw Error('Status pembayaran belum dapat diperiksa.');return response.json();};
 paidButton.addEventListener('click',async()=>{if(checkingPayment||!activeOrder)return;checkingPayment=true;paidButton.disabled=true;paidButton.setAttribute('aria-busy','true');paidButton.textContent='Memeriksa pembayaran…';status.textContent='Memeriksa pembayaran…';try{applyPaymentStatus(await fetchPaymentStatus(activeOrder));}catch(_){status.textContent='Status pembayaran belum dapat diperiksa. Coba lagi sebentar.';}finally{checkingPayment=false;paidButton.disabled=false;paidButton.removeAttribute('aria-busy');paidButton.textContent='Saya Sudah Bayar';}});
 form.addEventListener('submit',async e=>{
  e.preventDefault();const isi=bacaForm();if(!isi)return;
  // Jendela yang ditutup lalu dibuka lagi memakai QRIS yang sama selama masih berlaku.
  const kunci=JSON.stringify(isi);if(kunci===terakhir&&habis>Date.now()){modal.hidden=false;return;}
  submit.disabled=true;
  try{
   const r=await fetch('/api/kasera/create-payment',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json'},body:kunci}),data=await r.json();
   if(!r.ok||!data.success)throw Error(data.message||'Pembayaran belum dapat dibuat.');
   stop();activeOrder=data.orderId;status.textContent='Menunggu pembayaran…';modal.hidden=false;
   document.querySelector('[data-qris-order]').textContent=data.orderId;
   document.querySelector('[data-qris-amount]').textContent=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(data.amount);
   image.replaceChildren();if(!window.QRCode)throw Error('Perender QRIS belum siap. Muat ulang halaman.');
   new QRCode(image,{text:data.qrString,width:260,height:260,correctLevel:QRCode.CorrectLevel.M});
   const expiry=new Date(data.expiresAt);if(Number.isNaN(expiry.getTime()))throw Error('Waktu kedaluwarsa QRIS tidak valid.');
   terakhir=kunci;habis=expiry.getTime();
   timer=setInterval(()=>{const s=Math.max(0,Math.floor((expiry-Date.now())/1000));document.querySelector('[data-qris-countdown]').textContent=Math.floor(s/60)+':'+String(s%60).padStart(2,'0');if(!s){clearInterval(timer);status.textContent='QRIS telah kedaluwarsa.';}},1000);
   poll=setInterval(async()=>{try{applyPaymentStatus(await fetchPaymentStatus(activeOrder));}catch(_){status.textContent='Koneksi terputus; kami tetap memeriksa pembayaran.';}},2500);
  }catch(err){alert(err.message||'Pembayaran belum dapat dibuat.');submit.disabled=false;}
 });
})();
</script>
