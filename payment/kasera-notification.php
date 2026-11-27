<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/PaymentService.php';
require_once __DIR__ . '/../lib/KaseraPayService.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

// Verify the exact bytes before parsing JSON; never re-encode the payload.
$raw = (string) file_get_contents('php://input');
$signatureV1 = trim((string) ($_SERVER['HTTP_KASERA_SIGNATURE_V1'] ?? ''));
$signatureLegacy = trim((string) ($_SERVER['HTTP_KASERA_SIGNATURE'] ?? ''));
$eventIdHeader = trim((string) ($_SERVER['HTTP_KASERA_EVENT_ID'] ?? ''));
if ($signatureV1 === '' || $signatureLegacy === '' || $eventIdHeader === '') {
    $headers = array_change_key_case(function_exists('getallheaders') ? getallheaders() : [], CASE_LOWER);
    $signatureV1 = $signatureV1 !== '' ? $signatureV1 : trim((string) ($headers['kasera-signature-v1'] ?? ''));
    $signatureLegacy = $signatureLegacy !== '' ? $signatureLegacy : trim((string) ($headers['kasera-signature'] ?? ''));
    $eventIdHeader = $eventIdHeader !== '' ? $eventIdHeader : trim((string) ($headers['kasera-event-id'] ?? ''));
}
try {
    $kasera = new KaseraPayService();
    // V1 is always preferred. Legacy is only a fallback when V1 is absent.
    $signatureMode = $signatureV1 !== '' ? 'v1' : ($signatureLegacy !== '' ? 'legacy' : 'none');
    $verified = $signatureV1 !== ''
        ? $kasera->verifyWebhook($raw, $signatureV1)
        : $kasera->verifyLegacyWebhook($raw, $signatureLegacy);
    if (!$verified) {
        error_log('Kasera webhook rejected: signature_header=' . $signatureMode . ' reason=' . $kasera->webhookVerificationError());
        throw new InvalidArgumentException('Invalid webhook signature.');
    }
    $event = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    $data = is_array($event) ? ($event['data'] ?? null) : null;
    if (!is_array($event)) throw new InvalidArgumentException('Malformed webhook payload.');
    if (!is_string($event['id'] ?? null) || $eventIdHeader === '') throw new InvalidArgumentException('Event ID header does not match payload.');
    // Kasera's header may omit evt_ while payload.id includes it. Compare the
    // canonical suffix but retain payload.id for idempotency storage.
    $payloadEventId = preg_replace('/^evt_/', '', $event['id']);
    $headerEventId = preg_replace('/^evt_/', '', $eventIdHeader);
    if ($payloadEventId === null || $headerEventId === null || !hash_equals($payloadEventId, $headerEventId)) throw new InvalidArgumentException('Event ID header does not match payload.');
    // Dashboard connectivity probes are signed events, not payments. Acknowledge
    // them after signature and event-ID validation without accessing the database.
    if (($event['type'] ?? null) === 'test.ping') {
        http_response_code(200);
        exit;
    }
    if (!is_array($data)) throw new InvalidArgumentException('Malformed webhook payload.');
    if (!is_string($event['type'] ?? null) || !is_bool($event['livemode'] ?? null) || !is_string($data['payment_request_id'] ?? null) || !is_string($data['external_id'] ?? null) || !is_numeric($data['amount'] ?? null) || !is_string($data['status'] ?? null)) throw new InvalidArgumentException('Webhook payment mapping is incomplete.');
    if ($event['type'] === 'payment.paid') {
        if ($data['status'] !== 'succeeded') throw new InvalidArgumentException('Paid event has non-succeeded status.');
        PaymentService::markPaid($event['id'], $event);
    } elseif (in_array($event['type'], ['payment.expired', 'payment.failed'], true)) {
        PaymentService::markTerminal($data['external_id'], strtoupper(substr($event['type'], 8)));
    } else throw new InvalidArgumentException('Unsupported webhook event type.');
    http_response_code(200);
} catch (InvalidArgumentException|JsonException $e) {
    // Never log raw bodies, signatures, IDs, order data, or secrets.
    error_log('Kasera webhook rejected: reason=' . preg_replace('/[^a-z0-9_ -]/i', '', $e->getMessage()));
    http_response_code(400);
} catch (Throwable $e) {
    error_log('Kasera webhook processing failure: type=' . get_class($e));
    http_response_code(500);
}
