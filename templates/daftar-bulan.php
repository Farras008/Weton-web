<?php /** Daftar artikel satu bulan, bergaya berita. */ [$tahun, $bulanNomor] = $birthMonth; $namaBulan = BirthArticle::BULAN[$bulanNomor]; ?>
<div class="weton-detail birth-article news-page">
    <nav class="birth-breadcrumb" aria-label="Lokasi halaman"><a href="/">Home</a> / <a href="<?= ArticleData::listingPath() ?>">Artikel</a> / <a href="<?= BirthArticle::yearPath($tahun) ?>">Weton <?= $tahun ?></a></nav>
    <header class="news-masthead"><div><p class="eyebrow">Weton kelahiran</p><h1>Weton <?= $namaBulan ?> <?= $tahun ?></h1></div><p>Artikel untuk setiap tanggal lahir di bulan <?= $namaBulan ?> <?= $tahun ?>.</p></header>
    <nav class="birth-months" aria-label="Pilih bulan"><?php foreach (BirthArticle::BULAN as $nomor => $bulan): ?><a href="<?= BirthArticle::monthPath($tahun, $nomor) ?>"<?= $nomor === $bulanNomor ? ' aria-current="page"' : '' ?>><?= $bulan ?></a><?php endforeach; ?></nav>
    <div class="news-list"><?php $newsLead = false; $newsTag = 'h2'; foreach (BirthArticle::datesInMonth($tahun, $bulanNomor) as $newsDate) require __DIR__ . '/kartu-berita.php'; ?></div>
</div>
