<?php
declare(strict_types=1);

/** Halaman Tentang, Kebijakan Privasi, dan Kontak: tampil utuh, dan isinya sesuai dengan cara kerja situs. */
require_once __DIR__ . '/../lib/PaymentService.php';

$gagal = static function (string $pesan): never { fwrite(STDERR, "GAGAL: $pesan\n"); exit(1); };
$teks = [];
foreach (['tentang', 'kebijakan-privasi', 'kontak'] as $nama) {
    ob_start();
    (static function (string $berkas): void { require $berkas; })(__DIR__ . "/../$nama.php");
    $html = (string) ob_get_clean();
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8">' . $html);
    $x = new DOMXPath($dom);
    $teks[$nama] = (string) preg_replace('/\s+/u', ' ', $dom->textContent);

    if (str_contains($html, '—')) $gagal("$nama memuat tanda pisah panjang");
    if (preg_match('/(Warning|Notice|Deprecated|Fatal error):/', $html)) $gagal("$nama memunculkan galat PHP");
    if ($x->query('//h1')->length !== 1) $gagal("$nama harus punya satu h1");
    if ($x->query("//link[@rel='canonical' and @href='https://weton.online/$nama.php']")->length !== 1) $gagal("canonical $nama berubah");
    if ($x->query("//meta[@name='description' and string-length(@content) > 60]")->length !== 1) $gagal("deskripsi $nama hilang");
    if (!str_contains($html, 'client=ca-pub-6150985802567042')) $gagal("skrip AdSense $nama hilang");
    foreach (['style', 'halaman'] as $css) if (!preg_match("~href=\"/assets/css/$css\.css\?v=\d+\"~", $html)) $gagal("$css.css di $nama tidak berversi");
    if ($x->query("//header[contains(@class,'site-header')]//a[@aria-current='page' and contains(@href,'$nama.php')]")->length !== 1) $gagal("menu aktif $nama salah");
    // Setiap tautan daftar isi harus punya bagian yang dituju.
    foreach ($x->query("//a[starts-with(@href,'#')]") as $a) {
        if ($x->query("//*[@id='" . substr($a->getAttribute('href'), 1) . "']")->length !== 1) $gagal("$nama: tujuan {$a->getAttribute('href')} tidak ada");
    }
}

$rupiah = static fn(int $n): string => 'Rp' . number_format($n, 0, ',', '.');
foreach (['Betaljemur Adammakna', 'Tjakraningrat', $rupiah(PaymentService::AMOUNT), 'cek jodoh lengkap', 'Yang kami tambahkan sendiri'] as $cari) {
    if (!str_contains($teks['tentang'], $cari)) $gagal("Tentang tidak memuat: $cari");
}
foreach (['24 Desember 2026', 'Kasera Pay', 'tidak kami simpan di basis data', 'tidak menjual', 'nomor pesanan', 'Google AdSense', 'cookie sesi'] as $cari) {
    if (!str_contains($teks['kebijakan-privasi'], $cari)) $gagal("Kebijakan Privasi tidak memuat: $cari");
}
foreach (['admin@weton.online', 'Saya Sudah Bayar', 'OTP', 'hari kerja'] as $cari) {
    if (!str_contains($teks['kontak'], $cari)) $gagal("Kontak tidak memuat: $cari");
}
// Hasil tidak dikirim lewat email, jadi kalimat lama tentang alamat email pesanan tidak boleh kembali.
foreach (['email hasil', 'email pengiriman', 'email yang digunakan'] as $lama) {
    foreach ($teks as $nama => $isi) if (stripos($isi, $lama) !== false) $gagal("$nama masih memuat: $lama");
}
// Nama tombol pada bantuan harus sama dengan yang tampil di jendela QRIS.
if (!str_contains((string) file_get_contents(__DIR__ . '/../templates/qris.php'), 'Saya Sudah Bayar')) $gagal('nama tombol QRIS berubah');
echo "OK\n";
