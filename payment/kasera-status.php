<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../lib/PaymentService.php'; header('Content-Type: application/json; charset=utf-8');
$order=trim((string)($_GET['order']??'')); $payment=PaymentService::findByOrderId($order);
if(!$payment||!isset($_SESSION['weton_access'][$order])){http_response_code(404);echo json_encode(['paid'=>false]);exit;}
$paid=PaymentService::sessionCanAccess($order,$_SESSION['weton_access'][$order]); echo json_encode(['paid'=>$paid,'status'=>$payment['status'],'resultUrl'=>$paid?'/payment/kasera-result.php?order='.rawurlencode($order):null]);
