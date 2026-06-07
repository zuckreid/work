<?php

require_once('../../../files/functions.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Подключение к базе
$pdo = new PDO(
    "mysql:host=" . hostname . ";dbname=" . database . ";charset=utf8",
    username,
    password,
    array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
);

// DataTables параметры
$draw   = isset($_GET['draw']) ? intval($_GET['draw']) : 0;
$start  = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;

// Сортировка
$orderColumnIndex = $_GET['order'][0]['column'] ?? 0;
$orderDirection = $_GET['order'][0]['dir'] ?? 'asc';

$columns = ['rd.id', 'u.UserName', 'rd.sum', 'rd.date']; // Порядок должен совпадать с порядком колонок в DataTables
$orderBy = $columns[$orderColumnIndex] . ' ' . strtoupper($orderDirection);

// SQL с сортировкой
$sql = "
    SELECT
        rd.id,
        u.UserName AS username,
        rd.sum,
        rd.date
    FROM refer_deduction rd
    LEFT JOIN referrs r ON rd.refer = r.ReferrID
    LEFT JOIN users u ON r.ReferrUserID = u.UserID
    ORDER BY $orderBy
    LIMIT :start, :length
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':length', $length, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Общее количество строк
$total = $pdo->query("SELECT COUNT(*) FROM refer_deduction")->fetchColumn();

// Форматирование
$data = array_map(function ($row) {
    return [
        $row['id'],
        $row['username'] ?? '—',
        '$' . number_format($row['sum'], 2),
        $row['date'] ? date('d.m.Y H:i', $row['date']) : '—'
    ];
}, $rows);

// JSON-ответ
header('Content-Type: application/json');
echo json_encode([
    'draw' => $draw,
    'recordsTotal' => intval($total),
    'recordsFiltered' => intval($total),
    'data' => $data
]);
