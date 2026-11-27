<?php
require_once __DIR__ . '/../lib/PaymentService.php';
if (PaymentService::AMOUNT !== 2000) throw new RuntimeException('New payment amount must be Rp2.000.');
$kasera = file_get_contents(__DIR__ . '/../lib/KaseraPayService.php');
if (!str_contains($kasera, "'amount'=>PaymentService::AMOUNT")) throw new RuntimeException('Kasera create request does not use the central payment amount.');
$payment = file_get_contents(__DIR__ . '/../lib/PaymentService.php');
if (!str_contains($payment, "(int)\$payment['amount'] !== (int)\$data['amount']")) throw new RuntimeException('Webhook must validate against each stored order amount, including historic payments.');
echo "Payment amount tests passed\n";
