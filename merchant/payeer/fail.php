<?php
session_start();
require_once(__DIR__ . '/../../files/functions.php');

$data = $_GET;
$order_id = intval($data['m_orderid'] ?? 0);

if ($order_id > 0) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE deposits SET DepositStatus = 'Canceled', DepositType = 'Payeer' WHERE DepositID = :id");
    $stmt->execute([':id' => $order_id]);
}

header("Location: /deposit.php"); 
exit();
?>
