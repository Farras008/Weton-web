<?php
require_once __DIR__ . '/../lib/Kalender.php';
function pastikan(bool $ok, string $pesan): void { if (!$ok) throw new RuntimeException($pesan); }
$zona = new DateTimeZone('Asia/Jakarta');
$d = static fn(string $t): DateTimeImmutable => new DateTimeImmutable($t, $zona);
$hij = static fn(string $t): string => KalenderHijriah::get($d($t))['teks'] ?? '-';
$folder = sys_get_temp_dir() . '/weton-kalender-' . getmypid();
mkdir($folder);
KalenderHijriah::$berkas = $folder . '/hijriah.json';
$bersih = static function () use ($folder): void { array_map('unlink', glob($folder . '/*') ?: []); KalenderHijriah::lupakan(); };

// Tabel cadangan dibandingkan dengan ketetapan pemerintah dan SKB 3 Menteri.
foreach (['2026-02-19' => '1 Ramadan 1447 H', '2026-03-21' => '1 Syawal 1447 H', '2026-05-27' => '10 Zulhijah 1447 H', '2026-06-16' => '1 Muharam 1448 H', '2026-08-25' => '12 Rabiulawal 1448 H', '2026-12-24' => '15 Rajab 1448 H', '2027-01-05' => '27 Rajab 1448 H', '2027-02-08' => '1 Ramadan 1448 H', '2027-03-10' => '1 Syawal 1448 H', '2027-05-17' => '10 Zulhijah 1448 H', '2027-06-06' => '1 Muharam 1449 H', '2027-08-15' => '12 Rabiulawal 1449 H', '2027-12-26' => '27 Rajab 1449 H'] as $tgl => $teks) pastikan($hij($tgl) === $teks, "$tgl seharusnya $teks, dapat " . $hij($tgl));
pastikan($hij('2025-12-20') === '-' && $hij('2028-02-01') === '-', 'Tanggal di luar tabel harus kosong.');

// Jumlah libur harus sama dengan SKB: 17 dan 8 pada 2026, 18 dan 8 pada 2027.
foreach ([2026 => [17, 8], 2027 => [18, 8]] as $tahun => $harap) {
    $n = ['libur' => 0, 'cuti' => 0];
    for ($x = $d("$tahun-01-01"); $x->format('Y') === (string) $tahun; $x = $x->modify('+1 day')) foreach (array_unique(array_column(HariBesar::pada($x, $d('2026-12-24')), 'jenis')) as $j) if (isset($n[$j])) $n[$j]++;
    pastikan([$n['libur'], $n['cuti']] === $harap, "Jumlah libur $tahun: " . json_encode($n));
}

// Sidang isbat. Judul mengikuti pola pengumuman Kemenag yang asli.
$rss = static fn(string $judul, string $terbit): string => "<rss><channel><item><title><![CDATA[$judul]]></title><link>https://kemenag.go.id/nasional/contoh</link><pubDate>$terbit</pubDate></item></channel></rss>";
$jaringan = static fn(string $isi): callable => static fn(string $url, string $etag): array => str_contains($url, 'kemenag') ? [200, $isi, ''] : [304, '', ''];
$malamIsbat = $d('2027-02-06 19:30');
$jalankan = static function (string $judul, string $terbit = 'Sat, 06 Feb 2027 12:20:00 GMT', string $waktu = '2027-02-06 19:30') use ($bersih, $jaringan, $rss, $d): void {
    $bersih();
    pastikan(KalenderHijriah::segarkan($d($waktu), $jaringan($rss($judul, $terbit))), 'Penyegaran gagal.');
};
pastikan(KalenderHijriah::jendelaIsbat($malamIsbat) === '1448-09' && KalenderHijriah::jendelaIsbat($d('2026-12-24')) === null, 'Jendela isbat salah.');

$jalankan('Pemerintah Tetapkan 1 Ramadan 1448 H Jatuh pada 8 Februari 2027');
pastikan($hij('2027-02-08') === '1 Ramadan 1448 H' && KalenderHijriah::status(1448, 9, $malamIsbat) === 'isbat', 'Isbat yang sama dengan kalender harus tercatat.');
// Umur Syakban di kalender 30 hari, jadi isbat hanya bisa memajukan sehari.
$jalankan('Kemenag Tetapkan 1 Ramadhan 1448 H Jatuh pada Ahad, 7 Februari, Tarawih Mulai Malam Ini');
pastikan($hij('2027-02-06') === '29 Syakban 1448 H' && $hij('2027-02-07') === '1 Ramadan 1448 H' && $hij('2027-02-08') === '2 Ramadan 1448 H', 'Ramadan tidak ikut maju.');
pastikan($hij('2027-03-08') === '30 Ramadan 1448 H' && $hij('2027-03-09') === '1 Syawal 1448 H', 'Umur Ramadan melewati 30 hari.');
pastikan(HariBesar::pada($d('2027-03-09'), $malamIsbat)[0]['nama'] === 'Idulfitri 1448 H', 'Libur Idulfitri tidak ikut bergeser.');
pastikan(KalenderHijriah::data()['isbat']['1448-09']['url'] === 'https://kemenag.go.id/nasional/contoh', 'Tautan pengumuman hilang.');
$jalankan('Pemerintah Tetapkan 1 Syawal 1448 H Bertepatan 9 Maret 2027', 'Mon, 08 Mar 2027 12:20:00 GMT', '2027-03-08 19:30');
pastikan($hij('2027-03-09') === '1 Syawal 1448 H' && $hij('2027-04-08') === '1 Zulkaidah 1448 H' && $hij('2027-04-07') === '30 Syawal 1448 H', 'Syawal salah menyesuaikan.');
$jalankan('Pemerintah Tetapkan 1 Zulhijjah 1448 H Jatuh pada 8 Mei 2027, Iduladha 17 Mei', 'Thu, 06 May 2027 12:20:00 GMT', '2027-05-06 19:30');
pastikan(isset(KalenderHijriah::data()['isbat']['1448-12']), 'Ejaan Zulhijjah tidak dikenali.');

// Berita lain tidak boleh mengubah kalender.
foreach (['Muhammadiyah Tetapkan 1 Ramadan 1448 H pada 7 Februari 2027', 'Kemenag: 1 Ramadan 1448 H Diperkirakan 7 Februari 2027', 'Kemenag Akan Tetapkan 1 Ramadan 1448 H pada 7 Februari 2027', 'Pemerintah Tetapkan 1 Ramadan 1448 H Jatuh pada 15 Februari 2027', 'Pemerintah Tetapkan 1 Ramadan 1448 H Jatuh pada 9 Februari 2027', 'Arab Saudi dan Kemenag Tetapkan 1 Ramadan 1448 H 7 Februari 2027'] as $judul) {
    $jalankan($judul);
    pastikan(KalenderHijriah::data()['isbat'] === [] && $hij('2027-02-08') === '1 Ramadan 1448 H', 'Judul ini seharusnya ditolak: ' . $judul);
}
$jalankan('Pemerintah Tetapkan 1 Ramadan 1448 H Jatuh pada 7 Februari 2027', 'Sat, 06 Feb 2026 12:20:00 GMT');
pastikan(KalenderHijriah::data()['isbat'] === [], 'Berita lama seharusnya ditolak.');

// Tabel dari internet: yang wajar diterima, yang rusak ditolak, dan jaringan mati tidak merusak apa pun.
$tabel = static fn(array $awal): string => json_encode(['gregorian_to_hijri' => array_map(static fn(string $k): string => $k . '-01', array_flip($awal))]);
$baru = KalenderHijriah::AWAL + ['1449-09' => '2028-01-28', '1449-10' => '2028-02-26'];
$bersih();
KalenderHijriah::segarkan($d('2026-12-24 08:00'), static fn(): array => [200, $tabel($baru), '"a"']);
pastikan($hij('2028-01-28') === '1 Ramadan 1449 H' && Kalender::tersedia($d('2028-01-01')) && in_array('/kalender/januari-2028/', array_map([Kalender::class, 'path'], Kalender::semuaBulan()), true), 'Tahun baru tidak bertambah sendiri.');
pastikan(!KalenderHijriah::perluCek($d('2026-12-24 13:59')) && KalenderHijriah::perluCek($d('2026-12-24 14:00')), 'Jadwal pengecekan salah.');
foreach ([['1448-09' => '2027-02-11'] + $baru, array_slice(KalenderHijriah::AWAL, 0, 5, true), array_diff_key($baru, ['1449-02' => 1])] as $rusak) { ksort($rusak); pastikan(KalenderHijriah::bacaTabel($tabel($rusak)) === null, 'Tabel rusak seharusnya ditolak.'); }
pastikan(KalenderHijriah::bacaTabel('<html>') === null, 'Bukan JSON seharusnya ditolak.');
$bersih();
KalenderHijriah::segarkan($d('2027-02-06 19:30'), static fn(): array => [0, '', '']);
pastikan($hij('2027-02-08') === '1 Ramadan 1448 H', 'Jaringan mati merusak kalender.');
pastikan(Kalender::pemeriksaan() === '', 'Sumber yang gagal tidak boleh dicatat berhasil.');
$bersih();
KalenderHijriah::segarkan($d('2026-12-24 08:05'), static fn(string $url): array => str_contains($url, 'kemenag') ? [403, 'ditolak', ''] : [304, '', '']);
pastikan(Kalender::pemeriksaan() === 'Data Hijriah terakhir diperiksa: MABIMS.dev pada 24 Desember 2026 pukul 08.05 WIB.', 'Catatan pemeriksaan salah: ' . Kalender::pemeriksaan());
KalenderHijriah::segarkan($d('2026-12-24 15:00'), $jaringan('<rss></rss>'));
pastikan(str_contains(Kalender::pemeriksaan(), 'MABIMS.dev pada 24 Desember 2026 pukul 15.00') && str_contains(Kalender::pemeriksaan(), 'Kementerian Agama pada 24 Desember 2026 pukul 15.00'), 'Kedua sumber harus tercatat.');
file_put_contents(KalenderHijriah::$berkas, '{rusak');
KalenderHijriah::lupakan();
pastikan($hij('2026-12-24') === '15 Rajab 1448 H', 'Simpanan rusak tidak ditangani.');
$bersih();

// Halaman.
$render = static function (string $waktu, string $bulan = '') use ($zona): string {
    $sekarang = new DateTimeImmutable($waktu, $zona);
    $_GET['bulan'] = $bulan;
    file_put_contents(KalenderHijriah::$berkas, json_encode(['cek' => PHP_INT_MAX - 1]));
    KalenderHijriah::lupakan();
    ob_start();
    require __DIR__ . '/../kalender.php';
    return ob_get_clean();
};
$teks = static fn(string $html): string => preg_replace('~\s+~', ' ', html_entity_decode(strip_tags($html)));
$x = $render('2026-12-24 10:00');
foreach (['Hari ini Kamis Kliwon', 'bertepatan dengan 15 Rajab 1448 H', '14 Rejeb 1960', 'cuti bersama Natal', 'Hari Minggu terdekat, 27 Desember 2026, adalah Minggu Pon', 'diperkirakan jatuh pada Senin, 8 Februari 2027'] as $t) pastikan(str_contains($teks($x), $t), 'Tidak ada di halaman: ' . $t);
pastikan(str_contains($teks($render('2026-12-24 19:00')), 'malam ini sudah masuk Jumat Legi, 16 Rajab 1448 H'), 'Keterangan malam salah.');
$mk = BirthArticle::wetonBerikutnya('Minggu Kliwon', $d('2026-12-24'), 1)[0];
$x = $teks($render($mk->format('Y-m-d') . ' 09:00'));
pastikan(str_contains($x, 'Hari ini Minggu Kliwon') && str_contains($x, 'Hari ini, ' . Kalender::tgl($mk) . ', adalah Minggu Kliwon'), 'Jawaban Minggu Kliwon salah.');
foreach (Kalender::semuaBulan() as $b) {
    $html = $render('2026-12-24 10:00', trim(basename(Kalender::path($b)), '/'));
    pastikan(substr_count($html, 'data-hari=') === (int) $b->format('t') && substr_count($html, '<h1') === 1 && substr_count($html, 'aria-pressed="true"') === 1, 'Kisi bulan salah: ' . $b->format('Y-m'));
    pastikan(str_contains($html, '<link rel="canonical" href="https://weton.online' . Kalender::path($b) . '">'), 'Kanonis salah.');
    preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);
    foreach ($m[1] as $j) pastikan(json_decode($j) !== null, 'JSON-LD rusak.');
    preg_match_all('~href="/artikel/([a-z0-9-]+)/"~', $html, $m);
    foreach (array_unique($m[1]) as $s) pastikan(ArticleData::find($s) || BirthArticle::wetonFromSlug($s), 'Link mati: ' . $s);
}
foreach (['januari-2030', 'foo-2027', 'desember-2025'] as $s) pastikan(str_contains($render('2026-12-24 10:00', $s), 'Bulan tidak ditemukan'), 'Alamat salah harus ditolak: ' . $s);
pastikan(str_contains($teks($render('2029-05-01 10:00')), 'Hari ini Selasa'), 'Halaman harus tetap hidup tanpa data Hijriah.');
$bersih();
rmdir($folder);
echo "KalenderTest: ok\n";
