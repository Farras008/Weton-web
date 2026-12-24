<?php /** Tabel 35 weton beserta neptunya. $wetonAktif: weton yang ditandai kuning. */
[$urutanHari, $urutanPasaran] = [['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'], ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon']]; ?>
<table>
    <thead><tr><td></td><?php foreach ($urutanPasaran as $p): ?><th scope="col"><?= $p ?></th><?php endforeach; ?></tr></thead>
    <tbody><?php foreach ($urutanHari as $h): ?><tr><th scope="row"><?= $h ?></th><?php foreach ($urutanPasaran as $p): $w = BirthArticle::neptuWeton("$h $p"); $aktif = $w['weton'] === $wetonAktif; ?><td><a href="<?= BirthArticle::wetonPath($w['weton']) ?>" style="--n:<?= $w['totalNeptu'] - 7 ?>" aria-label="<?= $e($w['weton'] . ', neptu ' . $w['totalNeptu'] . ($aktif ? ', hari ini' : '')) ?>"<?= $aktif ? ' class="aktif"' : '' ?>><?= $w['totalNeptu'] ?></a></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
</table>
