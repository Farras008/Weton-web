<?php
require_once __DIR__ . '/../lib/ArticleData.php';
require_once __DIR__ . '/../lib/ArtikelHitung.php';
const KELOMPOK_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const KELOMPOK_PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];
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
    pastikan(substr_count($html, 'article-quote') >= (['hari' => 3, 'neptu' => 3, 'penanggalan' => 2][$a['tema']] ?? 1), 'Ungkapan kurang: ' . $slug);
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

// Topik: semua punya tulisan panjang, ungkapan, dan link yang hidup.
pastikan(array_keys(ArtikelTopik::DATA) !== [] && !array_diff_key(ArticleData::TEMA, ArtikelTopik::DATA) && !array_diff_key(ArtikelTopik::DATA, ArticleData::TEMA), 'Tulisan topik tidak lengkap.');
foreach (ArtikelTopik::DATA as $tema => [$pembuka, , $lanjut]) {
    $html = implode(' ', array_map([ArticleData::class, 'render'], array_merge($pembuka, $lanjut)));
    pastikan(count(preg_split('/\s+/', trim(strip_tags($html)))) >= 220 && str_contains($html, 'article-quote') && !str_contains($html, ']('), 'Tulisan topik salah: ' . $tema);
    preg_match_all('~href="/artikel/([a-z0-9-]+)/"~', $html, $m);
    foreach ($m[1] as $s) pastikan(ArticleData::find($s) !== null, "Link mati di topik $tema: $s");
}

// Hari, pasaran, neptu: 35 weton terbagi habis tanpa ganda.
foreach (['hari-weton' => KELOMPOK_HARI, 'pasaran-weton' => KELOMPOK_PASARAN, 'neptu-weton' => array_map('strval', range(7, 18))] as $jenis => $isi) {
    $w = [];
    foreach ($isi as $v) foreach (ArtikelHitung::blok($jenis, $v)[0]['tabel'][1] as $r) $w[] = $r[0];
    pastikan(count($w) === 35 && count(array_unique($w)) === 35, 'Pembagian weton salah: ' . $jenis);
}
foreach (KELOMPOK_HARI as $h) pastikan(isset($semua['watak-lahir-hari-' . strtolower($h)]), 'Hari belum ada: ' . $h);
foreach (KELOMPOK_PASARAN as $p) pastikan(isset($semua['watak-lahir-pasaran-' . strtolower($p)]), 'Pasaran belum ada: ' . $p);
for ($n = 7; $n <= 18; $n++) pastikan(isset($semua['neptu-' . $n]), 'Neptu belum ada: ' . $n);

// Kalender: 24 bulan, tabel lengkap, dan setiap "Hari Pasaran, tanggal" dalam semua tulisan baru cocok dengan hitungan.
foreach ([2027, 2028] as $y) foreach (BirthArticle::BULAN as $i => $b) {
    $slug = 'kalender-jawa-' . strtolower($b) . '-' . $y;
    pastikan(isset($semua[$slug]), 'Kalender belum ada: ' . $slug);
    $isi = sprintf('%d-%02d', $y, $i);
    pastikan(in_array(['hitung' => ['kalender', $isi]], $semua[$slug]['sections'][1][1], true) && $semua[$slug]['sections'][2][1][0] === ['hitung' => ['kalender-catatan', $isi]], 'Bulan kalender tertukar: ' . $slug);
    pastikan(count(ArtikelHitung::blok('kalender', $isi)[0]['tabel'][1]) === (int) (new DateTimeImmutable($isi . '-01'))->format('t'), 'Jumlah tanggal salah: ' . $slug);
}
pastikan(ArtikelHitung::blok('kalender', '2027-06')[0]['tabel'][1][5] === ['6', '[Minggu Wage](/artikel/weton-minggu-wage/)', '9', '1 Sura', 'Landep'], 'Isi kalender salah.');
$bulan = implode('|', BirthArticle::BULAN);
$cocok = 0;
foreach (['hari', 'neptu', 'penanggalan'] as $t) foreach (ArticleData::tema($t) as $slug => $a) {
    $teks = preg_replace('~\[([^\]]+)\]\([^)]*\)~', '$1', json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    preg_match_all("~(Minggu|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu)( Legi| Pahing| Pon| Wage| Kliwon)?(?: petang)?,? (\d{1,2}) ($bulan)(?: (\d{4}))?~u", $teks, $m, PREG_SET_ORDER);
    foreach ($m as $x) {
        $tahun = ($x[5] ?? '') ?: (preg_match('/-(20\d\d)$/', $slug, $s) ? $s[1] : null);
        if ($tahun === null) continue;
        $w = BirthArticle::neptu(new DateTimeImmutable(sprintf('%d-%02d-%02d', $tahun, array_search($x[4], BirthArticle::BULAN, true), $x[3])))['weton'];
        pastikan($x[2] === '' ? str_starts_with($w, $x[1]) : $w === $x[1] . $x[2], "Weton salah di $slug: $x[0] seharusnya $w");
        $cocok++;
    }
    preg_match_all("~(\d{1,2}) ($bulan) (\d{4})(?: (?:adalah|jatuh pada|bertepatan dengan))+ (Minggu|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu) (Legi|Pahing|Pon|Wage|Kliwon)~u", $teks, $m, PREG_SET_ORDER);
    foreach ($m as $x) {
        $w = BirthArticle::neptu(new DateTimeImmutable(sprintf('%d-%02d-%02d', $x[3], array_search($x[2], BirthArticle::BULAN, true), $x[1])))['weton'];
        pastikan($w === "$x[4] $x[5]", "Weton salah di $slug: $x[0] seharusnya $w");
        $cocok++;
    }
}
pastikan($cocok >= 80, "Tanggal yang diperiksa terlalu sedikit: $cocok");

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
