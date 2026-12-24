<?php $lh = $dalam['lambangHari']; $lp = $dalam['lambangPasaran']; $j = $dalam['jawa']; $m = $dalam['mangsa']; $w = $dalam['waktu']; ?>
<section class="bd-bab" id="tanggal-jawa" aria-labelledby="tanggal-title">
    <p class="eyebrow">Primbon Jawa No. 1, 97, 99, 102, 103, dan 307</p>
    <h3 id="tanggal-title">Tanggal lahirmu dalam kalender Jawa</h3>
    <p class="bd-awal"><?php if ($j !== null): ?>Kamu lahir pada <?= $e($neptu['weton']) ?>, <?= $j['tanggal'] ?> <?= $e($j['bulan']) ?> <?= $j['tahun'] ?> tahun <?= $e($j['namaTahun']) ?>, ketika wuku <?= $e($j['wuku']) ?> dan mangsa <?= $e($m[0]) ?> sedang berjalan.<?php else: ?>Kamu lahir pada <?= $e($neptu['weton']) ?>, ketika wuku <?= $e($dalam['wuku']['nama']) ?> dan mangsa <?= $e($m[0]) ?> sedang berjalan. Tanggal dan bulan Jawa sebelum 24 Maret 1936 memakai kurup yang berbeda, sehingga tidak kami tampilkan.<?php endif; ?><?php if ($w['selapan'] > 0): ?> Sejak hari itu, wetonmu sudah berulang <?= number_format($w['selapan'], 0, ',', '.') ?> kali<?= $w['pawukon'] > 0 ? ' dan putaran wuku sudah selesai ' . $w['pawukon'] . ' kali' : '' ?>.<?php endif; ?></p>
    <dl class="bd-lambang">
        <div><dt>Peredaran hari</dt><dd><?= $e($lh[0]) ?></dd></div>
        <div><dt>Hewan pasaran</dt><dd><?= $e($lp[3]) ?></dd></div>
        <div><dt>Arah pasaran</dt><dd><?= $e($lp[1]) ?></dd></div>
        <div><dt>Warna</dt><dd><?= $e($lh[1] === $lp[2] ? $lh[1] : $lh[1] . ' dan ' . lcfirst($lp[2])) ?></dd></div>
        <div><dt>Kayu hari</dt><dd><?= $e($lh[2]) ?></dd></div>
        <div><dt>Burung hari</dt><dd><?= $e($lh[3]) ?></dd></div>
    </dl>
    <article class="bd-baris"><header><h4><?= $e($dalam['hari']) ?></h4><p>Hari lahirmu</p></header><div><p><?= $e($lh[4]) ?></p></div></article>
    <article class="bd-baris"><header><h4><?= $e($dalam['pasaran']) ?></h4><p>Pasaran lahirmu, <?= $e($lp[0]) ?></p></header><div><p><?= $e($lp[4]) ?></p></div></article>
    <?php if ($dalam['bulan'] !== null): ?><article class="bd-baris"><header><h4>Bulan <?= $e($j['bulan']) ?></h4><p>Bulan Jawa kelahiranmu</p></header><div><blockquote><?= $e($dalam['bulan'][0]) ?></blockquote><p><?= $e($dalam['bulan'][1]) ?></p></div></article><?php endif; ?>
    <article class="bd-baris"><header><h4>Mangsa <?= $e($m[0]) ?></h4><p><?= $e($m[1]) ?>, <?= $e($m[2]) ?></p></header><div><blockquote><?= $e($m[3]) ?></blockquote><p><?= $e($m[4]) ?></p></div></article>
</section>
