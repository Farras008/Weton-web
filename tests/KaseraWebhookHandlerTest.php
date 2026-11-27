<?php
$source = file_get_contents(__DIR__ . '/../payment/kasera-notification.php');
foreach (['HTTP_KASERA_SIGNATURE_V1', 'HTTP_KASERA_SIGNATURE', 'verifyWebhook($raw, $signatureV1)', 'verifyLegacyWebhook($raw, $signatureLegacy)', 'http_response_code(200)'] as $expected) {
    if (!str_contains($source, $expected)) throw new RuntimeException('Webhook handler missing ' . $expected);
}
if (!preg_match('/\$signatureV1 !== \'\'\s*\?\s*\$kasera->verifyWebhook.*?:\s*\$kasera->verifyLegacyWebhook/s', $source)) throw new RuntimeException('V1 signature is not prioritized over legacy signature.');
if (!str_contains($source, "preg_replace('/^evt_/', '', \$event['id'])") || !str_contains($source, "preg_replace('/^evt_/', '', \$eventIdHeader)")) throw new RuntimeException('Event ID prefix normalization is missing.');
if (!preg_match('/hash_equals\(\$payloadEventId, \$headerEventId\).*?\$event\[\'type\'\].*?test\.ping.*?http_response_code\(200\).*?exit/s', $source)) throw new RuntimeException('Signed test.ping is not acknowledged before payment processing.');
if (!str_contains($source, "PaymentService::markPaid(\$event['id'], \$event)")) throw new RuntimeException('Canonical payload event ID is not used for dedupe.');
echo "Kasera webhook handler tests passed\n";
