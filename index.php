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
    <script defer src="/assets/js/script.js"></script>
    <?php if (empty($renderPaidReport)): ?><script defer src="/assets/js/formulir-weton.js?v=<?= filemtime(__DIR__ . '/assets/js/formulir-weton.js') ?>"></script><?php endif; ?>

</head>

<body>

<main class="site-shell">
<header class="site-header"><a class="brand" href="/" aria-label="Weton Jawa, kembali ke halaman utama"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="/"<?= empty($renderPaidReport) ? ' aria-current="page"' : '' ?>>Home</a><a href="/cek-weton.php"<?= empty($renderPaidReport) ? '' : ' aria-current="page"' ?>>Cek Weton</a><a href="/cek-kecocokan-jodoh.php">Cek Jodoh</a><a href="/kalender/">Kalender</a><a href="/artikel/">Artikel</a><a href="/tentang.php">Tentang</a><a href="/kebijakan-privasi.php">Privasi</a><a href="/kontak.php">Kontak</a></nav></header>
    <?php if (empty($renderPaidReport)) require __DIR__ . '/templates/muka.php'; ?>

    <?php if ($error !== ""): ?>
        <div class="error page-error" id="hasil" tabindex="-1"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($neptu !== null): ?>
        <section class="weton-detail service-result-<?= htmlspecialchars($selectedService, ENT_QUOTES, 'UTF-8') ?>" id="hasil" aria-live="polite" tabindex="-1">
            <div class="detail-intro">
                <p class="eyebrow">Lembaran wetonmu</p>
                <h2><?= htmlspecialchars($neptu["weton"]) ?></h2>
                <p>
                    <?php if ($bergantiHari): ?>
                        Perhitungan mengikuti hari berikutnya, yaitu <?= htmlspecialchars($tanggalWetonTampil) ?>.
                    <?php else: ?>
                        Perhitungan menggunakan tanggal lahirmu, yaitu <?= htmlspecialchars($tanggalWetonTampil) ?>.
                    <?php endif; ?>
                </p>
            </div>

            <?php require __DIR__ . '/templates/hasil/pembuka.php'; ?>

            <div class="detail-grid" id="neptu">
                <section class="neptu-section" aria-labelledby="neptu-title">
                    <div class="neptu-heading"><span aria-hidden="true">✦</span><div><h3 id="neptu-title">Perhitungan neptu</h3><p>Nilai dasar hari dan pasaran wetonmu.</p></div></div>
                    <div class="neptu-math" aria-label="<?= htmlspecialchars($neptu["neptuHari"] . " ditambah " . $neptu["neptuPasaran"] . " sama dengan " . $neptu["totalNeptu"]) ?>">
                        <div><small><?= htmlspecialchars($neptu["hari"]) ?></small><strong><?= $neptu["neptuHari"] ?></strong></div><span aria-hidden="true">+</span>
                        <div><small><?= htmlspecialchars($neptu["pasaran"]) ?></small><strong><?= $neptu["neptuPasaran"] ?></strong></div><span aria-hidden="true">=</span>
                        <div class="neptu-total"><small>Total neptu</small><strong><?= $neptu["totalNeptu"] ?></strong></div>
                    </div>
                    <p class="neptu-caption"><strong><?= htmlspecialchars($neptu["weton"]) ?></strong> memiliki total neptu <strong><?= $neptu["totalNeptu"] ?></strong>.</p>
                </section>

                <?php if (in_array($selectedService, ['direction', 'complete'], true)): ?><section class="kejayaan-card" aria-labelledby="kejayaan-title">
                    <h3 id="kejayaan-title">Arah kejayaan</h3>
                    <p class="kejayaan-copy">Berdasarkan total neptu <?= $neptu["totalNeptu"] ?>, arah mata angin yang digunakan adalah:</p>
                    <p class="arah-value"><?= htmlspecialchars($arahKejayaan["display"]) ?></p>
                    <div class="arah-chips">
                        <?php foreach ($arahKejayaan["arah"] as $arah): ?><span><?= htmlspecialchars($arah) ?></span><?php endforeach; ?>
                    </div>
                </section><?php endif; ?>
            </div>

            <?php require __DIR__ . '/templates/hasil/tanggal.php'; ?>

            <?php if (in_array($selectedService, ['character', 'complete'], true)): ?>
            <section class="watak-section" id="watak" aria-labelledby="watak-title">
                <div class="watak-intro">
                    <p class="eyebrow">Primbon Jawa</p>
                    <h3 id="watak-title">Watak wetonmu</h3>
                    <p>Menilik watak dari hari dan pasaran kelahiran menurut Primbon Jawa.</p>
                </div>
                <div class="watak-grid">
                    <article class="watak-card">
                        <p class="watak-label">Watak hari</p>
                        <h4><?= htmlspecialchars($watakHari["nama"]) ?></h4>
                        <blockquote><?= htmlspecialchars($watakHari["sumber"]) ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="makna-copy"><?= htmlspecialchars($watakHari["makna"]) ?></p>
                    </article>
                    <article class="watak-card">
                        <p class="watak-label">Watak pasaran</p>
                        <h4><?= htmlspecialchars($watakPasaran["nama"]) ?></h4>
                        <blockquote><?= htmlspecialchars($watakPasaran["sumber"]) ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="makna-copy"><?= htmlspecialchars($watakPasaran["makna"]) ?></p>
                    </article>
                </div>
                <footer class="watak-source">
                    <p>Sumber: Primbon Jawa, No. 109 Watak Hari dan No. 110 Watak Pekan/Pasaran.</p>
                </footer>
            </section>

            <section class="watak-kelahiran-section" aria-labelledby="watak-kelahiran-title">
                <div class="watak-kelahiran-intro">
                    <p class="eyebrow">Primbon Jawa No. 100</p>
                    <h3 id="watak-kelahiran-title">Watak kelahiran</h3>
                    <p>Petikan watak menurut hari dan pasaran kelahiran dalam Primbon Jawa.</p>
                </div>
                <article class="watak-kelahiran-card">
                    <div class="weton-name"><p>Weton kelahiran</p><h4><?= htmlspecialchars($neptu["weton"]) ?></h4></div>
                    <div class="watak-kelahiran-body">
                        <p class="petikan-label">Petikan Primbon</p>
                        <blockquote><?= htmlspecialchars($watakKelahiran["sumber"]) ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="watak-kelahiran-makna"><?= htmlspecialchars($watakKelahiran["makna"]) ?></p>
                    </div>
                </article>
                <footer class="watak-kelahiran-source"><p>Sumber: Primbon Jawa, No. 100, Watak bayi menurut hari dan pekan kelahiran.</p></footer>
            </section>

            <section class="watak-bayi-section" aria-labelledby="watak-bayi-title">
                <div class="watak-bayi-intro">
                    <p class="eyebrow">Primbon Jawa No. 105</p>
                    <h3 id="watak-bayi-title">Watak Bayi</h3>
                    <p>Melihat watak kelahiran dari jumlah neptu dan tanggal lahir menurut Primbon Jawa.</p>
                </div>

                <article class="watak-kelahiran-card">
                    <div class="weton-name"><p>Watak menurut neptu</p><h4>NEPTU <?= htmlspecialchars($neptu["totalNeptu"]) ?></h4></div>
                    <div class="watak-kelahiran-body">
                        <p class="petikan-label">Petikan Primbon</p>
                        <blockquote><?= $watakBayi !== null ? htmlspecialchars($watakBayi['sumber']) : '-' ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="watak-kelahiran-makna"><?= $watakBayi !== null ? htmlspecialchars($watakBayi['makna']) : '-' ?></p>
                    </div>
                </article>

                <p class="watak-bayi-reading-label">Watak menurut tanggal lahir</p>
                <?php if ($watakBayiTanggal !== null): ?>
                    <article class="watak-kelahiran-card watak-tanggal-card">
                        <div class="weton-name"><p>Primbon Jawa No. 101</p><h4>TANGGAL <?= htmlspecialchars((string) $tgl) ?></h4></div>
                        <div class="watak-kelahiran-body">
                            <p class="petikan-label">Petikan Primbon</p>
                            <blockquote><?= htmlspecialchars($watakBayiTanggal["sumber"]) ?></blockquote>
                            <p class="makna-label">Makna</p>
                            <p class="watak-kelahiran-makna"><?= htmlspecialchars($watakBayiTanggal["makna"]) ?></p>
                        </div>
                    </article>
                <?php else: ?>
                    <div class="watak-bayi-unavailable">Data watak untuk tanggal <?= htmlspecialchars((string) $tgl) ?> belum tersedia dalam sumber yang digunakan.</div>
                <?php endif; ?>

                <footer class="watak-bayi-source"><p>Sumber: Primbon Jawa, No. 105, Watak Bayi.</p><p>Sumber: Primbon Jawa, No. 101, Watak bayi menurut tanggal kelahiran.</p></footer>
            </section>
            <?php endif; ?>

            <?php require __DIR__ . '/templates/hasil/wuku.php'; ?>

            <?php if ($selectedService === 'complete'): ?>
            <section class="perbintangan-section" id="bintang" aria-labelledby="perbintangan-title">
                <div class="perbintangan-intro">
                    <p class="eyebrow">Primbon Jawa No. 117</p>
                    <h3 id="perbintangan-title">Perbintangan</h3>
                    <p>Jejak bintang dalam perhitungan Primbon Jawa.</p>
                </div>
                <div class="perbintangan-panel">
                    <div class="bintang-utama"><p>Bintangmu</p><h4><span aria-hidden="true">✦</span> <?= htmlspecialchars($perbintangan["bintang"]) ?> <span aria-hidden="true">✦</span></h4><small>Neptu <?= $neptu["totalNeptu"] ?></small></div>
                    <div class="bintang-content">
                        <p class="petikan-label">Petikan Primbon</p>
                        <blockquote><?= htmlspecialchars($perbintangan["sumber"]) ?></blockquote>
                        <p class="makna-label">Makna</p>
                        <p class="bintang-makna"><?= htmlspecialchars($perbintangan["makna"]) ?></p>
                    </div>
                    <dl class="bintang-facts">
                        <div><dt>Bala bantuan</dt><dd>Bintang <?= htmlspecialchars($perbintangan["balaBantuan"]) ?></dd></div>
                        <div><dt>Musuh</dt><dd>Bintang <?= htmlspecialchars($perbintangan["musuh"]) ?></dd></div>
                        <div><dt>Kesaktian</dt><dd><?= htmlspecialchars($perbintangan["kesaktian"]) ?></dd></div>
                        <div><dt>Syarat</dt><dd><?= htmlspecialchars($perbintangan["syarat"]) ?></dd></div>
                        <div><dt>Kejayaan</dt><dd><?= htmlspecialchars(str_replace(" — ", ", ", $perbintangan["kejayaan"])) ?></dd></div>
                        <div><dt>Kemalangan</dt><dd><?= htmlspecialchars(str_replace(" — ", ", ", $perbintangan["kemalangan"])) ?><small>Menurut keterangan sumber Primbon Jawa.</small></dd></div>
                        <div><dt>Penyakit</dt><dd><?= htmlspecialchars($perbintangan["penyakit"]) ?><small>Menurut keterangan sumber Primbon Jawa; bukan penilaian medis.</small></dd></div>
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
                            <article class="jodoh-card<?= $jodoh["result22"] === null ? " jodoh-card--partial" : "" ?>">
                                <div class="jodoh-kepala"><p class="jodoh-neptu-label">Neptu pasangan</p><strong class="jodoh-neptu"><?= $jodoh["partnerNeptu"] ?></strong>
                                <p class="jodoh-weton"><?= htmlspecialchars(implode(" · ", $jodoh["wetonPasangan"])) ?></p></div>
                                <div class="jodoh-result"><small>Total: <?= $neptu["totalNeptu"] ?> + <?= $jodoh["partnerNeptu"] ?> = <?= $jodoh["combinedNeptu"] ?></small>
                                    <?php if ($jodoh["result22"] !== null): ?>
                                        <strong><?= htmlspecialchars($jodoh["result22"]["nama"]) ?></strong><p class="jodoh-arti">Arti: <?= htmlspecialchars($jodoh["result22"]["arti"]) ?></p>
                                    <?php endif; ?>
                                    <span class="jodoh-status <?= $jodoh["result23"]["status"] === "baik" ? "baik" : "kurang-baik" ?>"><?= htmlspecialchars($jodoh["result23"]["nama"]) ?> · <?= htmlspecialchars($jodoh["result23"]["status"]) ?></span>
                                </div>
                                <?php if ($jodoh["result22"] !== null): ?>
                                    <div class="jodoh-reading"><p class="jodoh-reading-title">Gambaran hubungan</p><p><?= htmlspecialchars($jodoh["result22"]["makna"]) ?></p></div>
                                <?php endif; ?>
                                <div class="jodoh-reading"><p class="jodoh-reading-title">Arah rumah tangga</p><p><?= htmlspecialchars($jodoh["result23"]["makna"]) ?></p></div>
                            </article>
                        <?php endforeach; ?>
                    </div></div>
                <?php endforeach; ?>

                <details class="jodoh-all"><summary>Lihat semua kemungkinan</summary><div class="jodoh-all-content">
                    <?php foreach (["utama", "alternatif", "kurang-selaras"] as $groupKey): foreach ($jodohRekomendasi[$groupKey] as $jodoh): ?>
                        <p><strong>Neptu <?= $jodoh["partnerNeptu"] ?></strong>, <?= htmlspecialchars(implode(", ", $jodoh["wetonPasangan"])) ?>; <?php if ($jodoh["result22"] !== null): ?><?= htmlspecialchars($jodoh["result22"]["nama"]) ?> dan <?php endif; ?><?= htmlspecialchars($jodoh["result23"]["nama"]) ?>.</p>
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
