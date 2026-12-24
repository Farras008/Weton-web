<?php
/** Bagian depan beranda: roda weton hari ini, isian cepat ke cek weton, lalu dua pintu ke perhitungan. */
require_once __DIR__ . '/../lib/BirthArticle.php';
require_once __DIR__ . '/../lib/ArtikelHitung.php';
require_once __DIR__ . '/../lib/PaymentService.php';
require __DIR__ . '/hasil/alat.php';
require __DIR__ . '/tokoh.php';
require __DIR__ . '/roda.php';
$hariIni = BirthArticle::neptu(ArtikelHitung::hariIni());
$isian = array_fill_keys(['tanggal', 'bulan', 'tahun', 'waktu'], '');
$rupiah = static fn(int $n): string => 'Rp' . number_format($n, 0, ',', '.');
$kosong = "Hari ini {$hariIni['weton']}";
?>
<section class="mk-muka">
    <div class="mk-kata">
        <h1>Temukan <em>makna wetonmu</em></h1>
        <p>Setiap orang lahir di pertemuan satu hari dan satu pasaran. Orang Jawa menyebutnya weton, lalu membacanya untuk mengenali watak, menata rezeki, dan memilih pasangan.</p>
        <p class="mk-jumlah"><strong><?= number_format($visitorCount, 0, ',', '.') ?></strong> pembacaan lengkap sudah dibuka</p>
    </div>
    <figure class="mk-roda">
        <?php $roda($hariIni['hari'], $hariIni['pasaran']); ?>
        <div class="jd-cincin" data-jumlah data-kosong="<?= $hariIni['totalNeptu'] ?>" aria-hidden="true"><span data-kosong="Neptu">Neptu</span><strong><?= $hariIni['totalNeptu'] ?></strong></div>
        <figcaption><output data-weton aria-live="polite" data-kosong="<?= $e($kosong) ?>"><?= $e($kosong) ?></output></figcaption>
    </figure>
</section>

<form class="jd-form mk-form" id="hitung-weton" method="post" action="/cek-weton.php#hasil">
    <?php require __DIR__ . '/isian-weton.php'; ?>
    <button type="submit">Lihat wetonku <span class="button-arrow" aria-hidden="true">→</span></button>
</form>

<section class="mk-pintu" aria-label="Pilihan perhitungan">
    <article class="mk-weton">
        <div class="mk-gambar"><?php foreach (['padi', 'bintang', 'wuku', 'pohon', 'kompas'] as $gambar) echo $ikon($gambar); ?></div>
        <h2>Cek Weton</h2>
        <p>Weton, neptu, dan petikan watak bayi bisa dibaca gratis. Hasil lengkapnya dua belas bab, dari watak sampai kalender pribadi.</p>
        <ul><li>Benang merah sifatmu</li><li>Pekerjaan dan musim rezeki</li><li>Tanggal dan jam baikmu</li></ul>
        <a href="/cek-weton.php">Cek wetonku <span aria-hidden="true">→</span></a><small>Hasil lengkap <?= $rupiah(PaymentService::AMOUNT) ?></small>
    </article>
    <article class="mk-jodoh">
        <div class="mk-gambar"><?php $tokoh('pria'); echo $ikon('hati'); $tokoh('wanita'); ?></div>
        <h2>Cek Jodoh</h2>
        <p>Dua kelahiran dipertemukan lewat tujuh hitungan kitab. Kalian mendapat gambaran rumah tangga beserta cara merawatnya.</p>
        <ul><li>Tujuh kartu nasib pasangan</li><li>Dua watak dalam satu rumah</li><li>Hari dan jam akad</li></ul>
        <a href="/cek-kecocokan-jodoh.php">Cek jodoh <span aria-hidden="true">→</span></a><small><?= PaymentService::JODOH_BERBAYAR ? 'Hasil lengkap ' . $rupiah(PaymentService::JODOH_AMOUNT) : 'Sedang gratis' ?></small>
    </article>
</section>
