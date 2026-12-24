<?php
/** Etalase isi hasil lengkap di tampilan awal: angka, tujuh hitungan yang masih tertutup, dan cuplikan tiap bab. */
$tahunIni = (int) ArtikelHitung::hariIni()->format('Y');
$tertutup = [
    ['dua', 'Sisa sembilan', 'Saling mencintai, banyak rezeki, banyak godaan, dan ' . (count(BacaanJodohData::ARTI_SEMBILAN) - 3) . ' kemungkinan lain'],
    ['tunas', 'Hitungan empat', 'Gonto, Gembili, Sri, atau Punggel'],
    ['matahari', 'Pertemuan hari', 'Kaya, dicintai orang banyak, atau sering bertengkar'],
    ['mahkota', 'Hitungan tujuh', 'Dari Wasesa Segara sampai Lebu Katiup Angin'],
    ['padi', 'Hitungan lima', 'Sri, Dana, Lara, Pati, atau Lungguh'],
    ['kalender', 'Tanggal lahir Jawa', 'Wali, Penghulu, atau Pengantin'],
    ['bintang', 'Hitungan tiga', 'Begja, Lara, atau Pati'],
];
?>
<section class="jd-etalase" id="isi-hasil" aria-labelledby="etalase-title">
    <header>
        <h2 id="etalase-title">Yang akan terbuka <em>tentang kalian</em></h2>
        <p>Satu kali hitung membuka enam bab, disusun khusus dari dua tanggal lahir. Ini yang akan kalian lihat.</p>
    </header>
    <dl class="jd-angka">
        <div><dt>hitungan kitab dibaca sekaligus</dt><dd>7</dd></div>
        <div><dt>tahun musim rezeki berdua</dt><dd>24</dd></div>
        <div><dt>bulan ke depan ditelusuri untuk hari akad</dt><dd>12</dd></div>
        <div><dt>watak dipertemukan dalam satu rumah</dt><dd>2</dd></div>
    </dl>
    <div class="jd-bento">
        <article class="jd-b-hitungan">
            <h3>Tujuh kartu nasib pasangan</h3>
            <p>Setiap kartu berisi petikan Primbon, maknanya untuk kalian, dan yang bisa dilakukan. Kartu mana yang keluar bergantung pada weton kalian.</p>
            <ol><?php foreach ($tertutup as [$g, $nama, $bisa]): ?><li><?= $ikon($g) ?><b aria-hidden="true">?</b><strong><?= $nama ?></strong><span><?= $bisa ?></span></li><?php endforeach; ?></ol>
        </article>

        <article class="jd-b-simpul">
            <svg viewBox="0 0 200 112" fill="none" stroke-width="15" aria-hidden="true"><?php for ($i = 0; $i < 7; $i++): [$a, $b] = [M_PI * (1 - ($i + .07) / 7), M_PI * (1 - ($i + .93) / 7)]; ?><path stroke="<?= $i < 4 ? '#f2d590' : 'rgba(242,213,144,.24)' ?>" d="<?= sprintf('M%.1f %.1fA88 88 0 0 1 %.1f %.1f', 100 + 88 * cos($a), 102 - 88 * sin($a), 100 + 88 * cos($b), 102 - 88 * sin($b)) ?>"/><?php endfor; ?></svg>
            <strong>? dari 7</strong>
            <h3>Kesimpulan yang jujur</h3>
            <p>Berapa hitungan yang menilai kalian baik, berapa yang memberi peringatan, dan apa artinya kalau digabung.</p>
        </article>

        <article class="jd-b-watak">
            <div class="jd-dua-ikon"><?= $ikon('matahari'), $ikon('bulan') ?></div>
            <h3>Dua watak, satu rumah</h3>
            <p>Cara masing-masing menyayangi, apa yang dibutuhkan, siapa menenangkan siapa, dan sisi rawan yang muncul bersamaan.</p>
        </article>

        <article class="jd-b-rezeki">
            <h3>Musim rezeki berdua sampai <?= $tahunIni + 23 ?></h3>
            <p>Kapan kalian sama-sama lapang, kapan yang satu menopang yang lain, dan kapan sebaiknya menyimpan.</p>
            <div class="jd-cuplik" aria-hidden="true"><?php foreach ([[5, 2], [2, 6], [3, 3], [6, 5], [8, 4], [2, 1]] as [$x, $y]): ?><span><i style="--n:<?= $x ?>"></i><i style="--n:<?= $y ?>"></i></span><?php endforeach; ?></div>
            <small>Contoh tampilan</small>
        </article>

        <article class="jd-b-akad">
            <h3>Hari dan jam akad</h3>
            <p>Tanggal setahun ke depan yang bersih dari pantangan dan dari hari naas kalian berdua, lengkap dengan jam akadnya.</p>
            <div class="jd-undangan" aria-hidden="true"><small>Contoh</small><strong>Rabu Pon</strong><span>Akad pukul 06.00 sampai 08.23</span></div>
        </article>

        <article class="jd-b-rawat">
            <h3>Penolak dan kesepakatan rumah</h3>
            <p>Kalau ada hasil yang kurang baik, kalian juga mendapat penolak menurut kitab, aturan kecil untuk rumah, dan bahan obrolan sebelum akad.</p>
            <blockquote>“<?= $e(BacaanJodohData::OBROLAN[5][1]) ?>”</blockquote>
        </article>
    </div>
    <?php if ($orang === null): ?><p class="jd-ajak"><a href="#isi-data">Isi dua tanggal lahir <span aria-hidden="true">↑</span></a><span><?= PaymentService::JODOH_BERBAYAR ? "Pertemuan weton bisa dilihat gratis. Hasil lengkapnya $harga, sekali bayar." : 'Hasil lengkapnya sedang gratis.' ?></span></p><?php endif; ?>
</section>
