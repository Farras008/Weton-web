<?php /** Daftar artikel dalam satu tema ($tema). */ [$nama, $ringkas] = ArticleData::TEMA[$tema]; ?>
<div class="weton-detail birth-article news-page">
    <nav class="birth-breadcrumb" aria-label="Lokasi halaman"><a href="/">Home</a> / <a href="<?= ArticleData::listingPath() ?>">Artikel</a></nav>
    <header class="news-masthead"><div><p class="eyebrow">Primbon dan budaya Jawa</p><h1><?= htmlspecialchars($nama) ?></h1></div><p><?= htmlspecialchars($ringkas) ?>.</p></header>
    <div class="news-list"><?php foreach (ArticleData::tema($tema) as $itemSlug => $item): ?><article class="news-card"><div class="news-thumb"><?php $ikonTema = $tema; require __DIR__ . '/ikon-tema.php'; ?></div><div class="news-body"><h2><a href="<?= ArticleData::path($itemSlug) ?>"><?= htmlspecialchars($item['title']) ?></a></h2><p class="news-excerpt"><?= htmlspecialchars($item['intro']) ?></p><p class="news-meta"><?= htmlspecialchars($item['reading_time']) ?></p></div></article><?php endforeach; ?></div>
    <section aria-labelledby="topik-title"><h2 class="news-heading" id="topik-title">Topik lainnya</h2><nav class="birth-months" aria-label="Topik artikel"><?php foreach (ArticleData::TEMA as $kunci => [$judul]): if ($kunci !== $tema): ?><a href="<?= ArticleData::temaPath($kunci) ?>"><?= htmlspecialchars($judul) ?></a><?php endif; endforeach; ?></nav></section>
</div>
