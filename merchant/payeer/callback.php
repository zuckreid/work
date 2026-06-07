<?php
session_start();
require_once(__DIR__ . '/../../files/functions.php');

$user_id = $_SESSION['auth'] ?? 0;
if ($user_id == 0) {
    die("Unauthorized access");
}

global $pdo;
$stmt = $pdo->prepare("SELECT * FROM deposits WHERE DepositUserID = :user AND DepositType = 'Payeer' ORDER BY DepositID DESC LIMIT 10");
$stmt->execute([':user' => $user_id]);
$deposits = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Status</title>
</head>
<body>
    <h2>Your Recent Deposits</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Type</th>
            <th>Date</th>
        </tr>
        <?php foreach ($deposits as $deposit): ?>
        <tr>
            <td><?= htmlspecialchars($deposit['DepositID']) ?></td>
            <td><?= htmlspecialchars($deposit['DepositAmount']) ?></td>
            <td><?= htmlspecialchars($deposit['DepositStatus']) ?></td>
            <td><?= htmlspecialchars($deposit['DepositType']) ?></td>
            <td><?= date('Y-m-d H:i:s', $deposit['DepositDate']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
