<section class="bd-bab" id="lintasan" aria-labelledby="lintasan-title">
    <p class="eyebrow">Primbon Jawa No. 94, 95, dan 96</p>
    <h3 id="lintasan-title">Lintasan umur dua belas tahunan</h3>
    <p class="bd-awal">Kitab membagi hidup menjadi babak dua belas tahun. Pal Yama membacanya dari neptu, dan Pal Iladuni membacanya dari hari lahir. Kalau keduanya baik, babak itu kami tandai terang. Kalau hanya satu yang baik, tandanya campuran. Setelah umur 60 tahun, putarannya kembali ke awal.</p>
    <div class="bd-lintas">
        <?php foreach ($dalam['lintasan'] as $b) {
            $isi = [];
            if ($b['aktif']) $isi[] = ['petikan', 'Kamu sedang di babak ini', $b['iladuni'][0], ucfirst($b['iladuni'][1]) . '.'];
            $isi[] = [$b['aktif'] ? 'Makna' : $b['iladuni'][0] . ', ' . $b['iladuni'][1], $b['tahap'] . ' ' . $b['teks']];
            if (!$b['aktif']) $isi[] = ['Nilai rezeki Pal Srigati', $b['srigati'][0] === $b['srigati'][1] ? 'Tetap ' . $b['srigati'][0] . ' sepanjang babak ini, pada skala 1 sampai 9.' : $b['srigati'][0] . ' pada enam tahun pertama, lalu ' . $b['srigati'][1] . ' pada enam tahun berikutnya.'];
            $kartu(['terang' => 'matahari', 'campur' => 'bulan', 'jaga' => 'awas'][$b['nada']], 'Umur', str_replace(' sampai ', '–', $b['usia']) . ' tahun', str_replace(' sampai ', '–', $b['tahun']), $isi, 'bd-' . $b['nada'] . 'an' . ($b['aktif'] ? ' bd-kini' : ''), '<span class="bd-lencana">' . $b['label'] . '</span>');
        } ?>
    </div>
</section>
