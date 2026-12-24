<?php
/** Bagian gratis: pertemuan dua weton, daftar isi yang terkunci, dan tombol bayar. */
$kunci = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>';
$banyakHitungan = BacaanJodoh::banyakHitungan(...$pasangan);
$lambang = array_map(static fn(array $o): string => BacaanDalamData::HARI[str_replace('Minggu', 'Ahad', $o['neptu']['hari'])][0], $orang);
?>
<section class="weton-detail service-result-complete jd-hasil hw hw-pratinjau" id="hasil" tabindex="-1" aria-labelledby="hasil-judul">
    <header class="detail-intro"><p class="eyebrow">Pertemuan weton kalian</p><h2 id="hasil-judul"><?= $e($lambang['pria']) ?> bertemu <?= $e(lcfirst($lambang['wanita'])) ?></h2></header>
    <?php $temu($orang); ?>
    <p class="bd-awal">Neptu kalian sudah terhitung, dan jumlahnya <?= $orang['pria']['neptu']['totalNeptu'] + $orang['wanita']['neptu']['totalNeptu'] ?>. Angka ini lalu dibagi dengan beberapa cara, dan tiap cara membaca sisi yang berbeda: rezeki, watak, keturunan, sampai kerukunan. Hasilnya bisa saling menguatkan, bisa juga berlainan.</p>
    <div class="jd-beli">
        <div>
            <h3>Isi hasil lengkap kalian</h3>
            <ul>
                <?php foreach (['Hasil ' . [4 => 'empat', 'lima', 'enam', 'tujuh'][$banyakHitungan] . ' hitungan kitab dan artinya', 'Kesimpulan: berapa yang baik dan berapa yang perlu dijaga', 'Dua watak dalam satu rumah', 'Musim rezeki berdua sampai ' . ((int) ArtikelHitung::hariIni()->format('Y') + 23), 'Tanggal akad setahun ke depan, lengkap dengan jamnya', 'Penolak menurut kitab, kesepakatan rumah, dan bahan obrolan'] as $isi): ?><li><?= $kunci ?><span><?= $e($isi) ?></span></li><?php endforeach; ?>
            </ul>
        </div>
        <form data-kasera-payment-form data-produk="jodoh" method="post">
            <p>Sekali bayar</p><strong><?= $harga ?></strong>
            <input type="hidden" name="product" value="jodoh"><input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <?php foreach ($orang as $peran => $o): ?><input type="hidden" name="<?= $peran ?>_lahir" value="<?= $o['lahir']->format('Y-m-d') ?>"><input type="hidden" name="<?= $peran ?>_waktu" value="<?= $e($o['waktu']) ?>"><?php endforeach; ?>
            <button type="submit">Buka hasil lengkap <span class="button-arrow" aria-hidden="true">→</span></button>
            <small>Bayar dengan QRIS dari bank atau dompet digital apa saja. Hasil terbuka di halaman ini setelah pembayaran masuk, tanpa email dan tanpa akun.</small>
        </form>
    </div>
</section>
