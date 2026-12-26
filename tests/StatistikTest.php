<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/Statistik.php';

$periksa = static function (bool $benar, string $pesan): void { if (!$benar) throw new RuntimeException($pesan); };
$zona = new DateTimeZone('Asia/Jakarta');
$folder = sys_get_temp_dir() . '/statistik-uji-' . bin2hex(random_bytes(6));
Statistik::$folder = $folder;
$hp = 'Mozilla/5.0 (Linux; Android 14) Chrome/140 Mobile';

$periksa(Statistik::halaman('/artikel/neptu-14/') === ['artikel', 'neptu-14'] && Statistik::halaman('/kalender/januari-2027/')[0] === 'kalender' && Statistik::halaman('/../etc')[0] === 'lain', 'Kelompok halaman salah.');

// Satu orang dihitung sekali; robot dan isian aneh ditolak.
$kemarin = new DateTimeImmutable('2026-12-25 23:00', $zona);
$kirim = static fn(string $j, string $p, string $ip, string $k = ''): bool => Statistik::catat(['j' => $j, 'p' => $p, 'k' => $k], $ip, $hp, $kemarin);
$kirim('buka', '/', '1.1.1.1'); $kirim('buka', '/', '1.1.1.1'); $kirim('buka', '/cek-weton.php', '1.1.1.1');
$kirim('isi', '/cek-weton.php', '1.1.1.1', 'weton'); $kirim('isi', '/cek-weton.php', '1.1.1.1', 'weton'); $kirim('bayar', '/cek-weton.php', '1.1.1.1', 'weton'); $kirim('lunas', '/payment/kasera-result.php', '1.1.1.1', 'weton');
$kirim('buka', '/artikel/neptu-14/', '2.2.2.2');
$periksa(!$kirim('hapus', '/', '3.3.3.3') && !$kirim('isi', '/', '3.3.3.3') && !Statistik::catat(['j' => 'buka', 'p' => '/'], '3.3.3.3', 'Googlebot/2.1', $kemarin) && !Statistik::catat(['j' => ['x'], 'p' => 1], '3.3.3.3', $hp, $kemarin), 'Kiriman yang tidak sah diterima.');
$log = (string) file_get_contents("$folder/2026-12-25.log");
$periksa(!str_contains($log, '1.1.1.1') && !str_contains($log, 'Mozilla') && substr_count($log, "\n") === 8, 'Log memuat data pribadi atau jumlah barisnya salah.');
$h = Statistik::jumlah(Statistik::baca($kemarin, 1));
$periksa([$h['orang'], $h['buka'], $h['isi'], $h['bayar'], $h['lunas']] === [2, 4, 1, 1, 1] && $h['produk']['weton'] === ['isi' => 1, 'bayar' => 1, 'lunas' => 1], 'Ringkasan hari berjalan salah: ' . json_encode($h));

// Besoknya log diringkas, garamnya dihapus, dan angkanya tetap sama.
$kini = $kemarin->modify('+2 hours');
Statistik::catat(['j' => 'buka', 'p' => '/'], '1.1.1.1', $hp, $kini);
$periksa(is_file("$folder/2026-12-25.json") && !is_file("$folder/2026-12-25.log") && !is_file("$folder/2026-12-25.garam"), 'Log kemarin tidak diringkas.');
$dua = Statistik::baca($kini, 3);
$j = Statistik::jumlah($dua);
$periksa($dua['2026-12-24'] === null && $j['orang'] === 3 && $j['produk']['weton']['lunas'] === 1 && $j['artikel'] === ['neptu-14' => 1], 'Jumlah beberapa hari salah.');

// Pembayaran dikelompokkan menurut hari WIB.
$b = Statistik::rangkumBayar([['merchant_order_id' => 'WETON-1', 'amount' => 2000, 'lunas' => strtotime('2026-12-25 18:30 UTC')], ['merchant_order_id' => 'JODOH-1', 'amount' => '2000', 'lunas' => strtotime('2026-12-25 05:00 UTC')]], $zona);
$periksa($b === ['perHari' => ['2026-12-26' => 1, '2026-12-25' => 1], 'uang' => 4000, 'weton' => 1, 'jodoh' => 1, 'lunas' => 2], 'Ringkasan pembayaran salah.');

$harap = "Laporan weton.online\nJumat 25 Des 2026, sampai jam 24.00 WIB\n\n*Uang*\nUang masuk: Rp4.000 (2 pembayaran)\nSaldo total: Rp20.000\n\n*Pengunjung*\nOrang datang: 2\nHalaman dibuka: 4\nMengisi tanggal lahir: 1\nMenekan bayar: 1\nSelesai bayar: 2\n\n*Artikel*\nPembaca artikel: 1 orang\n1. Neptu 14 (1 orang)\n";
$periksa(Statistik::pesan($kemarin, '24.00', $b, 20000, $dua['2026-12-25']) === $harap, 'Laporan harian salah: ' . Statistik::pesan($kemarin, '24.00', $b, 20000, $dua['2026-12-25']));
$kosong = Statistik::pesan($kemarin, '18.30', null, null, null);
$periksa(substr_count($kosong, 'belum terbaca') === 2 && str_ends_with($kosong, "Belum ada artikel yang dibuka\n"), 'Laporan tanpa data salah.');

// Kunci salah ditolak, dan halaman statistik tidak menampilkan angka tanpa kunci.
$periksa(!Statistik::kunciCocok('salah') && !Statistik::kunciCocok('') && !Statistik::kunciCocok(null) && !Statistik::kunciRingkasanCocok('') && !Statistik::kunciRingkasanCocok('salah'), 'Kunci salah diterima.');
$html = (string) shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/../statistik.php'));
$periksa(str_contains($html, 'Kunci rahasia') && !str_contains($html, 'Dari datang sampai bayar'), 'Statistik terbuka tanpa kunci.');

// Kartu bagikan dan penghitung terpasang di setiap halaman, dan gambarnya berukuran benar.
foreach (['index.php', 'cek-weton.php', 'cek-kecocokan-jodoh.php', 'artikel.php', 'kalender.php', 'tentang.php', 'kontak.php', 'kebijakan-privasi.php'] as $f) $periksa(substr_count((string) file_get_contents(__DIR__ . "/../$f"), '/templates/kepala.php') === 1, "$f belum memuat kepala bersama.");
foreach (['weton', 'jodoh', 'kalender'] as $g) { $u = getimagesize($berkas = __DIR__ . "/../assets/gambar/bagikan-$g.jpg"); $periksa($u !== false && $u[0] === 1200 && $u[1] === 630 && filesize($berkas) < 300000, "Gambar bagikan $g salah ukuran."); }

array_map('unlink', glob("$folder/*") ?: []);
rmdir($folder);
echo "Statistik test passed\n";
