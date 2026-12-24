<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/PaymentService.php';

$periksa = static function (bool $benar, string $pesan): void { if (!$benar) throw new RuntimeException($pesan); };
$tgl = static fn(string $t): DateTimeImmutable => new DateTimeImmutable($t);
$kini = $tgl('2026-12-24');
$no = static fn(array $baca): array => array_column($baca['hitungan'], null, 'no');
// Tanggal pertama sejak 1 Januari 1990 yang jatuh pada weton tertentu.
$cari = static function (string $weton) use ($tgl): DateTimeImmutable {
    for ($d = $tgl('1990-01-01'), $i = 0; $i < 35; $i++, $d = $d->modify('+1 day')) if (BacaanJodoh::ringkas($d, 'siang')['weton'] === $weton) return $d;
    throw new RuntimeException("Weton tidak ditemukan: $weton");
};

// Tabel lengkap: 45 pasangan sisa sembilan dan 28 pasangan hari.
$periksa(count(BacaanJodohData::SEMBILAN) === 45 && count(BacaanJodohData::HARI) === 28, 'Tabel No. 15 atau 17 tidak lengkap.');
$periksa(array_diff(BacaanJodohData::SEMBILAN, array_keys(BacaanJodohData::ARTI_SEMBILAN)) === [] && array_diff(array_keys(BacaanJodohData::ARTI_SEMBILAN), BacaanJodohData::SEMBILAN) === [], 'Arti No. 15 tidak cocok dengan tabelnya.');

// Contoh dari kitab: 14 dan 15 (sisa 5 dan 6) murah rezeki, jumlah 29 bersisa satu, yaitu Gonto.
$x = $no(BacaanJodoh::baca([$cari('Rabu Pon'), 'siang'], [$cari('Kamis Pon'), 'siang'], $kini));
$periksa($x[15]['petikan'] === 'Murah rejeki.' && $x[16]['nama'] === 'Gonto', 'Contoh kitab No. 15 atau 16 tidak cocok.');
// Contoh kitab No. 24: Rabu Kliwon 20 Sura Alip dan Jumat Pon 14 Sapar Wawu berjumlah 78, jatuh pada Pengantin.
$jumlah = 15 + 13 + BacaanJodoh::neptuTanggal(['tanggal' => 20, 'bulan' => 'Sura', 'namaTahun' => 'Alip']) + BacaanJodoh::neptuTanggal(['tanggal' => 14, 'bulan' => 'Sapar', 'namaTahun' => 'Wawu']);
$periksa($jumlah === 78 && BacaanJodohData::TIGA_WALI[$jumlah % 3][0] === 'Pengantin', "Contoh kitab No. 24 tidak cocok: $jumlah.");
// Contoh yang ditulis di halaman: Rabu Pon dan Kamis Pahing.
$x = $no(BacaanJodoh::baca([$cari('Rabu Pon'), 'siang'], [$cari('Kamis Pahing'), 'siang'], $kini));
$periksa($x[23]['nama'] === 'Sri' && $x[15]['nama'] === 'Banyak rintangan', 'Contoh di halaman jodoh tidak cocok dengan hitungan.');

// Semua pasangan weton terbaca; jumlah 20 dan 30 tidak punya No. 22; urutan pria dan wanita tidak mengubah hasil.
$semua = [];
for ($i = 0; $i < 35; $i++) { $d = $tgl('1990-01-01')->modify("+$i days"); $semua[BacaanJodoh::ringkas($d, 'siang')['weton']] = $d; }
$hitungan = new ReflectionMethod(BacaanJodoh::class, 'hitungan');
$isi = array_map(static fn(DateTimeImmutable $d): array => ['neptu' => $n = BacaanJodoh::ringkas($d, 'siang'), 'hari' => $h = str_replace('Minggu', 'Ahad', $n['hari']), 'dalam' => ['lambangHari' => BacaanDalamData::HARI[$h], 'jawa' => KalenderJawa::get($d)]], $semua);
foreach ($isi as $a) foreach ($isi as $b) {
    $h1 = $hitungan->invoke(null, $a, $b); $h2 = $hitungan->invoke(null, $b, $a);
    $total = $a['neptu']['totalNeptu'] + $b['neptu']['totalNeptu'];
    $periksa(count($h1) === ($total % 10 === 0 ? 6 : 7), "Jumlah hitungan salah untuk total $total.");
    $periksa(array_column($h1, 'nilai') === array_column($h2, 'nilai'), "Hasil berubah ketika urutan ditukar: total $total.");
    foreach ($h1 as $h) $periksa(!preg_match('/meninggal|mati(?!an)|Celaka tanpa/i', (string) $h['petikan']), 'Petikan tentang kematian tidak boleh tampil.');
}

// Tanggal akad: hanya bulan baik, tidak jatuh pada hari naas siapa pun, dan jamnya sesuai pasaran.
$baca = BacaanJodoh::baca([$tgl('1998-05-17'), 'siang'], [$tgl('2002-06-23'), 'siang'], $kini);
$naas = array_column($baca['nikah']['naas'], 'weton');
$periksa($baca['nikah']['bulan'] !== [], 'Tidak ada tanggal akad.');
foreach ($baca['nikah']['bulan'] as $bulan => $daftar) {
    $periksa(preg_match('/^(Jumadilakhir|Rejeb|Ruwah|Besar) \d{4}$/', $bulan) === 1, "Bulan akad tidak baik: $bulan.");
    foreach ($daftar as $t) $periksa(!in_array($t['weton'], $naas, true) && $t['slamet'] === BacaanJodohData::JAM_AKAD[explode(' ', $t['weton'])[1]][0], 'Tanggal akad salah: ' . $t['tanggal']);
}

// Usia: di bawah 17 ditolak, 17 sampai 18 tanpa daftar tanggal akad.
foreach ([ArtikelHitung::hariIni()->modify('-16 years')->format('Y-m-d'), '2001-02-29', '1899-12-31', '2999-01-01', 'x'] as $salah) {
    try { BacaanJodoh::tanggalLahir($salah, 'siang'); $ditolak = false; } catch (InvalidArgumentException) { $ditolak = true; }
    $periksa($ditolak, "Tanggal seharusnya ditolak: $salah");
}
$muda = BacaanJodoh::baca([$tgl('1998-05-17'), 'siang'], [$tgl('2009-01-05'), 'siang'], $kini)['nikah'];
$periksa(!$muda['cukupUmur'] && $muda['bulan'] === [], 'Tanggal akad tidak boleh tampil sebelum usia 19 tahun.');

// Lahir sebelum kurup sekarang dan usia sangat lanjut tetap terbaca.
$tua = BacaanJodoh::baca([$tgl('1905-03-02'), 'siang'], [$tgl('1930-08-11'), 'malam'], $kini);
$periksa(!isset($no($tua)[24]) && $tua['rezeki'] === null, 'Kelahiran lama tidak ditangani.');

foreach ([['1905-03-02', '1930-08-11'], ['1998-05-17', '2002-06-23'], ['1995-08-11', '1996-03-06'], ['1930-01-01', '1990-01-01']] as [$a, $b]) {
    $dua = [[$tgl($a), 'siang'], [$tgl($b), 'siang']];
    $periksa(BacaanJodoh::banyakHitungan(...$dua) === count(BacaanJodoh::baca(...$dua, kini: $kini)['hitungan']), "Jumlah hitungan di pratinjau salah: $a dan $b.");
}

// Data pasangan pada pesanan bisa dibaca kembali.
$pesanan = ['merchant_order_id' => 'JODOH-20261224-ABC', 'birth_date' => '1998-05-17', 'birth_time' => 'siang', 'weton' => 'Minggu Pahing + Minggu Kliwon|2002-06-23|malam'];
[$pria, $wanita] = PaymentService::pasangan($pesanan);
$periksa($pria[0]->format('Y-m-d') === '1998-05-17' && $wanita[0]->format('Y-m-d') === '2002-06-23' && $wanita[1] === 'malam', 'Data pasangan pada pesanan salah.');
$periksa(PaymentService::pasangan(['merchant_order_id' => 'WETON-1'] + $pesanan) === null, 'Pesanan weton tidak boleh terbaca sebagai pasangan.');

echo "BacaanJodoh tests passed\n";
