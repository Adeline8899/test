<?php
session_start();
require_once 'includes/database.php';

// Проверяем авторизацию и права администратора
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Проверяем, является ли пользователь администратором
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || ($user['role'] != 'admin' && $user['role'] != 'manager')) {
    $_SESSION['error'] = "У вас нет прав для блокировки пользователей";
    header('Location: reviews.php');
    exit();
}

// Проверяем POST запрос
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $reason = isset($_POST['reason']) ? htmlspecialchars(trim($_POST['reason'])) : '';
    
    if ($user_id <= 0) {
        $_SESSION['error'] = "Неверный ID пользователя";
        header('Location: reviews.php');
        exit();
    }
    
    try {
        // Проверяем, что пользователь существует
        $checkStmt = $pdo->prepare("SELECT id, username, full_name FROM users WHERE id = ?");
        $checkStmt->execute([$user_id]);
        $targetUser = $checkStmt->fetch();
        
        if (!$targetUser) {
            $_SESSION['error'] = "Пользователь не найден";
            header('Location: reviews.php');
            exit();
        }
        
        // Нельзя заблокировать администратора
        $roleStmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $roleStmt->execute([$user_id]);
        $targetRole = $roleStmt->fetchColumn();
        
        if ($targetRole == 'admin') {
            $_SESSION['error'] = "Нельзя заблокировать администратора";
            header('Location: reviews.php');
            exit();
        }
        
        // Создаем таблицу для заблокированных пользователей, если её нет
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS blocked_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                blocked_by INT NOT NULL,
                reason TEXT,
                blocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (blocked_by) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        
        // Блокируем пользователя
        $blockStmt = $pdo->prepare("INSERT INTO blocked_users (user_id, blocked_by, reason) VALUES (?, ?, ?)");
        $blockStmt->execute([$user_id, $_SESSION['user_id'], $reason]);
        
        // Обновляем роль пользователя на "blocked" или добавляем поле is_blocked
        // Способ 1: Использовать поле is_blocked (добавить в таблицу users)
        // Способ 2: Использовать отдельную таблицу blocked_users (уже создана)
        
        $_SESSION['success'] = "Пользователь " . ($targetUser['full_name'] ?: $targetUser['username']) . " успешно заблокирован";
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Ошибка базы данных: " . $e->getMessage();
        error_log("Ошибка блокировки пользователя: " . $e->getMessage());
    }
    
    header('Location: reviews.php');
    exit();
} else {
    header('Location: reviews.php');
    exit();
}
?>