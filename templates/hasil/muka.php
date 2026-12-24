<?php
/** Pembuka hasil lengkap cek weton: roda pada weton pembeli, ringkasan kelahiran, lalu pintu ke dua belas bab. */
require __DIR__ . '/alat.php';
require __DIR__ . '/../roda.php';
$j = $dalam['jawa'];
$ringkas = array_filter([
    'Tanggal Jawa' => $j !== null ? "{$j['tanggal']} {$j['bulan']} {$j['tahun']}" : null,
    'Wuku' => $dalam['wuku']['nama'], 'Bintang' => $perbintangan['bintang'], 'Arah kejayaan' => $arahKejayaan['display'],
]);
$bab = [
    ['benang-merah', 'dua', 'Benang merah'], ['neptu', 'kompas', 'Neptu dan arah'], ['tanggal-jawa', 'kalender', 'Tanggal Jawa'], ['watak', 'hati', 'Watak'],
    ['wuku', 'wuku', 'Wuku'], ['perlambang', 'pohon', 'Perlambang hidup'], ['bintang', 'bintang', 'Perbintangan'], ['pekerjaan', 'palu', 'Pekerjaan'],
    ['rezeki', 'padi', 'Rezeki'], ['lintasan', 'gunung', 'Lintasan umur'], ['kalender-pribadi', 'jam', 'Kalender pribadi'], ['jodoh', 'rumah', 'Jodoh'],
];
?>
<header class="hw-muka">
    <div class="hw-kata">
        <p>Lembaran wetonmu</p>
        <h1><?= $e($neptu['hari']) ?> <em><?= $e($neptu['pasaran']) ?></em></h1>
        <p><?= $bergantiHari ? 'Kamu lahir malam hari, dan hari Jawa berganti saat matahari terbenam. Perhitungan mengikuti hari berikutnya, yaitu ' : 'Perhitungan menggunakan tanggal lahirmu, yaitu ' ?><?= $e($tanggalWetonTampil) ?>.</p>
        <dl><?php foreach ($ringkas as $nama => $isi): ?><div><dt><?= $nama ?></dt><dd><?= $e($isi) ?></dd></div><?php endforeach; ?></dl>
    </div>
    <div class="mk-roda"><?php $roda($neptu['hari'], $neptu['pasaran']); ?><div class="jd-cincin menyala" aria-hidden="true"><span>Neptu</span><strong><?= $neptu['totalNeptu'] ?></strong></div></div>
</header>
<nav class="hw-isi" aria-label="Isi pembacaan"><p>Dua belas bab tentang dirimu</p><ol>
    <?php foreach ($bab as $i => [$id, $gambar, $judul]): ?><li><a href="#<?= $id ?>"><?= $ikon($gambar) ?><b><?= $i + 1 ?></b><?= $judul ?></a></li><?php endforeach; ?>
</ol></nav>
