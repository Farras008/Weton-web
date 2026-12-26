<?php
declare(strict_types=1);

/**
 * Cek weton. Pengunjung mengisi satu kelahiran, membaca petikan watak bayinya gratis, lalu membayar untuk hasil lengkap.
 * Hasil lengkapnya dirender index.php lewat payment/kasera-result.php.
 */
require_once __DIR__ . '/lib/PaymentService.php';
require_once __DIR__ . '/lib/ArticleData.php';
require_once __DIR__ . '/lib/BirthArticle.php';
require_once __DIR__ . '/lib/KalenderJawa.php';
require_once __DIR__ . '/lib/WatakBayi.php';
require_once __DIR__ . '/lib/WatakBayiTanggal.php';
require_once __DIR__ . '/lib/ArtikelHitung.php';
require __DIR__ . '/templates/hasil/alat.php';

$harga = 'Rp' . number_format(PaymentService::AMOUNT, 0, ',', '.');
$tglTeks = static fn(DateTimeInterface $d): string => $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
$gambarHari = ['Minggu' => 'matahari', 'Senin' => 'bulan', 'Selasa' => 'api', 'Rabu' => 'gunung', 'Kamis' => 'petir', 'Jumat' => 'bintang', 'Sabtu' => 'air'];
$kini = ArtikelHitung::hariIni();
$hariIni = BirthArticle::neptu($kini);
$isian = array_fill_keys(['tanggal', 'bulan', 'tahun', 'waktu'], '');
$error = '';
$lahir = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $csrf = $_SESSION['payment_csrf'] ??= bin2hex(random_bytes(32));
    foreach ($isian as $kunci => $_) $isian[$kunci] = is_string($_POST[$kunci] ?? null) ? trim($_POST[$kunci]) : '';
    ['tanggal' => $t, 'bulan' => $b, 'tahun' => $y, 'waktu' => $waktu] = $isian;
    if (in_array('', $isian, true)) $error = 'Lengkapi tanggal dan jam lahirmu.';
    elseif (!ctype_digit($t . $b . $y) || strlen($y) !== 4 || (int) $y < 1900 || !checkdate((int) $b, (int) $t, (int) $y)) $error = 'Tanggal lahir itu tidak ada di kalender. Periksa lagi tanggal, bulan, dan tahunnya.';
    elseif (!in_array($waktu, ['siang', 'malam'], true)) $error = 'Pilih jam lahir yang tersedia.';
    elseif (($lahir = new DateTimeImmutable(sprintf('%04d-%02d-%02d', $y, $b, $t), $kini->getTimezone())) > $kini) {
        $error = 'Tanggal lahir itu belum terjadi.';
        $lahir = null;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cek Weton Online: Hitung Weton dan Neptu dari Tanggal Lahir | Weton Online</title>
    <meta name="description" content="Cek weton dari tanggal lahir. Lihat hari, pasaran, dan neptumu, lalu baca petikan watak bayi menurut Primbon Jawa secara gratis. Ada juga tabel neptu 35 weton dan cara menghitungnya.">
    <?php if ($lahir !== null): ?><meta name="robots" content="noindex"><?php endif; ?>
    <link rel="canonical" href="https://weton.online/cek-weton.php">
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <?php if ($lahir !== null): ?><link rel="stylesheet" href="/assets/css/hasil.css?v=<?= filemtime(__DIR__ . '/assets/css/hasil.css') ?>"><?php endif; ?>
    <?php if ($lahir !== null): ?><script defer src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script><?php endif; ?>
    <script defer src="/assets/js/script.js"></script>
    <?php $bagikan = ['judul' => 'Cek Weton Online: Hitung Weton dan Neptu dari Tanggal Lahir', 'isi' => 'Cek weton dari tanggal lahir. Lihat hari, pasaran, dan neptumu, lalu baca petikan watak bayi menurut Primbon Jawa secara gratis. Ada juga tabel neptu 35 weton dan cara menghitungnya.', 'alamat' => 'https://weton.online/cek-weton.php', 'gambar' => 'weton']; require __DIR__ . '/templates/kepala.php'; ?>
    <script defer src="/assets/js/formulir-weton.js?v=<?= filemtime(__DIR__ . '/assets/js/formulir-weton.js') ?>"></script>
</head>
<body>
<main class="site-shell">
<header class="site-header"><a class="brand" href="/" aria-label="Weton Jawa, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/cek-weton.php" aria-current="page">Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>

<?php require __DIR__ . '/templates/weton/formulir.php'; ?>
<?php if ($lahir !== null) require __DIR__ . '/templates/weton/pratinjau.php'; ?>
<?php require __DIR__ . '/templates/weton/etalase.php'; ?>
<?php require __DIR__ . '/templates/weton/penjelasan.php'; ?>
</main>
<footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav aria-label="Navigasi footer"><a href="/cek-weton.php">Cek Weton</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a><a href="/kontak.php">Kontak</a></nav></footer>
<?php if ($lahir !== null) { $qrisHarga = $harga; require __DIR__ . '/templates/qris.php'; } ?>
</body>
</html>
