<?php
/** Halaman induk satu weton. Memakai tampilan yang sama dengan artikel tanggal lahir. */
$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$n = BirthArticle::neptuWeton($wetonInduk);
$watak = ArtikelWatakWeton::get($wetonInduk);
[$kerja, $hubungan, $latihan] = ArtikelIndukWeton::get($wetonInduk);
$berikutnya = BirthArticle::wetonBerikutnya($wetonInduk, new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')), 6);
// Cerita pembuka tampil paling atas, sisanya setelah bacaan masa kini.
$kisah = ArtikelKisahWeton::DATA[$wetonInduk];
$tampilKisah = static function (array $bagian) use ($e): void { ?>
    <div class="weton-kisah article-page"><div class="article-body"><?php foreach ($bagian as [$judul, $blok]): ?><section><h2><?= $e($judul) ?></h2><?= implode('', array_map([ArticleData::class, 'render'], $blok)) ?></section><?php endforeach; ?></div></div>
<?php };
?>
<article class="weton-detail birth-article">
    <nav class="birth-breadcrumb" aria-label="Lokasi halaman"><a href="/">Home</a> / <a href="<?= ArticleData::listingPath() ?>">Artikel</a></nav>
    <header class="detail-intro">
        <p class="eyebrow">Weton kelahiran</p>
        <h1><?= $e(BirthArticle::judulInduk($wetonInduk)) ?></h1>
        <p><strong><?= $e($wetonInduk) ?></strong> adalah weton dengan neptu <strong><?= $n['totalNeptu'] ?></strong>. <?= $e($watak['ringkas']) ?> Halaman ini membahas wataknya, cara membacanya dalam kehidupan sekarang, dan daftar tanggal lahirnya dari tahun <?= min(BirthArticle::TAHUN_TERBIT) ?> sampai <?= max(BirthArticle::TAHUN_TERBIT) ?>.</p>
    </header>
    <?php $tampilKisah(array_slice($kisah, 0, 1)); ?>
    <div class="detail-grid">
        <section class="neptu-section" aria-labelledby="neptu-title">
            <div class="neptu-heading"><span aria-hidden="true">✦</span><div><h2 id="neptu-title">Perhitungan neptu</h2><p>Nilai dasar hari dan pasaran.</p></div></div>
            <div class="neptu-math" aria-label="<?= $n['neptuHari'] ?> ditambah <?= $n['neptuPasaran'] ?> sama dengan <?= $n['totalNeptu'] ?>">
                <div><small><?= $e($n['hari']) ?></small><strong><?= $n['neptuHari'] ?></strong></div><span aria-hidden="true">+</span>
                <div><small><?= $e($n['pasaran']) ?></small><strong><?= $n['neptuPasaran'] ?></strong></div><span aria-hidden="true">=</span>
                <div class="neptu-total"><small>Total neptu</small><strong><?= $n['totalNeptu'] ?></strong></div>
            </div>
        </section>
        <section class="kejayaan-card" aria-labelledby="berikut-title">
            <h2 id="berikut-title"><?= $e($wetonInduk) ?> berikutnya</h2>
            <p class="arah-value"><?= $e(BirthArticle::label($berikutnya[0])) ?></p>
            <p class="kejayaan-copy">Setelah itu, <?= $e($wetonInduk) ?> datang lagi setiap 35 hari:</p>
            <div class="arah-chips"><?php foreach (array_slice($berikutnya, 1) as $d): ?><span><?= $e(BirthArticle::label($d)) ?></span><?php endforeach; ?></div>
        </section>
    </div>
    <section class="watak-kelahiran-section" aria-labelledby="watak-title">
        <div class="watak-kelahiran-intro"><p class="eyebrow">Primbon Jawa No. 100</p><h2 id="watak-title">Watak <?= $e($wetonInduk) ?></h2><p>Gambaran sifat menurut hari dan pasaran kelahiran.</p></div>
        <article class="watak-kelahiran-card">
            <div class="weton-name"><p>Weton kelahiran</p><h3><?= $e($wetonInduk) ?></h3></div>
            <div class="watak-kelahiran-body"><p class="petikan-label">Inti watak</p><blockquote><?= $e($watak['ringkas']) ?></blockquote><p class="makna-label">Makna</p><?php foreach ($watak['uraian'] as $paragraf): ?><p class="watak-kelahiran-makna"><?= $e($paragraf) ?></p><?php endforeach; ?></div>
        </article>
    </section>
    <section class="watak-section" aria-labelledby="kini-title">
        <div class="watak-intro"><p class="eyebrow">Bacaan masa kini</p><h2 id="kini-title"><?= $e($wetonInduk) ?> dalam keseharian</h2><p>Pengembangan dari redaksi Weton Online berdasarkan watak di atas, bukan kutipan kitab.</p></div>
        <div class="watak-grid">
            <article class="watak-card"><p class="watak-label">Pekerjaan</p><h3>Cara bekerja</h3><p class="makna-copy"><?= $e($kerja) ?></p></article>
            <article class="watak-card"><p class="watak-label">Hubungan</p><h3>Dengan orang terdekat</h3><p class="makna-copy"><?= $e($hubungan) ?></p></article>
        </div>
        <div class="birth-prose"><p><strong>Latihan sederhana:</strong> <?= $e($latihan) ?></p></div>
    </section>
    <?php $tampilKisah(array_slice($kisah, 1)); ?>
    <section class="watak-section" aria-labelledby="tanggal-title">
        <div class="watak-intro"><p class="eyebrow">Tanggal lahir</p><h2 id="tanggal-title">Tanggal lahir <?= $e($wetonInduk) ?></h2><p>Berlaku untuk kelahiran sebelum pukul 18.00. Pilih tanggal untuk membaca artikelnya.</p></div>
        <?php foreach (BirthArticle::TAHUN_TERBIT as $tahun): ?><div class="birth-prose"><p><strong><?= $tahun ?></strong></p><ul class="birth-dates"><?php foreach (BirthArticle::tanggalWeton($wetonInduk, $tahun) as $d): ?><li><a href="<?= BirthArticle::path($d) ?>"><?= $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] ?></a></li><?php endforeach; ?></ul></div><?php endforeach; ?>
    </section>
    <section class="page-callout birth-callout"><h2>Mau pembacaan yang lebih lengkap?</h2><p>Laporan lengkap membuka arah kejayaan, perbintangan, fase rezeki per enam tahun, serta neptu pasangan yang selaras, disesuaikan dengan tanggal dan waktu lahirmu.</p><a class="text-button" href="/#hitung-weton">Hitung Weton Lengkap <span aria-hidden="true">→</span></a></section>
    <section class="watak-section" aria-labelledby="lain-title"><div class="watak-intro"><h2 id="lain-title">Weton lainnya</h2></div><nav class="birth-months" aria-label="Weton lainnya"><?php foreach (array_keys(ArtikelWatakWeton::DATA) as $w): ?><a href="<?= BirthArticle::wetonPath($w) ?>"<?= $w === $wetonInduk ? ' aria-current="page"' : '' ?>><?= $w ?></a><?php endforeach; ?></nav></section>
    <footer class="watak-kelahiran-source"><p>Sumber watak: Kitab Primbon Betaljemur Adammakna, No. 100, ditulis ulang dalam bahasa masa kini. Cerita, tradisi, dan catatan sejarah disusun redaksi dari pengetahuan umum.</p><p>Bacaan ini bagian dari tradisi Jawa untuk bahan renungan, bukan penilaian ilmiah atau kepastian tentang seseorang.</p></footer>
</article>
