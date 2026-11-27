<?php
require_once __DIR__ . '/../lib/PaymentService.php';
$pdo = new PDOException('SQLSTATE[42S22]: Column not found: 1054 Unknown column');
$pdo->errorInfo = ['42S22', 1054, 'Unknown column'];
$exception = new PaymentDatabaseException('insert_pending_payment', $pdo);
$context = $exception->logContext();
foreach (['operation=insert_pending_payment', 'sqlstate=42S22', 'driver_code=1054', 'message=', 'file=', 'line='] as $expected) {
    if (!str_contains($context, $expected)) throw new RuntimeException('Database diagnostic missing ' . $expected);
}
echo "Payment database diagnostic tests passed\n";
