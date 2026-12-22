<?php
/** Halaman utama artikel, bergaya portal berita. */
$feed = BirthArticle::feed(new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')), 13);
?>
<div class="weton-detail birth-article news-page">
    <header class="news-masthead"><div><p class="eyebrow">Artikel</p><h1>Kabar Weton</h1></div><p>Artikel weton kelahiran, watak, dan kalender Jawa.</p></header>
    <div class="news-top">
        <section aria-label="Artikel utama"><?php $newsDate = $feed[0]; $newsLead = true; $newsTag = 'h2'; require __DIR__ . '/kartu-berita.php'; ?></section>
        <aside class="news-side" aria-labelledby="panduan-title"><h2 id="panduan-title">Panduan weton</h2><ol><?php foreach (ArticleData::ARTICLES as $itemSlug => $item): ?><li><p class="news-category"><?= htmlspecialchars($item['category']) ?></p><h3><a href="<?= htmlspecialchars(ArticleData::path($itemSlug)) ?>"><?= htmlspecialchars($item['title']) ?></a></h3></li><?php endforeach; ?></ol></aside>
    </div>
    <section aria-labelledby="feed-title"><h2 class="news-heading" id="feed-title">Artikel weton kelahiran</h2><div class="news-list"><?php $newsLead = false; $newsTag = 'h3'; foreach (array_slice($feed, 1) as $newsDate) require __DIR__ . '/kartu-berita.php'; ?></div></section>
    <section aria-labelledby="topik-title"><h2 class="news-heading" id="topik-title">Jelajahi Primbon dan budaya Jawa</h2><div class="topic-grid"><?php foreach (ArticleData::TEMA as $kunci => [$nama, $ringkas]): ?><a class="topic-card" href="<?= ArticleData::temaPath($kunci) ?>"><?php $ikonTema = $kunci; require __DIR__ . '/ikon-tema.php'; ?><strong><?= htmlspecialchars($nama) ?></strong><span><?= htmlspecialchars($ringkas) ?></span><small><?= count(ArticleData::tema($kunci)) ?> artikel</small></a><?php endforeach; ?></div></section>
    <section aria-labelledby="arsip-title"><h2 class="news-heading" id="arsip-title">Cari menurut tahun lahir</h2><nav class="birth-months" aria-label="Tahun lahir"><?php foreach (BirthArticle::TAHUN_TERBIT as $year): ?><a href="<?= BirthArticle::yearPath($year) ?>"><?= $year ?></a><?php endforeach; ?></nav></section>
</div>
