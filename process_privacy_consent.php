<?php
// process_privacy_consent.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получение данных из формы
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $news_consent = isset($_POST['news_consent']) ? 1 : 0;
    $privacy_consent = isset($_POST['privacy_consent']) ? 1 : 0;
    
    // Валидация
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Имя обязательно для заполнения';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный адрес электронной почты';
    }
    
    if (!$privacy_consent) {
        $errors[] = 'Необходимо согласие с политикой конфиденциальности';
    }
    
    if (empty($errors)) {
        // Здесь должен быть код для сохранения в базу данных
        // Например:
        // $stmt = $pdo->prepare("INSERT INTO privacy_consents (name, email, news_consent, privacy_consent, created_at) VALUES (?, ?, ?, ?, NOW())");
        // $stmt->execute([$name, $email, $news_consent, $privacy_consent]);
        
        // Отправка email-подтверждения
        $to = $email;
        $subject = 'Подтверждение согласия на обработку персональных данных';
        $message = "Уважаемый(ая) $name,\n\n";
        $message .= "Благодарим вас за предоставление согласия на обработку ваших персональных данных.\n\n";
        $message .= "Дата согласия: " . date('d.m.Y H:i:s') . "\n";
        $message .= "Согласие на рассылку: " . ($news_consent ? 'Да' : 'Нет') . "\n\n";
        $message .= "С уважением,\n";
        $message .= "Команда МехТехСервис Кокшетау\n";
        $message .= "https://mechtehservis.kz\n";
        
        $headers = "From: privacy@mechtehservis.kz\r\n";
        $headers .= "Reply-To: privacy@mechtehservis.kz\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
        
        // mail($to, $subject, $message, $headers);
        
        // Сохранение в сессии
        $_SESSION['privacy_consent'] = true;
        $_SESSION['privacy_consent_date'] = date('d.m.Y');
        $_SESSION['user_email'] = $email;
        
        // Редирект или вывод сообщения
        // header('Location: privacy.php?success=1');
        // exit();
        
        // Для AJAX запроса
        echo json_encode([
            'success' => true,
            'message' => 'Согласие успешно отправлено! Проверьте вашу почту.'
        ]);
    } else {
        // Для AJAX запроса
        echo json_encode([
            'success' => false,
            'message' => implode(', ', $errors)
        ]);
    }
} else {
    header('Location: privacy.php');
    exit();
}
?>