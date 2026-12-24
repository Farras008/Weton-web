<?php $k = $dalam['kerja']; ?>
<section class="bd-bab" id="pekerjaan" aria-labelledby="kerja-title">
    <p class="eyebrow">Primbon Jawa No. 91, 92, dan 314</p>
    <h3 id="kerja-title">Pekerjaan yang sejalan dengan kelahiranmu</h3>
    <p class="bd-awal"><?= $e($k['simpulan']) ?></p>
    <article class="bd-baris"><header><h4>Menurut hari <?= $e($dalam['hari']) ?></h4><p>No. 91</p></header><div><blockquote><?= $e($k['hari'][0]) ?></blockquote><p><?= $e($k['hari'][2]) ?></p></div></article>
    <article class="bd-baris"><header><h4><?= $e($k['wiji'][0]) ?></h4><p><?= $e($k['wiji'][1]) ?>, No. 92</p></header><div><blockquote><?= $e($k['wiji'][5]) ?></blockquote><p><?= $e($k['wiji'][7]) ?></p><p class="bd-hitung">Neptu wetonmu ditambah weton tujuh dan empat belas hari sesudahnya berjumlah <?= $k['jumlah'] ?>. Dibagi lima, <?= $k['sisa'] === 0 ? 'tidak bersisa' : 'sisanya ' . $k['sisa'] ?>. Dewa benih ini <?= $e($k['wiji'][2]) ?>, burungnya <?= $e(lcfirst($k['wiji'][3])) ?>, kayunya <?= $e(lcfirst($k['wiji'][4])) ?>.</p></div></article>
    <article class="bd-baris"><header><h4><?= $e($k['pasaran'][0]) ?></h4><p>Menurut pasaran <?= $e($dalam['pasaran']) ?>, No. 314</p></header><div><blockquote><?= $e($k['pasaran'][1]) ?></blockquote><p><?= $e($k['pasaran'][3]) ?></p></div></article>
</section>
