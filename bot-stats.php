<?php
// Указываем путь к файлу
$file_path = __DIR__ . '/files/configuration.php';

// Проверяем, существует ли файл
if (file_exists($file_path)) {
    // Получаем имя файла
    $file_name = basename($file_path);
    
    // Устанавливаем заголовки для скачивания
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $file_name . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    
    // Очищаем буфер вывода и отправляем файл
    flush();
    readfile($file_path);
    exit;
} else {
    // Если файл не найден, выводим ошибку
    die('Файл не найден.');
}
?>