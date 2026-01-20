<?php
// includes/functions.php

function checkAuth() {
    session_start();
    
    // Проверяем сессию
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    
    // Проверяем куки "запомнить меня"
    if (isset($_COOKIE['user_id']) && isset($_COOKIE['user_hash'])) {
        require_once 'database.php';
        global $pdo;
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_COOKIE['user_id']]);
        $user = $stmt->fetch();
        
        if ($user && hash('sha256', $user['password']) === $_COOKIE['user_hash']) {
            // Восстанавливаем сессию из куки
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'] ?? $user['username'];
            $_SESSION['user_type'] = $user['user_type'] ?? 'physical';
            $_SESSION['user_role'] = $user['role'] ?? 'user';
            
            return $user['id'];
        }
    }
    
    // Сохраняем текущую страницу для редиректа после входа
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // Перенаправляем на страницу входа
    header('Location: login.php');
    exit();
}

function requireAuth() {
    return checkAuth();
}

function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_id']);
}
?>