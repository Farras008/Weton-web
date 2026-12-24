<?php
/** Isi artikel tanggal lahir. Satu keluarga dengan hasil cek weton dan cek jodoh. */
require __DIR__ . '/alat-artikel.php';
require __DIR__ . '/roda.php';
$n = $birthArticle['neptu'];
$label = $birthArticle['label'];
$tgl = $birthArticle['date']->format('j');
[$tahunLahir, $bulanLahir] = [(int) $birthArticle['date']->format('Y'), (int) $birthArticle['date']->format('n')];
$watak = $birthArticle['weton'];
$watakTanggal = $birthArticle['tanggal'];
$malam = $birthArticle['malam'];
$jawa = $birthArticle['jawa'];
ob_start();
$roda($n['hari'], $n['pasaran']);
$gambarRoda = '<div class="ar-roda" aria-hidden="true">' . ob_get_clean() . '<div class="ar-koin"><span>Neptu</span><strong>' . $n['totalNeptu'] . '</strong></div></div>';
$ubin = static function (DateTimeImmutable $d, string $ket) use ($e): string {
    return '<li><span>' . BirthArticle::BULAN[(int) $d->format('n')] . '</span><strong>' . $d->format('j') . '</strong><b>' . $d->format('Y') . '</b><small>' . $e($ket) . '</small></li>';
};
$artikelTerkait = static function (string $slug) use ($gambarArtikel): array {
    $a = ArticleData::find($slug);
    return [ArticleData::path($slug), $gambarArtikel($slug, $a['tema']), $a['category'], $a['title']];
};
$terkait = [
    [BirthArticle::wetonPath($n['weton']), $ikon($gambarHari[$n['hari']]), 'Pembahasan weton', BirthArticle::judulInduk($n['weton'])],
    $artikelTerkait('neptu-' . $n['totalNeptu']),
    $artikelTerkait('wuku-' . strtolower($jawa['wuku'])),
    [BirthArticle::monthPath($tahunLahir, $bulanLahir), '<b class="ar-angka ar-angka-bulan">' . mb_substr(BirthArticle::BULAN[$bulanLahir], 0, 3) . '<i>' . $tahunLahir . '</i></b>', 'Tanggal lahir lain', 'Weton kelahiran ' . BirthArticle::BULAN[$bulanLahir] . ' ' . $tahunLahir],
];
?>
<article class="ar ar-weton ar-<?= strtolower($n['pasaran']) ?>">
    <?php $muka([['Artikel', ArticleData::listingPath()], ["Weton $tahunLahir", BirthArticle::yearPath($tahunLahir)], [BirthArticle::BULAN[$bulanLahir], BirthArticle::monthPath($tahunLahir, $bulanLahir)]], 'Weton kelahiran', $birthArticle['title'],
        'Orang yang lahir pada ' . $e($label) . ' sebelum pukul 18.00 memiliki weton <a href="' . BirthArticle::wetonPath($n['weton']) . '"><strong>' . $e($n['weton']) . '</strong></a> dengan neptu <strong>' . $n['totalNeptu'] . '</strong>. ' . $e($watak['ringkas']) . ' Begitulah gambaran singkatnya dalam Primbon Jawa. Berikut penjelasan lengkapnya, mulai dari hitungan neptu sampai jadwal wetonannya.',
        BirthArticle::WAKTU_BACA, $gambarRoda); ?>
    <div class="ar-lembar">
        <section class="ar-bagian" aria-labelledby="fakta-title">
            <h2 id="fakta-title">Fakta <?= $e($label) ?></h2>
            <dl class="ar-fakta">
                <div><?= $ikon($gambarHari[$n['hari']]) ?><dt>Hari dan pasaran</dt><dd><?= $e($n['weton']) ?></dd></div>
                <div><?= $ikon('kalender') ?><dt>Tanggal Jawa</dt><dd><?= $e($jawa['tanggal'] . ' ' . $jawa['bulan'] . ' ' . $jawa['tahun']) ?></dd></div>
                <div><?= $ikon('wuku') ?><dt>Wuku</dt><dd><a href="<?= ArticleData::path('wuku-' . strtolower($jawa['wuku'])) ?>"><?= $e($jawa['wuku']) ?></a></dd></div>
                <div><?= $ikon('jam') ?><dt>Tahun Jawa</dt><dd><?= $e($jawa['namaTahun']) ?></dd></div>
            </dl>
            <p>Ini adalah hari ke-<?= $birthArticle['hariKe'] ?> pada tahun <?= $tahunLahir ?>. Weton adalah pertemuan antara hari dan pasaran. Hari berulang setiap tujuh hari, sedangkan pasaran berulang setiap lima hari: Legi, Pahing, Pon, Wage, dan Kliwon. Pada <?= $e($label) ?>, putaran itu bertemu di <?= $e($n['hari']) ?> dan <?= $e($n['pasaran']) ?>.</p>
        </section>

        <section class="ar-bagian" aria-labelledby="neptu-title">
            <h2 id="neptu-title">Perhitungan neptu</h2>
            <div class="ar-hitung" role="img" aria-label="<?= $n['neptuHari'] ?> ditambah <?= $n['neptuPasaran'] ?> sama dengan <?= $n['totalNeptu'] ?>">
                <div><?= $ikon($gambarHari[$n['hari']]) ?><small><?= $e($n['hari']) ?></small><strong><?= $n['neptuHari'] ?></strong></div><i>+</i>
                <div><?= $ikon('wuku') ?><small><?= $e($n['pasaran']) ?></small><strong><?= $n['neptuPasaran'] ?></strong></div><i>=</i>
                <div class="ar-koin"><span>Neptu</span><strong><?= $n['totalNeptu'] ?></strong></div>
            </div>
            <p>Setiap hari dan pasaran punya nilai. <?= $e($n['hari']) ?> bernilai <?= $n['neptuHari'] ?> dan <?= $e($n['pasaran']) ?> bernilai <?= $n['neptuPasaran'] ?>, sehingga jumlahnya <?= $n['totalNeptu'] ?>. Angka inilah yang disebut neptu. Orang Jawa memakainya sebagai dasar banyak hitungan, dari mencari hari baik sampai melihat kecocokan pasangan. Baca juga <a href="<?= ArticleData::path('neptu-' . $n['totalNeptu']) ?>">arti neptu <?= $n['totalNeptu'] ?></a>.</p>
        </section>

        <section class="ar-bagian" aria-labelledby="watak-title">
            <h2 id="watak-title">Watak kelahiran <?= $e($n['weton']) ?></h2>
            <p>Gambaran sifat menurut hari dan pasaran kelahiran. Baca juga <a href="<?= BirthArticle::wetonPath($n['weton']) ?>">pembahasan weton <?= $e($n['weton']) ?></a>.</p>
            <div class="ar-kartu"><section class="ar-sisi ar-sisi-besar"><header><?= $ikon($gambarHari[$n['hari']]) ?><p>Weton kelahiran</p><h3><?= $e($n['weton']) ?></h3><small>Primbon Jawa No. 100</small></header><div><blockquote><?= $e($watak['ringkas']) ?></blockquote><?php foreach ($watak['uraian'] as $paragraf): ?><p><?= $e($paragraf) ?></p><?php endforeach; ?></div></section></div>
        </section>

        <section class="ar-bagian" aria-labelledby="tanggal-title">
            <h2 id="tanggal-title">Arti lahir tanggal <?= $tgl ?></h2>
            <?php if ($watakTanggal !== null): ?>
            <p>Selain weton, angka tanggal lahir juga punya bacaan sendiri.</p>
            <div class="ar-kartu"><section class="ar-sisi ar-sisi-besar ar-emas"><header><b class="ar-angka"><?= $tgl ?></b><p>Tanggal lahir</p><h3>Tanggal <?= $tgl ?></h3><small>Primbon Jawa No. 101</small></header><div><blockquote><?= $e($watakTanggal['ringkas']) ?></blockquote><?php foreach ($watakTanggal['uraian'] as $paragraf): ?><p><?= $e($paragraf) ?></p><?php endforeach; ?></div></section></div>
            <?php else: ?>
            <p>Primbon hanya memuat watak untuk tanggal 1 sampai 30, sebab bulan dalam kalender Jawa berumur 29 atau 30 hari. Karena itu, kelahiran tanggal 31 tidak punya bacaan khusus. Gambaran wataknya mengikuti weton <?= $e($n['weton']) ?>.</p>
            <?php endif; ?>
        </section>

        <section class="ar-bagian" aria-labelledby="paduan-title">
            <h2 id="paduan-title">Kekuatan dan hal yang perlu dijaga</h2>
            <div class="ar-dua">
                <article class="ar-kuat"><header><?= $ikon('bintang') ?><h3>Yang bisa diandalkan</h3></header><p><?= $e($birthArticle['perpaduan'][0]) ?></p></article>
                <article class="ar-awas"><header><?= $ikon('awas') ?><h3>Yang perlu dijaga</h3></header><p><?= $e($birthArticle['perpaduan'][1]) ?></p></article>
            </div>
        </section>

        <section class="ar-bagian" aria-labelledby="wetonan-title">
            <h2 id="wetonan-title">Jadwal wetonan</h2>
            <p>Wetonan adalah hari ketika weton lahir berulang, setiap 35 hari. Untuk kelahiran <?= $e($label) ?>, <?= $e($n['weton']) ?> pertama setelah lahir jatuh pada <strong><?= $e(BirthArticle::label($birthArticle['wetonan'][0])) ?></strong>. Bayi yang berumur 35 hari biasanya dirayakan dengan selamatan yang disebut selapanan. Berikut sepuluh wetonan pertamanya:</p>
            <ul class="ar-ubin"><?php foreach ($birthArticle['wetonan'] as $i => $w) echo $ubin($w, $i === 0 ? 'Selapanan' : 'Wetonan ke-' . ($i + 1)); ?></ul>
            <?php if ($birthArticle['ulangTahun'] !== []): ?>
            <p>Ada juga momen yang lebih jarang, yaitu ketika ulang tahun jatuh tepat pada <?= $e($n['weton']) ?>. Untuk tanggal lahir ini, waktunya adalah:</p>
            <ul class="ar-ubin ar-ubin-gelap"><?php foreach ($birthArticle['ulangTahun'] as $u) echo $ubin($u['date'], "Usia {$u['usia']} tahun"); ?></ul>
            <?php endif; ?>
        </section>

        <section class="ar-bagian ar-malam" aria-labelledby="malam-title">
            <h2 id="malam-title">Kalau lahir malam hari</h2>
            <div class="ar-batas">
                <div><?= $ikon('matahari') ?><p><small>Sebelum pukul 18.00</small><strong><?= $e($n['weton']) ?></strong><span>Neptu <?= $n['totalNeptu'] ?></span></p></div>
                <div><?= $ikon('bulan') ?><p><small>Pukul 18.00 atau setelahnya</small><strong><?= $e($malam['neptu']['weton']) ?></strong><span>Neptu <?= $malam['neptu']['totalNeptu'] ?></span></p></div>
            </div>
            <p>Dalam hitungan Jawa, hari berganti saat matahari terbenam, bukan tengah malam. Di Weton Online, batasnya memakai pukul 18.00. Jadi, orang yang lahir pada <?= $e($label) ?> pukul 18.00 atau setelahnya mengikuti weton hari berikutnya, yaitu <strong><?= $e($malam['neptu']['weton']) ?></strong> dengan neptu <strong><?= $malam['neptu']['totalNeptu'] ?></strong>.</p>
            <p><?php if (BirthArticle::isPublished($malam['date'])): ?>Bacaan wataknya bisa dilihat di artikel <a href="<?= BirthArticle::path($malam['date']) ?>">weton <?= $e(BirthArticle::label($malam['date'])) ?></a>. <?php endif; ?>Kalau tidak yakin dengan jam lahirmu, coba tanyakan kepada orang tua atau lihat di surat keterangan lahir.</p>
        </section>

        <nav class="ar-geser" aria-label="Tanggal lain">
            <?php if (BirthArticle::isPublished($birthArticle['sebelum'])): ?><a rel="prev" href="<?= BirthArticle::path($birthArticle['sebelum']) ?>"><small>Sebelumnya</small><strong><?= $e(BirthArticle::label($birthArticle['sebelum'])) ?></strong></a><?php endif; ?>
            <?php if (BirthArticle::isPublished($birthArticle['sesudah'])): ?><a rel="next" href="<?= BirthArticle::path($birthArticle['sesudah']) ?>"><small>Berikutnya</small><strong><?= $e(BirthArticle::label($birthArticle['sesudah'])) ?></strong></a><?php endif; ?>
        </nav>
        <footer class="ar-catatan"><p>Sumber: Kitab Primbon Betaljemur Adammakna, No. 100 dan No. 101. Uraian ditulis ulang dan dimaknai dalam bahasa masa kini. Bacaan ini bagian dari tradisi Jawa untuk bahan renungan, bukan penilaian ilmiah atau kepastian tentang seseorang.</p></footer>
    </div>
    <?php $ajakan(false, 'Mau pembacaan yang lebih lengkap?', 'Artikel ini baru membahas dasar wetonmu. Laporan lengkap membuka arah kejayaan, perbintangan, fase rezeki per enam tahun, serta neptu pasangan yang selaras, disesuaikan dengan tanggal dan waktu lahirmu.'); ?>
    <section class="ar-terkait" aria-labelledby="terkait"><h2 id="terkait">Baca juga</h2><div><?php foreach ($terkait as [$alamat, $gambar, $jenis, $judul]): ?><a href="<?= $alamat ?>"><span class="ar-petak"><?= $gambar ?></span><span><small><?= $e($jenis) ?></small><strong><?= $e($judul) ?></strong></span></a><?php endforeach; ?></div></section>
</article>
