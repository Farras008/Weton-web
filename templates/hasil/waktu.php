<?php $w = $dalam['waktu']; $hr = $dalam['hari']; $kompas = ['Utara' => 'u', 'Barat' => 'b', 'Timur' => 't', 'Tenggara' => 'g', 'Selatan' => 's']; ?>
<section class="bd-bab" id="kalender-pribadi" aria-labelledby="pribadi-title">
    <p class="eyebrow">Primbon Jawa No. 154, 155, 157, 159, 160, 161, dan 163</p>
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
    <div class="bd-narasi">
        <h4>Jam dan hari untuk mencari nafkah</h4>
        <p>Untuk hari <?= $e($hr) ?>, kitab menyebut jam <?= $w['jam'][0] ?> sebagai jam baik, serta jam <?= $w['jam'][1] ?> sebagai jam yang dihindari. Kitab tidak menerangkan siang atau malam, jadi angkanya bisa dibaca untuk keduanya.</p>
        <p>Untuk berdagang, pilihan terbaiknya adalah hari Sri, hari milik Dewi Sri yang memberi kemakmuran. <?= $w['wetonSri'] ? 'Wetonmu sendiri termasuk hari Sri, sehingga setiap kali datang ia dianggap baik untuk memulai usaha. ' : '' ?>Yang terdekat adalah <?= $e(BacaanDalam::gabung(array_map(static fn(array $s): string => "{$s[1]} pada {$s[0]}", $w['sri']))) ?>. Hari Sri berlaku untuk semua orang, apa pun wetonnya.</p>
    </div>
</section>

<section class="bd-bab bd-penutup" aria-labelledby="penutup-title">
    <h3 id="penutup-title">Cara membaca hasil ini</h3>
    <p>Teks bertanda kutip diambil dari Primbon Jawa, sedangkan penjelasannya kami tulis ulang dengan bahasa sekarang. Beberapa kata di kitab memang keras. Orang tua dulu memakainya untuk mengingatkan, lalu menyertainya dengan doa dan sedekah.</p>
    <p>Primbon adalah warisan budaya yang dipakai untuk bercermin. Hasilnya tidak menentukan masa depan, kesehatan, jodoh, atau rezekimu, dan tidak menggantikan nasihat dokter, ahli keuangan, atau orang yang mengenalmu. Ambil bagian yang membuatmu lebih baik, dan simpan sisanya sebagai cerita.</p>
</section>
