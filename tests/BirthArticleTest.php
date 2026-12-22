<?php
require_once __DIR__ . '/../lib/BirthArticle.php';

function check(bool $ok, string $message): void { if (!$ok) throw new RuntimeException($message); }

check(count(ArtikelWatakWeton::DATA) === 35, 'Uraian weton harus 35.');
check(array_keys(ArtikelWatakTanggal::DATA) === range(1, 30), 'Uraian tanggal harus 1 sampai 30.');

// Seluruh rentang yang direncanakan harus bisa dibangun, termasuk tahun yang belum terbit.
$count = 0;
for ($year = 1990; $year <= 2010; $year++) {
    foreach (BirthArticle::datesInYear($year) as $date) {
        $a = BirthArticle::build($date);
        foreach ($a['wetonan'] as $w) check(BirthArticle::neptu($w)['weton'] === $a['neptu']['weton'], 'Wetonan salah: ' . $a['label']);
        check(($a['tanggal'] === null) === ($date->format('j') === '31'), 'Watak tanggal salah: ' . $a['label']);
        $count++;
    }
}
check($count === 7670, 'Jumlah tanggal harus 7670.');

foreach (BirthArticle::TAHUN_TERBIT as $year) {
    foreach (BirthArticle::datesInYear($year) as $date) check(BirthArticle::dateFromSlug(BirthArticle::slug($date)) == $date, 'Slug tidak kembali ke tanggal yang sama.');
}
check(BirthArticle::title(new DateTimeImmutable('1998-08-17')) === 'Weton 17 Agustus 1998: Senin Wage, Neptu 8', 'Judul 17 Agustus 1998 salah.');
foreach (['weton-31-februari-1998', 'weton-01-mei-1998', 'weton-1-mei-1889', 'weton-1-foo-1998', 'apa-itu-weton'] as $bad) check(BirthArticle::dateFromSlug($bad) === null, 'Slug harus ditolak: ' . $bad);
echo "Birth article tests passed\n";
