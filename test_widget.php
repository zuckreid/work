<?php
$path = $_SERVER['DOCUMENT_ROOT'] . '/files/chatbot_widget.php';
echo file_exists($path) ? 'ФАЙЛ СУЩЕСТВУЕТ: '.$path : 'ФАЙЛ НЕ НАЙДЕН: '.$path;
?>