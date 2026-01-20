<?php
session_start();
require_once 'includes/database.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Для добавления отзыва необходимо авторизоваться";
    header('Location: reviews.php');
    exit();
}

// Проверяем, была ли отправлена форма
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Неверный метод запроса";
    header('Location: reviews.php');
    exit();
}

try {
    // Получаем данные пользователя из сессии
    $user_id = $_SESSION['user_id'];
    
    // Получаем данные из формы
    $review_text = isset($_POST['review']) ? htmlspecialchars(trim($_POST['review'])) : '';
    $region = isset($_POST['region']) ? htmlspecialchars(trim($_POST['region'])) : '';
    
    // Получаем информацию о пользователе из базы данных
    $user_stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
    $user_stmt->execute([$user_id]);
    $user = $user_stmt->fetch();
    
    $display_name = $user['full_name'] ?? 'Анонимный пользователь';
    
    // Валидация
    if (empty($review_text)) {
        $_SESSION['error'] = "Текст отзыва не может быть пустым";
        header('Location: reviews.php');
        exit();
    }
    
    if (strlen($review_text) < 10) {
        $_SESSION['error'] = "Отзыв слишком короткий (минимум 10 символов)";
        header('Location: reviews.php');
        exit();
    }
    
    // Добавляем отзыв в базу данных с user_id
    $stmt = $pdo->prepare("
        INSERT INTO reviews (user_id, display_name, review_text, region, review_date, created_at) 
        VALUES (?, ?, ?, ?, CURDATE(), NOW())
    ");
    
    $result = $stmt->execute([$user_id, $display_name, $review_text, $region]);
    
    if ($result && $stmt->rowCount() > 0) {
        $_SESSION['success'] = "Ваш отзыв успешно добавлен!";
    } else {
        $_SESSION['error'] = "Ошибка при добавлении отзыва";
    }
    
} catch (PDOException $e) {
    error_log("Ошибка добавления отзыва: " . $e->getMessage());
    $_SESSION['error'] = "Произошла ошибка при добавлении отзыва. Попробуйте позже.";
}

// Перенаправляем обратно на страницу отзывов
header('Location: reviews.php');
exit();
?>