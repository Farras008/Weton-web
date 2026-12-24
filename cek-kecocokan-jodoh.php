<?php
declare(strict_types=1);

/**
 * Cek kecocokan jodoh. Pengunjung mengisi dua kelahiran, melihat pertemuan wetonnya gratis, lalu membayar untuk hasil lengkap.
 * Selama PaymentService::JODOH_BERBAYAR bernilai false, hasil lengkap langsung terbuka tanpa pembayaran.
 * payment/kasera-result.php memuat halaman ini dengan $pasanganLunas setelah pembayarannya terbukti.
 */
require_once __DIR__ . '/lib/BacaanJodoh.php';
require_once __DIR__ . '/lib/PaymentService.php';
require __DIR__ . '/templates/hasil/alat.php';

$bulanList = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$harga = 'Rp' . number_format(PaymentService::JODOH_AMOUNT, 0, ',', '.');
$tglTeks = static fn(DateTimeImmutable $d): string => $d->format('j') . ' ' . $bulanList[(int) $d->format('n')] . ' ' . $d->format('Y');
$gambarHari = ['Minggu' => 'matahari', 'Senin' => 'bulan', 'Selasa' => 'api', 'Rabu' => 'gunung', 'Kamis' => 'petir', 'Jumat' => 'bintang', 'Sabtu' => 'air'];
$error = '';
$pasangan = $pasanganLunas ?? null;
$baca = $pasangan !== null ? BacaanJodoh::baca(...$pasangan) : null;
$input = array_fill_keys(['pria_tanggal', 'pria_bulan', 'pria_tahun', 'pria_waktu', 'wanita_tanggal', 'wanita_bulan', 'wanita_tahun', 'wanita_waktu'], '');

if ($baca === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $csrf = $_SESSION['payment_csrf'] ??= bin2hex(random_bytes(32));
    foreach ($input as $kunci => $_) $input[$kunci] = is_string($_POST[$kunci] ?? null) ? trim($_POST[$kunci]) : '';
    try {
        foreach (['pria', 'wanita'] as $peran) {
            [$t, $b, $y, $waktu] = [$input[$peran . '_tanggal'], $input[$peran . '_bulan'], $input[$peran . '_tahun'], $input[$peran . '_waktu']];
            if (in_array('', [$t, $b, $y, $waktu], true)) throw new InvalidArgumentException("Lengkapi tanggal lahir dan waktu kelahiran $peran.");
            if (!ctype_digit($t . $b . $y)) throw new InvalidArgumentException("Tanggal lahir $peran hanya boleh berisi angka.");
            $pasangan[] = [BacaanJodoh::tanggalLahir(sprintf('%04d-%02d-%02d', $y, $b, $t), $waktu, $peran), $waktu];
        }
    } catch (InvalidArgumentException $x) {
        $error = $x->getMessage();
        $pasangan = null;
    }
    if ($pasangan !== null && !PaymentService::JODOH_BERBAYAR) $baca = BacaanJodoh::baca(...$pasangan);
}
$orang = $pasangan === null ? null : array_map(static fn(array $p): array => ['lahir' => $p[0], 'waktu' => $p[1], 'neptu' => BacaanJodoh::ringkas(...$p)], ['pria' => $pasangan[0], 'wanita' => $pasangan[1]]);

/** Panel pertemuan dua weton, dipakai pratinjau dan hasil lengkap. */
$temu = static function (array $orang) use ($e, $ikon, $gambarHari, $tglTeks): void {
    $sisi = static function (string $sebutan, array $o) use ($e, $ikon, $gambarHari, $tglTeks): void {
        $n = $o['neptu'];
        echo '<div class="jd-orang">', $ikon($gambarHari[$n['hari']]), '<p>', $sebutan, '</p><h3>', $e($n['weton']), '</h3><small>Lahir ', $e($tglTeks($o['lahir'])), $o['waktu'] === 'malam' ? ', malam' : '', '</small><span>', $n['neptuHari'], ' + ', $n['neptuPasaran'], ' = <strong>', $n['totalNeptu'], '</strong></span></div>';
    };
    echo '<div class="jd-temu">';
    $sisi('Pihak pria', $orang['pria']);
    echo '<div class="jd-jumlah"><span>Jumlah neptu</span><strong>', $orang['pria']['neptu']['totalNeptu'] + $orang['wanita']['neptu']['totalNeptu'], '</strong></div>';
    $sisi('Pihak wanita', $orang['wanita']);
    echo '</div>';
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cek Kecocokan Jodoh Menurut Weton: 7 Hitungan Primbon Jawa | Weton Online</title>
    <meta name="description" content="Cek kecocokan jodoh dari weton pria dan wanita dengan tujuh hitungan Primbon Jawa, watak berdua, musim rezeki, serta tanggal dan jam akad yang baik.">
    <?php if ($pasangan !== null): ?><meta name="robots" content="noindex"><?php endif; ?>
    <link rel="canonical" href="https://weton.online/cek-kecocokan-jodoh.php">
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <?php if ($pasangan !== null && $baca === null): ?><script defer src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script><?php endif; ?>
    <script defer src="/assets/js/script.js"></script>
</head>
<body>
<main class="site-shell">
<header class="site-header"><a class="brand" href="/" aria-label="Weton Jawa, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/">Home</a><a href="/kalender/">Kalender</a><a href="/cek-kecocokan-jodoh.php" aria-current="page">Cek Kecocokan Jodoh</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>

<?php if ($baca !== null): ?>
    <?php require __DIR__ . '/templates/jodoh/hasil.php'; ?>
<?php else: ?>
    <article class="compatibility-page jd-halaman">
        <header class="compatibility-hero">
            <p class="eyebrow">Hitungan jodoh Primbon Jawa</p>
            <h1>Cek kecocokan <em>jodoh</em></h1>
            <p>Sebelum lamaran, orang tua Jawa biasanya menanyakan weton kedua calon. Masukkan kelahiran kalian, dan kami bacakan pertemuannya lewat tujuh hitungan kitab, dari watak berdua sampai hari akad.</p>
        </header>
        <form class="compatibility-form" id="isi-data" method="post" action="/cek-kecocokan-jodoh.php#hasil">
            <?php foreach (['pria', 'wanita'] as $peran): ?>
            <fieldset>
                <legend>Data <?= $peran ?></legend>
                <label for="<?= $peran ?>_tanggal">Tanggal lahir</label>
                <div class="tanggal-group compatibility-date">
                    <input type="text" name="<?= $peran ?>_tanggal" id="<?= $peran ?>_tanggal" inputmode="numeric" pattern="[0-9]*" maxlength="2" placeholder="17" aria-label="Tanggal lahir <?= $peran ?>" required value="<?= $e($input[$peran . '_tanggal']) ?>">
                    <select name="<?= $peran ?>_bulan" aria-label="Bulan lahir <?= $peran ?>" required><option value="">Pilih Bulan</option><?php foreach ($bulanList as $angka => $nama): ?><option value="<?= $angka ?>"<?= $input[$peran . '_bulan'] === (string) $angka ? ' selected' : '' ?>><?= $nama ?></option><?php endforeach; ?></select>
                    <input type="text" name="<?= $peran ?>_tahun" inputmode="numeric" pattern="[0-9]*" maxlength="4" placeholder="1998" aria-label="Tahun lahir <?= $peran ?>" required value="<?= $e($input[$peran . '_tahun']) ?>">
                </div>
                <div class="waktu-field"><label for="<?= $peran ?>_waktu">Waktu kelahiran</label><select name="<?= $peran ?>_waktu" id="<?= $peran ?>_waktu" required><option value="">Pilih waktu kelahiran</option><option value="siang"<?= $input[$peran . '_waktu'] === 'siang' ? ' selected' : '' ?>>Pagi sampai sore (sebelum 18.00)</option><option value="malam"<?= $input[$peran . '_waktu'] === 'malam' ? ' selected' : '' ?>>Malam (18.00 atau setelahnya)</option></select></div>
            </fieldset>
            <?php endforeach; ?>
            <p class="jd-malam">Kelahiran pukul 18.00 atau sesudahnya dihitung sebagai hari berikutnya, karena hari Jawa berganti saat matahari terbenam.</p>
            <button type="submit"><?= PaymentService::JODOH_BERBAYAR ? 'Lihat pertemuan weton kalian' : 'Buka hasil lengkap kalian' ?> <span class="button-arrow" aria-hidden="true">→</span></button>
        </form>
        <?php if ($error !== ''): ?><div class="error compatibility-error" id="hasil" tabindex="-1" role="alert"><?= $e($error) ?></div><?php endif; ?>
    </article>
    <?php if ($orang !== null) require __DIR__ . '/templates/jodoh/pratinjau.php'; ?>
    <?php if ($orang === null || $banyakHitungan === 7) require __DIR__ . '/templates/jodoh/etalase.php'; ?>
    <?php require __DIR__ . '/templates/jodoh/penjelasan.php'; ?>
<?php endif; ?>
</main>
<footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav aria-label="Navigasi footer"><a href="/">Hitung Weton</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a><a href="/kontak.php">Kontak</a></nav></footer>
<?php if ($orang !== null && $baca === null) { $qrisHarga = $harga; require __DIR__ . '/templates/qris.php'; } ?>
</body>
</html>
