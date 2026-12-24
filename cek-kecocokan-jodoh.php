<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/ServiceReading.php';

$bulanList = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$error = '';
$hasil = null;
$input = ['pria_tanggal' => '', 'pria_bulan' => '', 'pria_tahun' => '', 'pria_waktu' => '', 'wanita_tanggal' => '', 'wanita_bulan' => '', 'wanita_tahun' => '', 'wanita_waktu' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($input as $key => $_) {
        $input[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $bacaData = static function (string $peran) use (&$input): array {
        $tanggal = $input[$peran . '_tanggal'];
        $bulan = $input[$peran . '_bulan'];
        $tahun = $input[$peran . '_tahun'];
        $waktu = $input[$peran . '_waktu'];
        if ($tanggal === '' || $bulan === '' || $tahun === '' || $waktu === '') {
            throw new InvalidArgumentException('Lengkapi tanggal lahir dan waktu kelahiran untuk ' . ($peran === 'pria' ? 'pria' : 'wanita') . '.');
        }
        if (!ctype_digit($tanggal) || !ctype_digit($bulan) || !ctype_digit($tahun) || !in_array($waktu, ['siang', 'malam'], true)) {
            throw new InvalidArgumentException('Data kelahiran ' . ($peran === 'pria' ? 'pria' : 'wanita') . ' belum valid.');
        }
        if (!checkdate((int) $bulan, (int) $tanggal, (int) $tahun)) {
            throw new InvalidArgumentException('Tanggal lahir ' . ($peran === 'pria' ? 'pria' : 'wanita') . ' tidak valid.');
        }
        $tanggalLahir = new DateTimeImmutable(sprintf('%04d-%02d-%02d', (int) $tahun, (int) $bulan, (int) $tanggal));
        $reading = ServiceReading::calculate($tanggalLahir, $waktu);
        $reading['usia'] = $tanggalLahir->diff(new DateTimeImmutable('today'))->y;
        $reading['palTimeline65'] = PalSrigati::timelineForNeptu($reading['neptu']['totalNeptu'], 66);
        if (isset($reading['palTimeline65'][66])) {
            $reading['palTimeline65'][66]['label'] = '60–65';
        }
        return $reading;
    };
    try {
        $pria = $bacaData('pria');
        $wanita = $bacaData('wanita');
        $pasangan = MarriageCalculator::getMarriageResult($pria['neptu']['totalNeptu'], $wanita['neptu']['totalNeptu']);
        $hasil = compact('pria', 'wanita', 'pasangan');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    }
}

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$profile = static function (array $reading): string {
    $hari = $reading['watakHari']['makna'] ?? '';
    $pasaran = $reading['watakPasaran']['makna'] ?? '';
    return trim($hari . ' ' . $pasaran);
};
$watakBayi = static function (array $reading): array {
    return $reading['watakBayi'] ?? $reading['watakBayiTanggal'] ?? ['makna' => 'Pembacaan watak bayi belum tersedia untuk data ini.'];
};
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cek Kecocokan Jodoh | Weton Online</title>
<meta name="description" content="Cek kecocokan jodoh pria dan wanita berdasarkan weton, neptu, watak, dan gambaran rezeki dalam tradisi Primbon Jawa.">
<link rel="canonical" href="https://weton.online/cek-kecocokan-jodoh.php"><link rel="icon" type="image/png" href="/assets/favicon.png"><link rel="stylesheet" href="/assets/css/style.css"><script defer src="/assets/js/script.js"></script>
</head><body><main class="site-shell">
<header class="site-header"><a class="brand" href="index.php#hitung-weton"><span class="brand-mark"><span>W</span></span><span>Weton Jawa</span></a><button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation" aria-expanded="false">☰</button><nav class="site-nav" id="main-navigation" aria-label="Navigasi utama"><a href="index.php#hitung-weton">Home</a><a href="/kalender/">Kalender</a><a href="cek-kecocokan-jodoh.php" aria-current="page">Cek Kecocokan Jodoh</a><a href="artikel.php">Artikel</a><a href="tentang.php">Tentang</a><a href="kebijakan-privasi.php">Privasi</a><a href="kontak.php">Kontak</a></nav></header>
<article class="compatibility-page">
<header class="compatibility-hero"><p class="eyebrow">Primbon Jawa No. 22 &amp; 23</p><h1>Cek kecocokan <em>jodoh</em></h1><p>Masukkan data kelahiran kalian untuk membaca pertemuan weton, karakter tradisional, gambaran watak bayi, dan arah rezeki rumah tangga.</p></header>
<form class="compatibility-form" method="post" action="#hasil">
<?php foreach (['pria' => 'Data pria', 'wanita' => 'Data wanita'] as $peran => $label): ?><fieldset><legend><?= $e($label) ?></legend><p>Waktu malam, pukul 18.00 atau setelahnya, dihitung sebagai hari berikutnya dalam perhitungan Jawa.</p><label for="<?= $peran ?>_tanggal">Tanggal lahir</label><div class="tanggal-group compatibility-date"><input type="text" name="<?= $peran ?>_tanggal" id="<?= $peran ?>_tanggal" inputmode="numeric" pattern="[0-9]*" maxlength="2" placeholder="17" aria-label="Tanggal lahir <?= strtolower($label) ?>" required value="<?= $e($input[$peran . '_tanggal']) ?>"><select name="<?= $peran ?>_bulan" aria-label="Bulan lahir <?= strtolower($label) ?>" required><option value="">Pilih Bulan</option><?php foreach ($bulanList as $angka => $nama): ?><option value="<?= $angka ?>"<?= $input[$peran . '_bulan'] === (string) $angka ? ' selected' : '' ?>><?= $e($nama) ?></option><?php endforeach; ?></select><input type="text" name="<?= $peran ?>_tahun" aria-label="Tahun lahir <?= strtolower($label) ?>" inputmode="numeric" pattern="[0-9]*" maxlength="4" placeholder="1998" required value="<?= $e($input[$peran . '_tahun']) ?>"></div><div class="waktu-field"><label for="<?= $peran ?>_waktu">Waktu kelahiran</label><select name="<?= $peran ?>_waktu" id="<?= $peran ?>_waktu" required><option value="">Pilih waktu kelahiran</option><option value="siang"<?= $input[$peran . '_waktu'] === 'siang' ? ' selected' : '' ?>>Pagi sampai sore (sebelum 18.00)</option><option value="malam"<?= $input[$peran . '_waktu'] === 'malam' ? ' selected' : '' ?>>Malam (18.00 atau setelahnya)</option></select></div></fieldset><?php endforeach; ?><button type="submit">Cek kecocokan kalian <span class="button-arrow" aria-hidden="true">→</span></button></form>
<?php if ($error !== ''): ?><div class="error compatibility-error" id="hasil" tabindex="-1"><?= $e($error) ?></div><?php endif; ?>
<?php if ($hasil !== null): $pria = $hasil['pria']; $wanita = $hasil['wanita']; $pasangan = $hasil['pasangan']; $utama = $pasangan['result23']; $tambahan = $pasangan['result22']; ?>
<section class="compatibility-result" id="hasil" tabindex="-1"><header><p class="eyebrow">Hasil pembacaan pasangan</p><h2><?= $e($pria['neptu']['weton']) ?> <span>×</span> <?= $e($wanita['neptu']['weton']) ?></h2><p>Total neptu kalian adalah <?= $e($pria['neptu']['totalNeptu']) ?> + <?= $e($wanita['neptu']['totalNeptu']) ?> = <strong><?= $e($pasangan['combinedNeptu']) ?></strong>.</p></header>
<div class="compatibility-score"><div><small>Neptu pria</small><strong><?= $e($pria['neptu']['totalNeptu']) ?></strong><span><?= $e($pria['neptu']['weton']) ?></span></div><div><small>Neptu wanita</small><strong><?= $e($wanita['neptu']['totalNeptu']) ?></strong><span><?= $e($wanita['neptu']['weton']) ?></span></div><div><small>Hasil Primbon</small><strong><?= $e($utama['nama']) ?></strong><span><?= $e($utama['status']) ?></span></div></div>
<section class="compatibility-reading compatibility-result-explainer"><p class="reading-kicker">Memahami hasil <?= $e($utama['nama']) ?></p><h3>Apa arti <?= $e($utama['nama']) ?> untuk hubungan kalian?</h3><p class="compatibility-summary"><?= $e($utama['ringkasan']) ?></p><p><?= $e($utama['makna']) ?></p><div class="compatibility-case"><strong>Contoh situasi masa kini</strong><p><?= $e($utama['contoh']) ?></p></div><div class="compatibility-reflection"><strong>Yang dapat kalian lakukan</strong><p><?= $e($utama['refleksi']) ?></p></div><?php if ($tambahan !== null): ?><div class="compatibility-secondary-result"><p class="reading-kicker">Lapisan pembacaan tambahan</p><h4><?= $e($tambahan['nama']) ?> — <?= $e($tambahan['arti']) ?></h4><p><?= $e($tambahan['makna']) ?></p><div class="compatibility-case"><strong>Contoh situasi masa kini</strong><p><?= $e($tambahan['contoh']) ?></p></div><div class="compatibility-reflection"><strong>Hal praktis untuk direnungkan</strong><p><?= $e($tambahan['langkah']) ?></p></div></div><?php endif; ?></section>
<section class="compatibility-insight" aria-labelledby="arah-pasangan-title"><div class="compatibility-section-intro"><p class="eyebrow">Arah kesempatan</p><h3 id="arah-pasangan-title">Arah kejayaan masing-masing</h3><p>Arah berikut adalah pembacaan pribadi berdasarkan neptu masing-masing; gunakan sebagai inspirasi untuk melihat ruang gerak dan peluang yang dapat saling didukung.</p></div><div class="compatibility-guidance-grid"><?php foreach (['Pria' => $pria, 'Wanita' => $wanita] as $label => $orang): ?><section class="kejayaan-card"><p class="card-kicker">Arah kejayaan <?= strtolower($label) ?></p><h3><?= $e($orang['neptu']['weton']) ?></h3><p class="kejayaan-copy">Berdasarkan total neptu <?= $e($orang['neptu']['totalNeptu']) ?>, arah yang digunakan adalah:</p><p class="arah-value"><?= $e($orang['arahKejayaan']['display']) ?></p><div class="arah-chips"><?php foreach ($orang['arahKejayaan']['arah'] as $arah): ?><span><?= $e($arah) ?></span><?php endforeach; ?></div></section><?php endforeach; ?></div></section>
<div class="compatibility-columns"><?php foreach (['Pria' => $pria, 'Wanita' => $wanita] as $label => $orang): $bayi = $watakBayi($orang); ?><section class="watak-card compatibility-character-card"><p class="watak-label">Karakter <?= strtolower($label) ?></p><h4><?= $e($orang['neptu']['weton']) ?></h4><p class="makna-copy"><?= $e($profile($orang)) ?></p><div class="compatibility-baby-reading"><p class="watak-label">Watak bayi menurut weton</p><h4>Neptu <?= $e($orang['neptu']['totalNeptu']) ?></h4><p class="makna-copy"><?= $e($bayi['makna']) ?></p></div></section><?php endforeach; ?></div>
<section class="compatibility-reading"><h3>Rezeki dan cara bertumbuh bersama</h3><?php if (in_array($utama['nama'], ['Sri', 'Dana'], true)): ?><p><?= $utama['nama'] === 'Sri' ? 'Sri dalam Primbon menjadi simbol kecukupan dan kelimpahan yang dirawat bersama.' : 'Dana dalam Primbon dikaitkan dengan kecukupan harta dan kemampuan memenuhi kebutuhan rumah tangga.' ?> Dalam kehidupan sehari-hari, bacalah ini sebagai pengingat untuk membuat tujuan keuangan, membagi tanggung jawab, dan terbuka mengenai prioritas.</p><?php elseif ($utama['nama'] === 'Lungguh'): ?><p>Lungguh menggambarkan ketenteraman, kedudukan, dan pijakan yang kokoh. Untuk rezeki bersama, kekuatannya dapat diterjemahkan menjadi kebiasaan yang stabil: menyusun rencana, menjaga reputasi baik, dan saling menguatkan saat salah satu sedang bertumbuh.</p><?php else: ?><p><?= $e($utama['nama']) ?> dalam pembacaan Primbon melambangkan tantangan yang perlu dirawat dengan ketahanan. Ini bukan vonis tentang rezeki atau masa depan; gunakan sebagai pengingat untuk menyusun dana darurat, membicarakan pengeluaran, dan meminta dukungan ketika tekanan datang.</p><?php endif; ?></section>
<section class="compatibility-insight compatibility-pal" aria-labelledby="pal-pasangan-title"><div class="compatibility-section-intro"><p class="eyebrow">Primbon Jawa No. 96</p><h3 id="pal-pasangan-title">Pal Srigati masing-masing</h3><p>Nilai ini menggambarkan fase rezeki pribadi dalam siklus enam tahunan, ditampilkan hingga usia 65 tahun. Periode yang sedang aktif diberi penanda agar mudah dibaca.</p></div><div class="compatibility-pal-grid"><?php foreach (['Pria' => $pria, 'Wanita' => $wanita] as $label => $orang): $pal = $orang['palSrigati']; ?><article class="pal-current-card"><p class="pal-card-kicker">Pal Srigati <?= strtolower($label) ?></p><p class="pal-value"><?= $pal !== null ? $e($pal['value']) : '-' ?></p><p class="pal-value-caption">Nilai periode kehidupan saat ini</p><div class="pal-stat-grid"><div><small>Weton</small><strong><?= $e($orang['neptu']['weton']) ?></strong></div><div><small>Usia</small><strong><?= $e($orang['usia']) ?> <em>th</em></strong></div><div><small>Periode</small><strong><?= $pal !== null ? $e(((int) $pal['periodKey'] - 6) . '–' . min(65, (int) $pal['periodKey'])) : '-' ?> <em>th</em></strong></div></div><p class="pal-interpretation"><?php if ($pal === null): ?>Data Pal Srigati belum tersedia untuk neptu ini.<?php elseif ($pal['value'] === 1): ?>Dalam Primbon, angka 1 berada pada titik terendah skala Pal Srigati dan dapat menjadi ajakan untuk lebih cermat menata kebutuhan.<?php elseif ($pal['value'] === 9): ?>Dalam Primbon, angka 9 berada pada titik tertinggi skala Pal Srigati dan dapat dibaca sebagai momen untuk merawat peluang dengan bijak.<?php else: ?>Dalam Primbon, nilai yang lebih tinggi dibaca sebagai fase yang lebih baik. Tetap gunakan sebagai ruang refleksi, bukan kepastian finansial.<?php endif; ?></p><div class="compatibility-pal-timeline" aria-label="Timeline Pal Srigati <?= strtolower($label) ?> hingga usia 65 tahun"><?php foreach ($orang['palTimeline65'] as $ageKey => $periode): ?><div class="compatibility-pal-item<?= $pal !== null && $ageKey === $pal['periodKey'] ? ' current' : '' ?>"><span><?= $e($periode['label']) ?> th</span><strong><?= $e($periode['value']) ?></strong></div><?php endforeach; ?></div></article><?php endforeach; ?></div></section>
<footer class="compatibility-note"><strong>Catatan budaya.</strong> Pembacaan ini memakai tradisi Primbon Jawa sebagai bahan refleksi, bukan kepastian tentang sifat, anak, rezeki, kesehatan, atau keberlangsungan hubungan. Kecocokan nyata dibangun lewat komunikasi, persetujuan, rasa aman, dan keputusan bersama.</footer>
</section><?php endif; ?></article></main></body></html>
