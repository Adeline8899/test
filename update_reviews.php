<?php
session_start();
require_once 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Для редактирования отзыва необходимо авторизоваться";
    header('Location: reviews.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user_id = $_SESSION['user_id'];
        $review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
        $review_text = isset($_POST['review']) ? htmlspecialchars(trim($_POST['review'])) : '';
        $region = isset($_POST['region']) ? htmlspecialchars(trim($_POST['region'])) : '';
        
        // Валидация
        if ($review_id <= 0) {
            $_SESSION['error'] = "Неверный идентификатор отзыва";
            header('Location: reviews.php');
            exit();
        }
        
        if (empty($review_text)) {
            $_SESSION['error'] = "Текст отзыва не может быть пустым";
            header('Location: reviews.php');
            exit();
        }
        
        // Проверяем роль пользователя
        $userStmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $userStmt->execute([$user_id]);
        $user = $userStmt->fetch();
        $is_admin = $user && ($user['role'] == 'admin' || $user['role'] == 'manager');
        
        // Проверяем, кому принадлежит отзыв
        $checkStmt = $pdo->prepare("SELECT user_id FROM reviews WHERE id = ?");
        $checkStmt->execute([$review_id]);
        $review = $checkStmt->fetch();
        
        if (!$review) {
            $_SESSION['error'] = "Отзыв не найден";
            header('Location: reviews.php');
            exit();
        }
        
        // Проверяем права доступа
        $review_user_id = $review['user_id'];
        $can_edit = $is_admin || ($user_id == $review_user_id);
        
        if (!$can_edit) {
            $_SESSION['error'] = "У вас нет прав для редактирования этого отзыва";
            header('Location: reviews.php');
            exit();
        }
        
        // Обновляем отзыв
        $stmt = $pdo->prepare("UPDATE reviews SET review_text = ?, region = ?, updated_at = NOW() WHERE id = ?");
        
        if ($stmt->execute([$review_text, $region, $review_id])) {
            $_SESSION['success'] = "Отзыв успешно обновлен!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении отзыва";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Ошибка базы данных: " . $e->getMessage();
        error_log("Ошибка обновления отзыва: " . $e->getMessage());
    }
} 

header('Location: reviews.php');
exit();
?>