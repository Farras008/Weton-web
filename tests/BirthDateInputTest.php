<?php
/** Halaman cek weton dirender untuk beberapa kiriman: isian yang salah ditolak server, yang benar tampil tanpa isi berbayar. */
$isian = file_get_contents(__DIR__ . '/../templates/isian-weton.php');
foreach (['maxlength="2"', 'maxlength="4"', 'inputmode="numeric"', 'name="waktu"'] as $x) if (!str_contains($isian, $x)) throw new RuntimeException('Batas isian tanggal hilang: ' . $x);
if (!str_contains(file_get_contents(__DIR__ . '/../assets/js/formulir-weton.js'), "replace(/\\D/g, '')")) throw new RuntimeException('Huruf masih bisa diketik di isian tanggal.');

$buka = static function (?array $kirim): string {
    $_SERVER['REQUEST_METHOD'] = $kirim === null ? 'GET' : 'POST';
    $_POST = $kirim ?? [];
    ob_start();
    require __DIR__ . '/../cek-weton.php';
    return ob_get_clean();
};
$data = static fn(string $t, string $b, string $y, string $w = 'siang'): array => ['tanggal' => $t, 'bulan' => $b, 'tahun' => $y, 'waktu' => $w];
foreach ([[$data('29', '2', '2023'), 'tidak ada di kalender'], [$data('31', '4', '2024'), 'tidak ada di kalender'], [$data('1', '1', '1899'), 'tidak ada di kalender'], [$data('a', '1', '1999'), 'tidak ada di kalender'], [$data('1', '1', '2099'), 'belum terjadi'], [$data('1', '1', '1999', 'subuh'), 'Pilih jam'], [$data('', '1', '1999'), 'Lengkapi'], [['tanggal' => ['1']], 'Lengkapi']] as [$kirim, $pesan]) {
    $html = $buka($kirim);
    if (!str_contains($html, $pesan) || str_contains($html, 'data-kasera-payment-form')) throw new RuntimeException('Isian salah tidak ditolak: ' . json_encode($kirim));
}
foreach ([[$data('17', '5', '1998'), ['Kamu lahir pada Minggu Pahing', 'Neptu 14', 'Segala jenis pekerjaan dapat dikerjakannya', 'value="1998-05-17"']], [$data('17', '5', '1998', 'malam'), ['Kamu lahir pada Senin Pon', 'Neptu 11', 'value="malam"']], [$data('29', '2', '2024'), ['Kamu lahir pada Kamis']], [$data('5', '5', '1930'), ['Kamu lahir pada Senin']]] as [$kirim, $isi]) {
    $html = $buka($kirim);
    foreach ([...$isi, 'data-produk="weton"', 'content="noindex"'] as $x) if (!str_contains($html, $x)) throw new RuntimeException('Pratinjau weton salah: ' . $x);
    foreach (['Tanggal 17', 'anyak sahabatnya', 'neptu 14 menggambarkan', 'Nampaknya angkuh', 'samudana', 'Sura 1931', 'Wetonan berikutnya', 'id="benang-merah"', 'Tanggal baik tiga bulan'] as $x) if (str_contains($html, $x)) throw new RuntimeException('Isi berbayar bocor di pratinjau: ' . $x);
}
if (str_contains($buka(null), 'data-kasera-payment-form')) throw new RuntimeException('Tombol bayar tampil sebelum tanggal diisi.');
echo "Birth date input tests passed\n";
