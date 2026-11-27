<?php
putenv('KASERA_API_KEY=kp_test_example'); putenv('KASERA_WEBHOOK_SECRET=test-webhook-secret');
require_once __DIR__ . '/../lib/KaseraPayService.php';
$service = new KaseraPayService(); $body = '{"id":"evt_test","type":"payment.paid"}'; $timestamp = time(); $signature = hash_hmac('sha256', $timestamp . '.' . $body, 'test-webhook-secret');
if (!$service->verifyWebhook($body, 't=' . $timestamp . ',v1=' . $signature)) throw new RuntimeException('Valid Kasera signature rejected.');
$pingBody = '{"id":"evt_ping","type":"test.ping","livemode":true}';
$pingSignature = hash_hmac('sha256', $timestamp . '.' . $pingBody, 'test-webhook-secret');
if (!$service->verifyWebhook($pingBody, 't=' . $timestamp . ',v1=' . $pingSignature)) throw new RuntimeException('Valid test.ping signature rejected.');
if ($service->verifyWebhook($pingBody, 't=' . $timestamp . ',v1=00' . substr($pingSignature, 2))) throw new RuntimeException('Invalid test.ping signature accepted.');
if ($service->verifyWebhook($body, 't=' . $timestamp . ',v1=00' . substr($signature, 2))) throw new RuntimeException('Invalid Kasera signature accepted.');
if ($service->verifyWebhook($body, 't=' . ($timestamp - 301) . ',v1=' . $signature)) throw new RuntimeException('Expired Kasera signature accepted.');
if ($service->webhookVerificationError() !== 'timestamp_outside_tolerance') throw new RuntimeException('Expired webhook diagnostic missing.');
if (!$service->verifyWebhook($body, 't=' . $timestamp . ',v1=deadbeef,v1=' . $signature)) throw new RuntimeException('Rotated v1 signature was rejected.');
$legacySignature = hash_hmac('sha256', $body, 'test-webhook-secret');
if (!$service->verifyLegacyWebhook($body, $legacySignature)) throw new RuntimeException('Valid legacy Kasera signature rejected.');
if ($service->verifyLegacyWebhook($body, '00' . substr($legacySignature, 2))) throw new RuntimeException('Invalid legacy Kasera signature accepted.');
if ($service->webhookVerificationError() !== 'legacy_signature_mismatch') throw new RuntimeException('Legacy webhook diagnostic missing.');
if ($service->toMysqlDateTime('2026-09-07T13:00:00+07:00') !== '2026-09-07 06:00:00') throw new RuntimeException('Kasera expiry was not normalized to UTC.');
echo "Kasera webhook signature tests passed\n";
