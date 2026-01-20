<?php
// ВСЯ логика в начале
session_start();

// Подключаем необходимые файлы
require_once 'includes/database.php';
require_once 'includes/auth_functions.php';

// Если пользователь уже авторизован, перенаправляем
if (isset($_SESSION['user_id'])) {
    header('Location: account.php');
    exit();
}

$error = '';
$success = '';

// Обработка формы регистрации
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $userType = $_POST['user_type'] ?? 'physical';
    
    // Общие данные
    $data = [
        'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? '')),
        'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? '')),
        'email' => filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'phone' => preg_replace('/[^0-9]/', '', $_POST['phone'] ?? ''),
        'country' => htmlspecialchars(trim($_POST['country'] ?? '')),
        'region' => htmlspecialchars(trim($_POST['region'] ?? '')),
        'currency' => htmlspecialchars(trim($_POST['currency'] ?? 'KZT')), // ВАЖНО: сохраняем выбранную валюту
        'username' => strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $_POST['first_name'] ?? '') . '_' . time())
    ];
    
    // Проверка обязательных полей
    if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || 
        empty($data['password']) || empty($data['confirm_password'])) {
        $error = "Заполните все обязательные поля";
    } elseif ($data['password'] !== $data['confirm_password']) {
        $error = "Пароли не совпадают";
    } elseif (strlen($data['password']) < 8) {
        $error = "Пароль должен содержать минимум 8 символов";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email адрес";
    } else {
        if ($userType === 'legal') {
            // Данные для юридического лица
            $data['company_name'] = htmlspecialchars(trim($_POST['company_name'] ?? ''));
            $data['company_inn'] = htmlspecialchars(trim($_POST['company_inn'] ?? ''));
            
            if (empty($data['company_name']) || empty($data['company_inn'])) {
                $error = "Для юридического лица заполните все поля компании";
            } else {
                // Регистрируем юридическое лицо
                $result = registerLegalUser($data, $pdo);
                
                if (is_numeric($result)) {
                    // Автоматический вход после регистрации
                    $login_result = loginUser($data['email'], $data['password'], $pdo);
                    if ($login_result === true) {
                        // СОХРАНЯЕМ ВАЛЮТУ В СЕССИЮ ПОСЛЕ РЕГИСТРАЦИИ
                        $_SESSION['currency'] = $data['currency'];
                        header('Location: account.php?registered=legal');
                        exit();
                    } else {
                        $error = "Регистрация успешна, но не удалось войти автоматически. Пожалуйста, войдите вручную.";
                    }
                } else {
                    $error = $result;
                }
            }
        } else {
            // Регистрируем физическое лицо
            $result = registerPhysicalUser($data, $pdo);
            
            if (is_numeric($result)) {
                // Автоматический вход после регистрации
                $login_result = loginUser($data['email'], $data['password'], $pdo);
                if ($login_result === true) {
                    // СОХРАНЯЕМ ВАЛЮТУ В СЕССИЮ ПОСЛЕ РЕГИСТРАЦИИ
                    $_SESSION['currency'] = $data['currency'];
                    header('Location: account.php?registered=physical');
                    exit();
                } else {
                    $error = "Регистрация успешна, но не удалось войти автоматически. Пожалуйста, войдите вручную.";
                }
            } else {
                $error = $result;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - МехТехСервис Кокшетау</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Ваши существующие стили остаются без изменений */
        :root {
            --primary-blue: #0056b3;
            --secondary-blue: #004494;
            --light-blue: #e3f2fd;
            --dark-gray: #333333;
            --medium-gray: #6c757d;
            --light-gray: #f8f9fa;
            --border-color: #dee2e6;
            --success-color: #28a745;
            --error-color: #dc3545;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark-gray);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .auth-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            flex: 1;
        }
        
        .auth-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .auth-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .auth-header p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .auth-body {
            padding: 40px;
        }
        
        /* Переключатель типа пользователя */
        .user-type-switcher {
            display: flex;
            background: var(--light-gray);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }
        
        .user-type-btn {
            flex: 1;
            padding: 15px 20px;
            text-align: center;
            background: transparent;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: var(--medium-gray);
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .user-type-btn i {
            margin-right: 8px;
        }
        
        .user-type-btn.active {
            background: white;
            color: var(--primary-blue);
            box-shadow: 0 3px 10px rgba(0, 86, 179, 0.1);
        }
        
        /* Формы */
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-blue);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-gray);
        }
        
        .form-label.required:after {
            content: " *";
            color: var(--error-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
            background: white;
        }
        
        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
            outline: none;
        }
        
        .form-control.select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        
        .form-help {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            color: var(--medium-gray);
        }
        
        /* Чекбокс согласия */
        .consent-checkbox {
            display: flex;
            align-items: flex-start;
            margin: 30px 0;
            padding: 20px;
            background: var(--light-gray);
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        
        .consent-checkbox input[type="checkbox"] {
            margin-right: 15px;
            margin-top: 3px;
            width: 20px;
            height: 20px;
            accent-color: var(--primary-blue);
        }
        
        .consent-checkbox label {
            flex: 1;
            font-size: 14px;
            color: var(--dark-gray);
            cursor: pointer;
        }
        
        .consent-checkbox a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }
        
        .consent-checkbox a:hover {
            text-decoration: underline;
        }
        
        /* Кнопка регистрации */
        .submit-btn {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
            width: 100%;
            text-align: center;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 86, 179, 0.2);
        }
        
        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* Ссылка на вход */
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
            color: var(--medium-gray);
        }
        
        .login-link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Уведомления */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        /* Иконки в полях ввода */
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--medium-gray);
        }
        
        .input-with-icon .form-control {
            padding-left: 45px;
        }
        
        /* Разделитель */
        .form-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, var(--border-color), transparent);
            margin: 30px 0;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .auth-container {
                margin: 20px 15px;
            }
            
            .auth-body {
                padding: 25px;
            }
            
            .user-type-btn {
                padding: 12px 15px;
                font-size: 14px;
            }
            
            .form-section-title {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div style="background: #0056b3; color: white; padding: 15px 0; margin-bottom: 30px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <a href="index.php" style="color: white; text-decoration: none; font-size: 24px; font-weight: bold;">
                        <i class="fas fa-tractor me-2"></i>МехТехСервис
                    </a>
                </div>
                <div class="col-md-8 text-end">
                    <a href="index.php" class="me-3" style="color: white; text-decoration: none;">Главная</a>
                    <a href="catalog.php" class="me-3" style="color: white; text-decoration: none;">Каталог</a>
                    <a href="login.php" style="color: white; text-decoration: none;">Вход</a>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-container">
        <div class="auth-header">
            <h1><i class="fas fa-user-plus me-2"></i>Создание личного кабинета</h1>
            <p>Зарегистрируйтесь для доступа к специальным предложениям и быстрому оформлению заказов</p>
        </div>
        
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <!-- Переключатель типа пользователя -->
            <div class="user-type-switcher">
                <button type="button" class="user-type-btn active" id="physicalBtn" data-type="physical">
                    <i class="fas fa-user"></i> Физическое лицо
                </button>
                <button type="button" class="user-type-btn" id="legalBtn" data-type="legal">
                    <i class="fas fa-building"></i> Юридическое лицо
                </button>
            </div>
            
            <!-- Форма для физического лица -->
            <form id="physicalForm" class="auth-form active" method="POST" action="">
                <input type="hidden" name="user_type" value="physical">
                <input type="hidden" name="register" value="1">
                
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-user-circle me-2"></i>Персональные данные
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName" class="required">Имя</label>
                            <input type="text" id="firstName" name="first_name" class="form-control" placeholder="Введите ваше имя" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="lastName" class="required">Фамилия</label>
                            <input type="text" id="lastName" name="last_name" class="form-control" placeholder="Введите вашу фамилию" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="country" class="required">Страна</label>
                            <select id="country" name="country" class="form-control select" required>
                                <option value="" disabled selected>Выберите...</option>
                                <option value="KZ">Казахстан</option>
                                <option value="RU">Россия</option>
                                <option value="BY">Беларусь</option>
                                <option value="UZ">Узбекистан</option>
                                <option value="other">Другая</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="region" class="required">Область / край</label>
                            <select id="region" name="region" class="form-control select" required>
                                <option value="" disabled selected>Выберите...</option>
                                <option value="aqmola">Акмолинская область</option>
                                <option value="almaty">Алматинская область</option>
                                <option value="karaganda">Карагандинская область</option>
                                <option value="north_kaz">Северо-Казахстанская область</option>
                                <option value="astana">г. Астана</option>
                                <option value="almaty_city">г. Алматы</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-divider"></div>
                
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-cog me-2"></i>Настройки аккаунта
                    </div>
                    
                    <div class="form-group">
                        <label for="currency" class="required">Валюта каталога</label>
                        <select id="currency" name="currency" class="form-control select" required>
                            <option value="" disabled selected>Выберите...</option>
                            <option value="KZT">₸ - Казахстанский тенге</option>
                            <option value="RUB">₽ - Российский рубль</option>
                            <option value="USD">$ - Американский доллар</option>
                            <option value="EUR">€ - Евро</option>
                        </select>
                        <div class="form-text">
                            <i class="fas fa-info-circle"></i> Все товары будут отображаться в выбранной валюте. После регистрации изменить валюту нельзя.
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="required">Адрес e-mail</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" class="form-control" placeholder="example@mail.com" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Мобильный телефон</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+7 777 123 45 67">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="required">Пароль</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Минимум 8 символов" required>
                            </div>
                            <span class="form-help">Пароль должен содержать минимум 8 символов</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword" class="required">Подтверждение пароля</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="confirmPassword" name="confirm_password" class="form-control" placeholder="Повторите пароль" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="consent-checkbox">
                    <input type="checkbox" id="consentPhysical" name="consent" required>
                    <label for="consentPhysical">
                        <strong>Нажимая «Зарегистрироваться»</strong>, Вы соглашаетесь с 
                        <a href="privacy.php">политикой конфиденциальности</a> 
                        и обработкой персональных данных
                    </label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                </button>
            </form>
            
            <!-- Форма для юридического лица -->
            <form id="legalForm" class="auth-form" method="POST" action="">
                <input type="hidden" name="user_type" value="legal">
                <input type="hidden" name="register" value="1">
                
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-building me-2"></i>Данные компании
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="companyName" class="required">Название компании</label>
                            <input type="text" id="companyName" name="company_name" class="form-control" placeholder="ООО 'АгроТех'" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="companyInn" class="required">БИН</label>
                            <input type="text" id="companyInn" name="company_inn" class="form-control" placeholder="1234567890" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-user-tie me-2"></i>Контактное лицо
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="legalFirstName" class="required">Имя</label>
                            <input type="text" id="legalFirstName" name="first_name" class="form-control" placeholder="Введите имя контактного лица" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="legalLastName" class="required">Фамилия</label>
                            <input type="text" id="legalLastName" name="last_name" class="form-control" placeholder="Введите фамилию контактного лица" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="legalCountry" class="required">Страна</label>
                            <select id="legalCountry" name="country" class="form-control select" required>
                                <option value="" disabled selected>Выберите...</option>
                                <option value="KZ">Казахстан</option>
                                <option value="RU">Россия</option>
                                <option value="BY">Беларусь</option>
                                <option value="UZ">Узбекистан</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="legalRegion" class="required">Область / край</label>
                            <select id="legalRegion" name="region" class="form-control select" required>
                                <option value="" disabled selected>Выберите...</option>
                                <option value="akmola">Акмолинская область</option>
                                <option value="almaty">Алматинская область</option>
                                <option value="karaganda">Карагандинская область</option>
                                <option value="north_kaz">Северо-Казахстанская область</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-divider"></div>
                
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-cog me-2"></i>Настройки аккаунта
                    </div>
                    
                    <div class="form-group">
                        <label for="legalCurrency" class="required">Валюта каталога</label>
                        <select id="legalCurrency" name="currency" class="form-control select" required>
                            <option value="" disabled selected>Выберите...</option>
                            <option value="KZT">₸ - Казахстанский тенге</option>
                            <option value="RUB">₽ - Российский рубль</option>
                            <option value="USD">$ - Американский доллар</option>
                            <option value="EUR">€ - Евро</option>
                        </select>
                        <div class="form-text">
                            <i class="fas fa-info-circle"></i> Все товары будут отображаться в выбранной валюте. После регистрации изменить валюту нельзя.
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="legalEmail" class="required">Адрес e-mail</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="legalEmail" name="email" class="form-control" placeholder="company@mail.com" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="legalPhone">Мобильный телефон</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="legalPhone" name="phone" class="form-control" placeholder="+7 777 123 45 67">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="legalPassword" class="required">Пароль</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="legalPassword" name="password" class="form-control" placeholder="Минимум 8 символов" required>
                            </div>
                            <span class="form-help">Пароль должен содержать минимум 8 символов</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="legalConfirmPassword" class="required">Подтверждение пароля</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="legalConfirmPassword" name="confirm_password" class="form-control" placeholder="Повторите пароль" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="consent-checkbox">
                    <input type="checkbox" id="consentLegal" name="consent" required>
                    <label for="consentLegal">
                        <strong>Нажимая «Зарегистрироваться»</strong>, Вы соглашаетесь с 
                        <a href="privacy.php">политикой конфиденциальности</a> 
                        и обработкой персональных данных
                    </label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-building me-2"></i>Зарегистрироваться
                </button>
            </form>
            
            <div class="login-link">
                Уже есть аккаунт? <a href="login.php">Войдите в личный кабинет</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const physicalBtn = document.getElementById('physicalBtn');
            const legalBtn = document.getElementById('legalBtn');
            const physicalForm = document.getElementById('physicalForm');
            const legalForm = document.getElementById('legalForm');
            
            // Переключение между формами
            physicalBtn.addEventListener('click', function() {
                physicalBtn.classList.add('active');
                legalBtn.classList.remove('active');
                physicalForm.classList.add('active');
                legalForm.classList.remove('active');
                physicalForm.querySelector('input[name="user_type"]').value = 'physical';
            });
            
            legalBtn.addEventListener('click', function() {
                legalBtn.classList.add('active');
                physicalBtn.classList.remove('active');
                legalForm.classList.add('active');
                physicalForm.classList.remove('active');
                legalForm.querySelector('input[name="user_type"]').value = 'legal';
            });
            
            // Валидация форм
            const forms = document.querySelectorAll('.auth-form');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(event) {
                    const password = form.querySelector('input[name="password"]');
                    const confirmPassword = form.querySelector('input[name="confirm_password"]');
                    
                    // Проверка совпадения паролей
                    if (password && confirmPassword && password.value !== confirmPassword.value) {
                        event.preventDefault();
                        alert('Пароли не совпадают!');
                        confirmPassword.focus();
                        return false;
                    }
                    
                    // Проверка длины пароля
                    if (password && password.value.length < 8) {
                        event.preventDefault();
                        alert('Пароль должен содержать минимум 8 символов!');
                        password.focus();
                        return false;
                    }
                    
                    // Проверка чекбокса согласия
                    const consentCheckbox = form.querySelector('input[name="consent"]');
                    if (consentCheckbox && !consentCheckbox.checked) {
                        event.preventDefault();
                        alert('Для регистрации необходимо согласиться с политикой конфиденциальности');
                        consentCheckbox.focus();
                        return false;
                    }
                    
                    return true;
                });
            });
            
            // Маска для телефона
            const phoneInputs = document.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.startsWith('7') || value.startsWith('8')) {
                        value = '7' + value.substring(1);
                    }
                    
                    let formattedValue = '+7';
                    if (value.length > 1) {
                        formattedValue += ' (' + value.substring(1, 4);
                    }
                    if (value.length >= 5) {
                        formattedValue += ') ' + value.substring(4, 7);
                    }
                    if (value.length >= 8) {
                        formattedValue += '-' + value.substring(7, 9);
                    }
                    if (value.length >= 10) {
                        formattedValue += '-' + value.substring(9, 11);
                    }
                    
                    e.target.value = formattedValue;
                });
            });
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>