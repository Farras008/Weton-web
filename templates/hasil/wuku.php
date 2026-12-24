<?php $wk = $dalam['wuku']; [$ungkapan, $arti, $lambangLain] = $wk['ungkapan']; ?>
<section class="bd-bab" id="wuku" aria-labelledby="wuku-title">
    <p class="eyebrow">Primbon Jawa No. 118</p>
    <h3 id="wuku-title">Wuku kelahiranmu</h3>
    <p class="bd-awal">Wuku adalah putaran tiga puluh pekan. Kitab memberi tiap pekan seorang dewa, sebatang pohon, dan seekor burung, lalu membaca watak kelahiran dari gambar itu.</p>
    <div class="bd-wuku">
        <div class="bd-wuku-nama"><p>Wuku ke-<?= $wk['nomor'] ?> dari 30</p><h4><?= $e($wk['nama']) ?></h4><p class="bd-ungkapan"><strong><?= $e($ungkapan) ?></strong><?= $e($arti) ?></p></div>
        <dl class="bd-lambang"><?php foreach ($wk['lambang'] as $nama => $isi): ?><div><dt><?= $e($nama) ?></dt><dd><?= $e($isi) ?></dd></div><?php endforeach; ?></dl>
    </div>
    <div class="bd-narasi">
        <h4>Watak bawaan</h4>
        <?php foreach ($wk['watak'] as $p): ?><p><?= $e($p) ?></p><?php endforeach; ?>
        <h4>Rumah, panji, dan air dalam lambangmu</h4>
        <p><?= $e($lambangLain) ?></p>
        <h4>Pesan yang perlu dijaga</h4>
        <?php foreach ($wk['jaga'] as $p): ?><p><?= $e($p) ?></p><?php endforeach; ?>
        <p><?php if ($wk['sedekah'] !== ''): ?>Orang tua dulu menyertai pesan ini dengan sedekah. Untuk wuku <?= $e($wk['nama']) ?>, kitab menyebut <?= $e($wk['sedekah']) ?>. <?php endif; ?>Pekan wukumu berikutnya bertemu lagi dengan wetonmu pada <?= $e($dalam['waktu']['pawukonBerikut']) ?>. Pertemuan ini hanya terjadi sekali dalam 210 hari. Selama pekan itu, <?= in_array($wk['lambang']['Arah kala'], ['Atas', 'Bawah'], true) ? 'kala berada di ' . $e(lcfirst($wk['lambang']['Arah kala'])) . ', dan orang dulu menghindari memanjat' : 'arah kala berada di ' . $e(lcfirst($wk['lambang']['Arah kala'])) . ', dan orang dulu menghindari bepergian ke sana' ?>.</p>
        <p class="bd-tautan"><a href="<?= $e($wk['path']) ?>">Baca cerita lengkap Wuku <?= $e($wk['nama']) ?></a></p>
    </div>
</section>

<section class="bd-bab" id="perlambang" aria-labelledby="perlambang-title">
    <p class="eyebrow">Primbon Jawa No. 104, 106, dan 107</p>
    <h3 id="perlambang-title">Tiga perlambang jalan hidup</h3>
    <p class="bd-awal">Orang Jawa menyimpan nasihat dalam gambar: laut, tunggul kayu, harimau, atau bulan. Tiga hitungan di bawah ini membagi angka kelahiranmu dengan cara berbeda, dan masing-masing memberi satu gambar untuk direnungkan.</p>
    <?php foreach ($dalam['perlambang'] as [$cara, $no, [$nama, $kiasan, $petikan, $bacaan]]): ?>
        <article class="bd-baris"><header><h4><?= $e($nama) ?></h4><p><?= $e($kiasan) ?></p><p><?= $e($cara) ?>, No. <?= $no ?></p></header><div><blockquote><?= $e($petikan) ?></blockquote><p><?= $e($bacaan) ?></p></div></article>
    <?php endforeach; ?>
</section>
