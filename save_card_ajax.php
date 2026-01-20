<?php
session_start();
include 'includes/db_connect.php'; // Проверь путь к БД!

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // В твоем коде в cart.php используется заглушка 1 или session_id
    $uid = $_SESSION['user_id'] ?? 1; 
    
    $number = $_POST['card_number'] ?? '';
    $expiry = $_POST['expiry'] ?? '';

    if (!empty($number) && !empty($expiry)) {
        try {
            // Маскируем номер перед сохранением (для безопасности)
            $clean = str_replace(' ', '', $number);
            $masked = substr($clean, 0, 4) . ' **** **** ' . substr($clean, -4);

            $sql = "INSERT INTO user_cards (user_id, card_number_masked, expiry_date) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$uid, $masked, $expiry]);

            echo json_encode(['status' => 'success']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'empty_fields']);
    }
}