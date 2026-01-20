<?php
// includes/auth_functions.php - функции для авторизации и регистрации

function registerPhysicalUser($data, $pdo) {
    try {
        // Проверяем, существует ли email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            return "Пользователь с таким email уже существует";
        }
        
        // Проверяем username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$data['username']]);
        if ($stmt->fetch()) {
            return "Такой логин уже занят";
        }
        
        // Создаем полное имя
        $fullName = $data['first_name'] . ' ' . $data['last_name'];
        
        // Хэшируем пароль
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Вставляем нового пользователя
        $stmt = $pdo->prepare("
            INSERT INTO users 
            (username, email, password, full_name, user_type, phone, country, region, currency, first_name, last_name, role, created_at) 
            VALUES (?, ?, ?, ?, 'physical', ?, ?, ?, ?, ?, ?, 'user', NOW())
        ");
        
        $stmt->execute([
            $data['username'],
            $data['email'],
            $hashedPassword,
            $fullName,
            $data['phone'],
            $data['country'],
            $data['region'],
            $data['currency'],
            $data['first_name'],
            $data['last_name']
        ]);
        
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Ошибка регистрации физического лица: " . $e->getMessage());
        return "Ошибка регистрации. Попробуйте позже.";
    }
}

function registerLegalUser($data, $pdo) {
    try {
        // Проверяем, существует ли email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            return "Пользователь с таким email уже существует";
        }
        
        // Проверяем username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$data['username']]);
        if ($stmt->fetch()) {
            return "Такой логин уже занят";
        }
        
        // Проверяем ИНН компании
        $stmt = $pdo->prepare("SELECT id FROM users WHERE company_inn = ?");
        $stmt->execute([$data['company_inn']]);
        if ($stmt->fetch()) {
            return "Компания с таким ИНН уже зарегистрирована";
        }
        
        // Создаем полное имя
        $fullName = $data['first_name'] . ' ' . $data['last_name'];
        
        // Хэшируем пароль
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Вставляем нового пользователя
        $stmt = $pdo->prepare("
            INSERT INTO users 
            (username, email, password, full_name, user_type, phone, country, region, currency, company_name, company_inn, first_name, last_name, role, created_at) 
            VALUES (?, ?, ?, ?, 'legal', ?, ?, ?, ?, ?, ?, ?, ?, 'user', NOW())
        ");
        
        $stmt->execute([
            $data['username'],
            $data['email'],
            $hashedPassword,
            $fullName,
            $data['phone'],
            $data['country'],
            $data['region'],
            $data['currency'],
            $data['company_name'],
            $data['company_inn'],
            $data['first_name'],
            $data['last_name']
        ]);
        
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Ошибка регистрации юридического лица: " . $e->getMessage());
        return "Ошибка регистрации. Попробуйте позже.";
    }
}

function loginUser($email, $password, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT id, username, password, role, first_name, last_name, user_type FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['user_type'] = $user['user_type'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Ошибка входа: " . $e->getMessage());
        return false;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function logoutUser() {
    session_unset();
    session_destroy();
}
?>