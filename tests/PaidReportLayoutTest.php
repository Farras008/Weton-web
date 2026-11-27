<?php
$result = file_get_contents(__DIR__ . '/../payment/kasera-result.php');
$index = file_get_contents(__DIR__ . '/../index.php');
if (!str_contains($result, '$renderPaidReport = true') || !str_contains($result, "require __DIR__ . '/../index.php'")) throw new RuntimeException('Paid result does not reuse the complete report renderer.');
foreach (['weton-detail', 'perbintangan-section', 'pal-srigati-section', 'jodoh-section'] as $section) {
    if (!str_contains($index, $section)) throw new RuntimeException('Complete report layout is missing ' . $section);
}
echo "Paid report layout tests passed\n";
