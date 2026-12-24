<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/ServiceReading.php';

function sama(mixed $harap, mixed $hasil, string $ket): void
{
    if ($harap !== $hasil) throw new RuntimeException("$ket: harap " . json_encode($harap) . ', hasil ' . json_encode($hasil));
}

// Contoh yang tertulis di kitab.
sama('Segara wasesa', BacaanDalamData::PANCASUDA[BacaanDalam::tujuh('Ahad', 'Wage')][0], 'No. 104 Ahad Wage');
sama('Bumi kapetak', BacaanDalamData::PANCASUDA[BacaanDalam::tujuh('Jumat', 'Pon')][0], 'No. 104 Jumat Pon');
sama([42, 2], BacaanDalam::wiji('Jumat', 'Pon'), 'No. 92 Jumat Pon');
sama([35, 5], BacaanDalam::wiji('Ahad', 'Legi'), 'No. 92 Ahad Legi');
sama('Utara', BacaanDalam::arahNeptu(18)[0], 'No. 155 Sabtu Pahing');
sama(['sa', 'wa', 'na', 'pa', 'ha'], BacaanDalamData::YAMA[10], 'No. 94 Ahad Legi');

// Batas mangsa.
foreach (['2000-01-01' => 'Kapitu', '2000-02-02' => 'Kapitu', '2000-02-03' => 'Kawolu', '2000-05-12' => 'Sada', '2000-06-21' => 'Sada', '2000-06-22' => 'Kasa', '2000-12-31' => 'Kapitu', '2000-03-26' => 'Kasepuluh'] as $tgl => $nama) {
    sama($nama, BacaanDalamData::MANGSA[BacaanDalam::mangsa(new DateTimeImmutable($tgl))][0], "Mangsa $tgl");
}

$kini = new DateTimeImmutable('2026-12-24');
$baca = static function (string $tgl, string $waktu = 'siang') use ($kini): array {
    $lahir = new DateTimeImmutable($tgl);
    $weton = $waktu === 'malam' ? $lahir->modify('+1 day') : $lahir;
    return BacaanDalam::baca($lahir, $weton, hitungNeptu(Hari::get($weton->format('Y-m-d')), Pasaran::get($weton->format('Y-m-d'))), $kini);
};

// Ginuron untuk Kamis Pahing, Punjul untuk Selasa Wage, naas Ahad Wage pada Selasa Legi.
$ditemukan = [];
for ($i = 0, $d = new DateTimeImmutable('1990-01-01'); $i < 420; $i++, $d = $d->modify('+1 day')) {
    foreach (['siang', 'malam'] as $waktu) {
        $b = $baca($d->format('Y-m-d'), $waktu);
        $w = $b['hari'] . ' ' . $b['pasaran'];
        $ditemukan[$w] = [$b['perlambang'][2][2][0], $b['waktu']['naas']['weton']];
        if ($b['benang']['kuat'] === [] || $b['wuku']['watak'] === [] || $b['wuku']['jaga'] === [] || count($b['wuku']['lambang']) !== 4) throw new RuntimeException("Bacaan $w tidak lengkap.");
        if (count(array_filter($b['lintasan'], static fn(array $x): bool => $x['aktif'])) !== 1) throw new RuntimeException("Babak aktif $w tidak tepat satu.");
        if (preg_match('/—|  |\bnull\b|Array/u', json_encode($b, JSON_UNESCAPED_UNICODE), $m)) throw new RuntimeException("Teks $w memuat [{$m[0]}].");
    }
}
sama(35, count($ditemukan), 'Jumlah weton');
sama('Ginuron, keringan', $ditemukan['Kamis Pahing'][0], 'No. 107 Kamis Pahing');
sama('Punjul', $ditemukan['Selasa Wage'][0], 'No. 107 Selasa Wage');
sama('Selasa Legi', $ditemukan['Minggu Wage'][1], 'No. 163 Ahad Wage');

// Weton, hari naas, dan pawukon berikutnya memang jatuh pada weton serta wuku yang sama.
$b = $baca('1998-05-17');
sama('20 Sura 1931', $b['jawa']['tanggal'] . ' ' . $b['jawa']['bulan'] . ' ' . $b['jawa']['tahun'], 'Tanggal Jawa');
sama('Minggu Pahing', BirthArticle::neptu(new DateTimeImmutable('2027-01-10'))['weton'], 'Weton 10 Januari 2027');
sama('10 Januari 2027', $b['waktu']['weton'][0][0], 'Weton berikutnya');
sama('14 Februari 2027', $b['waktu']['pawukonBerikut'], 'Pawukon berikutnya');
sama($b['jawa']['wuku'], KalenderJawa::wuku(new DateTimeImmutable('2027-02-14')), 'Wuku pada pawukon berikutnya');
$windu = KalenderJawa::get(new DateTimeImmutable('2029-06-03'));
sama([20, 'Sura', 'Alip'], [$windu['tanggal'], $windu['bulan'], $windu['namaTahun']], 'Ulang tahun windu');
sama('3 Juni 2029', $b['waktu']['winduBerikut'], 'Tanggal windu berikutnya');

// Kelahiran sebelum kurup Asapon tetap mendapat wuku, tanpa tanggal Jawa.
$tua = $baca('1930-08-17');
sama([null, null, 11], [$tua['jawa'], $tua['waktu']['winduBerikut'], $tua['benang']['dibaca']], 'Kelahiran 1930');
if (!in_array($tua['wuku']['nama'], KalenderJawa::WUKU, true)) throw new RuntimeException('Wuku kelahiran 1930 kosong.');
foreach (['1900-01-01', '1936-03-23', '1936-03-24', '2026-12-24', '2026-12-31'] as $tgl) foreach (['siang', 'malam'] as $waktu) $baca($tgl, $waktu);

// Tanggal baik: syaratnya diperiksa ulang untuk 400 hari awal yang berbeda.
for ($i = 0, $mulai = new DateTimeImmutable('2026-12-24'); $i < 400; $i += 5) {
    $dari = $mulai->modify("+$i days");
    $daftar = BacaanDalam::tanggalBaik($dari, 'Selasa Wage');
    if ($daftar['nikah'] === [] || $daftar['usaha'] === []) throw new RuntimeException('Tanggal baik kosong mulai ' . $dari->format('Y-m-d'));
    foreach ($daftar as $perlu => $baris) foreach ($baris as $b) {
        $d = $dari->modify("+{$b['selisih']} days");
        $j = KalenderJawa::get($d);
        $w = str_replace('Minggu', 'Ahad', $b['weton']);
        sama(BirthArticle::neptu($d)['weton'], $b['weton'], 'Weton tanggal baik');
        $bulan = array_search($j['bulan'], KalenderJawa::BULAN, true) + 1;
        sama('', BacaanDalam::pantangan($w, $j['wuku'], $bulan, $j['tanggal']), 'Pantangan ' . $b['tanggal']);
        if ($b['weton'] === 'Selasa Wage') throw new RuntimeException('Hari naas masuk tanggal baik.');
        if ($perlu === 'usaha' && !in_array($w, BacaanDalamData::SRI, true)) throw new RuntimeException('Bukan hari Sri: ' . $w);
        if ($perlu === 'nikah' && !in_array($bulan, [6, 7, 8, 12], true)) throw new RuntimeException('Bulan nikah salah: ' . $j['bulan']);
        if ($perlu === 'pindah' && in_array($w, BacaanDalamData::HINDARI_PERGI, true)) throw new RuntimeException('Hari larangan pergi: ' . $w);
        if ($perlu !== 'nikah' && $b['selisih'] > 90) throw new RuntimeException('Lebih dari 90 hari.');
    }
}
sama('Taliwangke', BacaanDalam::pantangan('Senin Kliwon', 'Wuye', 7, 1), 'Taliwangke wuku Wuye');
sama('Samparwangke', BacaanDalam::pantangan('Senin Pon', 'Sinta', 7, 1), 'Samparwangke wuku Sinta');

// Pal Srigati: tiap nilai di tabel punya arti, dan bacaannya cocok untuk contoh yang diketahui.
$nilai = array_unique(array_merge(...array_map('array_values', array_values(PalSrigati::PAL_SRIGATI))));
sort($nilai);
sama($nilai, array_keys(BacaanDalamData::SRIGATI), 'Arti nilai Pal Srigati');
foreach (PalSrigati::PAL_SRIGATI as $n => $isi) {
    if (in_array(8, $isi, true) !== in_array($n, [8, 16], true)) throw new RuntimeException('Pemilik nilai 8 keliru.');
    if (in_array(9, $isi, true) !== ($n === 11)) throw new RuntimeException('Pemilik nilai 9 keliru.');
}
$s = $baca('1998-05-17')['srigati'];
sama(['24–30', '2022–2028', 5, '17 Mei 2028', 1, '30–36'], [$s['ini']['usia'], $s['ini']['tahun'], $s['ini']['nilai'], $s['sampai'], $s['nanti']['nilai'], $s['nanti']['usia']], 'Pal Srigati 17 Mei 1998');
sama(1, count(array_filter(array_column($s['baris'], 'aktif'))), 'Satu masa aktif');
sama(1, count(array_filter(array_column($tua['srigati']['baris'], 'aktif'))), 'Satu masa aktif untuk umur 96');

foreach (['2026-12-24' => 0, '2015-08-11' => 0, '1998-05-17' => 1, '1967-01-02' => 1, '1966-01-02' => 2, '1900-01-01' => 2] as $tgl => $umur) {
    $s = $baca((string) $tgl)['srigati'];
    sama($umur, $s['umur'], "Golongan umur $tgl");
    sama(10, count($s['baris']), "Jumlah musim $tgl");
}

// Semua kunci tanda dikenal dan semua tabel lengkap.
$sifat = array_merge(array_keys(BacaanDalamData::KEKUATAN), array_keys(BacaanDalamData::JAGA));
foreach (BacaanDalamData::TANDA as $jenis => $tabel) foreach ($tabel as $kunci => $tanda) {
    if (array_diff(array_filter(explode(' ', $tanda)), $sifat) !== []) throw new RuntimeException("Tanda $jenis $kunci tidak dikenal.");
}
sama(KalenderJawa::WUKU, array_keys(BacaanDalamData::WUKU), 'Daftar wuku');
sama(KalenderJawa::WUKU, array_keys(BacaanDalamData::TANDA['wuku']), 'Tanda wuku');
sama(KalenderJawa::BULAN, array_keys(BacaanDalamData::BULAN), 'Daftar bulan');

echo "BacaanDalam test passed\n";
