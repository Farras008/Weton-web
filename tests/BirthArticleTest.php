<?php
require_once __DIR__ . '/../lib/BirthArticle.php';

function check(bool $ok, string $message): void { if (!$ok) throw new RuntimeException($message); }

check(count(ArtikelWatakWeton::DATA) === 35, 'Uraian weton harus 35.');
check(array_keys(ArtikelWatakTanggal::DATA) === range(1, 30), 'Uraian tanggal harus 1 sampai 30.');

// Seluruh rentang yang direncanakan harus bisa dibangun, termasuk tahun yang belum terbit.
$count = 0;
$titles = [];
for ($year = 1990; $year <= 2010; $year++) {
    foreach (BirthArticle::datesInYear($year) as $date) {
        $a = BirthArticle::build($date);
        foreach ($a['wetonan'] as $w) check(BirthArticle::neptu($w)['weton'] === $a['neptu']['weton'], 'Wetonan salah: ' . $a['label']);
        check($a['tanggal'] === ArtikelWatakTanggal::get(KalenderJawa::get($date)['tanggal']) && $a['tanggal'] !== null, 'Watak tanggal harus memakai tanggal Jawa: ' . $a['label']);
        $titles[$a['title']] = true;
        $count++;
    }
}
check(count($titles) === $count, 'Setiap artikel harus punya judul berbeda.');
check(BirthArticle::monthFromSlug('weton-agustus-1998') === [1998, 8] && BirthArticle::monthFromSlug('weton-kelahiran-1998') === null, 'Slug bulan salah.');
check(BirthArticle::TAHUN_TERBIT === range(1990, 2010), 'Tahun terbit harus 1990 sampai 2010.');
foreach (['2027-02-28', '2028-02-29', '2026-12-31'] as $today) {
    $feed = array_map(static fn($d) => $d->format('m-d'), BirthArticle::feed(new DateTimeImmutable($today), 13));
    check(count(array_unique($feed)) === 13 && $feed[0] === substr($today, 5), 'Daftar terbaru salah pada ' . $today);
}
check($count === 7670, 'Jumlah tanggal harus 7670.');

foreach (BirthArticle::TAHUN_TERBIT as $year) {
    foreach (BirthArticle::datesInYear($year) as $date) check(BirthArticle::dateFromSlug(BirthArticle::slug($date)) == $date, 'Slug tidak kembali ke tanggal yang sama.');
}
check(BirthArticle::title(new DateTimeImmutable('1998-08-17')) === 'Watak Senin Wage 17 Agustus 1998: Unggul Berkat Keberanian dan Daya Tahan', 'Judul 17 Agustus 1998 salah.');
foreach (['weton-31-februari-1998', 'weton-01-mei-1998', 'weton-1-mei-1889', 'weton-1-foo-1998', 'apa-itu-weton'] as $bad) check(BirthArticle::dateFromSlug($bad) === null, 'Slug harus ditolak: ' . $bad);

// Cerita halaman weton: lengkap, tidak kembar, link hidup, dan semua tanggal sejarah jatuh pada wetonnya.
require_once __DIR__ . '/../lib/ArticleData.php';
check(array_keys(ArtikelKisahWeton::DATA) === array_keys(ArtikelWatakWeton::DATA), 'Cerita weton harus 35 dengan urutan yang sama.');
$judul = [];
foreach (ArtikelKisahWeton::DATA as $weton => $bagian) {
    $html = implode(' ', array_map(static fn(array $b): string => implode(' ', array_map([ArticleData::class, 'render'], $b[1])), $bagian));
    array_push($judul, ...array_column($bagian, 0));
    check(count($bagian) === 4 && substr_count($html, 'article-quote') === 1, 'Susunan cerita salah: ' . $weton);
    preg_match_all('/(\d{1,2}) (' . implode('|', BirthArticle::BULAN) . ') (\d{4})/', $html, $m, PREG_SET_ORDER);
    foreach ($m as [$teks, $tgl, $bulan, $tahun]) check(BirthArticle::neptu(new DateTimeImmutable(sprintf('%d-%02d-%02d', $tahun, array_search($bulan, BirthArticle::BULAN, true), $tgl)))['weton'] === $weton, "Tanggal $teks bukan $weton.");
    preg_match_all('~href="/artikel/([^"/]+)/"~', $html, $m);
    check($m[1] !== [] || !str_contains($html, ']('), 'Link tidak terbaca: ' . $weton);
    foreach ($m[1] as $s) check(ArticleData::find($s) !== null || BirthArticle::wetonFromSlug($s) !== null, "Link mati di $weton: $s");
}
check(count(array_unique($judul)) === count($judul), 'Judul bagian cerita kembar.');
echo "Birth article tests passed\n";
