<?php
declare(strict_types=1);

$page = file_get_contents(__DIR__ . '/../templates/qris.php');
foreach (['cek-weton.php', 'cek-kecocokan-jodoh.php'] as $file) {
    if (!str_contains(file_get_contents(__DIR__ . '/../' . $file), "/templates/qris.php'")) throw new RuntimeException($file . ' does not load the QRIS window.');
}
$statusEndpoint = file_get_contents(__DIR__ . '/../payment/kasera-status.php');
$resultEndpoint = file_get_contents(__DIR__ . '/../payment/kasera-result.php');

foreach ([
    'data-qris-paid>Saya Sudah Bayar',
    "'/payment/kasera-status.php?order='+encodeURIComponent(order)",
    'Pembayaran belum terdeteksi. Tunggu sebentar lalu coba lagi.',
    "['EXPIRED','FAILED'].includes(payment.status)",
    "if(checkingPayment||!activeOrder)return",
    "paidButton.disabled=true",
    "location.assign(payment.resultUrl)",
] as $expected) {
    if (!str_contains($page, $expected)) throw new RuntimeException('Manual payment-status UI is missing: ' . $expected);
}

foreach ([
    "isset(\$_SESSION['weton_access'][\$order])",
    "PaymentService::sessionCanAccess(\$order,\$_SESSION['weton_access'][\$order])",
    "'resultUrl'=>\$paid?'/payment/kasera-result.php?order='",
] as $expected) {
    if (!str_contains($statusEndpoint, $expected)) throw new RuntimeException('Status endpoint no longer enforces server authorization: ' . $expected);
}

if (!str_contains($resultEndpoint, "PaymentService::sessionCanAccess(\$order, \$_SESSION['weton_access'][\$order] ?? null)")) {
    throw new RuntimeException('Paid report access is not server-authorized.');
}

echo "Manual payment status and report access tests passed\n";
