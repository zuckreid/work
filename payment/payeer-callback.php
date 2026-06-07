<?php
require_once(__DIR__ . '/../files/functions.php');

// Signature generator
function generatePayeerCallbackSign($data, $secret_key) {
    $sign_data = [
        $data['m_operation_id'],
        $data['m_operation_ps'],
        $data['m_operation_date'],
        $data['m_operation_pay_date'],
        $data['m_shop'],
        $data['m_orderid'],
        $data['m_amount'],
        $data['m_curr'],
        $data['m_desc'],
        $data['m_status'],
        $secret_key
    ];
    return strtoupper(hash('sha256', implode(':', $sign_data)));
}

// Log incoming POST
file_put_contents('payeer_callback.log', date('Y-m-d H:i:s') . " - " . print_r($_POST, true) . "\n", FILE_APPEND);

$data = $_POST;

// Kerakli maydonlarni tekshirish
$required_fields = [
    'm_operation_id', 'm_operation_ps', 'm_operation_date', 'm_operation_pay_date',
    'm_shop', 'm_orderid', 'm_amount', 'm_curr', 'm_desc', 'm_status', 'm_sign'
];
foreach ($required_fields as $field) {
    if (!isset($data[$field])) {
        die(($data['m_orderid'] ?? '0') . '|error_missing_field_' . $field);
    }
}

$payeer = getPayeerSettings();
$secret_key = $payeer['secret_key'];

// Generate expected signature
$expected_sign = generatePayeerCallbackSign($data, $secret_key);

// Log sign comparison
file_put_contents('payeer_callback.log', "Expected Sign: $expected_sign\nReceived Sign: {$data['m_sign']}\n", FILE_APPEND);

$order_id = intval($data['m_orderid']);
global $pdo;

if ($data['m_sign'] === $expected_sign) {
    // Depozitni tekshirish
    $stmt = $pdo->prepare("SELECT * FROM deposits WHERE DepositID = :id LIMIT 1");
    $stmt->execute([':id' => $order_id]);
    $deposit = $stmt->fetch();

    if ($deposit && $deposit['DepositStatus'] !== 'Success') {
        if ($data['m_status'] === 'success') {
            // 🔹 1. Depozit holatini yangilash (bonus qo‘shilmaydi)
            $updateDeposit = $pdo->prepare("UPDATE deposits SET 
                DepositStatus = 'Success', 
                DepositVerification = '1',
                paid_amount = :paid_amount
                WHERE DepositID = :id");
            $updateDeposit->execute([
                ':id' => $order_id,
                ':paid_amount' => floatval($data['m_amount'])
            ]);

            echo $order_id . '|success';
        } else {
            // Agar status "success" bo‘lmasa, depozitni "Canceled" ga o‘zgartirish
            $updateDeposit = $pdo->prepare("UPDATE deposits SET DepositStatus = 'Canceled' WHERE DepositID = :id");
            $updateDeposit->execute([':id' => $order_id]);
            echo $order_id . '|payment_Canceled';
        }
    } else {
        echo $order_id . '|already_done_or_not_found';
    }
} else {
    // Imzo noto‘g‘ri bo‘lsa, depozitni "Canceled" ga o‘zgartirish
    $stmt = $pdo->prepare("UPDATE deposits SET DepositStatus = 'Canceled' WHERE DepositID = :id");
    $stmt->execute([':id' => $order_id]);
    echo ($data['m_orderid'] ?? '0') . '|error_invalid_signature';
}
exit();
?>
