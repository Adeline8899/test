<?php
$files = [
    'index.php',
    'login.php',
    'register.php',
    'account.php',
    'reviews.php',
    'add_review.php',
    'update_review.php',
    'delete_review.php',
    'send_message.php',
    'logout.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Заменяем session_start() на require_once 'includes/session.php'
        // но только если нет уже include 'includes/header.php'
        if (strpos($content, 'session_start();') !== false && 
            strpos($content, 'includes/header.php') === false) {
            $content = str_replace('session_start();', "require_once 'includes/session.php';", $content);
            file_put_contents($file, $content);
            echo "Исправлен файл: $file<br>";
        } elseif (strpos($content, 'session_start();') !== false && 
                 strpos($content, 'includes/header.php') !== false) {
            // Если есть header.php, просто удаляем session_start()
            $content = str_replace("session_start();\n", '', $content);
            $content = str_replace("session_start();", '', $content);
            file_put_contents($file, $content);
            echo "Удален session_start() из файла: $file<br>";
        }
    }
}

echo "Исправление завершено!";
?>