<?php
/** Daftar artikel satu bulan: kalender di atas, lalu artikel tiap tanggal. */
require __DIR__ . '/alat-artikel.php';
[$tahun, $bulanNomor] = $birthMonth;
$namaBulan = BirthArticle::BULAN[$bulanNomor];
$tanggal = BirthArticle::datesInMonth($tahun, $bulanNomor);
$geser = array_filter(['ar-mundur' => $tanggal[0]->modify('-1 month'), 'ar-maju' => $tanggal[0]->modify('+1 month')], [BirthArticle::class, 'isPublished']);
?>
<div class="ar ar-penanggalan">
    <?php $muka([['Artikel', ArticleData::listingPath()], ["Weton $tahun", BirthArticle::yearPath($tahun)]], 'Weton kelahiran', "Weton $namaBulan $tahun", "Artikel untuk setiap tanggal lahir di bulan $namaBulan $tahun. Pilih tanggal lahirmu di kalender untuk membaca wataknya.", count($tanggal) . ' artikel', $lingkar('<b class="ar-angka ar-angka-bulan">' . substr($namaBulan, 0, 3) . '<i>' . $tahun . '</i></b>')); ?>
    <div class="ar-lembar">
        <nav class="ar-pilih ar-pilih-bulan" aria-label="Pilih bulan"><?php foreach (BirthArticle::BULAN as $nomor => $bulan): ?><a href="<?= BirthArticle::monthPath($tahun, $nomor) ?>"<?= $nomor === $bulanNomor ? ' aria-current="page"' : '' ?>><?= $bulan ?></a><?php endforeach; ?></nav>
        <section class="ar-almanak ar-almanak-besar" aria-labelledby="kalender-title"><header><h2 id="kalender-title">Kalender <?= "$namaBulan $tahun" ?></h2><span>Angka emas adalah neptu</span></header><p class="ar-pekan" aria-hidden="true"><?php foreach (array_keys($gambarHari) as $hari): ?><span><?= substr($hari, 0, 3) ?><i><?= substr($hari, 3) ?></i></span><?php endforeach; ?></p><div class="ar-tanggal"><?php foreach ($tanggal as $date): $n = BirthArticle::neptu($date); ?><a class="ar-hari-<?= strtolower($n['pasaran']) ?>" style="grid-column:<?= (int) $date->format('w') + 1 ?>" href="<?= BirthArticle::path($date) ?>" aria-label="<?= $date->format('j') . ' ' . $namaBulan ?>, <?= $e($n['weton']) ?>, neptu <?= $n['totalNeptu'] ?>"><strong><?= $date->format('j') ?></strong><small><?= $n['pasaran'] ?></small><b><?= $n['totalNeptu'] ?></b></a><?php endforeach; ?></div></section>
        <section class="ar-bagian" aria-label="Artikel tiap tanggal"><div class="ar-berita-daftar ar-sisa-<?= count($tanggal) % 3 ?>"><?php $newsLead = false; $newsTag = 'h2'; foreach ($tanggal as $newsDate) require __DIR__ . '/kartu-berita.php'; ?></div></section>
        <?php if ($geser): ?><nav class="ar-geser" aria-label="Bulan sebelum dan sesudahnya"><?php foreach ($geser as $kelas => $d): ?><a class="<?= $kelas ?>" href="<?= BirthArticle::monthPath((int) $d->format('Y'), (int) $d->format('n')) ?>"><small><?= $kelas === 'ar-mundur' ? 'Bulan sebelumnya' : 'Bulan berikutnya' ?></small><strong><?= BirthArticle::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y') ?></strong></a><?php endforeach; ?></nav><?php endif; ?>
    </div>
    <?php $ajakan(); ?>
</div>
