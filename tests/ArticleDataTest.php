<?php
require_once __DIR__ . '/../lib/ArticleData.php';
require_once __DIR__ . '/../lib/BirthArticle.php';
function pastikan(bool $ok, string $pesan): void { if (!$ok) throw new RuntimeException($pesan); }
$tabel = static function (string $slug): array {
    $out = [];
    foreach (ArticleData::ARTICLES[$slug]['sections'] as [$judul, $isi]) foreach ($isi as $b) if (isset($b['tabel'])) $out[] = $b['tabel'][1];
    return $out;
};
foreach (ArticleData::ARTICLES as $slug => $a) {
    $html = '';
    foreach ($a['sections'] as [$judul, $isi]) foreach ($isi as $b) $html .= ' ' . $judul . ' ' . ArticleData::render($b);
    pastikan(!str_contains($html, ']('), 'Link tidak terbaca di ' . $slug);
    preg_match_all('~href="/artikel/([^"/]*)/?"~', $html, $m);
    foreach ($m[1] as $s) pastikan($s === '' || ArticleData::find($s) || BirthArticle::wetonFromSlug($s) || BirthArticle::dateFromSlug($s), "Link mati di $slug: $s");
    $kata = count(preg_split('/\s+/', trim(strip_tags(str_replace('<', ' <', $html)))));
    $menit = max(1, (int) round($kata / 180));
    echo "$slug: $kata kata\n";
    pastikan($a['reading_time'] === $menit . ' menit baca', "Waktu baca $slug seharusnya $menit menit.");
}
[$januari, $bulan] = $tabel('cara-menghitung-weton-kelahiran');
foreach ($januari as $r) foreach ([[0, 1], [2, 3]] as [$t, $w]) if ($r[$t] !== '') pastikan(BirthArticle::neptu(new DateTimeImmutable($r[$t] . '-01-01'))['weton'] === $r[$w], 'Weton 1 Januari salah: ' . $r[$t]);
foreach ($bulan as $r) foreach ([[0, 1], [2, 3]] as [$b, $n]) pastikan((int) (new DateTimeImmutable('1998-' . array_search($r[$b], BirthArticle::BULAN, true) . '-1'))->format('z') === (int) $r[$n], 'Angka bulan salah: ' . $r[$b]);
[$hari, $pasaran, $weton] = $tabel('neptu-dalam-primbon-jawa');
foreach ($hari as [$h, $n]) pastikan(NeptuData::HARI[$h] === (int) $n, 'Neptu salah: ' . $h);
foreach ($pasaran as [$p, $n]) pastikan(NeptuData::PASARAN[$p] === (int) $n, 'Neptu salah: ' . $p);
foreach ($tabel('arti-pasaran-jawa')[0] as $r) pastikan(NeptuData::PASARAN[$r[0]] === (int) $r[1], 'Neptu salah: ' . $r[0]);
$jumlah = 0;
foreach ($weton as [$n, $daftar]) foreach (explode(', ', $daftar) as $w) { $jumlah++; pastikan(BirthArticle::neptuWeton($w)['totalNeptu'] === (int) $n, 'Neptu weton salah: ' . $w); }
pastikan($jumlah === 35, 'Tabel neptu harus memuat 35 weton.');
echo "Article data tests passed\n";
