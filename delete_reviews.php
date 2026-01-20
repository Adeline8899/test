<?php
session_start();
require_once 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Для удаления отзыва необходимо авторизоваться";
    header('Location: reviews.php');
    exit();
}

$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($review_id <= 0) {
    $_SESSION['error'] = "Неверный идентификатор отзыва";
    header('Location: reviews.php');
    exit();
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Проверяем роль пользователя
    $userStmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $userStmt->execute([$user_id]);
    $user = $userStmt->fetch();
    $is_admin = $user && ($user['role'] == 'admin' || $user['role'] == 'manager');
    
    // Проверяем, кому принадлежит отзыв
    $checkStmt = $pdo->prepare("SELECT user_id, display_name FROM reviews WHERE id = ?");
    $checkStmt->execute([$review_id]);
    $review = $checkStmt->fetch();
    
    if (!$review) {
        $_SESSION['error'] = "Отзыв не найден";
        header('Location: reviews.php');
        exit();
    }
    
    // Проверяем права доступа
    $review_user_id = $review['user_id'];
    $can_delete = $is_admin || ($user_id == $review_user_id);
    
    if (!$can_delete) {
        $_SESSION['error'] = "У вас нет прав для удаления этого отзыва";
        header('Location: reviews.php');
        exit();
    }
    
    // Удаляем отзыв
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    
    if ($stmt->execute([$review_id])) {
        $_SESSION['success'] = "Отзыв успешно удален!";
    } else {
        $_SESSION['error'] = "Ошибка при удалении отзыва";
    }
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Ошибка базы данных: " . $e->getMessage();
    error_log("Ошибка удаления отзыва: " . $e->getMessage());
}

header('Location: reviews.php');
exit();
?>