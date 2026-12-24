<section class="bd-bab" id="lintasan" aria-labelledby="lintasan-title">
    <p class="eyebrow">Primbon Jawa No. 94, 95, dan 96</p>
    <h3 id="lintasan-title">Lintasan umur dua belas tahunan</h3>
    <p class="bd-awal">Kitab membagi hidup menjadi babak dua belas tahun. Pal Yama membacanya dari neptu, dan Pal Iladuni membacanya dari hari lahir. Kalau keduanya baik, babak itu kami tandai terang. Kalau hanya satu yang baik, tandanya campuran. Setelah umur 60 tahun, putarannya kembali ke awal.</p>
    <ol class="bd-lintas">
        <?php foreach ($dalam['lintasan'] as $b): ?>
            <li class="<?= $b['nada'] ?><?= $b['aktif'] ? ' kini' : '' ?>"<?= $b['aktif'] ? ' aria-current="step"' : '' ?>>
                <header><h4><?= $b['usia'] ?> tahun</h4><p><?= $b['tahun'] ?></p><p class="bd-nada"><?= $b['label'] ?></p></header>
                <div>
                    <?php if ($b['aktif']): ?><p class="bd-kini">Kamu sedang di babak ini</p><?php endif; ?>
                    <p><?= $e($b['tahap']) ?> <?= $e($b['teks']) ?></p>
                    <?php if (!$b['aktif']): ?><p class="bd-hitung">Nilai rezeki Pal Srigati: <?= $b['srigati'][0] === $b['srigati'][1] ? 'tetap ' . $b['srigati'][0] : $b['srigati'][0] . ', lalu ' . $b['srigati'][1] ?>.</p><?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
