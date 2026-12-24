<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/FullWetonReport.php';
require_once __DIR__ . '/BacaanJodoh.php';

final class PaymentDatabaseException extends RuntimeException
{
    public function __construct(public readonly string $operation, PDOException $previous)
    {
        parent::__construct('Database operation failed.', 0, $previous);
    }

    /** Safe for server logs: no request data, credentials, token, or SQL bindings. */
    public function logContext(): string
    {
        $error = $this->getPrevious();
        if (!$error instanceof PDOException) return 'operation=' . $this->operation;
        $info = is_array($error->errorInfo ?? null) ? $error->errorInfo : [];
        $sqlState = (string) ($info[0] ?? $error->getCode() ?? 'unknown');
        $driverCode = isset($info[1]) ? (string) $info[1] : 'unknown';
        $message = preg_replace('/(?:password|passwd|pwd)\s*=\s*[^\s;]+/i', '$1=[redacted]', $error->getMessage()) ?? 'PDO exception message unavailable';
        $message = str_replace(["\r", "\n"], ' ', $message);
        return 'operation=' . $this->operation . ' sqlstate=' . $sqlState . ' driver_code=' . $driverCode . ' message=' . $message . ' file=' . $error->getFile() . ' line=' . $error->getLine();
    }
}

final class PaymentService
{
    /** Price for new Kasera payment requests; historic orders keep their stored amount. */
    public const AMOUNT = 2000;
    /** Harga pembacaan kecocokan jodoh. */
    public const JODOH_AMOUNT = 3000;
    /** false: hasil kecocokan jodoh terbuka gratis selama uji coba. true: pengunjung membayar JODOH_AMOUNT lebih dulu. */
    public const JODOH_BERBAYAR = false;

    public static function create(string $birthDate, string $birthTime): array
    {
        return self::insert('WETON', self::AMOUNT, $birthDate, $birthTime, FullWetonReport::build($birthDate, $birthTime)['neptu']);
    }

    /** Pesanan kecocokan jodoh: data pria di kolom kelahiran, data wanita ikut di kolom weton. */
    public static function createJodoh(string $priaLahir, string $priaWaktu, string $wanitaLahir, string $wanitaWaktu): array
    {
        $pria = BacaanJodoh::ringkas(BacaanJodoh::tanggalLahir($priaLahir, $priaWaktu, 'pria'), $priaWaktu);
        $wanita = BacaanJodoh::ringkas(BacaanJodoh::tanggalLahir($wanitaLahir, $wanitaWaktu, 'wanita'), $wanitaWaktu);
        return self::insert('JODOH', self::JODOH_AMOUNT, $priaLahir, $priaWaktu, ['weton' => $pria['weton'] . ' + ' . $wanita['weton'] . "|$wanitaLahir|$wanitaWaktu"] + $pria);
    }

    /** @return array{0: array{0: DateTimeImmutable, 1: string}, 1: array{0: DateTimeImmutable, 1: string}}|null data pria dan wanita, atau null untuk pesanan lain */
    public static function pasangan(array $payment): ?array
    {
        if (!str_starts_with((string) $payment['merchant_order_id'], 'JODOH-')) return null;
        if (!preg_match('/\|(\d{4}-\d{2}-\d{2})\|(siang|malam)$/', (string) $payment['weton'], $m)) throw new RuntimeException('Data pasangan pada pesanan tidak lengkap.');
        return [
            [BacaanJodoh::tanggalLahir((string) $payment['birth_date'], (string) $payment['birth_time'], 'pria'), (string) $payment['birth_time']],
            [BacaanJodoh::tanggalLahir($m[1], $m[2], 'wanita'), $m[2]],
        ];
    }

    private static function insert(string $kode, int $amount, string $birthDate, string $birthTime, array $n): array
    {
        $orderId = $kode . '-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(6))); $accessToken = bin2hex(random_bytes(32));
        $data = ['merchant_order_id'=>$orderId,'access_token_hash'=>hash('sha256',$accessToken),'birth_date'=>$birthDate,'birth_time'=>$birthTime,'weton'=>$n['weton'],'neptu_hari'=>$n['neptuHari'],'neptu_pasaran'=>$n['neptuPasaran'],'total_neptu'=>$n['totalNeptu'],'amount'=>$amount];
        try {
            database()->prepare("INSERT INTO payments (merchant_order_id,access_token_hash,birth_date,birth_time,weton,neptu_hari,neptu_pasaran,total_neptu,amount,status) VALUES (:merchant_order_id,:access_token_hash,:birth_date,:birth_time,:weton,:neptu_hari,:neptu_pasaran,:total_neptu,:amount,'PENDING')")->execute($data);
        } catch (PDOException $e) {
            throw new PaymentDatabaseException('insert_pending_payment', $e);
        }
        $data['access_token'] = $accessToken; return $data;
    }
    public static function findByOrderId(string $orderId, bool $lock = false): ?array { $s=database()->prepare('SELECT * FROM payments WHERE merchant_order_id = ?'.($lock?' FOR UPDATE':'')); $s->execute([$orderId]); return $s->fetch() ?: null; }
    public static function markProviderCreated(string $orderId, array $transaction): void { try { database()->prepare("UPDATE payments SET reference=?, provider_transaction_id=?, expires_at=?, payment_message=? WHERE merchant_order_id=? AND status='PENDING'")->execute([$transaction['id'],$transaction['id'],$transaction['expires_at_mysql'],'Menunggu pembayaran QRIS',$orderId]); } catch (PDOException $e) { throw new PaymentDatabaseException('update_provider_transaction', $e); } }
    /** Idempotently processes only a verified Kasera payment.paid event. */
    public static function markPaid(string $eventId, array $event): void
    {
        $data=$event['data']; $pdo=database(); $pdo->beginTransaction(); try {
            $s=$pdo->prepare('INSERT IGNORE INTO payment_webhook_events (provider_event_id, payload_hash) VALUES (?, ?)'); $s->execute([$eventId,hash('sha256',json_encode($event,JSON_UNESCAPED_SLASHES))]); if ($s->rowCount()===0) {$pdo->commit();return;}
            $payment=self::findByOrderId((string)$data['external_id'],true);
            if (!$payment || (int)$payment['amount'] !== (int)$data['amount'] || ($data['currency']??'') !== 'IDR' || !hash_equals((string)$payment['provider_transaction_id'],(string)$data['payment_request_id']) || ($data['status']??'') !== 'succeeded') throw new InvalidArgumentException('Webhook tidak cocok dengan transaksi.');
            $pdo->prepare("UPDATE payments SET status='PAID', reference=?, payment_method='QRIS', payment_message='PAID', paid_at=COALESCE(paid_at,NOW()) WHERE id=? AND status IN ('PENDING','EXPIRED','FAILED')")->execute([(string)$data['payment_request_id'],$payment['id']]); $pdo->commit();
        } catch (Throwable $e) {if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    public static function markTerminal(string $externalId,string $status): void { if(in_array($status,['EXPIRED','FAILED'],true)) database()->prepare("UPDATE payments SET status=?, payment_message=? WHERE merchant_order_id=? AND status='PENDING'")->execute([$status,$status,$externalId]); }
    public static function sessionCanAccess(string $orderId, ?string $token): bool { $p=self::findByOrderId($orderId); return $p && $p['status']==='PAID' && is_string($token) && $token!=='' && hash_equals((string)$p['access_token_hash'],hash('sha256',$token)); }
}
