<?php
/** Halaman induk satu weton. Memakai tampilan yang sama dengan artikel tanggal lahir. */
require __DIR__ . '/alat-artikel.php';
require __DIR__ . '/roda.php';
$n = BirthArticle::neptuWeton($wetonInduk);
$watak = ArtikelWatakWeton::get($wetonInduk);
[$kerja, $hubungan, $latihan] = ArtikelIndukWeton::get($wetonInduk);
$hariIni = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
$berikutnya = BirthArticle::wetonBerikutnya($wetonInduk, $hariIni, 6);
// Cerita pembuka tampil paling atas; tradisi, sejarah, dan renungannya setelah bacaan masa kini.
$kisah = ArtikelKisahWeton::DATA[$wetonInduk];
$isiKisah = static fn(array $blok): string => implode('', array_map([ArticleData::class, 'render'], $blok));
$ubin = static function (DateTimeImmutable $d, string $ket) use ($e): string {
    return '<li><span>' . BirthArticle::BULAN[(int) $d->format('n')] . '</span><strong>' . $d->format('j') . '</strong><b>' . $d->format('Y') . '</b><small>' . $e($ket) . '</small></li>';
};
$artikelTerkait = static function (string $slug) use ($gambarArtikel): array {
    $a = ArticleData::find($slug);
    return [ArticleData::path($slug), $gambarArtikel($slug, $a['tema']), $a['category'], $a['title']];
};
$terkait = array_map($artikelTerkait, ['neptu-' . $n['totalNeptu'], 'watak-lahir-hari-' . strtolower($n['hari']), 'watak-lahir-pasaran-' . strtolower($n['pasaran']), 'arah-rumah-menurut-weton']);
ob_start();
$roda($n['hari'], $n['pasaran']);
$gambarRoda = '<div class="ar-roda" aria-hidden="true">' . ob_get_clean() . '<div class="ar-koin"><span>Neptu</span><strong>' . $n['totalNeptu'] . '</strong></div></div>';
?>
<article class="ar ar-weton ar-<?= strtolower($n['pasaran']) ?>">
    <?php $muka([['Artikel', ArticleData::listingPath()]], 'Weton kelahiran', BirthArticle::judulInduk($wetonInduk),
        '<strong>' . $e($wetonInduk) . '</strong> adalah weton dengan neptu <strong>' . $n['totalNeptu'] . '</strong>. ' . $e($watak['ringkas']) . ' Halaman ini membahas wataknya, cara membacanya dalam kehidupan sekarang, dan daftar tanggal lahirnya dari tahun ' . min(BirthArticle::TAHUN_TERBIT) . ' sampai ' . max(BirthArticle::TAHUN_TERBIT) . '.', 'Datang setiap 35 hari', $gambarRoda); ?>
    <div class="ar-lembar">
        <section class="ar-bagian ar-awal" aria-labelledby="cerita-title"><h2 id="cerita-title"><?= $e($kisah[0][0]) ?></h2><?= $isiKisah($kisah[0][1]) ?></section>

        <section class="ar-bagian" aria-labelledby="neptu-title">
            <h2 id="neptu-title">Perhitungan neptu</h2>
            <div class="ar-hitung" role="img" aria-label="<?= $n['neptuHari'] ?> ditambah <?= $n['neptuPasaran'] ?> sama dengan <?= $n['totalNeptu'] ?>">
                <div><?= $ikon($gambarHari[$n['hari']]) ?><small><?= $e($n['hari']) ?></small><strong><?= $n['neptuHari'] ?></strong></div><i>+</i>
                <div><?= $ikon('wuku') ?><small><?= $e($n['pasaran']) ?></small><strong><?= $n['neptuPasaran'] ?></strong></div><i>=</i>
                <div class="ar-koin"><span>Neptu</span><strong><?= $n['totalNeptu'] ?></strong></div>
            </div>
        </section>

        <section class="ar-bagian" aria-labelledby="watak-title">
            <h2 id="watak-title">Watak <?= $e($wetonInduk) ?></h2>
            <div class="ar-kartu"><section class="ar-sisi ar-sisi-besar"><header><?= $ikon($gambarHari[$n['hari']]) ?><p>Weton kelahiran</p><h3><?= $e($wetonInduk) ?></h3><small>Primbon Jawa No. 100</small></header><div><blockquote><?= $e($watak['ringkas']) ?></blockquote><?php foreach ($watak['uraian'] as $paragraf): ?><p><?= $e($paragraf) ?></p><?php endforeach; ?></div></section></div>
        </section>

        <section class="ar-bagian" aria-labelledby="kini-title">
            <h2 id="kini-title"><?= $e($wetonInduk) ?> dalam keseharian</h2>
            <p>Pengembangan dari redaksi Weton Online berdasarkan watak di atas, bukan kutipan kitab.</p>
            <div class="ar-dua">
                <article><header><?= $ikon('palu') ?><h3>Cara bekerja</h3></header><p><?= $e($kerja) ?></p></article>
                <article><header><?= $ikon('hati') ?><h3>Dengan orang terdekat</h3></header><p><?= $e($hubungan) ?></p></article>
            </div>
            <div class="ar-latihan"><?= $ikon('lampu') ?><p><strong>Latihan sederhana</strong><?= $e($latihan) ?></p></div>
        </section>

        <div class="ar-kartu"><?php foreach ([1 => ['padi', 'Lambang dan tradisi'], ['kalender', 'Catatan sejarah']] as $i => [$gambar, $jenis]): ?>

            <section class="ar-sisi ar-sisi-besar ar-kisah" aria-labelledby="kisah-<?= $i ?>"><header><?= $ikon($gambar) ?><p><?= $jenis ?></p><h2 id="kisah-<?= $i ?>"><?= $e($kisah[$i][0]) ?></h2></header><div><?= $isiKisah($kisah[$i][1]) ?></div></section><?php endforeach; ?>

        </div>
        <section class="ar-renungan" aria-labelledby="kisah-3"><?= $ikon('hati') ?><h2 id="kisah-3"><?= $e($kisah[3][0]) ?></h2><?= $isiKisah($kisah[3][1]) ?></section>

        <section class="ar-bagian" aria-labelledby="berikut-title">
            <h2 id="berikut-title"><?= $e($wetonInduk) ?> berikutnya</h2>
            <p>Weton yang sama datang lagi setiap 35 hari. Ini enam tanggal terdekatnya.</p>
            <ul class="ar-ubin ar-ubin-enam"><?php foreach ($berikutnya as $d) echo $ubin($d, ($jarak = (int) round((strtotime($d->format('Y-m-d')) - strtotime($hariIni->format('Y-m-d'))) / 86400)) === 0 ? 'Hari ini' : $jarak . ' hari lagi'); ?></ul>
        </section>

        <section class="ar-bagian" aria-labelledby="tanggal-title">
            <h2 id="tanggal-title">Tanggal lahir <?= $e($wetonInduk) ?></h2>
            <p>Berlaku untuk kelahiran sebelum pukul 18.00. Pilih tahun, lalu tekan tanggalnya untuk membaca artikelnya.</p>
            <div class="ar-tahun"><?php foreach (BirthArticle::TAHUN_TERBIT as $i => $tahun): $lahir = BirthArticle::tanggalWeton($wetonInduk, $tahun); ?><details name="tahun-lahir"<?= $i === 0 ? ' open' : '' ?>><summary><strong><?= $tahun ?></strong><small><?= count($lahir) ?> tanggal</small></summary><ul class="ar-tanggal"><?php foreach ($lahir as $d): ?><li><a href="<?= BirthArticle::path($d) ?>"><?= $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] ?></a></li><?php endforeach; ?></ul></details><?php endforeach; ?></div>
        </section>

        <section class="ar-bagian" aria-labelledby="lain-title">
            <h2 id="lain-title">Weton lainnya</h2>
            <nav class="ar-weton-lain" aria-label="Weton lainnya"><?php foreach ($gambarHari as $hari => $gambar): ?><section<?= $hari === $n['hari'] ? ' class="ar-ini"' : '' ?>><h3><?= $ikon($gambar) . $hari ?></h3><div><?php foreach (['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'] as $p): $w = "$hari $p"; ?><a href="<?= BirthArticle::wetonPath($w) ?>"<?= $w === $wetonInduk ? ' aria-current="page"' : '' ?>><span class="sr-only"><?= $hari ?> </span><?= $p ?><small><span class="sr-only"> neptu </span><?= BirthArticle::neptuWeton($w)['totalNeptu'] ?></small></a><?php endforeach; ?></div></section><?php endforeach; ?></nav>
        </section>
        <footer class="ar-catatan"><p>Sumber watak: Kitab Primbon Betaljemur Adammakna, No. 100, ditulis ulang dalam bahasa masa kini. Cerita, tradisi, dan catatan sejarah disusun redaksi dari pengetahuan umum. Bacaan ini bagian dari tradisi Jawa untuk bahan renungan, bukan penilaian ilmiah atau kepastian tentang seseorang.</p></footer>
    </div>
    <?php $ajakan(false, 'Mau pembacaan yang lebih lengkap?', 'Laporan lengkap membuka arah kejayaan, perbintangan, fase rezeki per enam tahun, serta neptu pasangan yang selaras, disesuaikan dengan tanggal dan waktu lahirmu.'); ?>
    <section class="ar-terkait" aria-labelledby="terkait"><h2 id="terkait">Baca juga</h2><div><?php foreach ($terkait as [$alamat, $gambar, $jenis, $judul]): ?><a href="<?= $alamat ?>"><span class="ar-petak"><?= $gambar ?></span><span><small><?= $e($jenis) ?></small><strong><?= $e($judul) ?></strong></span></a><?php endforeach; ?></div></section>
</article>
