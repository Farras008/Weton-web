<?php
$w = $dalam['waktu']; $hr = $dalam['hari']; $kompas = ['Utara' => 'u', 'Barat' => 'b', 'Timur' => 't', 'Tenggara' => 'g', 'Selatan' => 's'];
$jauh = $w['baik']['nikah'] !== [] && !$w['nikahDekat'];
$tanggalBaik = static fn(string $kunci): array => array_map(static fn(array $b): array => [$b['tanggal'] . ', ' . $b['weton'], $b['jawa'] . '. ' . $b['catatan'] . '.'], $w['baik'][$kunci]);
?>
<section class="bd-bab" id="kalender-pribadi" aria-labelledby="pribadi-title">
    <p class="eyebrow">Primbon Jawa, bab hari baik, saat, dan arah</p>
    <h3 id="pribadi-title">Kalender pribadimu</h3>
    <p class="bd-awal">Weton kembali setiap 35 hari. Banyak keluarga Jawa menandainya dengan bubur merah putih, puasa sehari, atau doa pendek untuk keselamatan. Simpan tanggal-tanggal ini, dan pakai sebagai waktu untuk berhenti sebentar.</p>
    <div class="bd-dua">
        <?php
        $daftar('kalender', 'Wetonmu berikutnya', '', $w['weton']);
        $daftar('awas', 'Hari naasmu, ' . $w['naas']['weton'], 'Hari naas jatuh pada hari ketiga dihitung dari weton. Orang dulu tidak memulai dagang, hajatan, atau perjalanan jauh pada hari ini. Pekerjaan biasa tetap berjalan seperti hari lain.', array_map(static fn(string $t): array => [$t, ''], $w['naas']['tanggal']), '', 'bd-jaga');
        ?>
    </div>

    <h4 class="bd-sela">Tanggal baik tiga bulan ke depan</h4>
    <p class="bd-awal">Orang Jawa memilih hari dengan menyisihkan yang buruk lebih dulu. Kami sudah membuang Taliwangke, Samparwangke, tanggal sangar, dan hari naasmu. Yang tersisa kemudian dicocokkan dengan keperluannya.</p>
    <div class="bd-dua">
        <?php
        $daftar('koin', 'Memulai usaha', 'Hari Sri adalah hari milik Dewi Sri. Kitab menganjurkannya untuk berdagang.', $tanggalBaik('usaha'), 'Belum ada tanggal yang bersih dari pantangan dalam tiga bulan ini.');
        $daftar('rumah', 'Pindah rumah', 'Dua hitungan pindah rumah harus sama-sama baik, dan harinya tidak termasuk larangan bepergian.', $tanggalBaik('pindah'), 'Belum ada tanggal yang lolos kedua hitungan dalam tiga bulan ini.');
        $daftar('dua', 'Menikah', ($jauh ? 'Tiga bulan ini tidak memuat bulan yang baik, jadi kami tampilkan yang terdekat sesudahnya. ' : '') . 'Bulan yang dianggap baik adalah Jumadilakhir, Rejeb, Ruwah, dan Besar. Weton pasanganmu belum ikut dihitung, jadi pastikan hari naasnya juga terhindar.', $tanggalBaik('nikah'), 'Belum ada tanggal yang lolos semua syarat.');
        $daftar('awas', 'Hari yang dilewati', 'Taliwangke dan Samparwangke dikenal sebagai hari sengkala. Orang dulu tidak memulai hajat penting pada hari ini, siapa pun wetonnya.', array_map(static fn(array $s): array => [$s[0] . ', ' . $s[1], $s[2]], $w['sengkala']), 'Tidak ada hari sengkala dalam tiga bulan ini.', 'bd-jaga');
        ?>
    </div>

    <h4 class="bd-sela">Arah pada hari wetonmu</h4>
    <article class="watak-kelahiran-card bd-kartu bd-arah">
        <div class="weton-name"><div class="bd-kompas" role="img" aria-label="<?= $e('Jumlah hitungan yang menyebut tiap arah: ' . implode(', ', array_map(static fn(string $a, int $n): string => "$a $n", array_keys($w['suara']), $w['suara']))) ?>">
            <?php foreach ($kompas as $a => $kelas): if ($a === 'Tenggara' && !isset($w['suara'][$a])) continue; ?><div class="<?= $kelas ?><?= in_array($a, $w['terkuat'], true) ? ' kuat' : '' ?>"><span><?= $a ?></span><strong><?= $w['suara'][$a] ?? 0 ?></strong></div><?php endforeach; ?>
        </div></div>
        <div class="watak-kelahiran-body">
            <p class="makna-label">Arah terkuat: <?= $e(BacaanDalam::gabung($w['terkuat'])) ?></p>
            <p class="watak-kelahiran-makna">Ketika <?= $e("$hr {$dalam['pasaran']}") ?> tiba dan kamu punya urusan penting, empat hitungan memberi petunjuk arah. <?= $e(BacaanDalam::gabung($w['terkuat'])) ?> paling sering disebut, yaitu oleh <?= $w['jumlahTerkuat'] ?> dari 4 hitungan.</p>
            <ul><?php foreach ($w['arah'] as [$nama, $no, $arah, $guna]): ?><li><strong><?= $e($nama) ?>: <?= $e(BacaanDalam::gabung(array_values(array_unique($arah)))) ?></strong><span>No. <?= $no ?>, <?= $e($guna) ?></span></li><?php endforeach; ?></ul>
        </div>
    </article>

    <h4 class="bd-sela">Jam baik pada hari <?= $e($hr) ?></h4>
    <p class="bd-awal">Kitab membagi siang menjadi tujuh saat. Pilih saat ratu untuk urusan yang paling penting, seperti menandatangani perjanjian, berunding, atau berangkat jauh.</p>
    <ol class="bd-saat"><?php foreach ($w['saat'] as [$dari, $sampai, $nama]): [$nilai, $tanda, $arti] = BacaanDalamData::ARTI_SAAT[$nama]; ?><li class="bd-saat-<?= $nama === 'tangguh' ? 'netral' : $tanda ?>"><p><?= $dari ?>.00–<?= $sampai ?>.00</p><strong><?= ucfirst($nama) ?></strong><em><?= $e($nilai) ?></em><span><?= $e($arti) ?></span></li><?php endforeach; ?></ol>
    <div class="bd-simpul"><p class="petikan-label">Hitungan jam yang lain</p><p>Untuk memulai pekerjaan supaya cepat selesai, kitab menyebut jam <?= $w['mulai'] ?>. Ada juga hitungan jam baik dan jam sial: jam <?= $w['jam'][0] ?> dianggap baik, sedangkan jam <?= $w['jam'][1] ?> dihindari. Dua hitungan ini tidak menerangkan siang atau malam, dan hasilnya kadang berbeda dengan tabel di atas. Kalau ragu, pilih jam yang disebut baik oleh lebih dari satu hitungan.</p></div>
</section>

<section class="bd-bab bd-penutup" aria-labelledby="penutup-title">
    <h3 id="penutup-title">Cara membaca hasil ini</h3>
    <p>Teks bertanda kutip dengan label Petikan Primbon diambil dari kitab, sedangkan penjelasannya kami tulis ulang dengan bahasa sekarang. Beberapa kata di kitab memang keras. Orang tua dulu memakainya untuk mengingatkan, lalu menyertainya dengan doa dan sedekah.</p>
    <p>Primbon adalah warisan budaya yang dipakai untuk bercermin. Hasilnya tidak menentukan masa depan, kesehatan, jodoh, atau rezekimu, dan tidak menggantikan nasihat dokter, ahli keuangan, atau orang yang mengenalmu. Ambil bagian yang membuatmu lebih baik, dan simpan sisanya sebagai cerita.</p>
</section>
