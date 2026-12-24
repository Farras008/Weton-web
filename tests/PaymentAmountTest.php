<?php
require_once __DIR__ . '/../lib/PaymentService.php';
if (PaymentService::AMOUNT !== 2000) throw new RuntimeException('New payment amount must be Rp2.000.');
if (PaymentService::JODOH_AMOUNT !== 3000) throw new RuntimeException('Marriage reading amount must be Rp3.000.');
$kasera = file_get_contents(__DIR__ . '/../lib/KaseraPayService.php');
if (!str_contains($kasera, "'amount'=>(int)\$payment['amount']")) throw new RuntimeException('Kasera create request does not use the stored order amount.');
$payment = file_get_contents(__DIR__ . '/../lib/PaymentService.php');
if (!str_contains($payment, "(int)\$payment['amount'] !== (int)\$data['amount']")) throw new RuntimeException('Webhook must validate against each stored order amount, including historic payments.');
echo "Payment amount tests passed\n";
