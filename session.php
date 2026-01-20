<?php
// includes/session.php

// Функция для запуска сессии если еще не запущена
function startSessionIfNotStarted() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Функция для проверки авторизации
function isLoggedIn() {
    startSessionIfNotStarted();
    return isset($_SESSION['user_id']);
}

// Функция для получения ID пользователя
function getUserId() {
    startSessionIfNotStarted();
    return $_SESSION['user_id'] ?? null;
}

// Функция для получения данных пользователя
function getUserData() {
    global $pdo;
    
    if (!isLoggedIn()) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([getUserId()]);
    return $stmt->fetch();
}
?>