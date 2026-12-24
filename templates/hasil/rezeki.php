<?php
$s = $dalam['srigati']; $ini = $s['ini']; [$namaNilai, $gambaran, $tingkat, $makna, $saran] = $s['arti'];
$gambarNilai = static fn(int $n): string => match (true) { $n === 1 => 'gunung', $n <= 4 => 'tunas', $n <= 6 => 'padi', default => 'rumah' };
$petikan = match (true) {
    $ini['nilai'] <= 3 => 'Jika jatuh pada angka-angka kecil, kurang beruntung sehingga hidupnya kurang mengenyam kenikmatan.',
    $ini['nilai'] === 4 => 'Paling banyak, jatuh pada angka 9 sedangkan untuk yang terendah jatuh pada angka 1.',
    default => 'Jika jatuh pada angka-angka yang besar, artinya banyak beruntung dan senang hatinya.',
};
?>
<section class="pal-srigati-section bd-bab" id="rezeki" aria-labelledby="pal-title">
    <p class="eyebrow">Primbon Jawa No. 96, Pal Srigati</p>
    <h3 id="pal-title">Musim rezekimu setiap enam tahun</h3>
    <p class="bd-awal">Kitab memberi nilai 1 sampai 9 untuk setiap enam tahun hidupmu, dihitung dari neptu. Makin besar angkanya, makin longgar rezeki dan makin senang hati. Nama Srigati mengingatkan orang Jawa pada Dewi Sri, dewi padi. Karena itu kami menjelaskan tiap angka dengan gambaran sawah, mulai dari tanah yang diistirahatkan sampai lumbung yang penuh.</p>

    <div class="pal-grid">
        <article class="pal-current-card">
            <p class="pal-card-kicker">Musimmu sekarang</p>
            <p class="pal-value"><?= $ini['nilai'] ?><span>dari 9</span></p>
            <p class="pal-nama"><?= $e($namaNilai) ?></p>
            <p class="pal-value-caption"><?= $e(ucfirst($gambaran)) ?></p>
            <div class="pal-stat-grid">
                <div><small>Neptu</small><strong><?= $s['neptu'] ?></strong></div>
                <div><small>Usiamu</small><strong><?= $s['usia'] ?> <em>th</em></strong></div>
                <div><small>Keadaan</small><strong class="pal-tingkat"><?= $e($tingkat) ?></strong></div>
            </div>
            <p class="pal-interpretation">Musim ini berlaku pada umur <?= $ini['usia'] ?> tahun, dan berakhir pada <?= $e($s['sampai']) ?>.</p>
        </article>

        <aside class="pal-timeline">
            <div class="pal-timeline-heading"><div><p>Lintasan hidup</p><h4>Musim demi musim</h4></div><span>Nilai 1 sampai 9</span></div>
            <div class="pal-timeline-list">
                <?php foreach ($s['baris'] as $b): ?><div class="pal-timeline-item<?= $b['aktif'] ? ' current' : '' ?>" style="--nilai: <?= $b['nilai'] ?>">
                    <div class="pal-timeline-label"><?= $b['usia'] ?> tahun<small><?= $b['tahun'] ?></small></div>
                    <div class="pal-timeline-bar" aria-hidden="true"></div>
                    <div class="pal-timeline-value"><?= $b['nilai'] ?><small><?= $e($b['nama']) ?></small></div>
                </div><?php endforeach; ?>
            </div>
        </aside>
    </div>

    <?php
    $isi = [['petikan', 'Petikan Primbon', $petikan], ['Makna', array_values(array_filter([$makna, $s['dulu']]))]];
    $isi[] = match ($s['umur']) {
        0 => ['Untuk umur ini', 'Pada umur di bawah 18 tahun, rezeki dibaca lewat keadaan keluarga yang mengasuh. Angka ini menggambarkan suasana rumah, dan tidak ada beban yang perlu ditanggung sang anak karenanya.'],
        1 => ['Saran untukmu', $saran],
        2 => ['Untuk umur ini', $ini['nilai'] <= 3
            ? 'Sesudah umur 60 tahun, angka kecil bisa dibaca sebagai ajakan untuk hidup lebih ringan. Kurangi urusan yang melelahkan, jaga kesehatan, dan terima bantuan anak cucu dengan senang hati.'
            : 'Sesudah umur 60 tahun, angka besar bisa dibaca sebagai waktu menikmati hasil. Luangkan waktu bersama keluarga, dan bagikan cerita serta ilmu yang kamu kumpulkan sepanjang hidup.'],
    };
    $kartu($gambarNilai($ini['nilai']), 'Umur ' . $ini['usia'] . ' tahun', 'Nilai ' . $ini['nilai'] . ', ' . $namaNilai, ucfirst($gambaran), $isi, $ini['nilai'] <= 2 ? 'bd-jaga' : '', '<span class="bd-lencana">' . $e($tingkat) . '</span>');
    if ($s['nanti'] !== null) {
        $n = $s['nanti'];
        $kartu($gambarNilai($n['nilai']), 'Musim berikutnya', 'Nilai ' . $n['nilai'] . ', ' . $n['nama'], 'Umur ' . $n['usia'] . ' tahun, ' . $n['tahun'], [['Mulai ' . $n['mulai'], $n['teks']], ['Gambaran nilainya', BacaanDalamData::SRIGATI[$n['nilai']][3]]], $n['nilai'] <= 2 ? 'bd-jaga' : '');
    }
    if ($s['puncak'] !== null) {
        $p = $s['puncak'];
        $isi = [['Puncak di depanmu', $p['teks']]];
        if ($p['jaga'] !== null) $isi[] = ['Masa yang perlu disiapkan', $p['jaga']];
        $kartu('gunung', 'Puncak berikutnya', 'Umur ' . $p['usia'], 'Nilai ' . $p['nilai'] . ', ' . $p['tahun'], $isi);
    }
    ?>
</section>
