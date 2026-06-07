<?php

require_once('../files/functions.php');

// Поддержка JSON POST-запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $json_input = json_decode(file_get_contents('php://input'), true);
    if (is_array($json_input)) {
        $_REQUEST = array_merge($_REQUEST, $json_input);
    }
}

header('Content-Type: application/json');

// Проверка API-ключа
if (!isset($_REQUEST['key']) || !ctype_alnum($_REQUEST['key'])) {
    echo json_encode(['Error' => 'Invalid API usage.']);
    exit();
}

// Получение пользователя
$stmt = $pdo->prepare('SELECT UserID, UserAPI, UserName, UserBalance FROM users WHERE UserAPI = :UserAPI');
$stmt->execute([':UserAPI' => $_REQUEST['key']]);

if ($stmt->rowCount() != 1) {
    echo json_encode(['Error' => 'Invalid API key.']);
    exit();
}

$user = $stmt->fetch();

// Проверка действия
if (!isset($_REQUEST['action'])) {
    echo json_encode(['Error' => 'Action parameter is required.']);
    exit();
}

// Обработка действий
switch ($_REQUEST['action']) {
    case 'balance':
        echo json_encode(['balance' => $user['UserBalance']]);
        break;

    case 'services':
        handleServicesAction($pdo);
        break;

    case 'create':
    case 'add':
        handleCreateAction($user, $pdo, $orders, $layer);
        break;

    case 'status':
        if (isset($_REQUEST['orders'])) {
            handleMultipleStatusAction($user, $pdo, $orders);
        } else {
            handleStatusAction($pdo, $orders);
        }
        break;

    case 'refill':
        handleRefillAction($user, $pdo, $layer);
        break;

    case 'cancel':
        handleCancelAction($user, $pdo, $layer);
        break;

    default:
        echo json_encode(['Error' => 'Invalid action.']);
}

exit();

// Функция для получения списка услуг
function handleServicesAction($pdo) {
    $sql = "SELECT
        s.ServiceID as service,
        s.ServiceName as name,
        s.ServiceDescription as description,
        c.CategoryName as category,
        s.ServiceType as type,
        s.ServicePrice as rate,
        s.ServiceMinQuantity as min,
        s.ServiceMaxQuantity as max,
        s.Refill as refill,
        s.Cancel as cancel
    FROM services s
    LEFT JOIN categories c ON s.ServiceCategoryID = c.CategoryID
    WHERE s.ServiceActive = 'yes'
    ORDER BY s.ServiceID ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $services = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $services[] = [
            'id' => (int)$row['service'],
            'name' => strip_tags($row['name']),
            'description' => strip_tags($row['description']),
            'category' => $row['category'],
            'type' => $row['type'],
            'cost' => (float)$row['rate'],
            'min' => (int)$row['min'],
            'max' => (int)$row['max'],
            'refill' => $row['refill'] == '1',
            'cancel' => $row['cancel'] == '1'
        ];
    }

    echo json_encode($services, JSON_UNESCAPED_UNICODE);
}

// Функция создания заказа
function handleCreateAction($user, $pdo, $orders, $layer) {
    if ($user['UserName'] == 'demo') {
        echo json_encode(['Error' => 'Demo account is not allowed to place orders by API.']);
        return;
    }

    // Проверка параметров
    if (!isset($_REQUEST['service']) || !ctype_digit($_REQUEST['service'])) {
        echo json_encode(['Error' => 'Invalid service ID.']);
        return;
    }

    if (!isset($_REQUEST['link'])) {
        echo json_encode(['Error' => 'Invalid link.']);
        return;
    }

    if (!isset($_REQUEST['quantity']) || !ctype_digit($_REQUEST['quantity'])) {
        echo json_encode(['Error' => 'Invalid quantity.']);
        return;
    }

    $service_id = $_REQUEST['service'];
    $link = str_replace(' ', '+', trim($_REQUEST['link']));
    $quantity = $_REQUEST['quantity'];

    // Получение информации об услуге
    $stmt = $pdo->prepare('SELECT * FROM services WHERE ServiceID = :ServiceID');
    $stmt->execute([':ServiceID' => $service_id]);

    if ($stmt->rowCount() != 1) {
        echo json_encode(['Error' => 'Service does not exist.']);
        return;
    }

    $service = $stmt->fetch();
    $charge = $orders->GetPrice($service_id, $quantity);

    // Проверки
    if ($user['UserBalance'] < $charge) {
        echo json_encode(['Error' => 'Not enough balance']);
        return;
    }

    if ($quantity < $service['ServiceMinQuantity'] || $quantity > $service['ServiceMaxQuantity']) {
        echo json_encode(['Error' => 'Quantity is lower or bigger than the default.']);
        return;
    }

    // Отправка заказа поставщику
    $order_id = 0;
    if (!empty($service['ServiceAPI'])) {
        $URL = str_replace(['[QUANTITY]', '[LINK]'], [$quantity, urlencode($link)], $service['ServiceAPI']);
        $return = $layer->SendCurl($URL);
        $resp = json_decode($return);

        if (isset($resp) && property_exists($resp, 'order')) {
            $order_id = $resp->order;
        }
    }

    // Сохранение заказа
    $stmt = $pdo->prepare('INSERT INTO orders (OrderServiceID, OrderUserID, OrderQuantity, OrderLink, OrderCharge, OrderAPIID, OrderDate, OrderType, OrderStatus)
        VALUES (:ServiceID, :UserID, :Quantity, :Link, :Charge, :APIID, :Date, :Type, :Status)');

    $status = $order_id > 0 ? 'Pending' : 'Mistake';

    $stmt->execute([
        ':ServiceID' => $service_id,
        ':UserID' => $user['UserID'],
        ':Quantity' => $quantity,
        ':Link' => $link,
        ':Charge' => $charge,
        ':APIID' => $order_id,
        ':Date' => time(),
        ':Type' => 'API',
        ':Status' => $status
    ]);

    $new_order_id = $pdo->lastInsertId();

    // Обновление баланса
    $new_balance = $user['UserBalance'] - $charge;
    $pdo->prepare('UPDATE users SET UserBalance = :Balance WHERE UserID = :UserID')
        ->execute([':Balance' => $new_balance, ':UserID' => $user['UserID']]);

    echo json_encode(['order' => $new_order_id]);
}

// Функция получения статуса одного заказа
function handleStatusAction($pdo, $orders) {
    if (!isset($_REQUEST['order']) || !ctype_digit($_REQUEST['order'])) {
        echo json_encode(['Error' => 'Invalid order ID.']);
        return;
    }

    $order_id = (int)$_REQUEST['order'];

    $stmt = $pdo->prepare('SELECT * FROM orders WHERE OrderID = :OrderID');
    $stmt->execute([':OrderID' => $order_id]);

    if ($stmt->rowCount() != 1) {
        echo json_encode(['Error' => 'Invalid order ID.']);
        return;
    }

    $order = $stmt->fetch();

    $response = [
        'status' => $order['OrderStatus'],
        'link' => $order['OrderLink'],
        'quantity' => (string)$order['OrderQuantity'],
        'start_count' => (string)$orders->CheckOrderStartCount($order['OrderID']),
        'remains' => (string)$orders->CheckOrderRemains($order['OrderID']),
        'charge' => (string)$order['OrderCharge']
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

// Функция получения статусов множества заказов
function handleMultipleStatusAction($user, $pdo, $orders) {
    $orders_param = trim($_REQUEST['orders']);
    if ($orders_param === '') {
        echo json_encode(['Error' => 'Orders parameter is empty.']);
        return;
    }

    // Разбиваем по запятой, максимум 100 ID
    $order_ids = array_filter(array_map('trim', explode(',', $orders_param)), function($id) {
        return $id !== '';
    });

    if (count($order_ids) > 100) {
        echo json_encode(['Error' => 'Too many order IDs. Max 100 allowed.']);
        return;
    }

    $result = [];

    // Фильтруем только цифровые ID
    $filtered_ids = [];
    foreach ($order_ids as $id) {
        if (ctype_digit($id)) {
            $filtered_ids[] = (int)$id;
        } else {
            $result[$id] = ['error' => 'Incorrect order ID'];
        }
    }

    if (count($filtered_ids) > 0) {
        $in_query = implode(',', array_fill(0, count($filtered_ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE OrderID IN ($in_query) AND OrderUserID = ?");
        $params = array_merge($filtered_ids, [$user['UserID']]);
        $stmt->execute($params);

        $orders_found = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders_found[$row['OrderID']] = $row;
        }

        foreach ($filtered_ids as $oid) {
            if (!isset($orders_found[$oid])) {
                $result[(string)$oid] = ['error' => 'Incorrect order ID'];
                continue;
            }

            $order = $orders_found[$oid];
            $result[(string)$oid] = [
                'charge' => (string)$order['OrderCharge'],
                'start_count' => (string)$orders->CheckOrderStartCount($order['OrderID']),
                'status' => $order['OrderStatus'],
                'remains' => (string)$orders->CheckOrderRemains($order['OrderID']),
                'currency' => 'USD'
            ];
        }
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function handleRefillAction($user, $pdo, $layer) {
    if (!isset($_REQUEST['order']) || !ctype_digit($_REQUEST['order'])) {
        echo json_encode(['Error' => 'Invalid order ID.']);
        exit;
    }

    $order_id = (int)$_REQUEST['order'];

    // Получаем заказ и сервис
    $stmt = $pdo->prepare('SELECT o.*, s.ServiceAPI, s.Refill
                           FROM orders o
                           JOIN services s ON o.OrderServiceID = s.ServiceID
                           WHERE o.OrderID = :OrderID AND o.OrderUserID = :UserID');
    $stmt->execute([':OrderID' => $order_id, ':UserID' => $user['UserID']]);

    if ($stmt->rowCount() != 1) {
        echo json_encode(['Error' => 'Order not found or access denied.']);
        exit;
    }

    $order = $stmt->fetch();

    if ($order['Refill'] != '1') {
        echo json_encode(['Error' => 'Refill is not available for this service.']);
        exit;
    }

    if (!in_array($order['OrderStatus'], ['Completed', 'Partial'])) {
        echo json_encode(['Error' => 'Refill is available only for completed or partial orders.']);
        exit;
    }

    if (!empty($order['ServiceAPI']) && !empty($order['OrderAPIID'])) {
        $serviceAPI = $order['ServiceAPI'];
        $baseURL = strtok($serviceAPI, '?');

        // Извлекаем ключ из API-URL
        preg_match('/[?&]key=([^&]+)/', $serviceAPI, $matches);
        $apiKey = isset($matches[1]) ? $matches[1] : '';

        if (empty($apiKey)) {
            echo json_encode(['Error' => 'API key not found in service configuration']);
            exit;
        }

        $refillURL = $baseURL . '?key=' . $apiKey . '&action=refill&order=' . $order['OrderAPIID'];
        $response = $layer->SendCurl($refillURL);
        $resp = json_decode($response, true);

        if (is_array($resp)) {
            if (isset($resp['refill']) && is_numeric($resp['refill'])) {
                echo json_encode(['status' => 'ok']);
                exit;
            } elseif (isset($resp['status']) && strtolower($resp['status']) === 'ok') {
                echo json_encode(['status' => 'ok']);
                exit;
            } else {
                echo json_encode(['Error' => 'Refill request failed', 'response' => $resp]);
                exit;
            }
        } else {
            echo json_encode(['Error' => 'Invalid response from provider', 'raw' => $response]);
            exit;
        }
    } else {
        echo json_encode(['Error' => 'Cannot process refill - missing API data']);
        exit;
    }
}

// Функция отмены заказа
function handleCancelAction($user, $pdo, $layer) {
    if (!isset($_REQUEST['order']) || !ctype_digit($_REQUEST['order'])) {
        echo json_encode(['Error' => 'Invalid order ID.']);
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM orders WHERE OrderID = :OrderID AND OrderUserID = :UserID');
    $stmt->execute([':OrderID' => $_REQUEST['order'], ':UserID' => $user['UserID']]);

    if ($stmt->rowCount() != 1) {
        echo json_encode(['Error' => 'Order not found or access denied.']);
        return;
    }

    $order = $stmt->fetch();

    // Возврат средств
    $new_balance = $user['UserBalance'] + $order['OrderCharge'];
    $pdo->prepare('UPDATE users SET UserBalance = :Balance WHERE UserID = :UserID')
        ->execute([':Balance' => $new_balance, ':UserID' => $user['UserID']]);

    // Обновление статуса
    $pdo->prepare('UPDATE orders SET OrderStatus = "Canceled" WHERE OrderID = :OrderID')
        ->execute([':OrderID' => $_REQUEST['order']]);

    // Отмена у поставщика
    if (!empty($order['OrderAPIID'])) {
        $stmt = $pdo->prepare('SELECT ServiceAPI FROM services WHERE ServiceID = :ServiceID');
        $stmt->execute([':ServiceID' => $order['OrderServiceID']]);

        if ($stmt->rowCount() == 1) {
            $service = $stmt->fetch();
            if (!empty($service['ServiceAPI'])) {
                $cancelURL = str_replace(
                    ['[ACTION]', '[ORDER]'],
                    ['cancel', $order['OrderAPIID']],
                    $service['ServiceAPI']
                );
                $layer->SendCurl($cancelURL);
            }
        }
    }

    echo json_encode(['id' => $_REQUEST['order'], 'cancel' => 'ok']);
}