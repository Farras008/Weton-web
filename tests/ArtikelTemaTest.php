<?php
require_once __DIR__ . '/../lib/ArticleData.php';
require_once __DIR__ . '/../lib/ArtikelHitung.php';
function pastikan(bool $ok, string $pesan): void { if (!$ok) throw new RuntimeException($pesan); }
$tabelPertama = static function (array $sections): array {
    foreach ($sections as [, $blok]) foreach ($blok as $b) if (isset($b['tabel'])) return $b['tabel'][1];
    return [];
};
$semua = ArticleData::artikelTema();
pastikan(count($semua) === array_sum(array_map(static fn(string $t): int => count(ArticleData::tema($t)), array_keys(ArticleData::TEMA))), 'Ada alamat artikel ganda.');
pastikan(!array_intersect_key($semua, ArticleData::ARTICLES), 'Alamat bentrok dengan panduan.');
pastikan(count(array_unique(array_column($semua, 'title'))) === count($semua) && count(array_unique(array_column($semua, 'description'))) === count($semua), 'Judul atau deskripsi ganda.');
foreach ($semua as $slug => $a) {
    pastikan(!BirthArticle::dateFromSlug($slug) && !BirthArticle::wetonFromSlug($slug) && !ArticleData::temaFromSlug($slug), 'Alamat bentrok: ' . $slug);
    pastikan(mb_strlen($a['description']) <= 160 && $a['intro'] !== '', 'Deskripsi atau pembuka salah: ' . $slug);
    $html = '';
    foreach ($a['sections'] as [$judul, $blok]) { pastikan($blok !== [], "Bagian kosong di $slug: $judul"); foreach ($blok as $b) $html .= ArticleData::render($b); }
    pastikan(!str_contains($html, ']('), 'Link tidak terbaca di ' . $slug);
    pastikan(substr_count($html, 'article-quote') === 1, 'Ungkapan belum ada: ' . $slug);
    pastikan(count(preg_split('/\s+/', trim(strip_tags(str_replace('<', ' <', $html))))) >= 600, 'Artikel terlalu pendek: ' . $slug);
    pastikan(count(array_unique(array_column($a['sections'], 0))) === count($a['sections']), 'Judul bagian ganda: ' . $slug);
    preg_match_all('~href="([^"]+)"~', $html, $m);
    foreach (array_unique($m[1]) as $u) {
        $s = preg_match('~^/artikel/([a-z0-9-]*)/$~', $u, $x) ? $x[1] : null;
        pastikan($s === null ? is_file(__DIR__ . '/..' . $u) : ($s === '' || ArticleData::find($s) || BirthArticle::wetonFromSlug($s) || BirthArticle::dateFromSlug($s)), "Link mati di $slug: $u");
        pastikan($s !== $slug, "Artikel menaut dirinya sendiri: $slug");
    }
    pastikan(count(ArticleData::terkait($a + ['slug' => $slug])) >= 2 && !isset(ArticleData::terkait($a + ['slug' => $slug])[$slug]), 'Artikel terkait salah: ' . $slug);
}
foreach (KalenderJawa::WUKU as $w) pastikan(isset($semua['wuku-' . strtolower($w)]), 'Wuku belum ada: ' . $w);
foreach (KalenderJawa::BULAN as $b) pastikan(isset($semua['bulan-' . str_replace(' ', '-', strtolower($b))]), 'Bulan belum ada: ' . $b);

// Hitungan jadwal
$kini = new DateTimeImmutable('2026-12-22');
pastikan(ArtikelHitung::mulaiWuku('Warigagung', $kini, 1)[0]->format('Y-m-d') === '2026-12-20', 'Awal wuku salah.');
$rejeb = ArtikelHitung::cariBulan('Rejeb', $kini, 1)[0];
pastikan($rejeb['mulai']->format('Y-m-d') === '2026-12-11' && $rejeb['akhir']->format('Y-m-d') === '2027-01-09', 'Rentang Rejeb salah.');
foreach (['taliwangke' => ['Wuye' => 'Senin Kliwon', 'Wayang' => 'Selasa Legi', 'Landep' => 'Rabu Pahing', 'Warigalit' => 'Kamis Pon', 'Kuningan' => 'Jumat Wage', 'Kuruwelut' => 'Sabtu Kliwon'], 'samparwangke' => ['Sinta' => 'Senin Pon', 'Warigalit' => 'Senin Kliwon', 'Langkir' => 'Senin Pahing', 'Tambir' => 'Senin Wage', 'Bala' => 'Senin Legi']] as $jenis => $pasangan)
    foreach (ArtikelHitung::blok($jenis, '', $kini)[0]['tabel'][1] as [, $weton, $wuku]) pastikan(str_starts_with($weton, '[' . $pasangan[$wuku] . ']'), "$jenis salah: $wuku");
foreach (['2026-12-22' => 'Kapitu', '2027-01-15' => 'Kapitu', '2027-02-03' => 'Kawolu', '2027-06-21' => 'Sada', '2027-06-22' => 'Kasa', '2026-12-21' => 'Kanem'] as $d => $m) pastikan(str_contains(ArtikelHitung::blok('mangsa-kini', '', new DateTimeImmutable($d))[0], 'mangsa ' . $m . '.'), 'Mangsa salah: ' . $d);

// Tabel selamatan orang meninggal dan arah pindah rumah cocok dengan hitungan.
$geblag = BirthArticle::wetonBerikutnya('Jumat Kliwon', $kini, 1)[0];
$baris = [];
foreach ($semua['selamatan-orang-meninggal']['sections'] as [$j, $blok]) if (str_starts_with($j, 'Contoh')) $baris = $blok[0]['tabel'][1];
foreach ([3, 7, 40, 100, 354, 1000] as $i => $n) pastikan(BirthArticle::neptu($geblag->modify('+' . ($n - 1) . ' days'))['weton'] === $baris[$i][1], 'Selamatan salah: ' . $n);
foreach ($tabelPertama($semua['arah-rumah-menurut-weton']['sections']) as [$n, , $w]) foreach (explode(', ', $w) as $x) pastikan(BirthArticle::neptuWeton($x)['totalNeptu'] === (int) $n, 'Neptu arah rumah salah: ' . $x);
echo count($semua) . " artikel tema passed\n";
