<?php
require_once __DIR__ . '/../lib/Beranda.php';
function pastikan(bool $ok, string $pesan): void { if (!$ok) throw new RuntimeException($pesan); }
$zona = new DateTimeZone('Asia/Jakarta');
$render = static function (string $waktu) use ($zona): string {
    $sekarang = new DateTimeImmutable($waktu, $zona);
    ob_start();
    require __DIR__ . '/../templates/beranda.php';
    return ob_get_clean();
};
foreach (Beranda::CERITA as $s) pastikan(ArticleData::find($s) !== null, 'Cerita tidak ada: ' . $s);
pastikan(count(array_unique(Beranda::CERITA)) === count(Beranda::CERITA) && count(Beranda::CERITA) % 5 === 0, 'Daftar cerita ganda atau tidak habis dibagi lima.');

$siang = $render('2026-12-24 10:00');
$malam = $render('2026-12-24 18:00');
foreach (['>Kamis Kliwon</a>', '>14 Rejeb 1960</a>', '>Warigagung</a>', '>Kapitu</a>', '8 Januari 2027', '1 Ruwah 1960', '10 Januari 2027', 'kalender-jawa-januari-2027'] as $x) pastikan(str_contains($siang, $x), 'Isi hari ini salah: ' . $x);
pastikan(str_contains($siang, 'Setelah pukul 18.00') && str_contains($malam, 'Matahari sudah terbenam') && str_contains($malam, '<strong>Jumat Legi</strong>'), 'Keterangan malam salah.');
pastikan(str_contains($render('2027-01-08 09:00'), 'Hari ini</dd>'), 'Jumat Kliwon hari ini tidak ditandai.');

// Setiap hari sepanjang satu putaran: 35 weton di tabel, satu yang aktif, dan semua link hidup.
$cek = [];
for ($i = 0; $i < 60; $i++) {
    $d = (new DateTimeImmutable('2026-12-24', $zona))->modify('+' . $i * 13 . ' days');
    $html = $render($d->format('Y-m-d 12:00'));
    pastikan(substr_count($html, 'style="--n:') === 35 && substr_count($html, 'class="aktif"') === 1, 'Tabel weton salah: ' . $d->format('Y-m-d'));
    pastikan(str_contains($html, ', hari ini"') && str_contains($html, BirthArticle::neptu($d)['weton'] . ', neptu ' . BirthArticle::neptu($d)['totalNeptu'] . ', hari ini'), 'Weton hari ini salah.');
    preg_match_all('~href="/artikel/([a-z0-9-]+)/"~', $html, $m);
    foreach ($m[1] as $s) $cek[$s] = true;
}
foreach (array_keys($cek) as $s) pastikan(ArticleData::find($s) || BirthArticle::wetonFromSlug($s) || ArticleData::temaFromSlug($s), 'Link mati di beranda: ' . $s);
$beranda = file_get_contents(__DIR__ . '/../index.php');
pastikan(strpos($beranda, 'templates/muka.php') < strpos($beranda, 'templates/beranda.php'), 'Bagian depan beranda tidak terpasang di atas isi beranda.');
pastikan(str_contains(file_get_contents(__DIR__ . '/../templates/muka.php'), 'id="hitung-weton"'), 'Isian cepat beranda hilang.');
echo count($cek) . " link beranda passed\n";
