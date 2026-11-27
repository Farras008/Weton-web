<?php
putenv('KASERA_API_KEY=kp_test_example'); putenv('KASERA_WEBHOOK_SECRET=test-webhook-secret');
require_once __DIR__ . '/../lib/KaseraPayService.php';
$service = new KaseraPayService(); $body = '{"id":"evt_test","type":"payment.paid"}'; $timestamp = time(); $signature = hash_hmac('sha256', $timestamp . '.' . $body, 'test-webhook-secret');
if (!$service->verifyWebhook($body, 't=' . $timestamp . ',v1=' . $signature)) throw new RuntimeException('Valid Kasera signature rejected.');
if ($service->verifyWebhook($body, 't=' . $timestamp . ',v1=00' . substr($signature, 2))) throw new RuntimeException('Invalid Kasera signature accepted.');
if ($service->verifyWebhook($body, 't=' . ($timestamp - 301) . ',v1=' . $signature)) throw new RuntimeException('Expired Kasera signature accepted.');
echo "Kasera webhook signature tests passed\n";
