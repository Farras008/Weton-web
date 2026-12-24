<?php $w = $dalam['waktu']; $hr = $dalam['hari']; $kompas = ['Utara' => 'u', 'Barat' => 'b', 'Timur' => 't', 'Tenggara' => 'g', 'Selatan' => 's']; ?>
<section class="bd-bab" id="kalender-pribadi" aria-labelledby="pribadi-title">
    <p class="eyebrow">Primbon Jawa, bab hari baik, saat, dan arah</p>
    <h3 id="pribadi-title">Kalender pribadimu</h3>
    <p class="bd-awal">Weton kembali setiap 35 hari. Banyak keluarga Jawa menandainya dengan bubur merah putih, puasa sehari, atau doa pendek untuk keselamatan. Simpan tanggal-tanggal ini, dan pakai sebagai waktu untuk berhenti sebentar.</p>
    <div class="bd-dua">
        <div>
            <h4>Wetonmu berikutnya</h4>
            <ul class="bd-tanggal"><?php foreach ($w['weton'] as [$tgl, $jw]): ?><li><strong><?= $e($tgl) ?></strong><span><?= $e($jw) ?></span></li><?php endforeach; ?></ul>
        </div>
        <div>
            <h4>Hari naasmu, <?= $e($w['naas']['weton']) ?></h4>
            <ul class="bd-tanggal"><?php foreach ($w['naas']['tanggal'] as $tgl): ?><li><strong><?= $e($tgl) ?></strong></li><?php endforeach; ?></ul>
            <p>Hari naas jatuh pada hari ketiga dihitung dari weton. Orang dulu tidak memulai dagang, hajatan, atau perjalanan jauh pada hari ini. Pekerjaan biasa tetap berjalan seperti hari lain.</p>
        </div>
    </div>
    <h4 class="bd-sela">Tanggal baik tiga bulan ke depan</h4>
    <p class="bd-awal">Orang Jawa memilih hari dengan menyisihkan yang buruk lebih dulu. Kami sudah membuang Taliwangke, Samparwangke, tanggal sangar, dan hari naasmu. Yang tersisa kemudian dicocokkan dengan keperluannya.</p>
    <?php
    $jauh = $w['baik']['nikah'] !== [] && !$w['nikahDekat'];
    $keperluan = [
        ['usaha', 'Memulai usaha', 'Hari Sri adalah hari milik Dewi Sri. Kitab menganjurkannya untuk berdagang.', 'Belum ada tanggal yang bersih dari pantangan dalam tiga bulan ini.'],
        ['pindah', 'Pindah rumah', 'Dua hitungan pindah rumah harus sama-sama baik, dan harinya tidak termasuk larangan bepergian.', 'Belum ada tanggal yang lolos kedua hitungan dalam tiga bulan ini.'],
        ['nikah', 'Menikah', ($jauh ? 'Tiga bulan ini tidak memuat bulan yang baik, jadi kami tampilkan yang terdekat sesudahnya. ' : '') . 'Bulan yang dianggap baik adalah Jumadilakhir, Rejeb, Ruwah, dan Besar. Tanggal ini belum memperhitungkan weton pasanganmu, jadi pastikan hari naasnya juga terhindar.', 'Belum ada tanggal yang lolos semua syarat.'],
    ];
    foreach ($keperluan as [$kunci, $judul, $ket, $kosong]): ?>
        <article class="bd-baris"><header><h4><?= $judul ?></h4></header><div>
            <p><?= $e($ket) ?></p>
            <?php if ($w['baik'][$kunci] === []): ?><p><?= $e($kosong) ?></p><?php else: ?><ul class="bd-tanggal"><?php foreach ($w['baik'][$kunci] as $b): ?><li><strong><?= $e($b['tanggal']) ?>, <?= $e($b['weton']) ?></strong><span><?= $e($b['jawa']) ?>. <?= $e($b['catatan']) ?>.</span></li><?php endforeach; ?></ul><?php endif; ?>
        </div></article>
    <?php endforeach; ?>
    <?php if ($w['sengkala'] !== []): ?><article class="bd-baris"><header><h4>Hari yang dilewati</h4></header><div><p>Taliwangke dan Samparwangke dikenal sebagai hari sengkala. Orang dulu tidak memulai hajat penting pada hari ini, siapa pun wetonnya.</p><ul class="bd-tanggal"><?php foreach ($w['sengkala'] as [$tgl, $wt, $nama]): ?><li><strong><?= $e($tgl) ?>, <?= $e($wt) ?></strong><span><?= $e($nama) ?></span></li><?php endforeach; ?></ul></div></article><?php endif; ?>
    <?php if ($w['winduBerikut'] !== null): ?><div class="bd-narasi"><h4>Ulang tahun windu</h4><p>Setiap delapan tahun Jawa, hari, pasaran, tanggal, bulan, dan nama tahun kelahiranmu bertemu lagi dalam satu hari. <?= $w['windu'] > 0 ? 'Kamu sudah melewatinya ' . $w['windu'] . ' kali, dan yang berikutnya jatuh' : 'Pertemuan pertamamu jatuh' ?> pada <?= $e($w['winduBerikut']) ?>. Pertemuan kedelapan, sekitar umur 62 tahun, dikenal sebagai tumbuk ageng dan biasanya dirayakan bersama anak cucu.</p></div><?php endif; ?>
    <h4 class="bd-sela">Arah pada hari wetonmu</h4>
    <div class="bd-dua bd-arah">
        <div class="bd-kompas" role="img" aria-label="<?= $e('Jumlah hitungan yang menyebut tiap arah: ' . implode(', ', array_map(static fn(string $a, int $n): string => "$a $n", array_keys($w['suara']), $w['suara']))) ?>">
            <?php foreach ($kompas as $a => $kelas): if ($a === 'Tenggara' && !isset($w['suara'][$a])) continue; ?><div class="<?= $kelas ?><?= in_array($a, $w['terkuat'], true) ? ' kuat' : '' ?>"><span><?= $a ?></span><strong><?= $w['suara'][$a] ?? 0 ?></strong></div><?php endforeach; ?>
        </div>
        <div>
            <p>Ketika <?= $e("$hr {$dalam['pasaran']}") ?> tiba dan kamu punya urusan penting, empat hitungan memberi petunjuk arah. <?= $e(BacaanDalam::gabung($w['terkuat'])) ?> paling sering disebut, yaitu oleh <?= $w['jumlahTerkuat'] ?> dari 4 hitungan.</p>
            <ul class="bd-tanggal"><?php foreach ($w['arah'] as [$nama, $no, $arah, $guna]): ?><li><strong><?= $e($nama) ?>: <?= $e(BacaanDalam::gabung(array_values(array_unique($arah)))) ?></strong><span>No. <?= $no ?>, <?= $e($guna) ?></span></li><?php endforeach; ?></ul>
        </div>
    </div>
    <h4 class="bd-sela">Jam baik pada hari <?= $e($hr) ?></h4>
    <p class="bd-awal">Kitab membagi siang menjadi tujuh saat. Pilih saat ratu untuk urusan yang paling penting, seperti menandatangani perjanjian, berunding, atau berangkat jauh.</p>
    <ol class="bd-saat"><?php foreach ($w['saat'] as [$dari, $sampai, $nama]): [$nilai, $tanda, $arti] = BacaanDalamData::ARTI_SAAT[$nama]; ?><li class="<?= $tanda ?>"><strong><?= $dari ?>.00–<?= $sampai ?>.00</strong><p class="bd-nada"><?= ucfirst($nama) ?>, <?= lcfirst($nilai) ?></p><span><?= $e($arti) ?></span></li><?php endforeach; ?></ol>
    <div class="bd-narasi"><p>Untuk memulai pekerjaan supaya cepat selesai, hitungan lain menyebut jam <?= $w['mulai'] ?>. Ada juga hitungan jam baik dan jam sial: jam <?= $w['jam'][0] ?> dianggap baik, sedangkan jam <?= $w['jam'][1] ?> dihindari. Dua hitungan ini tidak menerangkan siang atau malam, dan hasilnya kadang berbeda dengan tabel di atas. Kalau ragu, pilih jam yang disebut baik oleh lebih dari satu hitungan.</p></div>
</section>

<section class="bd-bab bd-penutup" aria-labelledby="penutup-title">
    <h3 id="penutup-title">Cara membaca hasil ini</h3>
    <p>Teks bertanda kutip diambil dari Primbon Jawa, sedangkan penjelasannya kami tulis ulang dengan bahasa sekarang. Beberapa kata di kitab memang keras. Orang tua dulu memakainya untuk mengingatkan, lalu menyertainya dengan doa dan sedekah.</p>
    <p>Primbon adalah warisan budaya yang dipakai untuk bercermin. Hasilnya tidak menentukan masa depan, kesehatan, jodoh, atau rezekimu, dan tidak menggantikan nasihat dokter, ahli keuangan, atau orang yang mengenalmu. Ambil bagian yang membuatmu lebih baik, dan simpan sisanya sebagai cerita.</p>
</section>
