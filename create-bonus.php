<?php
header('Content-Type: application/json');
require_once 'files/functions.php';
require_once __DIR__ . '/autoload.php';

global $pdo, $user, $UserID;               // гарантируем доступность

const BOT_NAME = 'wisybonus';
const BOT_URL  = 'https://t.me/wisybonus_bot';

/* helpers */
function genDigits(PDO $pdo, int $len = 6): string {
    $chars = '0123456789';
    do {
        $code = '';
        for ($i = 0; $i < $len; $i++) {
            $code .= $chars[random_int(0, 9)];
        }
        $stmt = $pdo->prepare('SELECT 1 FROM users_bonus WHERE code = ?');
        $stmt->execute([$code]);
    } while ($stmt->fetch());
    return $code;
}

function bonusHtml(string $amount, string $code): string {
    return "<span>Ваш бонус на сегодня: {$amount} $<br>Введите код <span style=\"font-weight:bold;\">{$code}</span> в телеграм‑боте <a href=\"" . BOT_URL . "\" target=\"_blank\">@" . BOT_NAME . "_bot</a></span><div class=\"text-center\" style=\"margin-top:10px\"><a href=\"tg://resolve?domain=" . BOT_NAME . "_bot\" class=\"btn btn-default btn-sm\"><i class=\"fab fa-telegram-plane\"></i> Перейти в бот</a></div>";
}

try {
    /* user id */
    $uid = isset($user) && method_exists($user, 'UserID') ? $user->UserID() : ($UserID ?? null);
    if (!$uid) {
        throw new RuntimeException('User ID not found');
    }

    /* recaptcha */
    if (empty($_POST['g-recaptcha-response'])) {
        throw new RuntimeException('Captcha required');
    }

    /* 24‑hour limit */
    $stmt = $pdo->prepare('SELECT 1 FROM users_bonus WHERE id_user = :uid AND bonus_time >= (NOW() - INTERVAL 24 HOUR)');
    $stmt->execute([':uid' => $uid]);
    if ($stmt->fetch()) {
        echo json_encode(['msg' => 'Вы уже получали бонус сегодня, приходите завтра']);
        exit;
    }

    /* existing code not yet used */
    $stmt = $pdo->prepare('SELECT amount, code FROM users_bonus WHERE id_user = :uid AND bonus_time IS NULL');
    $stmt->execute([':uid' => $uid]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode(['result' => 'ok', 'msg' => bonusHtml($row['amount'], $row['code'])]);
        exit;
    }

    /* new bonus */
    $amount = number_format(random_int(1, 4) / 100, 2, '.', '');
    $code   = genDigits($pdo);
    $stmt   = $pdo->prepare('INSERT INTO users_bonus (id_user, amount, code) VALUES (:uid, :amt, :code)');
    $stmt->execute([':uid' => $uid, ':amt' => $amount, ':code' => $code]);

    echo json_encode(['result' => 'ok', 'msg' => bonusHtml($amount, $code)]);

} catch (Throwable $e) {
    echo json_encode(['result' => 'error', 'msg' => 'Ошибка: ' . $e->getMessage()]);
}
