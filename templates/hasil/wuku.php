<?php
$wk = $dalam['wuku']; [$ungkapan, $arti, $lambangLain] = $wk['ungkapan']; $kala = $wk['lambang']['Arah kala'];
$pesanKala = in_array($kala, ['Atas', 'Bawah'], true) ? 'kala berada di ' . lcfirst($kala) . ', dan orang dulu menghindari memanjat' : 'arah kala berada di ' . lcfirst($kala) . ', dan orang dulu menghindari bepergian ke sana';
?>
<section class="bd-bab" id="wuku" aria-labelledby="wuku-title">
    <p class="eyebrow">Primbon Jawa No. 118</p>
    <h3 id="wuku-title">Wuku kelahiranmu</h3>
    <p class="bd-awal">Wuku adalah putaran tiga puluh pekan. Kitab memberi tiap pekan seorang dewa, sebatang pohon, dan seekor burung, lalu membaca watak kelahiran dari gambar itu.</p>
    <div class="perbintangan-panel">
        <div class="bintang-utama"><?= $ikon('wuku') ?><p>Wuku ke-<?= $wk['nomor'] ?> dari 30</p><h4<?= strlen($wk['nama']) > 9 ? ' class="hw-panjang"' : '' ?>><?= $e($wk['nama']) ?></h4><small><?= $e($wk['lambang']['Dewa']) ?></small></div>
        <div class="bintang-content">
            <p class="petikan-label">Ungkapan wuku</p>
            <blockquote><?= $e($ungkapan) ?><span><?= $e(ucfirst($arti)) ?>.</span></blockquote>
            <p class="makna-label">Watak bawaan</p>
            <?php foreach ($wk['watak'] as $p): ?><p class="bintang-makna"><?= $e($p) ?></p><?php endforeach; ?>
        </div>
        <dl class="bintang-facts">
            <?php foreach ($wk['lambang'] as $nama => $isi): ?><div><dt><?= $e($nama) ?></dt><dd><?= $e($isi) ?></dd></div><?php endforeach; ?>
            <div><dt>Sedekah</dt><dd><?= $e($wk['sedekah'] !== '' ? ucfirst($wk['sedekah']) : 'Tidak disebutkan dalam kitab') ?></dd></div>
            <div><dt>Bertemu lagi dengan wetonmu</dt><dd><?= $e($dalam['waktu']['pawukonBerikut']) ?></dd></div>
        </dl>
    </div>
    <?php
    $kartu('bintang', 'Lambang wuku', 'Tanda bawaanmu', 'Wuku ' . $wk['nama'], [['Makna', $lambangLain]]);
    $kartu('awas', 'Pesan wuku', 'Yang perlu dijaga', 'Wuku ' . $wk['nama'], [['Makna', $wk['jaga']], ['Saat pekan wukumu tiba', 'Weton dan wuku kelahiranmu hanya bertemu sekali dalam 210 hari. Yang berikutnya jatuh pada ' . $dalam['waktu']['pawukonBerikut'] . '. Selama pekan itu, ' . $pesanKala . '.']], 'bd-jaga');
    ?>
    <p class="bd-tautan"><a href="<?= $e($wk['path']) ?>">Baca cerita lengkap Wuku <?= $e($wk['nama']) ?></a></p>
</section>

<section class="bd-bab" id="perlambang" aria-labelledby="perlambang-title">
    <p class="eyebrow">Primbon Jawa No. 104, 106, dan 107</p>
    <h3 id="perlambang-title">Tiga perlambang jalan hidup</h3>
    <p class="bd-awal">Orang Jawa menyimpan nasihat dalam gambar: laut, tunggul kayu, harimau, atau bulan. Tiga hitungan di bawah ini membagi angka kelahiranmu dengan cara berbeda, dan masing-masing memberi satu gambar untuk direnungkan.</p>
    <?php
    $gambarLambang = ['Segara wasesa' => 'air', 'Tunggak semi' => 'tunas', 'Satriya wibawa' => 'keris', 'Sumur sinaba' => 'air', 'Bumi kapetak' => 'gunung', 'Satriya wirang' => 'keris', 'Lebu katiup angin' => 'angin',
        'Dangu watu' => 'gunung', 'Jagur macan' => 'mata', 'Gigis bumi' => 'gunung', 'Kerangan srengenge' => 'matahari', 'Nohan rembulan' => 'bulan', 'Wogan uler' => 'tunas', 'Tulus banyu' => 'air', 'Wurung geni' => 'api', 'Dadi kayu' => 'pohon',
        'Ginuron, keringan' => 'lampu', 'Dur, raben, apesan' => 'awas', 'Nglampra, mblaur' => 'kompas', 'Bramapanas' => 'api', 'Kuwat kemenangan' => 'keris', 'Cantula' => 'bicara', 'Punjul' => 'mahkota', 'Ilmu lantipan' => 'lampu'];
    foreach ($dalam['perlambang'] as [$cara, $no, [$nama, $kiasan, $petikan, $bacaan]]) {
        $kartu($gambarLambang[$nama] ?? 'bintang', $cara . ', No. ' . $no, $nama, $kiasan, [['petikan', 'Petikan Primbon', $petikan], ['Makna', $bacaan]]);
    }
    ?>
</section>
