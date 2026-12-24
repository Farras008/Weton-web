<?php
/** Tampilan awal cek weton: roda weton di antara Simbah pembaca kitab dan joglo, lalu isian satu kelahiran. */
require __DIR__ . '/pemandangan.php';
require __DIR__ . '/../roda.php';
?>
<article class="jd-halaman">
    <header class="jd-panggung cw-panggung">
        <div class="jd-judul">
            <h1>Cek <em>wetonmu</em></h1>
            <p>Weton adalah pertemuan hari dan pasaran saat kamu lahir. Isi tanggalnya, dan roda ini berputar ke wetonmu.</p>
        </div>
        <?php foreach (['bukit', 'surya', 'rembulan', 'simbah'] as $bagian) $gambar($bagian); ?>
        <div class="cw-roda"><?php $roda($hariIni['hari'], $hariIni['pasaran']); ?></div>
        <?php $gambar('joglo'); ?>
    </header>

    <form class="jd-form cw-form" id="isi-data" method="post" action="/cek-weton.php#hasil">
        <div class="jd-cincin" data-jumlah data-kosong="?" aria-hidden="true"><span data-kosong="Neptu">Neptu</span><strong>?</strong></div>
        <?php $kosong = "Roda sedang menunjuk weton hari ini, {$hariIni['weton']}"; ?>
        <output data-weton aria-live="polite" data-kosong="<?= $e($kosong) ?>"><?= $e($kosong) ?></output>
        <?php require __DIR__ . '/../isian-weton.php'; ?>
        <button type="submit">Lihat wetonku <span class="button-arrow" aria-hidden="true">→</span></button>
        <p class="jd-kaki">Weton, neptu, dan petikan watak bayi gratis. Hasil lengkapnya <?= $harga ?>, sekali bayar.</p>
    </form>
    <?php if ($error !== ''): ?><div class="error jd-galat" id="hasil" tabindex="-1" role="alert"><?= $e($error) ?></div><?php endif; ?>
</article>
