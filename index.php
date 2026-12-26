<?php

require_once __DIR__ . "/lib/Hari.php";
require_once __DIR__ . "/lib/Pasaran.php";
require_once __DIR__ . "/lib/NeptuCalculator.php";
require_once __DIR__ . "/lib/ArahKejayaanData.php";
require_once __DIR__ . "/lib/WatakData.php";
require_once __DIR__ . "/lib/PerbintanganData.php";
require_once __DIR__ . "/lib/WatakKelahiranData.php";
require_once __DIR__ . "/lib/VisitorCounter.php";
require_once __DIR__ . "/lib/ArticleData.php";
require_once __DIR__ . "/lib/PalSrigati.php";
require_once __DIR__ . "/lib/WatakBayi.php";
require_once __DIR__ . "/lib/WatakBayiTanggal.php";
require_once __DIR__ . "/lib/MarriageCalculator.php";
require_once __DIR__ . "/lib/ServiceReading.php";
require_once __DIR__ . "/lib/KalenderHijriah.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") KalenderHijriah::segarkanNanti();

$hari = "";
$pasaran = "";
$error = "";
$tgl = "";
$bln = "";
$thn = "";
$waktuLahir = "";
$bergantiHari = false;
$tanggalWetonTampil = "";
$neptu = null;
$arahKejayaan = null;
$watakHari = null;
$watakPasaran = null;
$perbintangan = null;
$watakKelahiran = null;
$stylesheetVersion = filemtime(__DIR__ . "/assets/css/style.css");
$visitorCount = 0;
$watakBayi = null;
$watakBayiTanggal = null;
$jodohRekomendasi = null;
$selectedService = 'complete';

$bulanList = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

$visitorCount = VisitorCounter::getCount();

// Paid report rendering reuses this complete, established report layout. Public
// form submits remain AJAX-only and never render a report before payment.
if (!empty($renderPaidReport) && $_SERVER["REQUEST_METHOD"] === "POST") {
    $tgl = trim($_POST["tanggal"] ?? "");
    $bln = trim($_POST["bulan"] ?? "");
    $thn = trim($_POST["tahun"] ?? "");
    $waktuLahir = trim($_POST["waktu_lahir"] ?? "");

    if ($tgl === "" || $bln === "" || $thn === "" || $waktuLahir === "") {
        $error = "Silakan isi tanggal lahir dan waktu kelahiran dengan benar.";
    } elseif (!ctype_digit($tgl) || !ctype_digit($bln) || !ctype_digit($thn)) {
        $error = "Input tanggal harus berupa angka.";
    } elseif (!in_array($waktuLahir, ["siang", "malam"], true)) {
        $error = "Pilih waktu kelahiran yang tersedia.";
    } else {
        $tgl = (int) $tgl;
        $bln = (int) $bln;
        $thn = (int) $thn;

        if (!checkdate($bln, $tgl, $thn)) {
            $error = "Tanggal tidak valid. Periksa kembali tanggal, bulan, dan tahun Anda.";
        } else {
            $tanggal = sprintf("%04d-%02d-%02d", $thn, $bln, $tgl);
            $dob = new DateTimeImmutable($tanggal);
            $bergantiHari = $waktuLahir === "malam";
            $reading = ServiceReading::calculate($dob, $waktuLahir);
            $tanggalWeton = $reading['tanggalWeton']; $hari = $reading['hari']; $pasaran = $reading['pasaran'];
            $neptu = $reading['neptu']; $arahKejayaan = $reading['arahKejayaan']; $watakHari = $reading['watakHari'];
            $dalam = $reading['dalam']; $watakPasaran = $reading['watakPasaran']; $perbintangan = $reading['perbintangan']; $watakKelahiran = $reading['watakKelahiran'];
            $tanggalWetonTampil = $tanggalWeton->format("j") . " " . $bulanList[(int) $tanggalWeton->format("n")] . " " . $tanggalWeton->format("Y");

            $watakBayi = $reading['watakBayi']; $watakBayiTanggal = $reading['watakBayiTanggal']; $jodohRekomendasi = $reading['jodoh'];
        }
    }

    if (VisitorCounter::isEnabled()) {
        $visitorCount = VisitorCounter::increment();
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php if (empty($renderPaidReport)): ?>
    <title>Weton Online: Cek Weton, Jodoh, dan Kalender Jawa</title>
    <meta name="description" content="Cek weton dari tanggal lahir, hitung kecocokan jodoh, dan lihat kalender Jawa hari ini. Dilengkapi ratusan artikel Primbon yang mudah dibaca.">
    <link rel="canonical" href="https://weton.online/">
    <?php else: ?>
    <title>Hasil Cek Weton Lengkap | Weton Online</title>
    <meta name="robots" content="noindex">
    <?php endif; ?>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6150985802567042" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= urlencode((string) $stylesheetVersion) ?>">
    <?php if (!empty($renderPaidReport)): ?><link rel="stylesheet" href="/assets/css/hasil.css?v=<?= filemtime(__DIR__ . '/assets/css/hasil.css') ?>"><?php endif; ?>
    <script defer src="/assets/js/script.js"></script>
    <?php $bagikan = empty($renderPaidReport) ? ['judul' => 'Weton Online: Cek Weton, Jodoh, dan Kalender Jawa', 'isi' => 'Cek weton dari tanggal lahir, hitung kecocokan jodoh, dan lihat kalender Jawa hari ini. Dilengkapi ratusan artikel Primbon yang mudah dibaca.', 'alamat' => 'https://weton.online/', 'gambar' => 'weton'] : null; require __DIR__ . '/templates/kepala.php'; ?>
    <?php if (empty($renderPaidReport)): ?><script defer src="/assets/js/formulir-weton.js?v=<?= filemtime(__DIR__ . '/assets/js/formulir-weton.js') ?>"></script><?php endif; ?>

</head>

<body>

<main class="site-shell">
<header class="site-header"><a class="brand" href="/" aria-label="Weton Jawa, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/"<?= empty($renderPaidReport) ? ' aria-current="page"' : '' ?>>Home</a><a href="/cek-weton.php"<?= empty($renderPaidReport) ? '' : ' aria-current="page"' ?>>Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>
    <?php if (empty($renderPaidReport)) require __DIR__ . '/templates/muka.php'; ?>

    <?php if ($error !== ""): ?>
        <div class="error page-error" id="hasil" tabindex="-1"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($neptu !== null): ?>
        <section class="weton-detail hw service-result-<?= htmlspecialchars($selectedService, ENT_QUOTES, 'UTF-8') ?>" id="hasil" aria-live="polite" tabindex="-1">
            <?php require __DIR__ . '/templates/hasil/muka.php'; ?>
            <?php require __DIR__ . '/templates/hasil/pembuka.php'; ?>

            <?php require __DIR__ . '/templates/hasil/neptu.php'; ?>
            <?php require __DIR__ . '/templates/hasil/tanggal.php'; ?>

            <?php require __DIR__ . '/templates/hasil/watak.php'; ?>
            <?php require __DIR__ . '/templates/hasil/wuku.php'; ?>

            <?php if ($selectedService === 'complete'): ?>
            <section class="perbintangan-section" id="bintang" aria-labelledby="perbintangan-title">
                <div class="perbintangan-intro">
                    <p class="eyebrow">Primbon Jawa No. 117</p>
                    <h3 id="perbintangan-title">Perbintangan</h3>
                    <p>Jejak bintang dalam perhitungan Primbon Jawa.</p>
                </div>
                <div class="perbintangan-panel">
                    <div class="bintang-utama"><?= $ikon('bintang') ?><p>Bintangmu</p><h4><span aria-hidden="true">✦</span> <?= htmlspecialchars($perbintangan["bintang"]) ?> <span aria-hidden="true">✦</span></h4><small>Neptu <?= $neptu["totalNeptu"] ?></small></div>
                    <div class="bintang-content">
                        <p class="petikan-label">Petikan Primbon</p>
                        <blockquote><?= htmlspecialchars($perbintangan["sumber"]) ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="bintang-makna"><?= htmlspecialchars($perbintangan["makna"]) ?></p>
                    </div>
                    <dl class="bintang-facts">
                        <div><dt>Bala bantuan</dt><dd>Bintang <?= htmlspecialchars($perbintangan["balaBantuan"]) ?></dd></div>
                        <div><dt>Musuh</dt><dd>Bintang <?= htmlspecialchars($perbintangan["musuh"]) ?></dd></div>
                        <?php if ($perbintangan["kesaktian"] !== null): ?><div><dt>Kesaktian</dt><dd><?= htmlspecialchars($perbintangan["kesaktian"]) ?></dd></div><?php endif; ?>
                        <div><dt>Syarat</dt><dd><?= htmlspecialchars($perbintangan["syarat"]) ?></dd></div>
                        <div><dt>Kejayaan</dt><dd><?= htmlspecialchars(str_replace(" — ", ", ", $perbintangan["kejayaan"])) ?></dd></div>
                        <div><dt>Kemalangan</dt><dd><?= htmlspecialchars(str_replace(" — ", ", ", $perbintangan["kemalangan"])) ?><small>Menurut keterangan sumber Primbon Jawa.</small></dd></div>
                        <?php if ($perbintangan["penyakit"] !== null): ?><div><dt>Penyakit</dt><dd><?= htmlspecialchars($perbintangan["penyakit"]) ?><small>Menurut keterangan sumber Primbon Jawa; bukan penilaian medis.</small></dd></div><?php endif; ?>
                    </dl>
                </div>
                <footer class="perbintangan-source"><p>Sumber: Primbon Jawa, No. 117 Perbintangan.</p></footer>
            </section>
            <?php endif; ?>
            <?php require __DIR__ . '/templates/hasil/kerja.php'; ?>

            <?php if (in_array($selectedService, ['rezeki', 'complete'], true)) require __DIR__ . '/templates/hasil/rezeki.php'; ?>

            <?php require __DIR__ . '/templates/hasil/lintasan.php'; ?>

            <?php require __DIR__ . '/templates/hasil/waktu.php'; ?>

            <?php if (in_array($selectedService, ['jodoh', 'complete'], true)): ?>
            <section class="jodoh-section" id="jodoh" aria-labelledby="jodoh-title">
                <div class="jodoh-intro"><p class="eyebrow">Primbon Jawa No. 22 &amp; 23</p><h3 id="jodoh-title">Jodoh &amp; Pernikahan</h3><p>Melihat kemungkinan pasangan berdasarkan jumlah neptu kelahiran menurut perhitungan Primbon Jawa.</p></div>
                <div class="jodoh-user-neptu">
                    <div class="jodoh-user-neptu-value"><span>Neptumu</span><strong><?= $neptu["totalNeptu"] ?></strong></div>
                    <p>Beberapa neptu pasangan berikut memberi hasil yang lebih selaras menurut sumber.</p>
                </div>

                <?php $jodohGroups = ["utama" => "Rekomendasi utama", "alternatif" => "Alternatif", "kurang-selaras" => "Kurang selaras"]; ?>
                <?php foreach ($jodohGroups as $groupKey => $groupLabel): ?>
                    <div class="jodoh-group jodoh-<?= $groupKey ?>"><h4><?= $groupLabel ?></h4><div class="jodoh-grid">
                        <?php foreach ($jodohRekomendasi[$groupKey] as $jodoh): ?>
                            <article class="jodoh-card">
                                <div class="jodoh-kepala"><p class="jodoh-neptu-label">Neptu pasangan</p><strong class="jodoh-neptu"><?= $jodoh["partnerNeptu"] ?></strong>
                                <p class="jodoh-weton"><?= htmlspecialchars(implode(" · ", $jodoh["wetonPasangan"])) ?></p></div>
                                <div class="jodoh-result"><small>Total: <?= $neptu["totalNeptu"] ?> + <?= $jodoh["partnerNeptu"] ?> = <?= $jodoh["combinedNeptu"] ?></small>
                                        <strong><?= htmlspecialchars($jodoh["result22"]["nama"]) ?></strong><p class="jodoh-arti">Arti: <?= htmlspecialchars($jodoh["result22"]["arti"]) ?></p>
                                    <span class="jodoh-status <?= $jodoh["result23"]["status"] === "baik" ? "baik" : "kurang-baik" ?>"><?= htmlspecialchars($jodoh["result23"]["nama"]) ?> · <?= htmlspecialchars($jodoh["result23"]["status"]) ?></span>
                                </div>
                                    <div class="jodoh-reading"><p class="jodoh-reading-title">Gambaran hubungan</p><p><?= htmlspecialchars($jodoh["result22"]["makna"]) ?></p></div>
                                <div class="jodoh-reading"><p class="jodoh-reading-title">Arah rumah tangga</p><p><?= htmlspecialchars($jodoh["result23"]["makna"]) ?></p></div>
                            </article>
                        <?php endforeach; ?>
                    </div></div>
                <?php endforeach; ?>

                <details class="jodoh-all"><summary>Lihat semua kemungkinan</summary><div class="jodoh-all-content">
                    <?php foreach (["utama", "alternatif", "kurang-selaras"] as $groupKey): foreach ($jodohRekomendasi[$groupKey] as $jodoh): ?>
                        <p><strong>Neptu <?= $jodoh["partnerNeptu"] ?></strong>, <?= htmlspecialchars(implode(", ", $jodoh["wetonPasangan"])) ?>; <?= htmlspecialchars($jodoh["result22"]["nama"]) ?> dan <?= htmlspecialchars($jodoh["result23"]["nama"]) ?>.</p>
                    <?php endforeach; endforeach; ?>
                </div></details>
                <footer class="jodoh-source"><p>Sumber: Primbon Jawa, No. 22 dan No. 23 Perhitungan untuk suami istri (Pernikahan).</p></footer>
            </section>

            <?php endif; ?>

            <?php require __DIR__ . '/templates/hasil/penutup.php'; ?>
        </section>
    <?php endif; ?>
    <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
    <?php require __DIR__ . '/templates/beranda.php'; ?>
    <?php endif; ?>
</main>
<footer class="site-footer"><p>© <?= date('Y') ?> Weton Online · Warisan kalender Jawa, hadir dalam bentuk digital.</p><nav aria-label="Navigasi footer"><a href="/cek-weton.php">Cek Weton</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Kebijakan Privasi</a><a href="/kontak.php">Kontak</a></nav></footer>

</body>

</html>
