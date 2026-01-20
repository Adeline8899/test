<?php
// Включаем буферизацию, чтобы header() сработал в любом случае
ob_start();

// Подключаем сессию
require_once 'includes/session.php';

// Проверяем, запущена ли сессия, если нет - запускаем
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Сохраняем имя для прощального сообщения
$user_name = 'Пользователь';
if (isset($_SESSION['user'])) {
    $user_name = $_SESSION['user']['full_name'] ?? $_SESSION['user']['username'] ?? 'Пользователь';
}

// 2. Полностью очищаем массив сессии
$_SESSION = array();

// 3. Удаляем сессионную куку в браузере
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Уничтожаем сессию на сервере
session_destroy();

// 5. Удаляем куку "Запомнить меня"
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}

// 6. Устанавливаем куку с сообщением на 5 секунд
setcookie('logout_message', "До свидания, " . $user_name, time() + 5, '/');

// 7. Перенаправляем на главную
header("Location: index.php?logout=success");
exit();
?>