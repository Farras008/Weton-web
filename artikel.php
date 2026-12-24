<?php
require_once __DIR__ . '/lib/ArticleData.php';
require_once __DIR__ . '/lib/BirthArticle.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$isListing = $slug === '';
$article = $isListing ? null : ArticleData::find($slug);
$birthDate = $article === null ? BirthArticle::dateFromSlug($slug) : null;
$birthArticle = $birthDate === null ? null : BirthArticle::build($birthDate);
$birthYear = $article === null ? BirthArticle::yearFromSlug($slug) : null;
$birthMonth = $article === null ? BirthArticle::monthFromSlug($slug) : null;
$wetonInduk = $article === null ? BirthArticle::wetonFromSlug($slug) : null;
$tema = $article === null ? ArticleData::temaFromSlug($slug) : null;
if (!$isListing && $tema === null && $article === null && $birthArticle === null && $birthYear === null && $birthMonth === null && $wetonInduk === null) http_response_code(404);

$pageTitle = $article ? $article['title'] . ' — Weton Online' : ($isListing ? 'Artikel Weton & Kalender Jawa — Weton Online' : 'Artikel tidak ditemukan — Weton Online');
$description = $article['description'] ?? 'Kumpulan artikel dan panduan seputar weton, neptu, pasaran, dan kalender Jawa.';
$canonical = $article ? 'https://weton.online' . ArticleData::canonicalPath($article['slug']) : 'https://weton.online' . ArticleData::listingPath();
$assetBase = '/assets';
if ($tema) {
    $pageTitle = ArticleData::TEMA[$tema][0] . ': Kumpulan Artikel Primbon Jawa | Weton Online';
    $description = ArticleData::TEMA[$tema][1] . '. Baca ' . count(ArticleData::tema($tema)) . ' artikelnya di Weton Online.';
    $canonical = 'https://weton.online' . ArticleData::temaPath($tema);
} elseif ($birthArticle) {
    $pageTitle = $birthArticle['title'] . ' | Weton Online';
    $description = $birthArticle['description'];
    $canonical = 'https://weton.online' . BirthArticle::path($birthDate);
} elseif ($wetonInduk) {
    $pageTitle = BirthArticle::judulInduk($wetonInduk) . ' | Weton Online';
    $description = 'Weton ' . $wetonInduk . ' punya neptu ' . BirthArticle::neptuWeton($wetonInduk)['totalNeptu'] . '. ' . ArtikelWatakWeton::get($wetonInduk)['ringkas'] . ' Lihat juga jadwal dan daftar tanggal lahirnya.';
    $canonical = 'https://weton.online' . BirthArticle::wetonPath($wetonInduk);
} elseif ($birthMonth) {
    $namaBulan = BirthArticle::BULAN[$birthMonth[1]] . ' ' . $birthMonth[0];
    $pageTitle = 'Weton ' . $namaBulan . ': Artikel Tiap Tanggal Lahir | Weton Online';
    $description = 'Kumpulan artikel weton kelahiran ' . $namaBulan . '. Pilih tanggal lahirmu untuk membaca neptu, watak, dan jadwal wetonan.';
    $canonical = 'https://weton.online' . BirthArticle::monthPath(...$birthMonth);
} elseif ($birthYear) {
    $pageTitle = 'Weton Kelahiran Tahun ' . $birthYear . ' Lengkap per Tanggal | Weton Online';
    $description = 'Daftar weton kelahiran tahun ' . $birthYear . ' dari Januari sampai Desember. Pilih tanggal lahirmu untuk melihat neptu dan watak kelahiran.';
    $canonical = 'https://weton.online' . BirthArticle::yearPath($birthYear);
}

$structuredData = null;
if ($article) {
    $structuredData = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $article['title'], 'description' => $article['description'], 'mainEntityOfPage' => $canonical, 'datePublished' => $article['published_at'], 'dateModified' => $article['modified_at'], 'inLanguage' => 'id-ID', 'author' => ['@type' => 'Organization', 'name' => 'Weton Online'], 'publisher' => ['@type' => 'Organization', 'name' => 'Weton Online']];
} elseif ($birthArticle) {
    $structuredData = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $birthArticle['title'], 'description' => $description, 'mainEntityOfPage' => $canonical, 'datePublished' => BirthArticle::TERBIT, 'dateModified' => BirthArticle::DIPERBARUI, 'inLanguage' => 'id-ID', 'author' => ['@type' => 'Organization', 'name' => 'Weton Online'], 'publisher' => ['@type' => 'Organization', 'name' => 'Weton Online']];
} elseif ($wetonInduk) {
    $structuredData = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => BirthArticle::judulInduk($wetonInduk), 'description' => $description, 'mainEntityOfPage' => $canonical, 'datePublished' => BirthArticle::DIPERBARUI, 'dateModified' => BirthArticle::DIPERBARUI, 'inLanguage' => 'id-ID', 'author' => ['@type' => 'Organization', 'name' => 'Weton Online'], 'publisher' => ['@type' => 'Organization', 'name' => 'Weton Online']];
} elseif ($isListing) {
    $items = [];
    $position = 1;
    foreach (ArticleData::ARTICLES as $itemSlug => $item) {
        $items[] = ['@type' => 'ListItem', 'position' => $position++, 'url' => 'https://weton.online' . ArticleData::canonicalPath($itemSlug), 'name' => $item['title']];
    }
    $structuredData = ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'Artikel Weton & Kalender Jawa', 'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]];
}

// Jejak halaman untuk mesin pencari, sama dengan breadcrumb yang tampil.
$jejak = null;
if ($tema) {
    $jejak = [[ArticleData::TEMA[$tema][0], ArticleData::temaPath($tema)]];
} elseif (isset($article['tema'])) {
    $jejak = [[$article['category'], ArticleData::temaPath($article['tema'])], [$article['title'], ArticleData::path($article['slug'])]];
} elseif ($birthArticle) {
    [$y, $m] = [(int) $birthDate->format('Y'), (int) $birthDate->format('n')];
    $jejak = [['Weton ' . $y, BirthArticle::yearPath($y)], [BirthArticle::BULAN[$m], BirthArticle::monthPath($y, $m)], [$birthArticle['label'], BirthArticle::path($birthDate)]];
} elseif ($birthMonth) {
    $jejak = [['Weton ' . $birthMonth[0], BirthArticle::yearPath($birthMonth[0])], [BirthArticle::BULAN[$birthMonth[1]], BirthArticle::monthPath(...$birthMonth)]];
} elseif ($birthYear) {
    $jejak = [['Weton ' . $birthYear, BirthArticle::yearPath($birthYear)]];
} elseif ($wetonInduk) {
    $jejak = [['Weton ' . $wetonInduk, BirthArticle::wetonPath($wetonInduk)]];
}
if ($jejak !== null) {
    $jejak = array_merge([['Home', '/'], ['Artikel', ArticleData::listingPath()]], $jejak);
    $breadcrumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map(static fn(int $i, array $j): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $j[0], 'item' => 'https://weton.online' . $j[1]], array_keys($jejak), $jejak)];
    $structuredData = $structuredData === null ? $breadcrumb : [$structuredData, $breadcrumb];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($assetBase) ?>/favicon.png">
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBase) ?>/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <script defer src="/assets/js/script.js"></script>
    <?php if ($structuredData): ?><script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script><?php endif; ?>
</head>
<body>
<main class="site-shell">
    <header class="site-header">
        <a class="brand" href="/" aria-label="Weton Online, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a>
        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/#hitung-weton">Home</a><a href="/kalender/">Kalender</a><a href="/cek-kecocokan-jodoh.php">Cek Kecocokan Jodoh</a><a href="<?= ArticleData::listingPath() ?>"<?= $isListing ? ' aria-current="page"' : '' ?>>Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav>
    </header>
    <?php if ($isListing): ?>
        <?php require __DIR__ . '/templates/daftar-artikel.php'; ?>
    <?php elseif ($tema): require __DIR__ . '/templates/daftar-tema.php'; ?>
    <?php elseif (isset($article['tema'])): require __DIR__ . '/templates/artikel-tema.php'; ?>
    <?php elseif ($birthArticle): require __DIR__ . '/templates/artikel-tanggal.php'; ?>
    <?php elseif ($wetonInduk): require __DIR__ . '/templates/induk-weton.php'; ?>
    <?php elseif ($birthMonth): require __DIR__ . '/templates/daftar-bulan.php'; ?>
    <?php elseif ($birthYear): require __DIR__ . '/templates/daftar-tanggal.php'; ?>
    <?php elseif (!$article): ?>
        <article class="static-page article-page"><p class="eyebrow">Artikel</p><h1>Artikel tidak ditemukan</h1><p class="static-lead">Artikel yang Anda cari belum tersedia atau tautannya sudah berubah.</p><a class="text-button" href="<?= ArticleData::listingPath() ?>">Lihat semua artikel <span aria-hidden="true">→</span></a></article>
    <?php else: ?>
        <article class="static-page longform-page editorial-page article-page"><header class="page-hero"><p class="eyebrow"><?= htmlspecialchars($article['category']) ?></p><h1><?= htmlspecialchars($article['title']) ?></h1><p class="static-lead"><?= htmlspecialchars($article['intro']) ?></p><p class="article-meta"><?= htmlspecialchars($article['reading_time']) ?> · Weton Online</p></header><div class="page-divider"></div><div class="article-body"><?php foreach ($article['sections'] as [$heading, $paragraphs]): ?><section><h2><?= htmlspecialchars($heading) ?></h2><?php foreach ($paragraphs as $paragraph): ?><?= ArticleData::render($paragraph) ?><?php endforeach; ?></section><?php endforeach; ?></div><aside class="article-disclaimer"><strong>Baca dengan bijak</strong><p>Informasi ini membahas tradisi Jawa sebagai bahan pengetahuan dan refleksi, bukan kepastian atau nasihat profesional.</p></aside><section class="page-callout"><h2>Ingin tahu wetonmu?</h2><p>Masukkan tanggal lahir untuk melihat hari, pasaran, dan neptu wetonmu.</p><a class="text-button" href="/#hitung-weton">Hitung Weton <span aria-hidden="true">→</span></a></section></article>
    <?php endif; ?>
</main>
<footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav><a href="<?= ArticleData::listingPath() ?>">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a></nav></footer>
</body>
</html>
