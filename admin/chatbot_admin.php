<?php
session_start();
require_once('../files/functions.php');
$user = new User();
$user->IsAdmin();

// Добавление вопроса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $question = trim($_POST['question']);
        $answer = trim($_POST['answer']);
        if ($question && $answer) {
            $stmt = $pdo->prepare("INSERT INTO chatbot_datasets (question, answer, language_locale) VALUES (:q, :a, 'uk-UA')");
            $stmt->execute([':q' => $question, ':a' => $answer]);
        }
    }
    if ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM chatbot_datasets WHERE id = :id")->execute([':id' => $id]);
    }
    header('Location: chatbot_admin.php');
    exit;
}

$rows = $pdo->query("SELECT * FROM chatbot_datasets ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Chatbot Admin</title>
    <link rel="stylesheet" href="/theme/css/bootstrap.min.css">
    <style>
        body { background: #1a1a2e; color: #eee; padding: 30px; }
        .card { background: #2a2a4a; border: none; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        input, textarea { background: #1a1a2e !important; color: white !important; border-color: #25aae1 !important; }
        .btn-primary { background: #25aae1; border: none; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #2a2a4a; text-align: left; }
        th { color: #25aae1; }
    </style>
</head>
<body>
<h3>🤖 Chatbot — База знань</h3>

<div class="card">
    <h5>Додати питання</h5>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-group mb-2">
            <input type="text" name="question" class="form-control" placeholder="Питання (українською)" required>
        </div>
        <div class="form-group mb-2">
            <textarea name="answer" class="form-control" placeholder="Відповідь" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Додати</button>
    </form>
</div>

<div class="card">
    <h5>Питання та відповіді (<?= count($rows) ?>)</h5>
    <table>
        <tr><th>#</th><th>Питання</th><th>Відповідь</th><th>Дія</th></tr>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['question']) ?></td>
            <td><?= htmlspecialchars($row['answer']) ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Видалити?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>