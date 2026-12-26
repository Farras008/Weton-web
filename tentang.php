<?php
declare(strict_types=1);

/** Tentang: kitab yang menjadi dasar, yang kami ambil darinya, dan yang kami tambahkan sendiri. */
require_once __DIR__ . '/lib/PaymentService.php';
require __DIR__ . '/templates/hasil/alat.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tentang Weton Online dan Kitab Primbon Betaljemur Adammakna</title>
    <meta name="description" content="Weton Online membaca weton, jodoh, dan hari baik berdasarkan Kitab Primbon Betaljemur Adammakna, lalu menjelaskannya dengan bahasa yang mudah dipahami.">
    <link rel="canonical" href="https://weton.online/tentang.php">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6150985802567042" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="/assets/css/halaman.css?v=<?= filemtime(__DIR__ . '/assets/css/halaman.css') ?>">
    <script defer src="/assets/js/script.js"></script>
    <?php $bagikan = ['judul' => 'Tentang Weton Online dan Kitab Primbon Betaljemur Adammakna', 'isi' => 'Weton Online membaca weton, jodoh, dan hari baik berdasarkan Kitab Primbon Betaljemur Adammakna, lalu menjelaskannya dengan bahasa yang mudah dipahami.', 'alamat' => 'https://weton.online/tentang.php', 'gambar' => 'weton']; require __DIR__ . '/templates/kepala.php'; ?>
</head>
<body><main class="site-shell"><header class="site-header"><a class="brand" href="/"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/cek-weton.php">Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php" aria-current="page">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>
<?php
$rupiah = static fn(int $n): string => 'Rp' . number_format($n, 0, ',', '.');
// Nomor di sini sama dengan nomor yang dipakai tabel perhitungan di folder lib.
$isiKitab = [
    ['matahari', '1, 97, dan 99', 'Hari dan pasaran', 'Neptu, lambang, warna, dan arah tiap hari dan pasaran.'],
    ['hati', '100, 101, 105, 109, dan 110', 'Watak kelahiran', 'Watak menurut hari, pasaran, neptu, dan tanggal Jawa.'],
    ['kalender', '102, 103, dan 307', 'Bulan dan mangsa', 'Bacaan bulan Jawa serta pranata mangsa saat kamu lahir.'],
    ['pohon', '104, 106, dan 107', 'Perlambang hidup', 'Tiga perlambang yang dihitung dari neptu kelahiran.'],
    ['palu', '91, 92, dan 314', 'Pekerjaan', 'Bidang yang dinilai sejalan dengan kelahiranmu.'],
    ['padi', '94, 95, dan 96', 'Umur dan rezeki', 'Lintasan dua belas tahunan dan Pal Srigati.'],
    ['bintang', '117', 'Perbintangan', 'Bintang kelahiran, penolong, dan lawannya.'],
    ['wuku', '118', 'Wuku', 'Watak dan lambang dari tiga puluh wuku.'],
    ['dua', '15, 16, 17, 22, 23, 24, dan 25', 'Kecocokan jodoh', 'Tujuh cara mempertemukan dua kelahiran.'],
    ['jam', '9, 10, 14, 33, 35, dan 165', 'Hari dan jam baik', 'Hari yang dipilih, hari yang dihindari, dan jam akad.'],
];
?>
<article class="hl">
    <header class="hl-muka hl-muka-kitab">
        <div>
            <h1>Dasarnya kitab, <em>bahasanya hari ini</em></h1>
            <p>Weton Online membaca weton dari Kitab Primbon Betaljemur Adammakna, buku pegangan yang sudah lama dipakai keluarga Jawa. Kami menghitungnya untukmu, lalu menjelaskannya dengan bahasa yang mudah dipahami.</p>
            <nav class="hl-lompat" aria-label="Daftar isi"><a href="#kitab">Tentang kitabnya</a><a href="#isi">Yang kami ambil</a><a href="#tambahan">Yang kami tambahkan</a><a href="#cara-kerja">Cara menghitung</a><a href="#prinsip">Prinsip kami</a></nav>
        </div>
        <?php require __DIR__ . '/templates/halaman/kitab.php'; ?>
    </header>

    <section class="hl-kertas" id="kitab" aria-labelledby="kitab-judul">
        <h2 id="kitab-judul">Mengenal Betaljemur Adammakna</h2>
        <p>Kitab ini menghimpun berbagai primbon peninggalan zaman dulu ke dalam satu buku. Katalog Perpustakaan DIY mencatat Kanjeng Pangeran Harya Tjakraningrat sebagai penulisnya, R. Soemodidjojo sebagai penyadur, dan Soemodidjojo Mahadewa di Yogyakarta sebagai penerbitnya. Isinya disusun per nomor, dari neptu hari sampai cara memilih waktu pernikahan.</p>
        <p>Namanya datang dari dunia cerita. Serat Menak Sarehas mengisahkan asal-usul kitab Betal Jemur Adam Makna, tempat berbagai pengetahuan dan tafsir ramalan dihimpun. Orang Jawa lalu memakai nama itu untuk sebuah buku primbon. Penelitian di Universitas Negeri Surabaya mencatat buku ini sudah mencapai 55 edisi pada tahun 2005 dan masih dipakai masyarakat.</p>
        <dl class="hl-fakta">
            <div><dt>Penulis dalam katalog</dt><dd>K.P.H. Tjakraningrat</dd></div>
            <div><dt>Penyadur</dt><dd>R. Soemodidjojo</dd></div>
            <div><dt>Penerbit</dt><dd>Soemodidjojo Mahadewa, Yogyakarta</dd></div>
        </dl>
        <p class="hl-rujukan">Rujukan: <a href="https://balaiyanpus.jogjaprov.go.id/opac/detail-opac?id=24896" rel="noopener">katalog Perpustakaan DIY</a>, <a href="https://ejournal.unesa.ac.id/index.php/baradha/article/download/3421/6074/5711" rel="noopener">jurnal Baradha Unesa</a>, dan <a href="https://jurnal.isi-ska.ac.id/index.php/acintya/article/download/4322/3248/12693" rel="noopener">jurnal Acintya ISI Surakarta</a>.</p>
    </section>

    <section class="hl-gelap" id="isi" aria-labelledby="isi-judul">
        <h2 id="isi-judul">Nomor kitab yang kami pakai</h2>
        <p>Kalau punya bukunya di rumah, kamu bisa mencocokkan bacaan kami lewat nomor-nomor ini. Beberapa bab di hasil lengkap juga mencantumkan nomor asalnya.</p>
        <ul class="hl-nomor"><?php foreach ($isiKitab as [$gambar, $nomor, $nama, $ket]): ?>
            <li><?= $ikon($gambar) ?><div><h3><?= $nama ?></h3><p><?= $ket ?></p><small>No. <?= $nomor ?></small></div></li><?php endforeach; ?>
        </ul>
    </section>

    <section class="hl-kertas" id="tambahan" aria-labelledby="tambahan-judul">
        <h2 id="tambahan-judul">Yang kami tambahkan sendiri</h2>
        <p>Tidak semua isi situs ini berasal dari kitab. Supaya kamu tahu batasnya, inilah bagian yang datang dari sumber lain atau dari tulisan kami.</p>
        <div class="hl-tiga">
            <article><?= $ikon('bicara') ?><h3>Penjelasannya</h3><p>Teks berlabel Petikan Primbon mengikuti isi kitab. Makna, saran, dan ceritanya kami tulis dengan bahasa sekarang. Bacaan yang keras kami lembutkan tanpa menyembunyikan peringatannya.</p></article>
            <article><?= $ikon('kalender') ?><h3>Kalendernya</h3><p>Tanggal Jawa mengikuti kurup Asapon, yang berlaku sejak 24 Maret 1936. Tanggal Hijriah memakai tabel kriteria MABIMS dan menyesuaikan hasil sidang isbat Kementerian Agama.</p></article>
            <article><?= $ikon('tunas') ?><h3>Sebagian artikelnya</h3><p>Artikel tentang adat, pranata mangsa, dan cerita rakyat juga memakai tradisi di luar kitab ini. Naskah lain kadang memberi arti yang berbeda, dan keduanya sama-sama hidup di masyarakat.</p></article>
        </div>
    </section>

    <section class="hl-kertas" id="cara-kerja" aria-labelledby="kerja-judul">
        <h2 id="kerja-judul">Dari tanggal lahir menjadi bacaan</h2>
        <ol class="hl-langkah">
            <li><h3>Kamu mengisi tanggal dan jam lahir</h3><p>Hari Jawa berganti saat matahari terbenam. Kelahiran pukul 18.00 atau sesudahnya dihitung sebagai hari berikutnya.</p></li>
            <li><h3>Kami mencari hari dan pasarannya</h3><p>Tujuh hari dan lima pasaran berputar bersama. Pertemuan keduanya disebut weton, dan jumlah nilainya disebut neptu.</p></li>
            <li><h3>Neptu dibawa ke tiap hitungan</h3><p>Ada yang dibagi tujuh, delapan, atau sembilan. Sisanya dicari dalam kitab, sesuai nomor masing-masing.</p></li>
            <li><h3>Hasilnya dirangkai menjadi satu cerita</h3><p>Kami mencari sifat yang muncul berulang kali, lalu menuliskannya sebagai benang merah yang enak dibaca.</p></li>
        </ol>
    </section>

    <section class="hl-dua" aria-label="Gratis dan berbayar">
        <article class="hl-kertas"><h2>Yang gratis</h2><ul class="hl-centang"><li>Weton, neptu, dan petikan watak bayi</li><li>Pertemuan weton dan jumlah neptu berdua</li><li>Kalender Masehi, Hijriah, dan Jawa</li><li>Semua artikel</li></ul></article>
        <article class="hl-gelap"><h2>Yang berbayar</h2><ul class="hl-centang"><li>Hasil cek weton lengkap, dua belas bab, <?= $rupiah(PaymentService::AMOUNT) ?></li><li>Hasil cek jodoh lengkap, <?= PaymentService::JODOH_BERBAYAR ? $rupiah(PaymentService::JODOH_AMOUNT) : 'sedang gratis' ?></li><li>Sekali bayar dengan QRIS, tanpa akun dan tanpa email</li></ul></article>
    </section>

    <section class="hl-kertas" id="prinsip" aria-labelledby="prinsip-judul">
        <h2 id="prinsip-judul">Cara kami memperlakukan tradisi</h2>
        <p>Primbon lahir dari zaman ketika orang membaca alam, hari, dan pengalaman untuk mengambil keputusan. Kami menyajikannya sebagai warisan budaya yang bisa dibaca, direnungkan, dan dibicarakan bersama keluarga. Hasilnya bukan klaim ilmiah dan tidak memastikan masa depan. Keputusan tentang kesehatan, keuangan, dan hubungan tetap perlu pertimbangan matang serta nasihat orang yang ahli.</p>
        <p>Setiap keluarga juga bisa punya cara membaca yang berbeda. Kalau cerita simbahmu tidak sama dengan yang tertulis di sini, simpan dua-duanya. Tradisi memang tumbuh dari banyak rumah.</p>
        <blockquote>“Ajining dhiri saka lathi.” Harga diri seseorang terlihat dari ucapannya, dan itu juga berlaku untuk cara kami menulis.</blockquote>
    </section>

    <section class="hl-ajak"><h2>Sekarang giliran wetonmu</h2><p>Isi tanggal lahir, lalu lihat roda weton berputar ke hari kelahiranmu.</p><div><a href="/cek-weton.php">Cek weton</a><a href="/cek-kecocokan-jodoh.php">Cek jodoh</a></div></section>
</article>
</main><footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav><a href="/cek-weton.php">Cek Weton</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a><a href="/kontak.php">Kontak</a></nav></footer></body></html>
