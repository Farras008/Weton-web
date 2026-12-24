<?php
/** Penjelasan untuk pembaca dan mesin pencari di bawah form kecocokan jodoh. */
require_once __DIR__ . '/../../lib/ArticleData.php';
$tanya = [
    ['Apakah weton menentukan jadi atau tidaknya pernikahan?', 'Tidak. Hitungan jodoh adalah kebiasaan budaya yang dipakai keluarga Jawa untuk berjaga-jaga. Banyak pasangan dengan hasil kurang baik tetap menikah, lalu memilih hari yang bersih atau mengadakan selamatan.'],
    ['Bagaimana kalau hasil hitungannya berbeda-beda?', 'Itu wajar. Kitab memuat banyak cara menghitung yang datang dari kebiasaan berbeda. Karena itu kami menampilkan semuanya dan menyebutkan berapa yang baik serta berapa yang memberi peringatan.'],
    ['Apa yang terjadi kalau salah satu lahir malam?', 'Hari Jawa berganti saat matahari terbenam. Kelahiran pukul 18.00 atau sesudahnya memakai weton hari berikutnya, dan neptunya bisa berubah.'],
    ['Kami sudah menikah. Apakah masih berguna?', 'Bisa. Bagian watak, musim rezeki, dan kesepakatan rumah ditulis untuk kehidupan sehari-hari, jadi cocok juga untuk pasangan yang sudah lama bersama.'],
    ['Berapa biayanya?', !PaymentService::JODOH_BERBAYAR ? 'Hasil lengkapnya sedang gratis, tanpa akun dan tanpa email.' : "Pertemuan weton dan jumlah neptu bisa dilihat gratis. Hasil lengkapnya $harga sekali bayar dengan QRIS, tanpa akun dan tanpa email."],
];
?>
<section class="jd-jelas" aria-labelledby="jelas-title">
    <div class="jd-contoh">
        <h2 id="jelas-title">Cara menghitung jodoh dari weton</h2>
        <p>Setiap hari dan pasaran punya angka yang disebut neptu. Neptu kedua calon dijumlahkan, dibagi dengan angka tertentu, lalu sisanya dicari artinya dalam kitab. Angka pembaginya berbeda-beda, dan tiap pembagi membaca satu urusan.</p>
        <dl class="jd-tabel"><?php foreach (BacaanJodohData::TOPIK as $no => [$topik, $cara]): ?><div><dt><?= $topik ?></dt><dd><?= $cara ?>. <small>No. <?= $no ?></small></dd></div><?php endforeach; ?></dl>
        <div class="jd-misal">
        <h3>Contoh sepasang calon</h3>
        <p>Pihak pria lahir Rabu Pon. Rabu bernilai 7 dan Pon bernilai 7, jadi neptunya 14. Pihak wanita lahir Kamis Pahing, dengan nilai 8 dan 9, jadi neptunya 17. Jumlah mereka 31.</p>
        <p>Untuk kecukupan dan ketenteraman, 31 dibagi lima dan bersisa 1. Sisa satu disebut Sri, tanda rumah yang berkecukupan. Untuk nasib hubungan ceritanya berbeda: 14 bersisa 5 dan 17 bersisa 8, dan kitab membaca pertemuan 5 dengan 8 sebagai banyak rintangan.</p>
        <p>Dari contoh ini terlihat bahwa satu hitungan saja belum cukup. Orang tua dulu membandingkan beberapa hasil sebelum memberi restu. Setelah restu turun, barulah keluarga membicarakan <a href="<?= ArticleData::temaPath('pengantin') ?>">adat pengantin</a> dari lamaran sampai panggih.</p>
        </div>
    </div>

    <div class="jd-tanya">
        <h2>Pertanyaan yang sering muncul</h2>
        <div class="article-faq">
        <?php foreach ($tanya as [$t, $jawab]): ?><details><summary><?= $e($t) ?></summary><p><?= $e($jawab) ?></p></details><?php endforeach; ?></div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(static fn(array $t): array => ['@type' => 'Question', 'name' => $t[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $t[1]]], $tanya)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
