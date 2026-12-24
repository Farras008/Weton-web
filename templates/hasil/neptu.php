<?php $gambarHariLahir = ['Minggu' => 'matahari', 'Senin' => 'bulan', 'Selasa' => 'api', 'Rabu' => 'gunung', 'Kamis' => 'petir', 'Jumat' => 'bintang', 'Sabtu' => 'air']; ?>
<section class="bd-bab hw-neptu" id="neptu" aria-labelledby="neptu-title">
    <p class="eyebrow">Primbon Jawa, neptu dan arah kejayaan</p>
    <h3 id="neptu-title">Neptu dan arah kejayaanmu</h3>
    <div class="hw-jumlah" aria-label="<?= $e("{$neptu['neptuHari']} ditambah {$neptu['neptuPasaran']} sama dengan {$neptu['totalNeptu']}") ?>">
        <div><?= $ikon($gambarHariLahir[$neptu['hari']]) ?><small><?= $e($neptu['hari']) ?></small><strong><?= $neptu['neptuHari'] ?></strong></div><span aria-hidden="true">+</span>
        <div><?= $ikon('wuku') ?><small><?= $e($neptu['pasaran']) ?></small><strong><?= $neptu['neptuPasaran'] ?></strong></div><span aria-hidden="true">=</span>
        <div class="hw-koin"><small>Neptumu</small><strong><?= $neptu['totalNeptu'] ?></strong></div>
    </div>
    <div class="hw-arah"><?= $ikon('kompas') ?><div><p>Arah kejayaanmu</p><strong><?= $e($arahKejayaan['display']) ?></strong><span>Dibaca dari neptu <?= $neptu['totalNeptu'] ?>. Kitab menyebutnya sebagai arah untuk mengejar kejayaan.</span></div></div>
</section>
