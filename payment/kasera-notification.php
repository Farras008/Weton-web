<?php
declare(strict_types=1);
require_once __DIR__.'/../lib/PaymentService.php'; require_once __DIR__.'/../lib/KaseraPayService.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$raw=(string)file_get_contents('php://input');$headers=array_change_key_case(function_exists('getallheaders')?getallheaders():[],CASE_LOWER);$signature=(string)($headers['kasera-signature-v1']??$_SERVER['HTTP_KASERA_SIGNATURE_V1']??'');$eventId=(string)($headers['kasera-event-id']??$_SERVER['HTTP_KASERA_EVENT_ID']??'');
try{
    // Signature always covers the exact raw bytes, before JSON is parsed.
    if($eventId===''||!(new KaseraPayService())->verifyWebhook($raw,$signature))throw new InvalidArgumentException('Invalid signature');
    $event=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
    if(!is_array($event)||!is_array($event['data']??null)||!is_string($event['id']??null)||!hash_equals($eventId,$event['id']))throw new InvalidArgumentException('Invalid event');
    if(($event['type']??'')==='payment.paid')PaymentService::markPaid($eventId,$event);
    elseif(in_array($event['type']??'', ['payment.expired','payment.failed'],true))PaymentService::markTerminal((string)($event['data']['external_id']??''),strtoupper(substr((string)$event['type'],8)));
    http_response_code(204);
}catch(InvalidArgumentException|JsonException $e){error_log('Invalid Kasera webhook');http_response_code(400);}catch(Throwable $e){error_log('Kasera webhook failure: '.get_class($e));http_response_code(500);}
