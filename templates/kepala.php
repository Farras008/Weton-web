<?php
/**
 * Bagian kepala yang sama di semua halaman: kartu saat tautan dibagikan dan penghitung kunjungan.
 * $bagikan: ['judul' => ..., 'isi' => ..., 'alamat' => ..., 'gambar' => weton|jodoh|kalender, 'jenis' => website|article] atau null untuk halaman hasil berbayar.
 */
if (($bagikan ?? null) !== null):
    $s = static fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $gambarBagikan = $bagikan['gambar'] ?? 'weton';
    $berkasBagikan = '/assets/gambar/bagikan-' . $gambarBagikan . '.jpg';
    $altBagikan = ['weton' => 'Roda weton berisi tujuh hari dan lima pasaran', 'jodoh' => 'Sepasang pengantin Jawa untuk cek jodoh menurut weton', 'kalender' => 'Kalender Masehi, Hijriah, dan Jawa'][$gambarBagikan];
?>
<meta property="og:site_name" content="Weton Online">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="<?= $bagikan['jenis'] ?? 'website' ?>">
    <meta property="og:title" content="<?= $s($bagikan['judul']) ?>">
    <meta property="og:description" content="<?= $s($bagikan['isi']) ?>">
    <meta property="og:url" content="<?= $s($bagikan['alamat']) ?>">
    <meta property="og:image" content="https://weton.online<?= $berkasBagikan ?>?v=<?= filemtime(__DIR__ . '/..' . $berkasBagikan) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= $altBagikan ?>">
    <meta name="twitter:card" content="summary_large_image">
    <?php endif; ?><script defer src="/assets/js/catat.js?v=<?= filemtime(__DIR__ . '/../assets/js/catat.js') ?>"></script>
