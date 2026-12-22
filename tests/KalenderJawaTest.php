<?php
require_once __DIR__ . '/../lib/BirthArticle.php';
// Dicocokkan dengan kalender Jawa terbitan pihak lain, termasuk tiga tahun Dal.
$contoh = [
    '1990-01-01' => '4 Jumadilakhir 1922 Jimakir Dukut', '1990-07-24' => '1 Sura 1923 Alip Kulawu',
    '1994-06-15' => '6 Sura 1927 Dal Maktal', '1994-07-20' => '11 Sapar 1927 Dal Wugu', '1994-08-12' => '5 Mulud 1927 Dal Dukut',
    '1994-09-10' => '4 Bakda Mulud 1927 Dal Wukir', '1994-11-05' => '1 Jumadilakhir 1927 Dal Galungan', '1995-01-20' => '18 Ruwah 1927 Dal Wuye',
    '1995-05-20' => '20 Besar 1927 Dal Julungwangi', '1998-08-17' => '23 Bakda Mulud 1931 Alip Dukut', '1999-09-09' => '28 Jumadilawal 1932 Ehe Prangbakat',
    '2002-03-16' => '2 Sura 1935 Dal Tolu', '2002-04-20' => '7 Sapar 1935 Dal Sungsang', '2002-05-20' => '8 Mulud 1935 Dal Julungpujut',
    '2002-06-14' => '3 Bakda Mulud 1935 Dal Marakeh', '2002-07-20' => '10 Jumadilawal 1935 Dal Manahil', '2002-09-25' => '18 Rejeb 1935 Dal Wukir',
    '2003-03-01' => '27 Besar 1935 Dal Bala', '2004-02-29' => '8 Sura 1937 Wawu Marakeh', '2009-12-20' => '3 Sura 1943 Dal Maktal',
    '2010-01-20' => '4 Sapar 1943 Dal Bala', '2010-02-20' => '6 Mulud 1943 Dal Dukut', '2010-08-05' => '24 Ruwah 1943 Dal Manahil',
    '2010-12-31' => '24 Sura 1944 Be Mandasiya', '2025-09-15' => '22 Mulud 1959 Dal', '2025-09-24' => '1 Bakda Mulud 1959 Dal',
];
$salah = [];
foreach ($contoh as $tanggal => $harap) {
    $j = KalenderJawa::get(new DateTimeImmutable($tanggal));
    $hasil = "{$j['tanggal']} {$j['bulan']} {$j['tahun']} {$j['namaTahun']} {$j['wuku']}";
    if (!str_starts_with($hasil, $harap)) $salah[] = "$tanggal: $hasil, seharusnya $harap";
}
if ($salah) throw new RuntimeException(implode("\n", $salah));
if (array_diff(array_keys(ArtikelWatakWeton::DATA), array_keys(ArtikelIndukWeton::DATA)) || count(ArtikelIndukWeton::DATA) !== 35) throw new RuntimeException('Halaman induk harus 35 weton.');
$total = 0;
foreach (array_keys(ArtikelWatakWeton::DATA) as $w) {
    if (BirthArticle::wetonFromSlug(basename(BirthArticle::wetonPath($w))) !== $w) throw new RuntimeException('Slug weton salah: ' . $w);
    foreach (BirthArticle::TAHUN_TERBIT as $y) $total += count(BirthArticle::tanggalWeton($w, $y));
}
if ($total !== 7670) throw new RuntimeException('Daftar tanggal per weton tidak lengkap: ' . $total);
echo "Javanese calendar tests passed\n";
