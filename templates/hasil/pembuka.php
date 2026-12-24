<?php
/** Bab benang merah. Memakai $dalam dari BacaanDalam dan alat dari muka.php. */
$benang = $dalam['benang'];
$namaKuat = array_map(static fn(array $k): string => lcfirst($k['isi'][0]), $benang['kuat']);
$namaJaga = array_map(static fn(array $k): string => lcfirst($k['isi'][0]), $benang['jaga']);
?>
<section class="bd-bab bd-benang" id="benang-merah" aria-labelledby="benang-title">
    <h3 id="benang-title">Benang merah wetonmu</h3>
    <p class="bd-awal">Kami membaca <?= $benang['dibaca'] ?> hitungan yang berbeda untuk kelahiranmu, lalu mencari sifat yang muncul berulang kali. <?php if ($namaKuat !== []): ?>Yang paling sering kembali adalah <?= $e(BacaanDalam::gabung($namaKuat)) ?>.<?php endif; ?><?php if ($namaJaga !== []): ?> Di sisi lain, hitungan itu juga mengingatkan soal <?= $e(BacaanDalam::gabung($namaJaga)) ?>.<?php endif; ?> Rincian tiap hitungan ada di bab-bab berikutnya.</p>
    <?php
    $gambarSifat = ['Tekun bekerja' => 'palu', 'Mudah diterima orang' => 'dua', 'Tajam berpikir' => 'lampu', 'Kuat dalam kata-kata' => 'bicara', 'Murah hati' => 'hati', 'Berkemauan kuat' => 'gunung', 'Pembawaan tenang' => 'air', 'Jalan rezeki yang terbuka' => 'koin', 'Dihormati orang' => 'pohon',
        'Hati yang cepat panas' => 'api', 'Semangat yang mudah turun' => 'angin', 'Gengsi' => 'mahkota', 'Keinginan yang besar' => 'koin', 'Rasa percaya yang mudah retak' => 'mata', 'Kurang teliti' => 'jam', 'Jalan yang tidak selalu lurus' => 'gunung'];
    foreach ($benang['kuat'] as ['isi' => $isi, 'asal' => $asal]) {
        $kartu($gambarSifat[$isi[0]] ?? 'bintang', 'Kekuatanmu', $isi[0], 'Disebut ' . count($asal) . ' hitungan: ' . BacaanDalam::gabung($asal), [['petikan', 'Ungkapan Jawa', $isi[2], $isi[3]], ['Makna', $isi[1]], ['Saran untukmu', $isi[4]]]);
    }
    foreach ($benang['jaga'] as ['isi' => $isi, 'asal' => $asal]) {
        $kartu($gambarSifat[$isi[0]] ?? 'awas', 'Yang perlu dijaga', $isi[0], 'Disebut ' . count($asal) . ' hitungan: ' . BacaanDalam::gabung($asal), [['Makna', $isi[1]], ['Saran untukmu', $isi[2]]], 'bd-jaga');
    }
    ?>
</section>
