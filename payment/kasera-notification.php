<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/PaymentService.php';
require_once __DIR__ . '/../lib/KaseraPayService.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

// Verify the exact bytes before parsing JSON; never re-encode the payload.
$raw = (string) file_get_contents('php://input');
$signature = trim((string) ($_SERVER['HTTP_KASERA_SIGNATURE_V1'] ?? ''));
$eventIdHeader = trim((string) ($_SERVER['HTTP_KASERA_EVENT_ID'] ?? ''));
if ($signature === '' || $eventIdHeader === '') {
    $headers = array_change_key_case(function_exists('getallheaders') ? getallheaders() : [], CASE_LOWER);
    $signature = $signature !== '' ? $signature : trim((string) ($headers['kasera-signature-v1'] ?? ''));
    $eventIdHeader = $eventIdHeader !== '' ? $eventIdHeader : trim((string) ($headers['kasera-event-id'] ?? ''));
}
try {
    $kasera = new KaseraPayService();
    if (!$kasera->verifyWebhook($raw, $signature)) {
        error_log('Kasera webhook rejected: reason=' . $kasera->webhookVerificationError());
        throw new InvalidArgumentException('Invalid webhook signature.');
    }
    $event = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    $data = is_array($event) ? ($event['data'] ?? null) : null;
    if (!is_array($event) || !is_array($data)) throw new InvalidArgumentException('Malformed webhook payload.');
    if (!is_string($event['id'] ?? null) || $eventIdHeader === '' || !hash_equals($event['id'], $eventIdHeader)) throw new InvalidArgumentException('Event ID header does not match payload.');
    if (!is_string($event['type'] ?? null) || !is_bool($event['livemode'] ?? null) || !is_string($data['payment_request_id'] ?? null) || !is_string($data['external_id'] ?? null) || !is_numeric($data['amount'] ?? null) || !is_string($data['status'] ?? null)) throw new InvalidArgumentException('Webhook payment mapping is incomplete.');
    if ($event['type'] === 'payment.paid') {
        if ($data['status'] !== 'succeeded') throw new InvalidArgumentException('Paid event has non-succeeded status.');
        PaymentService::markPaid($eventIdHeader, $event);
    } elseif (in_array($event['type'], ['payment.expired', 'payment.failed'], true)) {
        PaymentService::markTerminal($data['external_id'], strtoupper(substr($event['type'], 8)));
    } else throw new InvalidArgumentException('Unsupported webhook event type.');
    http_response_code(204);
} catch (InvalidArgumentException|JsonException $e) {
    // Never log raw bodies, signatures, IDs, order data, or secrets.
    error_log('Kasera webhook rejected: reason=' . preg_replace('/[^a-z0-9_ -]/i', '', $e->getMessage()));
    http_response_code(400);
} catch (Throwable $e) {
    error_log('Kasera webhook processing failure: type=' . get_class($e));
    http_response_code(500);
}
