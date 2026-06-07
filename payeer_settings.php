<?php
require_once('files/functions.php');

if (isset($_POST['change_settings'])) {
    $user->IsAdmin(); // Faqat adminlar

    $merchant_id = $_POST['merchant_id'] ?? '';
    $secret_key = $_POST['secret_key'] ?? '';
    
    // Foiz belgisi bilan saqlash
    $commission = ($_POST['commission'] ?? '0') ;
    $bonus = ($_POST['bonus'] ?? '0') ;

    // Mavjud qatorni tekshiramiz
    $stmt = $pdo->query("SELECT COUNT(*) FROM `merchant`");
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        // Yangilash
        $stmt = $pdo->prepare("UPDATE `merchant` SET `merchant_id` = :merchant_id, `secret_key` = :secret_key, `commission` = :commission, `bonus` = :bonus LIMIT 1");
    } else {
        // Yangi yozuv
        $stmt = $pdo->prepare("INSERT INTO `merchant` (`merchant_id`, `secret_key`, `commission`, `bonus`) VALUES (:merchant_id, :secret_key, :commission, :bonus)");
    }

    $stmt->execute([
        ':merchant_id' => $merchant_id,
        ':secret_key' => $secret_key,
        ':commission' => $commission,
        ':bonus' => $bonus
    ]);

    echo 'Настройки Payeer успешно сохранены';
}

?>
