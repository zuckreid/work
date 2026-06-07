<?php
$BOT_TOKEN = '7952774722:AAFaiMjCGbdUswPjBd0ISVFQ-eOBb7w9yNg';
$SITE_URL  = 'wi-sy.com';

require_once 'files/functions.php';

global $pdo;

$u = json_decode(file_get_contents('php://input'), true);
if (!isset($u['message'])) exit;

$cid  = $u['message']['chat']['id'];
$text = trim($u['message']['text'] ?? '');

/* 24‑hour limit for this Telegram */
$stm = $pdo->prepare('SELECT 1 FROM users_bonus WHERE chat_id = :cid AND bonus_time >= (NOW() - INTERVAL 24 HOUR)');
$stm->execute([':cid' => $cid]);
if ($stm->fetch()) {
    send($cid, 'Код не найден или уже использован.');
    exit;
}

if ($text === '/start') { send($cid, 'Введите проверочный код с сайта!'); exit; }

/* find unused code */
$stm = $pdo->prepare('SELECT * FROM users_bonus WHERE code = :c AND bonus_time IS NULL');
$stm->execute([':c' => $text]);
$b = $stm->fetch(PDO::FETCH_ASSOC);
if (!$b) { send($cid, 'Код не найден или уже использован.'); exit; }

$pdo->beginTransaction();
$pdo->prepare('UPDATE users SET UserBalance = UserBalance + :amt WHERE UserID = :uid')
    ->execute([':amt' => $b['amount'], ':uid' => $b['id_user']]);
$pdo->prepare('UPDATE users_bonus SET bonus_time = NOW(), chat_id = :cid WHERE id = :id')
    ->execute([':cid' => $cid, ':id' => $b['id']]);
$pdo->commit();

send($cid, 'Бонус получен! Вернитесь на ' . $SITE_URL . ' и обновите страницу');

function send($chatId, $msg) {
    global $BOT_TOKEN;
    file_get_contents('https://api.telegram.org/bot' . $BOT_TOKEN . '/sendMessage?' . http_build_query(['chat_id' => $chatId, 'text' => $msg]));
}
