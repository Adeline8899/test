<?php
// ВСЯ логика должна быть в самом начале, до любого HTML

// Запускаем сессию ПЕРВЫМ делом
session_start();

// Подключаем базу данных
require_once 'includes/database.php';

// Переменные для ошибок и успеха
$error = '';
$success = '';

// Обработка формы авторизации
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        try {
            // Ищем пользователя по username или email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Проверяем пароль
                $db_password = $user['password'];
                
                // Проверяем разные типы хэшей
                if (password_verify($password, $db_password)) {
                    // password_hash()
                    $password_valid = true;
                } elseif ($db_password === hash('sha256', $password)) {
                    // SHA256
                    $password_valid = true;
                } elseif ($db_password === $password) {
                    // Пароль в открытом виде (не рекомендуется)
                    $password_valid = true;
                } else {
                    $password_valid = false;
                }
                
                if ($password_valid) {
                    // Устанавливаем сессионные переменные
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['full_name'] ?? $user['username'];
                    $_SESSION['user_type'] = $user['user_type'] ?? 'physical';
                    $_SESSION['user_role'] = $user['role'] ?? 'user';
                    
                    // Запоминаем пользователя если выбрана опция
                    if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
                        // Устанавливаем куки на 30 дней
                        setcookie('user_id', $user['id'], time() + 30*24*60*60, '/');
                        setcookie('user_hash', hash('sha256', $user['password']), time() + 30*24*60*60, '/');
                    }
                    
                    $success = "Вы успешно авторизовались!";
                    
                    // Редирект на предыдущую страницу или на главную
                    $redirect_url = $_SESSION['redirect_url'] ?? 'index.php';
                    unset($_SESSION['redirect_url']);
                    
                    // Даем время показать сообщение об успехе
                    header("Refresh: 1; URL=$redirect_url");
                } else {
                    $error = "Неверный пароль";
                }
            } else {
                $error = "Пользователь с таким логином или email не найден";
            }
        } catch (PDOException $e) {
            $error = "Ошибка базы данных: " . $e->getMessage();
            error_log("Login error: " . $e->getMessage());
        }
    }
}

// Если пользователь уже авторизован, перенаправляем
if (isset($_SESSION['user_id'])) {
    $redirect_url = $_SESSION['redirect_url'] ?? 'index.php';
    unset($_SESSION['redirect_url']);
    header("Location: $redirect_url");
    exit();
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в личный кабинет - МехТехСервис Кокшетау</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            max-width: 500px;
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
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-gray);
        }
        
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
        
        /* Checkbox remember me */
        .remember-checkbox {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-checkbox input[type="checkbox"] {
            margin-right: 10px;
            width: 18px;
            height: 18px;
            accent-color: var(--primary-blue);
        }
        
        /* Кнопка входа */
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
        
        /* Ссылки */
        .auth-links {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .auth-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
        
        .auth-link:hover {
            text-decoration: underline;
        }
        
        /* Уведомления */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        /* Социальные кнопки */
        .social-login {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }
        
        .social-login-title {
            text-align: center;
            margin-bottom: 20px;
            color: var(--medium-gray);
            font-size: 14px;
        }
        
        .social-buttons {
            display: flex;
            gap: 15px;
        }
        
        .social-btn {
            flex: 1;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .social-btn.google {
            background: #fff;
            color: #333;
        }
        
        .social-btn.google i {
            color: #db4437;
            margin-right: 10px;
        }
        
        .social-btn.facebook {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }
        
        .social-btn.facebook i {
            margin-right: 10px;
        }
        
        /* Дополнительные стили */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--medium-gray);
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .auth-container {
                margin: 20px 15px;
            }
            
            .auth-body {
                padding: 25px;
            }
            
            .social-buttons {
                flex-direction: column;
            }
            
            .auth-links {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Используем тот же header, что и в других страницах -->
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
                    <a href="register.php" style="color: white; text-decoration: none;">Регистрация</a>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-container">
        <div class="auth-header">
            <h1><i class="fas fa-sign-in-alt me-2"></i>Вход в личный кабинет</h1>
            <p>Войдите для доступа к специальным предложениям и истории заказов</p>
        </div>
        
        <div class="auth-body">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                    <p class="mb-0 mt-2">Перенаправление через 1 секунду...</p>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username" class="form-label">Имя пользователя или Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Введите логин или email" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Введите пароль" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="remember-checkbox">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Запомнить меня</label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt me-2"></i>Войти в аккаунт
                </button>
            </form>
            
            <div class="auth-links">
                <a href="register.php" class="auth-link">
                    <i class="fas fa-user-plus me-1"></i>Создать аккаунт
                </a>
                <a href="forgot_password.php" class="auth-link">
                    <i class="fas fa-key me-1"></i>Забыли пароль?
                </a>
            </div>
            
            <div class="social-login">
                <div class="social-login-title">
                    Или войдите через социальные сети
                </div>
                <div class="social-buttons">
                    <a href="#" class="social-btn google">
                        <i class="fab fa-google"></i> Google
                    </a>
                    <a href="#" class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Переключение видимости пароля
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    const icon = this.querySelector('i');
                    if (type === 'password') {
                        icon.className = 'fas fa-eye';
                    } else {
                        icon.className = 'fas fa-eye-slash';
                    }
                });
            }
            
            // Валидация формы
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const username = document.getElementById('username');
                    const password = document.getElementById('password');
                    
                    if (!username.value.trim()) {
                        e.preventDefault();
                        alert('Введите имя пользователя или email');
                        username.focus();
                        return false;
                    }
                    
                    if (!password.value.trim()) {
                        e.preventDefault();
                        alert('Введите пароль');
                        password.focus();
                        return false;
                    }
                    
                    return true;
                });
            }
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>