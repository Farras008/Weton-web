<?php
declare(strict_types=1);
session_start();require_once __DIR__.'/../lib/PaymentService.php';$order=trim((string)($_GET['order']??''));if(!PaymentService::sessionCanAccess($order,$_SESSION['weton_access'][$order]??null)){http_response_code(403);exit('Hasil lengkap belum tersedia.');}$payment=PaymentService::findByOrderId($order);$reportForTemplate=FullWetonReport::build($payment['birth_date'],$payment['birth_time']);require __DIR__.'/../templates/weton-full.php';
