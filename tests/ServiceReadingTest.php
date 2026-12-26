<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/ServiceReading.php';

$reading = ServiceReading::calculate(new DateTimeImmutable('1998-05-17'), 'siang');
foreach (['neptu', 'arahKejayaan', 'watakHari', 'watakPasaran', 'perbintangan', 'watakKelahiran', 'jodoh'] as $key) {
    if (!array_key_exists($key, $reading)) throw new RuntimeException('Service reading missing ' . $key);
}
if (($reading['neptu']['weton'] ?? '') === '') throw new RuntimeException('Service reading weton kosong.');
if (!is_array($reading['jodoh'])) throw new RuntimeException('Service reading jodoh harus berupa array.');

// 17 Mei 1998 siang adalah 20 Sura 1931; lahir malam ikut tanggal Jawa berikutnya; sebelum kurup Asapon tidak ada bacaannya.
$tanggal = static fn(string $t, string $w): ?array => ServiceReading::calculate(new DateTimeImmutable($t), $w)['watakBayiTanggal'];
if ($tanggal('1998-05-17', 'siang') !== WatakBayiTanggal::get(20) || $tanggal('1998-05-17', 'malam') !== WatakBayiTanggal::get(21) || $tanggal('1930-01-01', 'siang') !== null) throw new RuntimeException('Watak tanggal harus memakai tanggal Jawa.');

echo "Service reading test passed\n";
