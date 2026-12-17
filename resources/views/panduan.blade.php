@php
    $role = auth()->check() ? auth()->user()->role : 'masyarakat';
    $isDlh = $role === 'dlh';
    $isSupir = $role === 'supir';
    $isWarga = in_array($role, ['masyarakat', 'warga']) || !auth()->check();

    $coverDesc = $isDlh
        ? 'Buku panduan lengkap pengelolaan persampahan untuk DLH, warga, dan supir armada di Kota Palembang.'
        : ($isSupir
            ? 'Buku panduan tugas armada dan navigasi untuk supir armada di Kota Palembang.'
            : 'Buku panduan pengguna untuk warga dalam melaporkan dan memantau sampah di Kota Palembang.');

    $roleLabel = $isDlh ? 'DLH' : ($isSupir ? 'Supir Armada' : 'Warga');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buku Panduan SampahMap — {{ $roleLabel }}</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--meja:#dfe9e3;--kertas:#fff;--tinta:#17352a;--hijau:#075e45;--daun:#0a9a6a;--kuning:#f4c430}
@media(prefers-color-scheme:dark){:root{--meja:#0d1a15;--kertas:#15261f;--tinta:#e4f1ea;--daun:#3fc996}}
*{box-sizing:border-box;margin:0}
body{background:var(--meja);color:var(--tinta);font:16px/1.65 Figtree,system-ui,sans-serif;min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:16px}
h1,h2,h3{font-family:'Bricolage Grotesque',system-ui,sans-serif;line-height:1.1}
.atas{width:100%;max-width:640px;display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px}
.atas a,.atas button{color:var(--tinta);background:none;border:0;font:600 14px Figtree,sans-serif;text-decoration:none;cursor:pointer}
.atas .peran{font:600 12px Figtree,sans-serif;padding:3px 10px;border-radius:99px;background:var(--hijau);color:#fff}
.buku{width:100%;max-width:640px;background:var(--kertas);border-left:14px solid var(--hijau);border-radius:4px 18px 18px 4px;box-shadow:6px 6px 0 rgba(7,94,69,.25);overflow:hidden}
.hal{display:none;padding:32px 26px;height:520px;min-height:520px;max-height:520px;overflow-y:auto}
.hal.aktif{display:block}
h2{font-size:30px;margin-bottom:18px;color:var(--daun)}
h3{font-size:19px;margin:22px 0 8px}
p{margin-bottom:12px}
ol,ul{padding-left:20px}
li{margin-bottom:7px}
li::marker{color:var(--daun);font-weight:600}
.catatan{margin-top:20px;padding:12px 14px;border:2px dashed var(--kuning);border-radius:10px}
.sampul{background:var(--hijau);color:#fff;position:relative}
.sampul.aktif{display:flex;flex-direction:column;justify-content:flex-end}
.sampul h1{font-size:clamp(44px,13vw,76px);font-weight:800;position:relative}
.sampul p{position:relative;max-width:32ch;margin-top:10px}
.sampul svg{position:absolute;inset:0;width:100%;height:100%}
.isi button{display:flex;width:100%;gap:10px;align-items:baseline;background:none;border:0;color:inherit;font:600 17px Figtree,sans-serif;padding:10px 0;cursor:pointer;text-align:left}
.isi span{flex:1;border-bottom:2px dotted var(--daun)}
.rute{width:100%;max-width:640px;margin:22px 0 8px;display:flex;justify-content:space-between;position:relative}
.rute::before{content:"";position:absolute;left:0;right:0;top:9px;border-top:3px dashed var(--daun)}
.rute button{width:20px;height:20px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid var(--daun);background:var(--kertas);position:relative;cursor:pointer}
.rute button.aktif{background:var(--kuning);border-color:var(--hijau);transform:rotate(-45deg) scale(1.35)}
.nav{width:100%;max-width:640px;display:flex;justify-content:space-between;align-items:center;margin-top:10px}
.nav button{background:var(--hijau);color:#fff;border:0;border-radius:99px;padding:11px 22px;font:600 15px Figtree,sans-serif;cursor:pointer}
.nav button:disabled{opacity:.35;cursor:default}
button:focus-visible,a:focus-visible{outline:3px solid var(--kuning);outline-offset:2px}
@media print{
  @page{margin:0}
  body{background:#fff;color:#000;padding:0;display:block}
  .atas,.rute,.nav{display:none}
  .buku{max-width:none;width:100%;box-shadow:none;border:0;border-radius:0}
  .hal,.sampul.aktif{display:block!important;min-height:0;height:auto!important;max-height:none!important;overflow:visible!important;break-after:page;page-break-after:always}
  .hal:last-child{break-after:auto;page-break-after:auto}
  .sampul{min-height:100vh;-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
</head>
<body>
<div class="atas">
  <a href="/">← Kembali ke aplikasi</a>
  <span class="peran">Panduan {{ $roleLabel }}</span>
  <button onclick="window.print()" title="Pilih 'Simpan sebagai PDF' pada dialog cetak">🖨️ Cetak / Unduh PDF</button>
</div>
<main class="buku">

<section class="hal sampul" data-judul="Sampul">
<svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true" fill="none">
<g stroke="#fff" stroke-opacity=".14" stroke-width="2"><path d="M-20 80C90 40 160 150 420 90M-20 160C120 130 200 230 420 170M90-20C60 160 180 260 130 520M290-20C250 140 350 300 300 520"/></g>
<path d="M50 260C120 250 110 150 200 160S250 60 330 70" stroke="#f4c430" stroke-width="6" stroke-dasharray="12 10" stroke-linecap="round"/>
<g fill="#f4c430"><circle cx="50" cy="260" r="11"/><circle cx="200" cy="160" r="11"/><circle cx="330" cy="70" r="15"/></g>
</svg>
<h1>Sampah<br>Map</h1>
<p>{{ $coverDesc }}</p>
</section>

<section class="hal isi" data-judul="Daftar isi">
<h2>Daftar isi</h2>
<div id="daftar"></div>
</section>

<section class="hal" data-judul="Mulai di sini">
<h2>Mulai di sini</h2>
<p>SampahMap membantu Anda melihat lokasi persampahan, melaporkan sampah, dan memantau tindak lanjutnya.</p>
<ol><li>Sambungkan perangkat ke internet.</li><li>Aktifkan GPS dan izinkan akses lokasi.</li><li>Masuk dengan akun Anda.</li><li>Pilih menu di samping layar.</li></ol>
<p class="catatan">Aplikasi ini masih purwarupa. Peran DLH dan supir armada dijalankan sebagai simulasi.</p>
</section>

<section class="hal" data-judul="Menjelajahi peta">
<h2>Menjelajahi peta</h2>
<h3>Mencari lokasi</h3>
<ol><li>Buka <b>Peta Sampah</b>, lalu tekan <b>Cari TPS</b>.</li><li>Ketik nama TPS, pasar, atau jalan.</li><li>Tekan <b>Cari</b> dan pilih hasilnya.</li></ol>
<h3>TPS terdekat</h3>
<p>Tekan <b>Cari TPS terdekat</b> untuk melihat lima TPS terdekat dari posisi Anda.</p>
<h3>Rute</h3>
<p>Pilih tujuan, ikuti garis rute, lalu tekan <b>Akhiri</b> setelah sampai.</p>
<p class="catatan">Jangan mengoperasikan ponsel saat berkendara. Rute belum memperhitungkan kemacetan.</p>
</section>

@if($isWarga || $isDlh)
<section class="hal" data-judul="Untuk warga">
<h2>Untuk warga</h2>
<h3>Melaporkan sampah</h3>
<ol><li>Pilih <b>Laporkan Sampah</b>.</li><li>Isi lokasi dan keterangan.</li><li>Lampirkan foto yang jelas.</li><li>Periksa, lalu kirim.</li></ol>
<h3>Memantau laporan</h3>
<p>Buka <b>Riwayat Lapor</b> untuk melihat status. Jika dibatalkan, alasannya tampil di sana. Jika sudah ditangani, buka <b>Detail</b> untuk melihat foto bukti kebersihan dari supir.</p>
</section>
@endif

@if($isDlh)
<section class="hal" data-judul="Untuk DLH">
<h2>Untuk DLH</h2>
<ol>
<li>Masuk dengan akun DLH.</li>
<li>Buka <b>Verifikasi Laporan</b> untuk memeriksa laporan, lokasi, dan fotonya.</li>
<li>Tugaskan supir dan armada pada laporan yang valid.</li>
<li>Jika laporan dibatalkan, wajib tuliskan <b>alasan pembatalan</b> yang jelas.</li>
<li>Pantau posisi armada melalui <b>Live Tracking</b>.</li>
<li>Kelola zona supir, data TPS, dan manajemen pengguna melalui menu di samping.</li>
</ol>
</section>
@endif

@if($isSupir || $isDlh)
<section class="hal" data-judul="Untuk supir">
<h2>Untuk supir armada</h2>
<ol>
<li>Masuk dengan akun supir, lalu pastikan status <b>Online</b> di header.</li>
<li>Buka <b>Tugas Rutin</b> (TPS zona) atau <b>Tugas Warga</b> (laporan warga).</li>
<li>Gunakan tombol <b>Peta</b> atau <b>Maps</b> untuk mengikuti rute menuju lokasi.</li>
<li>Setelah lokasi bersih, pilih <b>Pilih Foto</b> lalu unggah foto bukti.</li>
<li>Tekan <b>Selesai</b> untuk menuntaskan tugas, atau <b>Akhiri navigasi</b> untuk menghentikan rute.</li>
</ol>
</section>
@endif

<section class="hal" data-judul="Jika ada kendala">
<h2>Jika ada kendala</h2>
<h3>Lokasi tidak terdeteksi</h3><p>Aktifkan GPS dan izinkan lokasi pada peramban.</p>
<h3>Peta tidak muncul</h3><p>Periksa internet, lalu muat ulang halaman.</p>
<h3>Foto gagal diunggah</h3><p>Coba foto berukuran lebih kecil.</p>
<h3>Tidak bisa masuk</h3><p>Periksa kembali data akun Anda.</p>
<h3>Muncul galat 500</h3><p>Coba beberapa saat lagi. Jika berulang, hubungi pengelola.</p>
</section>
</main>

<nav class="rute" id="rute" aria-label="Halaman"></nav>
<div class="nav"><button id="mundur">Sebelumnya</button><span id="nomor" aria-live="polite"></span><button id="maju">Berikutnya</button></div>

<script>
const hal=[...document.querySelectorAll('.hal')],rute=document.getElementById('rute');
let i=0;
function buka(n){
  i=Math.max(0,Math.min(hal.length-1,n));
  hal.forEach((h,k)=>h.classList.toggle('aktif',k===i));
  [...rute.children].forEach((b,k)=>b.classList.toggle('aktif',k===i));
  document.getElementById('nomor').textContent=(i+1)+' / '+hal.length;
  document.getElementById('mundur').disabled=i===0;
  document.getElementById('maju').disabled=i===hal.length-1;
}
hal.forEach((h,k)=>{
  const b=document.createElement('button');
  b.setAttribute('aria-label',h.dataset.judul);b.title=h.dataset.judul;b.onclick=()=>buka(k);rute.appendChild(b);
  if(k>1){
    const d=document.createElement('button');
    d.innerHTML=h.dataset.judul+'<span></span>'+(k+1);d.onclick=()=>buka(k);
    document.getElementById('daftar').appendChild(d);
  }
});
document.getElementById('mundur').onclick=()=>buka(i-1);
document.getElementById('maju').onclick=()=>buka(i+1);
addEventListener('keydown',e=>{if(e.key==='ArrowRight')buka(i+1);if(e.key==='ArrowLeft')buka(i-1)});
let x=0;
addEventListener('touchstart',e=>x=e.touches[0].clientX,{passive:true});
addEventListener('touchend',e=>{const d=e.changedTouches[0].clientX-x;if(Math.abs(d)>60)buka(i+(d<0?1:-1))});
buka(0);
</script>
</body>
</html>