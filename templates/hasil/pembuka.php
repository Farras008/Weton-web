<?php
/** Daftar isi dan benang merah di awal hasil lengkap. Memakai $dalam dari BacaanDalam. */
$e = static fn($t): string => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
$benang = $dalam['benang'];
$namaKuat = array_map(static fn(array $k): string => lcfirst($k['isi'][0]), $benang['kuat']);
$namaJaga = array_map(static fn(array $k): string => lcfirst($k['isi'][0]), $benang['jaga']);
$daftarIsi = ['benang-merah' => 'Benang merah', 'neptu' => 'Neptu dan arah', 'tanggal-jawa' => 'Tanggal Jawa', 'watak' => 'Watak', 'wuku' => 'Wuku', 'perlambang' => 'Perlambang hidup', 'bintang' => 'Perbintangan', 'pekerjaan' => 'Pekerjaan', 'rezeki' => 'Rezeki', 'lintasan' => 'Lintasan umur', 'jodoh' => 'Jodoh', 'kalender-pribadi' => 'Kalender pribadi'];
?>
<nav class="bd-isi" aria-label="Isi pembacaan"><p>Isi pembacaanmu</p><ol>
    <?php foreach ($daftarIsi as $id => $judul): ?><li><a href="#<?= $id ?>"><?= $e($judul) ?></a></li><?php endforeach; ?>
</ol></nav>

<section class="bd-bab bd-benang" id="benang-merah" aria-labelledby="benang-title">
    <h3 id="benang-title">Benang merah wetonmu</h3>
    <p class="bd-awal">Kami membaca <?= $benang['dibaca'] ?> hitungan yang berbeda untuk kelahiranmu, lalu mencari sifat yang muncul berulang kali. <?php if ($namaKuat !== []): ?>Yang paling sering kembali adalah <?= $e(BacaanDalam::gabung($namaKuat)) ?>.<?php endif; ?><?php if ($namaJaga !== []): ?> Di sisi lain, hitungan itu juga mengingatkan soal <?= $e(BacaanDalam::gabung($namaJaga)) ?>.<?php endif; ?> Rincian tiap hitungan ada di bab-bab berikutnya.</p>
    <?php foreach ($benang['kuat'] as ['isi' => $isi, 'asal' => $asal]): ?>
        <article class="bd-baris">
            <header><h4><?= $e($isi[0]) ?></h4><p>Disebut <?= count($asal) ?> hitungan: <?= $e(BacaanDalam::gabung($asal)) ?></p></header>
            <div><p><?= $e($isi[1]) ?></p><blockquote><strong><?= $e($isi[2]) ?></strong><?= $e($isi[3]) ?></blockquote><p><?= $e($isi[4]) ?></p></div>
        </article>
    <?php endforeach; ?>
    <?php if ($benang['jaga'] !== []): ?><h4 class="bd-sela">Yang perlu kamu jaga</h4><?php endif; ?>
    <?php foreach ($benang['jaga'] as ['isi' => $isi, 'asal' => $asal]): ?>
        <article class="bd-baris bd-jaga">
            <header><h4><?= $e($isi[0]) ?></h4><p>Disebut <?= count($asal) ?> hitungan: <?= $e(BacaanDalam::gabung($asal)) ?></p></header>
            <div><p><?= $e($isi[1]) ?></p><p><?= $e($isi[2]) ?></p></div>
        </article>
    <?php endforeach; ?>
</section>
