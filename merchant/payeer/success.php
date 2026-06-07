<?php
session_start();
require_once(__DIR__ . '/../../files/functions.php');

$data = $_GET;
$order_id = intval($data['m_orderid'] ?? 0);

// Depozit ma'lumotlarini olish
$stmt = $pdo->prepare("SELECT * FROM deposits WHERE DepositID = :id LIMIT 1");
$stmt->execute([':id' => $order_id]);
$deposit = $stmt->fetch();

if ($deposit && $deposit['DepositStatus'] !== 'Success') {
    $user_id = intval($deposit['DepositUserID']);
    $amount = floatval($deposit['DepositAmount']); // Depozit miqdori

    // Payeer sozlamalaridan bonusni olish
    $payeer = getPayeerSettings();
    $bonus_percent = floatval($payeer['bonus']); // Bonus foizi (%)
    $bonus_amount = $amount * ($bonus_percent / 100); // Bonus hisoblash

    $total_amount = $amount + $bonus_amount; // Jami tushadigan summa (asosiy + bonus)

    // 1. Foydalanuvchi balansini yangilash (bonus bilan)
    $updateUser = $pdo->prepare("UPDATE users SET UserBalance = UserBalance + :total WHERE UserID = :uid");
    $updateUser->execute([':total' => $total_amount, ':uid' => $user_id]);

    // 2. Depozit holatini yangilash
    $update = $pdo->prepare("UPDATE deposits SET 
        DepositStatus = 'Success', 
        DepositVerification = '1',
        paid_amount = :paid_amount,
        bonus = :bonus
        WHERE DepositID = :id");
    
    $update->execute([
        ':id' => $order_id,
        ':paid_amount' => $amount, // Agar sizda paid_amount alohida hisoblansa, uni qo'shing
        ':bonus' => $bonus_percent
    ]);
}

header("Location: /deposit.php");
exit();
?>