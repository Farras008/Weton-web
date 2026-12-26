<?php
declare(strict_types=1);
/** Halaman statistik untuk pemilik situs. Dibuka dengan kunci rahasia, tidak masuk mesin pencari. */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/lib/Statistik.php';
require __DIR__ . '/templates/hasil/alat.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$aman = ($_SERVER['HTTPS'] ?? 'off') !== 'off' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$pilihan = ['path' => '/', 'secure' => $aman, 'httponly' => true, 'samesite' => 'Strict'];
$salah = false;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (isset($_POST['keluar'])) {
        setcookie('statistik', '', ['expires' => 1] + $pilihan);
        header('Location: /statistik.php', true, 303);
        exit;
    }
    $kunci = is_string($_POST['kunci'] ?? null) ? trim($_POST['kunci']) : '';
    if (Statistik::kunciCocok($kunci)) {
        setcookie('statistik', $kunci, ['expires' => time() + 31536000] + $pilihan);
        header('Location: /statistik.php', true, 303);
        exit;
    }
    $salah = true;
    http_response_code(403);
}
$masuk = Statistik::kunciCocok($_COOKIE['statistik'] ?? null);

// Laporan harian sebagai teks untuk pengirim WhatsApp: ?teks=kemarin (sehari penuh) atau ?teks=sekarang
// (hari ini sampai saat dibuka). Saldo awal dan waktunya
// dikirim oleh pembacanya, lalu ditambah semua pembayaran sejak waktu itu.
if (in_array($_GET['teks'] ?? '', ['kemarin', 'sekarang'], true)) {
    header('Content-Type: text/plain; charset=utf-8');
    if (!$masuk && !Statistik::kunciRingkasanCocok($_SERVER['HTTP_X_KUNCI_RINGKASAN'] ?? null)) { http_response_code(403); exit("Kunci diperlukan.\n"); }
    $kini = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $sekarang = $_GET['teks'] === 'sekarang';
    $akhir = $sekarang ? $kini : $kini->setTime(0, 0);
    $hari = $sekarang ? $kini->setTime(0, 0) : $akhir->modify('-1 day');
    $bayar = $saldo = null;
    $bulat = static fn(string $k): ?int => is_string($_GET[$k] ?? null) && preg_match('/^\d{1,10}$/D', $_GET[$k]) ? (int) $_GET[$k] : null;
    try {
        require_once __DIR__ . '/config/database.php';
        $bayar = Statistik::pembayaranAntara(database(), $hari, $akhir);
        if ($bulat('saldo') !== null && $bulat('sejak') !== null) $saldo = $bulat('saldo') + Statistik::pembayaranAntara(database(), $kini->setTimestamp($bulat('sejak')), $akhir)['uang'];
    } catch (Throwable $galat) {
        http_response_code(503);
        error_log('Statistik gagal membaca pembayaran: ' . get_class($galat));
    }
    $hitung = Statistik::baca($kini, 2)[$hari->format('Y-m-d')];
    exit(Statistik::pesan($hari, $sekarang ? $kini->format('H.i') : '24.00', $bayar, $saldo, $hitung));
}

if ($masuk) {
    $kini = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $rentang = [1 => 'Hari ini', 7 => '7 hari', 30 => '30 hari'];
    $banyak = isset($rentang[(int) ($_GET['hari'] ?? 1)]) ? (int) ($_GET['hari'] ?? 1) : 1;
    $perHari = Statistik::baca($kini, $banyak);
    $j = Statistik::jumlah($perHari);
    $bayar = null;
    try {
        require_once __DIR__ . '/config/database.php';
        $bayar = Statistik::pembayaran(database(), $kini, $banyak);
    } catch (Throwable $galat) {
        error_log('Statistik gagal membaca pembayaran: ' . get_class($galat));
    }
    $angka = static fn(int $n): string => number_format($n, 0, ',', '.');
    $persen = static fn(int $a, int $b): string => $b === 0 ? '0%' : ($a > 0 && $a / $b < .01 ? 'di bawah 1%' : round($a / $b * 100) . '%');
    $lunas = $bayar['lunas'] ?? $j['lunas'];
    $langkah = [['Orang yang datang', $j['orang']], ['Mengisi tanggal lahir', $j['isi']], ['Menekan tombol bayar', $j['bayar']], ['Selesai bayar', $lunas]];
    $puncak = max(1, ...array_column($langkah, 1));
    $hariTertinggi = max(1, ...array_map(static fn(?array $h): int => $h['orang'] ?? 0, array_values($perHari)));
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $tgl = static function (string $h) use ($bulan): string { [, $b, $t] = array_map('intval', explode('-', $h)); return "$t {$bulan[$b]}"; };
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Statistik | Weton Online</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="/assets/css/statistik.css?v=<?= filemtime(__DIR__ . '/assets/css/statistik.css') ?>">
</head>
<body>
<main class="site-shell st">
    <header class="st-kepala"><a class="brand" href="/"><span class="brand-mark"><span>W</span></span><span>Weton Online</span></a><?php if ($masuk): ?><form method="post"><button name="keluar" value="1">Keluar</button></form><?php endif; ?></header>
<?php if (!$masuk): ?>
    <section class="st-kertas st-masuk">
        <h1>Statistik</h1>
        <p>Halaman ini hanya untuk pemilik situs. Tempel kuncinya untuk masuk.</p>
        <form method="post">
            <label for="kunci">Kunci rahasia</label>
            <input id="kunci" name="kunci" type="password" autocomplete="current-password" required>
            <?php if ($salah): ?><p class="st-salah" role="alert">Kuncinya tidak cocok. Periksa lagi, lalu coba sekali lagi.</p><?php endif; ?>
            <button type="submit">Masuk</button>
        </form>
    </section>
    <script>
    // Tautan pribadi #kunci=... mengisi formulir sendiri. Bagian setelah # tidak pernah dikirim ke server.
    (() => { const k = new URLSearchParams(location.hash.slice(1)).get('kunci'); if (!k) return; history.replaceState(null, '', location.pathname); document.getElementById('kunci').value = k; document.querySelector('.st-masuk form').submit(); })();
    </script>
<?php else: ?>
    <div class="st-judul">
        <h1>Statistik pengunjung</h1>
        <nav aria-label="Rentang waktu"><?php foreach ($rentang as $n => $nama): ?><a href="?hari=<?= $n ?>"<?= $n === $banyak ? ' aria-current="page"' : '' ?>><?= $nama ?></a><?php endforeach; ?></nav>
    </div>

    <section class="st-kertas st-corong" aria-labelledby="corong">
        <h2 id="corong">Dari datang sampai bayar</h2>
        <ol><?php foreach ($langkah as $i => [$nama, $n]): ?>
            <li><p><?= $nama ?></p><div><i style="width:<?= round($n / $puncak * 100, 1) ?>%"></i></div><strong><?= $angka($n) ?></strong><small><?= $i === 0 ? $angka($j['buka']) . ' halaman dibuka' : $persen($n, $langkah[$i - 1][1]) . ' dari langkah sebelumnya' ?></small></li>
        <?php endforeach; ?></ol>
        <?php if ($bayar !== null): ?><p class="st-uang">Uang masuk <strong>Rp<?= $angka($bayar['uang']) ?></strong> dari <?= $angka($bayar['weton']) ?> hasil weton dan <?= $angka($bayar['jodoh']) ?> hasil jodoh.</p>
        <?php else: ?><p class="st-uang">Data pembayaran sedang tidak bisa dibaca. Angka "Selesai bayar" di atas diambil dari halaman hasil yang terbuka.</p><?php endif; ?>
    </section>

    <?php if ($banyak > 1): ?>
    <section class="st-kertas" aria-labelledby="harian">
        <h2 id="harian">Orang yang datang tiap hari</h2>
        <ol class="st-harian st-harian-<?= $banyak ?>"><?php $ke = 0; foreach ($perHari as $h => $d): $ke++; $n = $d['orang'] ?? 0; $b = $bayar['perHari'][$h] ?? 0; ?><li title="<?= $tgl($h) ?>: <?= $d === null ? 'belum dihitung' : $angka($n) . ' orang, ' . $angka($b) . ' lunas' ?>"><b><?= $d === null ? '' : $angka($n) ?></b><i style="height:<?= round($n / $hariTertinggi * 100, 1) ?>%"></i><span<?= $banyak === 30 && ($banyak - $ke) % 7 !== 0 ? ' class="st-sela"' : '' ?>><?= $tgl($h) ?></span></li><?php endforeach; ?></ol>
    </section>
    <?php endif; ?>

    <div class="st-dua">
        <section class="st-kertas" aria-labelledby="produk">
            <h2 id="produk">Weton atau jodoh</h2>
            <table><thead><tr><th scope="col">Hasil</th><th scope="col">Mengisi</th><th scope="col">Tekan bayar</th><th scope="col">Lunas</th></tr></thead>
            <tbody><?php foreach (['weton' => 'Cek Weton', 'jodoh' => 'Cek Jodoh'] as $k => $nama): ?><tr><th scope="row"><?= $nama ?></th><td><?= $angka($j['produk'][$k]['isi']) ?></td><td><?= $angka($j['produk'][$k]['bayar']) ?></td><td><?= $angka($bayar[$k] ?? $j['produk'][$k]['lunas']) ?></td></tr><?php endforeach; ?></tbody></table>
        </section>
        <section class="st-kertas" aria-labelledby="halaman">
            <h2 id="halaman">Halaman yang dibuka</h2>
            <?php if ($j['halaman'] === []): ?><p class="st-kosong">Belum ada.</p><?php else: ?><table><thead><tr><th scope="col">Halaman</th><th scope="col">Orang</th></tr></thead><tbody><?php foreach ($j['halaman'] as $h => $n): ?><tr><th scope="row"><?= $e(Statistik::HALAMAN[$h] ?? $h) ?></th><td><?= $angka($n) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
        </section>
    </div>

    <?php if ($j['artikel'] !== []): ?>
    <section class="st-kertas" aria-labelledby="artikel">
        <h2 id="artikel">Artikel paling ramai</h2>
        <table><thead><tr><th scope="col">Artikel</th><th scope="col">Orang</th></tr></thead><tbody><?php foreach (array_slice($j['artikel'], 0, 15, true) as $slug => $n): ?><tr><th scope="row"><a href="/artikel/<?= $e((string) $slug) ?>/"><?= $e(ucfirst(str_replace('-', ' ', (string) $slug))) ?></a></th><td><?= $angka($n) ?></td></tr><?php endforeach; ?></tbody></table>
    </section>
    <?php endif; ?>

    <section class="st-catatan"><h2>Cara membaca angkanya</h2><p>Satu orang dihitung sekali per hari. Kalau ia datang lagi besok, ia dihitung lagi, jadi angka 7 dan 30 hari adalah jumlah dari tiap hari. Robot dan kunjunganmu sendiri dari browser ini tidak dihitung. Selesai bayar dan uang masuk dibaca dari data pesanan.</p></section>
<?php endif; ?>
</main>
</body>
</html>
