<?php
require_once('files/functions.php');

global $pdo;
global $orders;
global $layer;

$thirtyDaysAgo = time() - 2592000;

$stmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE OrderAPIID > 0 
    AND OrderDate >= :thirtyDaysAgo
    ORDER BY OrderID DESC
    LIMIT 50
");
$stmt->execute([':thirtyDaysAgo' => $thirtyDaysAgo]);
$ordersList = $stmt->fetchAll();

if (!$ordersList) exit;

foreach ($ordersList as $Order_) {

    $OrderID   = (int)$Order_['OrderID'];
    $userID    = (int)$Order_['OrderUserID'];
    $charge    = (float)$Order_['OrderCharge'];
    $quantity  = (int)$Order_['OrderQuantity'];
    $serviceID = (int)$Order_['OrderServiceID'];
    $orderLink = $Order_['OrderLink'];

    $apiResponseRaw = $orders->CheckOrder($Order_['OrderAPIID']);
    $resp = json_decode($apiResponseRaw);

    if (!is_object($resp) || !isset($resp->status)) {
        continue;
    }

    $apiStatus = $resp->status;
    $newStatus = ($apiStatus === 'Success' || $apiStatus === 'Completed') ? 'Completed' : $apiStatus;
    $newRemain = isset($resp->remains) ? (int)$resp->remains : (int)$Order_['OrderRemain'];

    if ($newStatus === 'Mistake') {

        $pdo->prepare("
            UPDATE orders 
            SET OrderStatus = 'Mistake'
            WHERE OrderID = ?
        ")->execute([$OrderID]);

        $serviceStmt = $pdo->prepare("SELECT ServiceAPI FROM services WHERE ServiceID = ?");
        $serviceStmt->execute([$serviceID]);
        $service = $serviceStmt->fetch();

        if ($service && !empty($service['ServiceAPI'])) {

            $url = str_replace('[QUANTITY]', $quantity, $service['ServiceAPI']);
            $url = str_replace('[LINK]', $orderLink, $url);

            $return = $layer->SendCurl($url);
            $respRetry = json_decode($return);

            if (isset($respRetry->order)) {
                $pdo->prepare("
                    UPDATE orders 
                    SET OrderAPIID = ?, OrderStatus = 'Pending'
                    WHERE OrderID = ?
                ")->execute([$respRetry->order, $OrderID]);
            }
        }

        usleep(300000);
        continue;
    }

    if (in_array($newStatus, ['Canceled', 'Refunded', 'Partial']) && $charge > 0) {

        $refundAmount = 0;

        if ($newStatus === 'Canceled' || $newStatus === 'Refunded') {
            $refundAmount = $charge;
        } elseif ($newStatus === 'Partial' && $newRemain > 0) {
            $refundAmount = ($charge / $quantity) * $newRemain;
        }

        if ($refundAmount > 0) {
            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE users SET UserBalance = UserBalance + ? WHERE UserID = ?")
                    ->execute([$refundAmount, $userID]);

                $pdo->prepare("
                    UPDATE orders 
                    SET OrderStatus = ?, OrderRemain = ?, OrderCharge = 0, OrderCompletedAt = NOW() 
                    WHERE OrderID = ?
                ")->execute([$newStatus, $newRemain, $OrderID]);

                $pdo->commit();
                continue;
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        }
    }

    if ($newStatus !== $Order_['OrderStatus'] || $newRemain !== (int)$Order_['OrderRemain']) {

        $sql = "UPDATE orders SET OrderStatus = ?, OrderRemain = ?";
        $params = [$newStatus, $newRemain];

        if ($newStatus === 'Completed' && empty($Order_['OrderCompletedAt'])) {
            $sql .= ", OrderCompletedAt = NOW()";
        }

        $sql .= " WHERE OrderID = ?";
        $params[] = $OrderID;

        $pdo->prepare($sql)->execute($params);
    }

    usleep(300000);
}
?>