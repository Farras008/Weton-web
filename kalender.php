<?php
require_once __DIR__ . '/lib/Kalender.php';

KalenderHijriah::segarkanNanti();
$sekarang ??= new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$kini = $sekarang->setTime(0, 0);
$slug = trim((string) ($_GET['bulan'] ?? ''));
$halamanBulan = $slug !== '';
$awal = $halamanBulan ? Kalender::dariSlug($slug) : $kini->modify('first day of this month');
$e = static fn(string|int $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$h = Kalender::hari($kini, $kini);
$tanya = [];
if ($awal === null) {
    http_response_code(404);
    $judul = 'Bulan tidak ditemukan | Weton Online';
    $deskripsi = 'Kalender Masehi, Hijriah, dan Jawa di Weton Online.';
    $kanonis = 'https://weton.online/kalender/';
} else {
    $namaBulan = BirthArticle::BULAN[(int) $awal->format('n')] . ' ' . $awal->format('Y');
    $daftar = Kalender::bulan($awal, $kini);
    $kanonis = 'https://weton.online' . Kalender::path($halamanBulan ? $awal : null);
    if ($halamanBulan) {
        $judul = 'Kalender ' . $namaBulan . ' Lengkap: Masehi, Hijriah, Jawa, dan Hari Libur';
        $deskripsi = 'Kalender ' . $namaBulan . ' dengan tanggal Hijriah versi Kementerian Agama, tanggal Jawa, pasaran, neptu, dan hari libur nasional dalam satu halaman.';
    } else {
        $judul = 'Hari Ini Hari Apa? Kalender Jawa, Hijriah, dan Masehi Hari Ini';
        $deskripsi = $h['hari'] . ', ' . $h['masehi'] . ' adalah ' . $h['weton'] . ($h['hijriah'] ? ', ' . $h['hijriah']['teks'] : '') . ', ' . $h['jawaTeks'] . '. Cek pasaran, tanggal Hijriah versi pemerintah, dan tanggal Jawa hari ini.';
        $tanya = Kalender::tanya($h, $kini);
    }
    $jejak = [['Home', 'https://weton.online/'], ['Kalender', 'https://weton.online/kalender/']];
    if ($halamanBulan) $jejak[] = [$namaBulan, $kanonis];
    $penerbit = ['@type' => 'Organization', 'name' => 'Weton Online', 'url' => 'https://weton.online/'];
    $data = [
        ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $judul, 'description' => $deskripsi, 'url' => $kanonis, 'inLanguage' => 'id-ID', 'datePublished' => Kalender::TERBIT, 'dateModified' => $halamanBulan ? Kalender::TERBIT : $kini->format('Y-m-d'), 'publisher' => $penerbit],
        ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map(static fn(int $i, array $j): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $j[0], 'item' => $j[1]], array_keys($jejak), $jejak)],
    ];
    if ($tanya) $data[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(static fn(string $q, string $a): array => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]], array_keys($tanya), $tanya)];
}
$versi = static fn(string $f): string => '/assets/' . $f . '?v=' . filemtime(__DIR__ . '/assets/' . $f);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $e($judul) ?></title>
    <meta name="description" content="<?= $e($deskripsi) ?>">
    <link rel="canonical" href="<?= $e($kanonis) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $e($judul) ?>">
    <meta property="og:description" content="<?= $e($deskripsi) ?>">
    <meta property="og:url" content="<?= $e($kanonis) ?>">
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="<?= $versi('css/style.css') ?>">
    <script defer src="/assets/js/script.js"></script>
    <script defer src="<?= $versi('js/kalender.js') ?>"></script>
    <?php foreach ($data ?? [] as $d): ?><script type="application/ld+json"><?= json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script><?php endforeach; ?>

</head>
<body>
<main class="site-shell">
    <header class="site-header">
        <a class="brand" href="/" aria-label="Weton Online, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a>
        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/cek-weton.php">Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/" aria-current="page">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav>
    </header>
    <?php if ($awal === null): ?>
        <article class="static-page article-page"><h1>Bulan tidak ditemukan</h1><p class="static-lead">Kalender ini memuat bulan yang tanggal Hijriahnya sudah diterbitkan pemerintah.</p><a class="text-button" href="/kalender/">Buka kalender bulan ini</a></article>
    <?php else: require __DIR__ . '/templates/kalender.php'; endif; ?>
</main>
<footer class="site-footer"><p>© <?= $kini->format('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a></nav></footer>
</body>
</html>
