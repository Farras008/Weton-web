<?php
declare(strict_types=1);

/** Kontak dan bantuan pembayaran. */
require __DIR__ . '/templates/hasil/alat.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kontak Weton Online</title>
    <meta name="description" content="Hubungi Weton Online lewat email untuk pertanyaan tentang pembayaran, hasil lengkap, data pesanan, atau isi situs.">
    <link rel="canonical" href="https://weton.online/kontak.php">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6150985802567042" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="/assets/css/halaman.css?v=<?= filemtime(__DIR__ . '/assets/css/halaman.css') ?>">
    <script defer src="/assets/js/script.js"></script>
    <?php $bagikan = ['judul' => 'Kontak Weton Online', 'isi' => 'Hubungi Weton Online lewat email untuk pertanyaan tentang pembayaran, hasil lengkap, data pesanan, atau isi situs.', 'alamat' => 'https://weton.online/kontak.php', 'gambar' => 'weton']; require __DIR__ . '/templates/kepala.php'; ?>
</head>
<body><main class="site-shell"><header class="site-header"><a class="brand" href="/"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/cek-weton.php">Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php" aria-current="page">Kontak</a></nav></header>
<?php
$tanya = [
    ['Sudah bayar, tetapi hasilnya belum terbuka. Apa yang harus dilakukan?', 'Tetap di halaman yang sama dan tekan tombol "Saya Sudah Bayar". Status biasanya diperiksa otomatis setiap beberapa detik. Kalau belum berubah, kirim nomor pesanan dan waktu pembayarannya kepada kami.'],
    ['Di mana melihat nomor pesanan?', 'Nomor pesanan tertulis di bawah kode QRIS, di samping tulisan Order. Nomor cek weton diawali WETON dan nomor cek jodoh diawali JODOH. Ambil tangkapan layar sebelum membayar supaya mudah dicari.'],
    ['Kode QRIS sudah kedaluwarsa. Bagaimana?', 'Tutup jendelanya, lalu tekan tombol bayar sekali lagi untuk mendapat kode baru. Jangan membayar kode yang waktunya sudah habis.'],
    ['Apakah hasilnya dikirim lewat email?', 'Tidak. Hasil lengkap terbuka langsung di browser yang dipakai memesan. Simpan atau cetak halamannya selagi terbuka, karena aksesnya berakhir ketika sesi browser habis.'],
    ['Tanggal lahirnya salah ketik, padahal sudah dibayar.', 'Kirim nomor pesanan dan tanggal lahir yang benar lewat email. Kami akan memeriksa pesanannya lebih dulu.'],
];
?>
<article class="hl">
    <header class="hl-muka hl-muka-tengah">
        <h1>Ada yang bisa <em>kami bantu?</em></h1>
        <p>Tulis kepada kami soal pembayaran, hasil lengkap, data pesanan, atau isi artikel yang menurutmu perlu diperbaiki.</p>
    </header>

    <section class="hl-surat" aria-labelledby="surat-judul">
        <div>
            <h2 id="surat-judul">Kirim email</h2>
            <a class="hl-email" href="mailto:admin@weton.online">admin@weton.online</a>
            <p>Kami berupaya menjawab secepat mungkin pada hari kerja.</p>
        </div>
        <svg viewBox="0 0 260 190" fill="none" stroke-linejoin="round" aria-hidden="true"><path fill="#fffdf7" stroke="#a67c2e" stroke-width="2" d="M44 14h172v120H44Z"/><path stroke="#cdb987" stroke-width="4" stroke-linecap="round" d="M66 40h92M66 58h128M66 76h110"/><path fill="#e6c477" stroke="#8a6420" stroke-width="2" d="M14 74 130 142 246 74v106H14Z"/><path fill="#f2d99a" stroke="#8a6420" stroke-width="2" d="m14 180 92-62 24 15 24-15 92 62Z"/><circle cx="130" cy="140" r="25" fill="#7f2b38" stroke="#5a1a26" stroke-width="2"/><path stroke="#f2d590" stroke-width="2.4" d="M130 124c2 10 6 14 16 16-10 2-14 6-16 16-2-10-6-14-16-16 10-2 14-6 16-16Z"/></svg>
    </section>

    <div class="hl-dua">
        <section class="hl-kertas"><h2>Sertakan ini</h2><ul class="hl-centang"><li>Nomor pesanan, misalnya yang diawali WETON atau JODOH</li><li>Tanggal dan jam pembayaran</li><li>Tangkapan layar halaman yang bermasalah</li><li>Untuk koreksi artikel, alamat halamannya</li></ul></section>
        <section class="hl-merah"><h2>Jangan kirim ini</h2><ul class="hl-silang"><li>Kode OTP</li><li>PIN atau kata sandi</li><li>Nomor kartu dan saldo rekening</li></ul><p>Kami tidak pernah memintanya. Kalau ada yang mengaku dari Weton Online dan meminta kode tersebut, abaikan saja.</p></section>
    </div>

    <section class="hl-kertas" aria-labelledby="tanya-judul">
        <h2 id="tanya-judul">Mungkin jawabannya ada di sini</h2>
        <div class="article-faq hl-tanya"><?php foreach ($tanya as $i => [$t, $jawab]): ?><details<?= $i === 0 ? ' open' : '' ?>><summary><?= $e($t) ?></summary><p><?= $e($jawab) ?></p></details><?php endforeach; ?></div>
        <p>Cara kami menyimpan data pesanan dijelaskan di <a href="/kebijakan-privasi.php">Kebijakan Privasi</a>. Sumber hitungan yang kami pakai ada di halaman <a href="/tentang.php">Tentang</a>.</p>
    </section>
</article>
</main><footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav><a href="/cek-weton.php">Cek Weton</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a></nav></footer></body></html>
