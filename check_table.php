<?php
require_once 'includes/database.php';

try {
    // Проверяем структуру таблицы reviews
    $stmt = $pdo->query("DESCRIBE reviews");
    $columns = $stmt->fetchAll();
    
    echo "<h2>Структура таблицы reviews:</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Проверяем данные
    echo "<h2>Данные в таблице reviews:</h2>";
    $stmt = $pdo->query("SELECT * FROM reviews");
    $reviews = $stmt->fetchAll();
    
    if (empty($reviews)) {
        echo "Таблица пуста";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>User ID</th><th>Organization</th><th>Review Text</th><th>Date</th></tr>";
        foreach ($reviews as $review) {
            echo "<tr>";
            echo "<td>" . $review['id'] . "</td>";
            echo "<td>" . $review['user_id'] . "</td>";
            echo "<td>" . $review['organization'] . "</td>";
            echo "<td>" . substr($review['review_text'], 0, 50) . "...</td>";
            echo "<td>" . $review['review_date'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>