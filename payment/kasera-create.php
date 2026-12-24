<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../lib/PaymentService.php'; require_once __DIR__.'/../lib/KaseraPayService.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$input=json_decode((string)file_get_contents('php://input'),true); if(!is_array($input))$input=$_POST;
$csrf=$_SESSION['payment_csrf']??null; $sentCsrf=$input['csrf']??null;
if(!is_string($csrf)||$csrf===''||!is_string($sentCsrf)||!hash_equals($csrf,$sentCsrf)){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Permintaan tidak valid.']);exit;}
$isi=static fn(string $k):string=>is_scalar($input[$k]??null)?trim((string)$input[$k]):'';
try{$payment=$isi('product')==='jodoh'?PaymentService::createJodoh($isi('pria_lahir'),$isi('pria_waktu'),$isi('wanita_lahir'),$isi('wanita_waktu')):PaymentService::create($isi('birth_date'),$isi('birth_time'));$transaction=(new KaseraPayService())->createQris($payment);PaymentService::markProviderCreated($payment['merchant_order_id'],$transaction);$_SESSION['weton_access'][$payment['merchant_order_id']]=$payment['access_token'];echo json_encode(['success'=>true,'orderId'=>$payment['merchant_order_id'],'qrString'=>$transaction['payment']['qr_string'],'amount'=>$payment['amount'],'expiresAt'=>$transaction['expires_at']]);}
catch(PaymentDatabaseException $e){error_log('Kasera payment database failure: '.$e->logContext());http_response_code(500);echo json_encode(['success'=>false,'message'=>'Pembayaran belum dapat dibuat. Silakan coba lagi.']);}
catch(PDOException $e){error_log('Kasera payment database failure: '.(new PaymentDatabaseException('unknown', $e))->logContext());http_response_code(500);echo json_encode(['success'=>false,'message'=>'Pembayaran belum dapat dibuat. Silakan coba lagi.']);}
catch(Throwable $e){error_log('Kasera payment API/application failure: type='.get_class($e).' message='.str_replace(["\r","\n"],' ',$e->getMessage()).' file='.$e->getFile().' line='.$e->getLine());http_response_code(502);echo json_encode(['success'=>false,'message'=>'Pembayaran belum dapat dibuat. Silakan coba lagi.']);}
