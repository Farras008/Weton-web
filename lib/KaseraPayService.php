<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
final class KaseraPayService
{
    private const BASE_URL='https://pay.kasera.id/v1'; private string $apiKey; private string $webhookSecret;
    public function __construct(){ $this->apiKey=(string)app_config('KASERA_API_KEY','');$this->webhookSecret=(string)app_config('KASERA_WEBHOOK_SECRET','');if($this->apiKey==='')throw new RuntimeException('KASERA_API_KEY belum dikonfigurasi.'); }
    public function createQris(array $payment):array { $body=json_encode(['amount'=>PaymentService::AMOUNT,'description'=>'Laporan Weton Lengkap','external_id'=>$payment['merchant_order_id'],'payment_methods'=>['qris']],JSON_THROW_ON_ERROR);$r=$this->request('/transactions',$body,['Idempotency-Key: '.$payment['merchant_order_id']]);if(($r['status']??'')!=='pending'||!is_string($r['id']??null)||!is_string($r['payment']['qr_string']??null)||!is_string($r['expires_at']??null))throw new RuntimeException('Respons Kasera QRIS tidak lengkap.');return $r; }
    private function request(string $path,string $body,array $extra):array { $c=curl_init(self::BASE_URL.$path);curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>20,CURLOPT_POSTFIELDS=>$body,CURLOPT_HTTPHEADER=>array_merge(['Authorization: Bearer '.$this->apiKey,'Content-Type: application/json','Accept: application/json'],$extra)]);$raw=curl_exec($c);$status=(int)curl_getinfo($c,CURLINFO_RESPONSE_CODE);$error=curl_error($c);curl_close($c);if(!is_string($raw)||$status<200||$status>=300)throw new RuntimeException('Kasera menolak pembuatan pembayaran'.($error!==''?': '.$error:'.'));return json_decode($raw,true,512,JSON_THROW_ON_ERROR); }
    public function verifyWebhook(string $raw,string $header):bool {if($this->webhookSecret==='')return false;$t=null;$s=[];foreach(explode(',',$header) as $part){[$k,$v]=array_pad(explode('=',trim($part),2),2,'');if($k==='t'&&ctype_digit($v))$t=(int)$v;if($k==='v1'&&ctype_xdigit($v))$s[]=$v;}if($t===null||abs(time()-$t)>300)return false;$expected=hash_hmac('sha256',$t.'.'.$raw,$this->webhookSecret);foreach($s as $sig)if(hash_equals($expected,$sig))return true;return false;}
}
