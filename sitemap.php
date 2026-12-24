<?php
require_once __DIR__ . '/lib/ArticleData.php';
require_once __DIR__ . '/lib/BirthArticle.php';
require_once __DIR__ . '/lib/ArtikelHitung.php';
require_once __DIR__ . '/lib/Kalender.php';

$baseUrl = 'https://weton.online';
$bagian = (string) ($_GET['bagian'] ?? '');
$urls = [];

if ($bagian === '') {
    $sitemaps = array_merge(['utama', 'weton', 'budaya'], array_map('strval', BirthArticle::TAHUN_SITEMAP));
} elseif ($bagian === 'utama') {
    $urls = [
        '/' => '2026-12-24',
        '/cek-weton.php' => '2026-12-24',
        // Isi halaman ini memang berganti setiap hari.
        '/kalender/' => ArtikelHitung::hariIni()->format('Y-m-d'),
        '/cek-kecocokan-jodoh.php' => '2026-12-24',
        '/artikel/' => BirthArticle::DIPERBARUI,
        '/tentang.php' => '2026-08-17',
        '/kebijakan-privasi.php' => '2026-12-24',
        '/kontak.php' => '2026-08-17',
    ];
    foreach (ArticleData::ARTICLES as $slug => $article) $urls[ArticleData::canonicalPath($slug)] = $article['modified_at'];
    // Bulan yang sudah lewat tetap bisa dibuka, tetapi tidak ditawarkan ke mesin pencari.
    foreach (Kalender::semuaBulan() as $bulan) if ($bulan >= ArtikelHitung::hariIni()->modify('first day of this month')) $urls[Kalender::path($bulan)] = Kalender::TERBIT;
} elseif ($bagian === 'weton') {
    foreach (array_keys(ArtikelWatakWeton::DATA) as $weton) $urls[BirthArticle::wetonPath($weton)] = BirthArticle::DIPERBARUI;
} elseif ($bagian === 'budaya') {
    foreach (array_keys(ArticleData::TEMA) as $tema) $urls[ArticleData::temaPath($tema)] = ArtikelTopik::DIPERBARUI;
    foreach (ArticleData::artikelTema() as $slug => $article) $urls[ArticleData::canonicalPath($slug)] = $article['modified_at'];
} elseif (ctype_digit($bagian) && in_array((int) $bagian, BirthArticle::TAHUN_SITEMAP, true)) {
    $year = (int) $bagian;
    $urls[BirthArticle::yearPath($year)] = BirthArticle::DIPERBARUI;
    foreach (array_keys(BirthArticle::BULAN) as $month) $urls[BirthArticle::monthPath($year, $month)] = BirthArticle::DIPERBARUI;
    foreach (BirthArticle::datesInYear($year) as $date) $urls[BirthArticle::path($date)] = BirthArticle::DIPERBARUI;
} else {
    http_response_code(404);
    exit;
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
if ($bagian === '') {
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($sitemaps as $nama) echo "  <sitemap><loc>$baseUrl/sitemap-$nama.xml</loc></sitemap>\n";
    echo "</sitemapindex>\n";
} else {
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $path => $modified) echo '  <url><loc>' . htmlspecialchars($baseUrl . $path, ENT_XML1, 'UTF-8') . "</loc><lastmod>$modified</lastmod></url>\n";
    echo "</urlset>\n";
}
