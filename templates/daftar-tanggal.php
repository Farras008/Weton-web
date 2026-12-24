<?php
/** Daftar artikel tanggal lahir dalam satu tahun, dikelompokkan per bulan. */
require __DIR__ . '/alat-artikel.php';
$perBulan = [];
foreach (BirthArticle::datesInYear($birthYear) as $date) $perBulan[(int) $date->format('n')][] = $date;
$geser = array_values(array_intersect([$birthYear - 1, $birthYear + 1], BirthArticle::TAHUN_TERBIT));
?>
<article class="ar ar-penanggalan">
    <?php $muka([['Artikel', ArticleData::listingPath()]], 'Weton kelahiran', "Weton kelahiran tahun $birthYear", 'Pilih tanggal lahir untuk melihat weton, neptu, dan gambaran wataknya. Weton di daftar ini berlaku untuk kelahiran sebelum pukul 18.00.', array_sum(array_map('count', $perBulan)) . ' tanggal lahir', $lingkar('<b class="ar-angka">' . $birthYear . '</b>')); ?>
    <div class="ar-lembar">
        <nav class="ar-pilih ar-pilih-bulan" aria-label="Lompat ke bulan"><?php foreach (BirthArticle::BULAN as $bulan): ?><a href="#<?= strtolower($bulan) ?>"><?= $bulan ?></a><?php endforeach; ?></nav>
        <p class="ar-warna">Warna pasaran: <?php foreach (['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'] as $p): ?><span class="ar-hari-<?= strtolower($p) ?>"><?= $p ?></span><?php endforeach; ?></p>
        <div class="ar-tahunan"><?php foreach ($perBulan as $nomor => $isi): $namaBulan = BirthArticle::BULAN[$nomor]; ?>
            <section class="ar-almanak" id="<?= strtolower($namaBulan) ?>"><header><h2><?= $namaBulan ?> <?= $birthYear ?></h2><a href="<?= BirthArticle::monthPath($birthYear, $nomor) ?>" aria-label="Artikel <?= $namaBulan . ' ' . $birthYear ?>">Lihat artikelnya</a></header><p class="ar-pekan" aria-hidden="true"><?php foreach (array_keys($gambarHari) as $hari): ?><span><?= substr($hari, 0, 3) ?></span><?php endforeach; ?></p><div class="ar-tanggal"><?php foreach ($isi as $date): $n = BirthArticle::neptu($date); ?><a class="ar-hari-<?= strtolower($n['pasaran']) ?>" style="grid-column:<?= (int) $date->format('w') + 1 ?>" href="<?= BirthArticle::path($date) ?>" aria-label="<?= $date->format('j') . ' ' . $namaBulan ?>, <?= $e($n['weton']) ?>"><strong><?= $date->format('j') ?></strong><small><?= $n['pasaran'] ?></small></a><?php endforeach; ?></div></section><?php endforeach; ?>
        </div>
        <?php if ($geser): ?><nav class="ar-geser" aria-label="Tahun sebelum dan sesudahnya"><?php foreach ($geser as $year): ?><a class="<?= $year < $birthYear ? 'ar-mundur' : 'ar-maju' ?>" href="<?= BirthArticle::yearPath($year) ?>"><small><?= $year < $birthYear ? 'Tahun sebelumnya' : 'Tahun berikutnya' ?></small><strong>Weton <?= $year ?></strong></a><?php endforeach; ?></nav><?php endif; ?>
        <section class="ar-bagian" aria-labelledby="tahun-title"><h2 id="tahun-title">Pilih tahun lahir lain</h2><nav class="ar-pilih ar-pilih-tahun" aria-label="Pilih tahun"><?php foreach (BirthArticle::TAHUN_TERBIT as $year): ?><a href="<?= BirthArticle::yearPath($year) ?>"<?= $year === $birthYear ? ' aria-current="page"' : '' ?>><?= $year ?></a><?php endforeach; ?></nav></section>
    </div>
    <?php $ajakan(); ?>
</article>
