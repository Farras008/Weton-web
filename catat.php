<?php
declare(strict_types=1);
/** Penerima peristiwa kunjungan dari assets/js/catat.js. Selalu menjawab 204 supaya tidak mengganggu halaman. */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/lib/Statistik.php';

header('Cache-Control: no-store');
http_response_code(204);
$situs = (string) ($_SERVER['HTTP_HOST'] ?? '');
$asal = (string) parse_url((string) ($_SERVER['HTTP_ORIGIN'] ?? ''), PHP_URL_HOST);
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || $asal === '' || strcasecmp($asal, (string) preg_replace('/:\d+$/', '', $situs)) !== 0) exit;
// Pemilik situs yang sudah masuk ke halaman statistik tidak ikut dihitung.
if (Statistik::kunciCocok($_COOKIE['statistik'] ?? null)) exit;
$kirim = json_decode((string) file_get_contents('php://input', false, null, 0, 2000), true);
if (!is_array($kirim)) exit;
try {
    Statistik::catat($kirim, (string) ($_SERVER['REMOTE_ADDR'] ?? ''), (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')));
} catch (Throwable $e) {
    error_log('Statistik gagal ditulis: ' . get_class($e));
}
