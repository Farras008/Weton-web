<?php $k = $dalam['kerja']; $gambarKerja = ['tani' => 'tunas', 'dagang' => 'koin', 'negeri' => 'mahkota', 'kata' => 'bicara', 'guru' => 'lampu', 'karya' => 'palu', 'lapangan' => 'kompas', 'bebas' => 'bintang']; ?>
<section class="bd-bab" id="pekerjaan" aria-labelledby="kerja-title">
    <p class="eyebrow">Primbon Jawa No. 91, 92, dan 314</p>
    <h3 id="kerja-title">Pekerjaan yang sejalan dengan kelahiranmu</h3>
    <div class="bd-simpul"><p class="petikan-label">Kesimpulan tiga hitungan</p><p><?= $e($k['simpulan']) ?></p></div>
    <?php
    $kartu($gambarKerja[$k['hari'][1][0]], 'Menurut hari lahir', $dalam['hari'], 'No. 91', [['petikan', 'Petikan Primbon', $k['hari'][0]], ['Makna', $k['hari'][2]]]);
    $kartu($gambarKerja[$k['wiji'][6][0]], 'Menurut benih kelahiran', $k['wiji'][0], $k['wiji'][1] . ', No. 92', [['petikan', 'Petikan Primbon', $k['wiji'][5]], ['Makna', $k['wiji'][7]],
        ['Cara menghitungnya', 'Neptu wetonmu ditambah weton tujuh dan empat belas hari sesudahnya berjumlah ' . $k['jumlah'] . '. Dibagi lima, ' . ($k['sisa'] === 0 ? 'tidak bersisa' : 'sisanya ' . $k['sisa']) . '. Dewa benih ini ' . $k['wiji'][2] . ', burungnya ' . lcfirst($k['wiji'][3]) . ', kayunya ' . lcfirst($k['wiji'][4]) . '.']]);
    $kartu($gambarKerja[$k['pasaran'][2][0]], 'Menurut pasaran ' . $dalam['pasaran'], $k['pasaran'][0], 'No. 314', [['petikan', 'Petikan Primbon', $k['pasaran'][1]], ['Makna', $k['pasaran'][3]]]);
    ?>
</section>
