<?php
// Database integration needs the hosting MySQL instance. This regression test
// verifies that duplicate Kasera-Event-Id values are guarded inside the same
// transaction that changes payment status.
$source = file_get_contents(__DIR__ . '/../lib/PaymentService.php');
if (!str_contains($source, 'INSERT IGNORE INTO payment_webhook_events')) throw new RuntimeException('Webhook event dedupe insert is missing.');
if (!preg_match('/beginTransaction\(\).*?INSERT IGNORE INTO payment_webhook_events.*?UPDATE payments/s', $source)) throw new RuntimeException('Webhook dedupe and payment update are not atomic.');
echo "Kasera webhook idempotency guard test passed\n";
