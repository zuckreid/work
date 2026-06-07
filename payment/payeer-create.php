<?php
session_start();
require_once(__DIR__ . '/../files/functions.php');

function generatePayeerSign($merchant_id, $order_id, $amount, $currency, $description_base64, $secret_key) {
    $sign_data = [
        $merchant_id,
        $order_id,
        number_format($amount, 2, '.', ''),
        $currency,
        $description_base64,
        $secret_key
    ];
    return strtoupper(hash('sha256', implode(':', $sign_data)));
}

$user_id = $_SESSION['auth'] ?? 0;
$amount = floatval($_POST['amount']);
$currency = ($_POST['type'] == 'PAYEER_EUR') ? 'EUR' : 'USD';

if ($user_id == 0 || $amount <= 0) {
    die("Invalid user or amount");
}

$payeer = getPayeerSettings();
$merchant_id = $payeer['merchant_id'];
$secret_key = $payeer['secret_key'];
$commission_percent = floatval($payeer['commission']);
$bonus_percent = floatval($payeer['bonus']); // ✅ Bonus foizi

// ✅ Komissiya hisoblash
$commission_amount = $amount * ($commission_percent / 100);
$total_amount = $amount + $commission_amount; // foydalanuvchi to‘laydigan umumiy summa (komissiya qo‘shilgan)

// ✅ Bonus hisoblash
$bonus_amount = $amount * ($bonus_percent / 100);
$real_balance_amount = $amount + $bonus_amount; // balansga tushadigan umumiy miqdor

// ✅ Order va description
$date = time();
$order_id = uniqid(); // vaqtinchalik
$description_raw = "Deposit for user $user_id";
$description = base64_encode($description_raw);

// ✅ Sign yaratish
$sign = generatePayeerSign($merchant_id, $order_id, $total_amount, $currency, $description, $secret_key);

try {
	// ✅ Yangi to‘lovni bazaga yozish (bonus bilan emas, faqat asosiy miqdor)
	$stmt = $pdo->prepare('INSERT INTO deposits (DepositUserID, DepositVerification, DepositAmount, DepositType, DepositRefunded, DepositDate, DepositStatus, commission) VALUES (:user, "0", :amount, "Payeer", "No", :date, "Created", :commission)');
	$stmt->execute([
			':user' => $user_id,
			':amount' => $amount, 
			':date' => $date,
			':commission' => $commission_percent // Payeer komissiyasini saqlaymiz
	]);

	// ✅ Haqiqiy DepositID ni olish
	$stmt = $pdo->prepare('SELECT * FROM deposits WHERE DepositUserID = :user ORDER BY DepositID DESC LIMIT 1');
	$stmt->execute([':user' => $user_id]);
	$deposit = $stmt->fetch();

	$order_id = $deposit['DepositID']; // Endi real ID
	$sign = generatePayeerSign($merchant_id, $order_id, $total_amount, $currency, $description, $secret_key);

	$payeer_url = "https://payeer.com/merchant/?" .
			"m_shop=$merchant_id" .
			"&m_orderid={$order_id}" .
			"&m_amount=$total_amount" .
			"&m_curr=$currency" .
			"&m_desc=" . urlencode($description) .
			"&m_sign=$sign";

	header("Location: $payeer_url");
	exit();
} catch (Exception $e) {
	echo "Error processing payment: " . $e->getMessage();
	exit();
}