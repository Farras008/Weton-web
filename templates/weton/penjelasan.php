<?php
/** Penjelasan untuk pembaca dan mesin pencari di bawah cek weton. */
$tanya = [
    ['Apa itu weton?', 'Weton adalah gabungan hari dan pasaran pada saat seseorang lahir, misalnya Minggu Pahing. Tujuh hari dan lima pasaran berputar bersama, sehingga ada 35 weton dan setiap weton kembali tiap 35 hari.'],
    ['Saya lahir malam. Wetonnya ikut hari apa?', 'Hari Jawa berganti saat matahari terbenam. Kelahiran pukul 18.00 atau sesudahnya memakai weton hari berikutnya. Lahir Sabtu malam, misalnya, dihitung sebagai Minggu.'],
    ['Bagaimana kalau tidak tahu jam lahirnya?', 'Coba kedua pilihan jam dan bandingkan. Weton dan neptunya bisa dilihat gratis. Orang tua biasanya masih ingat apakah kelahiran itu sebelum atau sesudah magrib.'],
    ['Apakah weton bayi bisa dicek?', 'Bisa. Masukkan tanggal lahir bayi, dan tanggal wetonan berikutnya ikut muncul. Banyak keluarga Jawa memakainya untuk menentukan hari selapanan, 35 hari setelah lahir.'],
    ['Apakah weton menentukan nasib?', 'Tidak. Weton adalah warisan budaya yang dipakai untuk bercermin dan berhati-hati. Keputusan tentang pekerjaan, kesehatan, dan pasangan tetap di tanganmu.'],
    ['Berapa biayanya?', "Weton, neptu, tanggal Jawa, dan wuku bisa dilihat gratis. Hasil lengkap dua belas bab $harga sekali bayar dengan QRIS, tanpa akun dan tanpa email."],
];
$nilai = ['Neptu hari' => ['Minggu' => 5, 'Senin' => 4, 'Selasa' => 3, 'Rabu' => 7, 'Kamis' => 8, 'Jumat' => 6, 'Sabtu' => 9], 'Neptu pasaran' => ['Legi' => 5, 'Pahing' => 9, 'Pon' => 7, 'Wage' => 4, 'Kliwon' => 8]];
?>
<section class="jd-jelas" aria-labelledby="jelas-title">
    <div class="jd-contoh">
        <h2 id="jelas-title">Cara menghitung weton dari tanggal lahir</h2>
        <p>Orang Jawa memakai dua putaran waktu sekaligus. Yang pertama tujuh hari, dari Minggu sampai Sabtu. Yang kedua lima pasaran, yaitu Legi, Pahing, Pon, Wage, dan Kliwon. Hari lahirmu menurut kedua putaran itulah wetonmu, dan jumlah nilainya disebut neptu.</p>
        <div><?php foreach ($nilai as $judul => $isi): ?>
            <h3 class="cw-nilai-judul"><?= $judul ?></h3>
            <dl class="cw-nilai"><?php foreach ($isi as $nama => $angka): ?><div><dt><?= $nama ?></dt><dd><?= $angka ?></dd></div><?php endforeach; ?></dl><?php endforeach; ?>
        </div>
        <div class="jd-misal">
        <h3>Contoh menghitungnya</h3>
        <p>Seseorang lahir 17 Mei 1998 pukul sembilan pagi. Hari itu Minggu, dan pasarannya Pahing. Minggu bernilai 5 dan Pahing bernilai 9, jadi neptunya 14.</p>
        <p>Kalau ia lahir pukul tujuh malam, hitungannya sudah masuk Senin Pon. Senin bernilai 4 dan Pon bernilai 7, sehingga neptunya 11. Selisih beberapa jam mengubah weton dan semua bacaannya.</p>
        <p>Mau mencoba dengan tangan? Ikuti <a href="<?= ArticleData::path('cara-menghitung-weton-kelahiran') ?>">cara menghitung weton langkah demi langkah</a>, atau baca <a href="<?= ArticleData::temaPath('neptu') ?>">arti tiap neptu</a>.</p>
        </div>
    </div>

    <div class="jd-tanya">
        <h2>Pertanyaan yang sering muncul</h2>
        <div class="article-faq">
        <?php foreach ($tanya as [$t, $jawab]): ?><details><summary><?= $e($t) ?></summary><p><?= $e($jawab) ?></p></details><?php endforeach; ?></div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(static fn(array $t): array => ['@type' => 'Question', 'name' => $t[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $t[1]]], $tanya)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
