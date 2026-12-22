<?php /** Daftar artikel tanggal lahir dalam satu tahun, dikelompokkan per bulan. */ ?>
<article class="weton-detail birth-article">
    <nav class="birth-breadcrumb" aria-label="Lokasi halaman"><a href="/">Home</a> / <a href="<?= ArticleData::listingPath() ?>">Artikel</a></nav>
    <header class="detail-intro"><p class="eyebrow">Weton kelahiran</p><h1>Weton kelahiran tahun <?= $birthYear ?></h1><p>Pilih tanggal lahir untuk melihat weton, neptu, dan gambaran wataknya. Weton di daftar ini berlaku untuk kelahiran sebelum pukul 18.00.</p></header>
    <nav class="birth-months" aria-label="Pilih bulan"><?php foreach (BirthArticle::BULAN as $nomor => $bulan): ?><a href="<?= BirthArticle::monthPath($birthYear, $nomor) ?>"><?= $bulan ?></a><?php endforeach; ?></nav>
    <nav class="birth-months" aria-label="Pilih tahun"><?php foreach (BirthArticle::TAHUN_TERBIT as $year): ?><a href="<?= BirthArticle::yearPath($year) ?>"<?= $year === $birthYear ? ' aria-current="page"' : '' ?>><?= $year ?></a><?php endforeach; ?></nav>
    <?php $bulanAktif = 0; foreach (BirthArticle::datesInYear($birthYear) as $date): $bulanTanggal = (int) $date->format('n'); ?>
        <?php if ($bulanTanggal !== $bulanAktif): if ($bulanAktif) echo '</div></section>'; $bulanAktif = $bulanTanggal; $namaBulan = BirthArticle::BULAN[$bulanTanggal]; ?>
        <section class="watak-section" id="<?= strtolower($namaBulan) ?>"><div class="watak-intro"><h2><?= $namaBulan ?> <?= $birthYear ?></h2></div><div class="birth-calendar">
        <?php endif; ?>
        <a href="<?= BirthArticle::path($date) ?>"><strong><?= $date->format('j') ?> <?= $namaBulan ?></strong><small><?= htmlspecialchars(BirthArticle::neptu($date)['weton']) ?></small></a>
    <?php endforeach; ?></div></section>
</article>
