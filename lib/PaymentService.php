<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/FullWetonReport.php';

final class PaymentService
{
    public const AMOUNT = 5000;
    public static function create(string $birthDate, string $birthTime): array
    {
        $report = FullWetonReport::build($birthDate, $birthTime); $orderId = 'WETON-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(6))); $accessToken = bin2hex(random_bytes(32)); $n = $report['neptu'];
        $data = ['merchant_order_id'=>$orderId,'access_token_hash'=>hash('sha256',$accessToken),'birth_date'=>$birthDate,'birth_time'=>$birthTime,'weton'=>$n['weton'],'neptu_hari'=>$n['neptuHari'],'neptu_pasaran'=>$n['neptuPasaran'],'total_neptu'=>$n['totalNeptu'],'amount'=>self::AMOUNT];
        database()->prepare("INSERT INTO payments (merchant_order_id,access_token_hash,birth_date,birth_time,weton,neptu_hari,neptu_pasaran,total_neptu,amount,status) VALUES (:merchant_order_id,:access_token_hash,:birth_date,:birth_time,:weton,:neptu_hari,:neptu_pasaran,:total_neptu,:amount,'PENDING')")->execute($data);
        $data['access_token'] = $accessToken; return $data;
    }
    public static function findByOrderId(string $orderId, bool $lock = false): ?array { $s=database()->prepare('SELECT * FROM payments WHERE merchant_order_id = ?'.($lock?' FOR UPDATE':'')); $s->execute([$orderId]); return $s->fetch() ?: null; }
    public static function markProviderCreated(string $orderId, array $transaction): void { database()->prepare("UPDATE payments SET reference=?, provider_transaction_id=?, expires_at=?, payment_message=? WHERE merchant_order_id=? AND status='PENDING'")->execute([$transaction['id'],$transaction['id'],$transaction['expires_at_mysql'],'Menunggu pembayaran QRIS',$orderId]); }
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
