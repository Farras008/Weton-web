<?php
$lh = $dalam['lambangHari']; $lp = $dalam['lambangPasaran']; $j = $dalam['jawa']; $m = $dalam['mangsa']; $w = $dalam['waktu'];
$gambarHari = ['Matahari' => 'matahari', 'Bulan' => 'bulan', 'Api' => 'api', 'Bumi' => 'gunung', 'Angin dan petir' => 'petir', 'Bintang' => 'bintang', 'Air' => 'air'][$lh[0]];
?>
<section class="bd-bab" id="tanggal-jawa" aria-labelledby="tanggal-title">
    <p class="eyebrow">Primbon Jawa No. 1, 97, 99, 102, 103, dan 307</p>
    <h3 id="tanggal-title">Tanggal lahirmu dalam kalender Jawa</h3>
    <div class="perbintangan-panel">
        <div class="bintang-utama"><?= $ikon($gambarHari) ?><p><?= $j !== null ? 'Tanggal Jawa' : 'Wetonmu' ?></p><h4><?= $e($j !== null ? $j['tanggal'] . ' ' . $j['bulan'] : $neptu['weton']) ?></h4><small><?= $e($j !== null ? $j['tahun'] . ', tahun ' . $j['namaTahun'] : 'Wuku ' . $dalam['wuku']['nama']) ?></small></div>
        <div class="bintang-content">
            <p class="makna-label">Hari kelahiranmu</p>
            <p class="bintang-makna"><?php if ($j !== null): ?>Kamu lahir pada <?= $e($neptu['weton']) ?>, <?= $j['tanggal'] ?> <?= $e($j['bulan']) ?> <?= $j['tahun'] ?> tahun <?= $e($j['namaTahun']) ?>, ketika wuku <?= $e($j['wuku']) ?> dan mangsa <?= $e($m[0]) ?> sedang berjalan.<?php else: ?>Kamu lahir pada <?= $e($neptu['weton']) ?>, ketika wuku <?= $e($dalam['wuku']['nama']) ?> dan mangsa <?= $e($m[0]) ?> sedang berjalan. Tanggal dan bulan Jawa sebelum 24 Maret 1936 memakai kurup yang berbeda, sehingga tidak kami tampilkan.<?php endif; ?><?php if ($w['selapan'] > 0): ?> Sejak hari itu, wetonmu sudah berulang <?= number_format($w['selapan'], 0, ',', '.') ?> kali<?= $w['pawukon'] > 0 ? ' dan putaran wuku sudah selesai ' . $w['pawukon'] . ' kali' : '' ?>.<?php endif; ?></p>
            <?php if ($w['winduBerikut'] !== null): ?><p class="makna-label">Ulang tahun windu</p>
            <p class="bintang-makna">Setiap delapan tahun Jawa, hari, pasaran, tanggal, bulan, dan nama tahun kelahiranmu bertemu lagi dalam satu hari. <?= $w['windu'] > 0 ? 'Kamu sudah melewatinya ' . $w['windu'] . ' kali, dan yang berikutnya jatuh' : 'Pertemuan pertamamu jatuh' ?> pada <?= $e($w['winduBerikut']) ?>. Pertemuan kedelapan, sekitar umur 62 tahun, dikenal sebagai tumbuk ageng.</p><?php endif; ?>
        </div>
        <dl class="bintang-facts">
            <div><dt>Peredaran hari</dt><dd><?= $e($lh[0]) ?></dd></div>
            <div><dt>Hewan pasaran</dt><dd><?= $e($lp[3]) ?></dd></div>
            <div><dt>Arah pasaran</dt><dd><?= $e($lp[1]) ?></dd></div>
            <div><dt>Warna</dt><dd><?= $e($lh[1] === $lp[2] ? $lh[1] : $lh[1] . ' dan ' . lcfirst($lp[2])) ?></dd></div>
            <div><dt>Kayu hari</dt><dd><?= $e($lh[2]) ?></dd></div>
            <div><dt>Burung hari</dt><dd><?= $e($lh[3]) ?></dd></div>
        </dl>
    </div>
    <?php
    $kartu($gambarHari, 'Hari lahirmu', $dalam['hari'], 'Peredaran ' . lcfirst($lh[0]), [['Makna', $lh[4]]]);
    $kartu('kompas', 'Pasaran lahirmu', $dalam['pasaran'], $lp[0], [['Makna', $lp[4]]]);
    if ($dalam['bulan'] !== null) $kartu('bulan', 'Bulan lahirmu', $j['bulan'], 'Bulan ke-' . (array_search($j['bulan'], KalenderJawa::BULAN, true) + 1) . ' dalam tahun Jawa', [['petikan', 'Petikan Primbon', $dalam['bulan'][0]], ['Makna', $dalam['bulan'][1]]]);
    $kartu('tunas', 'Mangsa lahirmu', $m[0], $m[1] . ', ' . $m[2], [['petikan', 'Petikan Primbon', $m[3]], ['Makna', $m[4]]]);
    ?>
</section>
