<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../lib/PaymentService.php';

$order = trim((string) ($_GET['order'] ?? ''));
if (!PaymentService::sessionCanAccess($order, $_SESSION['weton_access'][$order] ?? null)) {
    http_response_code(403);
    exit('Hasil lengkap belum tersedia.');
}
$payment = PaymentService::findByOrderId($order);
if (!$payment) { http_response_code(404); exit('Transaksi tidak ditemukan.'); }

// Pesanan kecocokan jodoh punya halaman hasil sendiri.
$pasanganLunas = PaymentService::pasangan($payment);
if ($pasanganLunas !== null) {
    require __DIR__ . '/../cek-kecocokan-jodoh.php';
    exit;
}

// Reuse the established full report markup from index.php using only trusted,
// server-authorized transaction data.
$renderPaidReport = true;
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [
    'tanggal' => (string) (int) substr($payment['birth_date'], 8, 2),
    'bulan' => (string) (int) substr($payment['birth_date'], 5, 2),
    'tahun' => substr($payment['birth_date'], 0, 4),
    'waktu_lahir' => $payment['birth_time'],
    'service' => 'complete',
];
require __DIR__ . '/../index.php';
