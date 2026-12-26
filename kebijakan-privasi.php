<?php
declare(strict_types=1);

/** Kebijakan privasi. Isi tabel data harus sama dengan yang disimpan lib/PaymentService.php dan dikirim lib/KaseraPayService.php. */
require __DIR__ . '/templates/hasil/alat.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kebijakan Privasi | Weton Online</title>
    <meta name="description" content="Kebijakan Privasi Weton Online: data kelahiran dan pesanan apa yang disimpan, siapa yang memprosesnya, dan cara meminta penghapusan.">
    <link rel="canonical" href="https://weton.online/kebijakan-privasi.php">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6150985802567042" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="/assets/css/halaman.css?v=<?= filemtime(__DIR__ . '/assets/css/halaman.css') ?>">
    <script defer src="/assets/js/script.js"></script>
    <?php $bagikan = ['judul' => 'Kebijakan Privasi', 'isi' => 'Kebijakan Privasi Weton Online: data kelahiran dan pesanan apa yang disimpan, siapa yang memprosesnya, dan cara meminta penghapusan.', 'alamat' => 'https://weton.online/kebijakan-privasi.php', 'gambar' => 'weton']; require __DIR__ . '/templates/kepala.php'; ?>
</head>
<body><main class="site-shell"><header class="site-header"><a class="brand" href="/"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/cek-weton.php">Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php" aria-current="page">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>
<article class="hl">
    <header class="hl-muka hl-muka-tengah">
        <h1>Kebijakan <em>privasi</em></h1>
        <p>Tanggal lahir adalah hal pribadi. Halaman ini menjelaskan data apa yang kami simpan, untuk apa, dan apa yang bisa kamu minta.</p>
        <p class="hl-tanggal">Terakhir diperbarui 26 Desember 2026</p>
    </header>

    <ul class="hl-ringkas" aria-label="Ringkasan kebijakan">
        <li><?= $ikon('bicara') ?><h2>Tanpa akun dan email</h2><p>Formulir perhitungan tidak meminta nama, email, atau nomor telepon.</p></li>
        <li><?= $ikon('mata') ?><h2>Pratinjau tidak disimpan</h2><p>Hitungan gratis tidak masuk ke basis data pesanan kami.</p></li>
        <li><?= $ikon('koin') ?><h2>Tidak dijual</h2><p>Data kelahiran dan transaksi tidak kami jual untuk pemasaran pihak lain.</p></li>
        <li><?= $ikon('angin') ?><h2>Bisa minta dihapus</h2><p>Kirim nomor pesananmu, dan kami periksa permintaannya.</p></li>
    </ul>

    <div class="hl-kertas hl-naskah">
        <nav class="hl-isi" aria-label="Daftar isi"><p>Isi halaman</p><ol><li><a href="#lingkup">Ruang lingkup</a></li><li><a href="#data">Data yang kami proses</a></li><li><a href="#tujuan">Untuk apa datanya</a></li><li><a href="#pihak-ketiga">Pembayaran dan pihak ketiga</a></li><li><a href="#keamanan">Keamanan</a></li><li><a href="#penyimpanan">Penyimpanan dan penghapusan</a></li><li><a href="#cookie">Cookie dan iklan</a></li><li><a href="#statistik">Statistik kunjungan</a></li><li><a href="#hak">Pilihanmu</a></li><li><a href="#perubahan">Perubahan kebijakan</a></li></ol></nav>
        <div>
        <section id="lingkup"><h2>Ruang lingkup</h2><p>Kebijakan ini berlaku untuk seluruh situs Weton Online: cek weton, cek jodoh, kalender, artikel, pembelian hasil lengkap, dan pesan yang kamu kirim lewat halaman kontak. Dengan memakai layanan ini, kamu memahami bahwa kami memproses data yang diperlukan untuk menjalankannya.</p><p>Situs lain yang kamu buka dari tautan di sini punya kebijakannya sendiri. Sebaiknya baca juga kebijakan mereka.</p></section>
        <section id="data"><h2>Data yang kami proses</h2>
            <div class="hl-data">
                <article><h3>Data kelahiran</h3><p>Tanggal lahir dan pilihan jam lahir, siang atau malam. Pada cek jodoh, data pasanganmu juga ikut diproses.</p><dl><dt>Disimpan</dt><dd>Saat kamu menekan tombol bayar</dd></dl></article>
                <article><h3>Hasil hitungan dasar</h3><p>Weton dan neptu yang dihitung dari data kelahiran itu.</p><dl><dt>Disimpan</dt><dd>Bersama pesanan</dd></dl></article>
                <article><h3>Data pesanan</h3><p>Nomor pesanan, nominal, status, waktu pembayaran, dan nomor transaksi dari penyedia QRIS.</p><dl><dt>Disimpan</dt><dd>Bersama pesanan</dd></dl></article>
                <article><h3>Kunci akses hasil</h3><p>Kode acak yang membuktikan bahwa hasil dibuka dari browser yang memesan. Di basis data kami hanya menyimpan bentuk teracaknya.</p><dl><dt>Disimpan</dt><dd>Di sesi dan bersama pesanan</dd></dl></article>
                <article><h3>Statistik kunjungan</h3><p>Halaman yang dibuka dan langkah yang ditempuh, misalnya menekan tombol bayar. Isi formulirmu tidak ikut dicatat.</p><dl><dt>Disimpan</dt><dd>Tanpa nama dan tanpa alamat IP</dd></dl></article>
            </div>
            <p>Pratinjau gratis dihitung saat itu juga dan tidak kami simpan di basis data. Data baru disimpan ketika kamu menekan tombol bayar, termasuk kalau pembayarannya kemudian batal. Kami tidak meminta atau menyimpan kata sandi, PIN, kode OTP, dan nomor kartu.</p>
            <p>Kalau kamu mengisi tanggal lahir orang lain, pastikan ia tidak keberatan.</p></section>
        <section id="tujuan"><h2>Untuk apa datanya</h2><p>Data kelahiran dipakai untuk menghitung bacaan yang kamu minta. Data pesanan dipakai untuk mencocokkan pembayaran, membuka hasil lengkap di situs ini, menjawab pertanyaanmu, dan mencegah penyalahgunaan. Kami tidak menjual data kelahiran atau data transaksi kepada pihak lain untuk pemasaran mereka.</p></section>
        <section id="pihak-ketiga"><h2>Pembayaran dan pihak ketiga</h2><p>Pembayaran QRIS diproses oleh Kasera Pay. Untuk membuat kode QRIS, kami mengirim nominal, nama produk, dan nomor pesanan. Data kelahiranmu tidak ikut dikirim. Kasera Pay dan aplikasi pembayaranmu memproses transaksi menurut kebijakan mereka sendiri.</p><p>Beberapa halaman memuat iklan Google AdSense. Halaman pembayaran juga mengambil kode pembuat gambar QRIS dari cdnjs, dan huruf di situs ini dimuat dari Google Fonts. Layanan seperti ini dapat menerima alamat IP serta informasi browser saat berkasnya dimuat.</p></section>
        <section id="keamanan"><h2>Keamanan</h2><p>Kami memakai pengamanan yang wajar untuk membatasi akses ke data pesanan. Status pembayaran ditentukan lewat pemberitahuan bertanda tangan dari penyedia pembayaran dan pemeriksaan di server, tidak dari informasi yang dikirim browser. Kredensial basis data dan pembayaran disimpan di server dan tidak ditampilkan di situs.</p><p>Jangan mengirim kata sandi, kode OTP, PIN, atau informasi pembayaran sensitif lewat email kepada kami.</p></section>
        <section id="penyimpanan"><h2>Penyimpanan dan penghapusan</h2><p>Data pesanan disimpan selama diperlukan untuk mengelola transaksi, menampilkan hasil, menjawab pertanyaan, mencegah penyalahgunaan, serta memenuhi kewajiban administratif atau hukum. Lamanya bisa berbeda menurut kebutuhan itu.</p><p>Kamu bisa meminta informasi atau penghapusan data pesanan dengan menyebutkan nomor pesanannya. Kami akan memeriksa permintaan secara wajar sebelum memprosesnya. Sebagian data mungkin tetap disimpan kalau diwajibkan hukum atau diperlukan untuk pencatatan transaksi yang sah.</p></section>
        <section id="cookie"><h2>Cookie dan iklan</h2><p>Kami memakai cookie sesi untuk menjaga keamanan formulir dan mengenali browser yang berhak membuka hasil lengkap. Kalau cookie ini dihapus atau sesinya berakhir, hasil tidak bisa dibuka lagi dari browser itu.</p><p>Google dan mitranya dapat memakai cookie untuk menayangkan dan mengukur iklan. Kamu bisa mengatur personalisasi iklan di <a href="https://adssettings.google.com/" rel="noopener">Setelan Iklan Google</a>, dan menghapus cookie lewat pengaturan browser. Menonaktifkan cookie tertentu dapat mengganggu pembayaran dan pembukaan hasil.</p></section>
        <section id="statistik"><h2>Statistik kunjungan</h2><p>Kami menghitung pengunjung dengan alat buatan sendiri, tanpa cookie dan tanpa mengirim datanya ke pihak lain. Alamat IP dan jenis browser hanya dipakai sesaat untuk membuat kode acak, supaya satu orang tidak terhitung berkali-kali pada hari yang sama. Kode itu berganti setiap hari, dan alamat IP aslinya tidak kami simpan dalam statistik.</p><p>Setelah hari berganti, catatannya diringkas menjadi jumlah saja, misalnya berapa orang yang datang dan halaman mana yang dibuka, lalu kode acaknya dihapus.</p></section>
        <section id="hak"><h2>Pilihanmu</h2><p>Kamu bisa menanyakan data pesananmu, meminta perbaikan, atau meminta penghapusan data yang memenuhi syarat. Hubungi kami lewat halaman <a href="/kontak.php">Kontak</a>. Kami berupaya menjawab pada hari kerja.</p></section>
        <section id="perubahan"><h2>Perubahan kebijakan</h2><p>Kebijakan ini dapat diperbarui ketika layanan, teknologi, atau kewajiban kami berubah. Tanggal di bagian atas halaman menunjukkan versi terbarunya, jadi sesekali bacalah lagi.</p></section>
        </div>
    </div>

    <section class="hl-ajak"><h2>Ada yang ingin ditanyakan?</h2><p>Tanyakan apa saja tentang data atau pesananmu. Siapkan nomor pesanan kalau ada.</p><div><a href="/kontak.php">Buka halaman kontak</a></div></section>
</article>
</main><footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav><a href="/cek-weton.php">Cek Weton</a><a href="/tentang.php">Tentang</a><a href="/kontak.php">Kontak</a></nav></footer></body></html>
