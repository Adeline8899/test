<?php
session_start();

if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    $_SESSION['error'] = "Для доступа к этой странице необходимо авторизоваться";
    header('Location: login.php');
    exit();
}

require_once 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Для доступа к профилю необходимо авторизоваться";
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['error'] = "Пользователь не найден";
    header('Location: login.php');
    exit();
}

// Функция для изменения размера изображения (если GD доступна)
function resizeImage($file_path, $max_width, $max_height) {
    // Проверяем наличие GD библиотеки
    if (!function_exists('imagecreatetruecolor')) {
        return false; // GD не установлена, пропускаем изменение размера
    }
    
    if (!file_exists($file_path)) {
        return false;
    }
    
    // Получаем информацию о изображении
    $image_info = @getimagesize($file_path);
    if (!$image_info) {
        return false;
    }
    
    list($orig_width, $orig_height, $type) = $image_info;
    
    // Проверяем, нужно ли изменять размер
    if ($orig_width <= $max_width && $orig_height <= $max_height) {
        return true; // Размер уже подходящий
    }
    
    // Вычисляем новые размеры
    $ratio = $orig_width / $orig_height;
    
    if ($max_width / $max_height > $ratio) {
        $new_width = $max_height * $ratio;
        $new_height = $max_height;
    } else {
        $new_width = $max_width;
        $new_height = $max_width / $ratio;
    }
    
    // Создаем новое изображение
    $new_image = imagecreatetruecolor($new_width, $new_height);
    
    // Загружаем исходное изображение в зависимости от типа
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($file_path);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($file_path);
            // Сохраняем прозрачность для PNG
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
            $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
            imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($file_path);
            break;
        default:
            return false; // Неподдерживаемый формат
    }
    
    // Изменяем размер
    imagecopyresampled($new_image, $source, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
    
    // Сохраняем изображение
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($new_image, $file_path, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($new_image, $file_path, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($new_image, $file_path);
            break;
    }
    
    // Освобождаем память
    imagedestroy($source);
    imagedestroy($new_image);
    
    return true;
}

// Создаем папку для аватарок, если её нет
$upload_dir = 'uploads/avatars/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Получаем количество отзывов
$review_count = 0;
try {
    $check_stmt = $pdo->query("SHOW TABLES LIKE 'reviews'");
    if ($check_stmt->rowCount() > 0) {
        $review_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM reviews WHERE user_id = ?");
        $review_stmt->execute([$user_id]);
        $review_data = $review_stmt->fetch();
        $review_count = $review_data['count'] ?? 0;
    }
} catch (Exception $e) {
    $review_count = 0;
}

// Получаем количество заказов
$order_count = 0;
try {
    $check_stmt = $pdo->query("SHOW TABLES LIKE 'orders'");
    if ($check_stmt->rowCount() > 0) {
        $order_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ?");
        $order_stmt->execute([$user_id]);
        $order_data = $order_stmt->fetch();
        $order_count = $order_data['count'] ?? 0;
    }
} catch (Exception $e) {
    $order_count = 0;
}

$user['review_count'] = $review_count;
$user['order_count'] = $order_count;
$user['role'] = $user['role'] ?? 'user';

$errors = [];
$success = false;

// Обработка формы редактирования профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company_name = trim($_POST['company_name'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $country = trim($_POST['country'] ?? '');
        
        // Валидация
        if (empty($full_name)) {
            $errors[] = "ФИО обязательно для заполнения";
        } elseif (strlen($full_name) < 2) {
            $errors[] = "ФИО должно содержать минимум 2 символа";
        }
        
        if (empty($email)) {
            $errors[] = "Email обязателен для заполнения";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Введите корректный email";
        }
        
        // Проверяем уникальность email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Этот email уже используется другим пользователем";
        }
        
        // Обработка загрузки аватарки
        $avatar_filename = $user['avatar'] ?? null;
        
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            $file_type = $_FILES['avatar']['type'];
            $file_size = $_FILES['avatar']['size'];
            $tmp_name = $_FILES['avatar']['tmp_name'];
            
            // Проверка типа файла
            if (!in_array($file_type, $allowed_types)) {
                $errors[] = "Допустимы только файлы JPG, PNG или GIF";
            }
            
            // Проверка размера файла
            if ($file_size > $max_size) {
                $errors[] = "Максимальный размер файла - 5MB";
            }
            
            // Если ошибок нет, загружаем файл
            if (empty($errors)) {
                // Генерируем уникальное имя файла
                $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $avatar_filename = 'avatar_' . $user_id . '_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $avatar_filename;
                
                // Удаляем старый аватар, если он есть
                if (!empty($user['avatar']) && file_exists($upload_dir . $user['avatar'])) {
                    @unlink($upload_dir . $user['avatar']);
                }
                
                // Загружаем новый файл
                if (move_uploaded_file($tmp_name, $upload_path)) {
                    // Пытаемся изменить размер изображения (если GD доступна)
                    resizeImage($upload_path, 300, 300);
                } else {
                    $errors[] = "Ошибка при загрузке файла";
                    $avatar_filename = $user['avatar']; // Сохраняем старое значение
                }
            }
        }
        
        // Если нет ошибок, обновляем профиль
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("
                    UPDATE users SET 
                        full_name = ?,
                        email = ?,
                        phone = ?,
                        company_name = ?,
                        region = ?,
                        country = ?,
                        user_type = ?,
                        avatar = ?
                    WHERE id = ?
                ");
                
                // Определяем тип пользователя
                $user_type = !empty($company_name) ? 'legal' : 'physical';
                
                if ($stmt->execute([$full_name, $email, $phone, $company_name, $region, $country, $user_type, $avatar_filename, $user_id])) {
                    $_SESSION['success'] = "Профиль успешно обновлен";
                    // Обновляем данные в переменной $user
                    $user['full_name'] = $full_name;
                    $user['email'] = $email;
                    $user['phone'] = $phone;
                    $user['company_name'] = $company_name;
                    $user['region'] = $region;
                    $user['country'] = $country;
                    $user['user_type'] = $user_type;
                    $user['avatar'] = $avatar_filename;
                    $success = true;
                    
                    // Обновляем данные в сессии
                    $_SESSION['user_name'] = $full_name;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_avatar'] = $avatar_filename;
                } else {
                    $errors[] = "Ошибка при обновлении профиля";
                }
            } catch (PDOException $e) {
                $errors[] = "Ошибка базы данных: " . $e->getMessage();
            }
        }
    }
    
    // Обработка удаления аватарки
    if (isset($_POST['delete_avatar'])) {
        if (!empty($user['avatar']) && file_exists($upload_dir . $user['avatar'])) {
            @unlink($upload_dir . $user['avatar']);
            
            $stmt = $pdo->prepare("UPDATE users SET avatar = NULL WHERE id = ?");
            if ($stmt->execute([$user_id])) {
                $_SESSION['success'] = "Аватар успешно удален";
                $user['avatar'] = null;
                unset($_SESSION['user_avatar']);
            } else {
                $errors[] = "Ошибка при удалении аватара";
            }
        }
    }
    
    // Обработка смены пароля
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Валидация пароля
        if (empty($current_password)) {
            $errors[] = "Введите текущий пароль";
        }
        
        if (empty($new_password)) {
            $errors[] = "Введите новый пароль";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "Новый пароль должен содержать минимум 6 символов";
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = "Новый пароль и подтверждение не совпадают";
        }
        
        if (empty($errors)) {
            // Проверяем текущий пароль с использованием password_verify для bcrypt
            if (password_verify($current_password, $user['password'])) {
                // Хешируем новый пароль
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                
                if ($stmt->execute([$hashed_new_password, $user_id])) {
                    $_SESSION['success'] = "Пароль успешно изменен";
                    $success = true;
                } else {
                    $errors[] = "Ошибка при смене пароля";
                }
            } else {
                $errors[] = "Текущий пароль неверен";
            }
        }
    }
}

// Показываем сообщения из сессии
$success_message = $_SESSION['success'] ?? '';
$error_message = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - МехТехСервис</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #1a237e;
            --secondary-blue: #283593;
            --light-blue: #e8eaf6;
            --accent-blue: #3949ab;
            --accent-yellow: #ffc107;
            --dark-yellow: #ffa000;
            --white: #ffffff;
            --gray-light: #f5f7ff;
            --gray-border: #e0e0e0;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #e8eaf6 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .profile-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .profile-hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(26, 35, 126, 0.2);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .profile-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.3;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-50px, -50px) rotate(360deg); }
        }
        
        .avatar-large {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ffc107 0%, #ffa000 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: var(--primary-blue);
            border: 4px solid white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        
        .avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .avatar-upload-container {
            position: relative;
            width: 120px;
            margin: 0 auto;
        }
        
        .avatar-upload-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 35px;
            height: 35px;
            background: var(--accent-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            border: 2px solid white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .avatar-upload-btn:hover {
            background: var(--dark-yellow);
            transform: scale(1.1);
        }
        
        .avatar-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .avatar-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ffc107 0%, #ffa000 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary-blue);
        }
        
        .stats-badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 0.8rem 1.2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .stats-badge:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent-yellow);
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .profile-nav {
            background: var(--white);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border: 1px solid var(--gray-border);
        }
        
        .nav-pills-custom .nav-link {
            color: var(--primary-blue);
            padding: 1rem 1.5rem;
            margin: 0.5rem 0;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            display: flex;
            align-items: center;
        }
        
        .nav-pills-custom .nav-link i {
            width: 24px;
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .nav-pills-custom .nav-link:hover {
            background: var(--light-blue);
            border-color: var(--accent-blue);
            transform: translateX(5px);
        }
        
        .nav-pills-custom .nav-link.active {
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--primary-blue) 100%);
            color: white;
            border-color: var(--primary-blue);
            box-shadow: 0 5px 15px rgba(57, 73, 171, 0.3);
        }
        
        .profile-content {
            background: var(--white);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid var(--gray-border);
            min-height: 500px;
        }
        
        .section-title {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--accent-yellow);
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-blue), var(--primary-blue));
        }
        
        .info-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            border-radius: 15px;
            padding: 1.5rem;
            border: 2px solid var(--light-blue);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .info-card:hover {
            border-color: var(--accent-blue);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(57, 73, 171, 0.15);
        }
        
        .info-label {
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .info-value {
            color: #2c3e50;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .role-badge {
            background: linear-gradient(135deg, var(--accent-yellow) 0%, var(--dark-yellow) 100%);
            color: var(--primary-blue);
            font-weight: 700;
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            font-size: 0.85rem;
            border: 2px solid var(--primary-blue);
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);
        }
        
        .form-group-custom {
            margin-bottom: 1.5rem;
        }
        
        .form-label-custom {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control-custom {
            border: 2px solid var(--light-blue);
            border-radius: 10px;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.25rem rgba(57, 73, 171, 0.25);
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-input-label {
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-input-label:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(57, 73, 171, 0.3);
        }
        
        .file-name {
            margin-left: 10px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .avatar-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--primary-blue) 100%);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(57, 73, 171, 0.3);
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(57, 73, 171, 0.4);
            color: white;
        }
        
        .btn-yellow {
            background: linear-gradient(135deg, var(--accent-yellow) 0%, var(--dark-yellow) 100%);
            color: var(--primary-blue);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }
        
        .btn-yellow:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
            color: var(--primary-blue);
        }
        
        .btn-danger-custom {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-danger-custom:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .review-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid var(--accent-blue);
            border-right: 1px solid var(--light-blue);
            border-top: 1px solid var(--light-blue);
            border-bottom: 1px solid var(--light-blue);
            transition: all 0.3s ease;
        }
        
        .review-card:hover {
            transform: translateX(5px);
            border-left-color: var(--accent-yellow);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .admin-card {
            background: linear-gradient(135deg, #ffffff 0%, #f0f2ff 100%);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            border: 2px solid var(--light-blue);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .admin-card:hover {
            border-color: var(--accent-blue);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(57, 73, 171, 0.2);
        }
        
        .admin-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--primary-blue) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }
        
        .alert-custom {
            border-radius: 10px;
            border: 2px solid transparent;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @media (max-width: 768px) {
            .profile-hero {
                padding: 1.5rem;
            }
            
            .profile-content {
                padding: 1.5rem;
            }
            
            .avatar-large {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }
            
            .stats-number {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="profile-container py-4">
        <!-- Главный заголовок профиля -->
        <div class="profile-hero">
            <div class="row align-items-center">
                <div class="col-lg-3 text-center text-lg-start">
                    <div class="avatar-upload-container">
                        <div class="avatar-large">
                            <?php if (!empty($user['avatar']) && file_exists($upload_dir . $user['avatar'])): ?>
                                <img src="<?= $upload_dir . $user['avatar'] ?>" alt="Аватар" class="avatar-preview">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="avatar-upload-btn" title="Изменить фото">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-5 fw-bold mb-2"><?= htmlspecialchars($user['full_name'] ?? 'Пользователь') ?></h1>
                    <p class="lead mb-3">
                        <i class="fas fa-envelope me-2"></i><?= htmlspecialchars($user['email']) ?>
                        <?php if (!empty($user['phone'])): ?>
                            <span class="ms-3"><i class="fas fa-phone me-2"></i><?= htmlspecialchars($user['phone']) ?></span>
                        <?php endif; ?>
                    </p>
                    <?php if ($user['role'] == 'admin' || $user['role'] == 'manager'): ?>
                        <span class="role-badge">
                            <i class="fas fa-shield-alt me-1"></i>
                            <?= $user['role'] == 'admin' ? 'АДМИНИСТРАТОР СИСТЕМЫ' : 'МЕНЕДЖЕР' ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="col-lg-3">
                    <div class="row g-2">
                        <div class="col-6 col-md-12 col-lg-6 col-xl-12">
                            <div class="stats-badge text-center">
                                <div class="stats-number"><?= $user['review_count'] ?></div>
                                <small>Отзывов</small>
                            </div>
                        </div>
                        <?php if ($user['order_count'] > 0): ?>
                        <div class="col-6 col-md-12 col-lg-6 col-xl-12">
                            <div class="stats-badge text-center mt-2">
                                <div class="stats-number"><?= $user['order_count'] ?></div>
                                <small>Заказов</small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Левая колонка - Навигация -->
            <div class="col-lg-3 mb-4">
                <div class="profile-nav fade-in" style="animation-delay: 0.1s;">
                    <h5 class="text-center mb-3" style="color: var(--primary-blue);">
                        <i class="fas fa-bars me-2"></i>Навигация
                    </h5>
                    <ul class="nav nav-pills nav-pills-custom flex-column" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                                <i class="fas fa-user-circle"></i>Мой профиль
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab">
                                <i class="fas fa-edit"></i>Редактировать
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                                <i class="fas fa-key"></i>Сменить пароль
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                                <i class="fas fa-comment-dots"></i>Мои отзывы
                                <?php if ($user['review_count'] > 0): ?>
                                    <span class="badge bg-primary ms-auto"><?= $user['review_count'] ?></span>
                                <?php endif; ?>
                            </button>
                        </li>
                        <?php if ($user['role'] == 'admin' || $user['role'] == 'manager'): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">
                                <i class="fas fa-cog"></i>Панель управления
                            </button>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- Информация о типе пользователя -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="info-card">
                            <div class="info-label">Тип аккаунта</div>
                            <div class="info-value">
                                <?php if ($user['user_type'] == 'legal'): ?>
                                    <i class="fas fa-building text-primary me-2"></i>Юридическое лицо
                                <?php else: ?>
                                    <i class="fas fa-user text-success me-2"></i>Физическое лицо
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Правая колонка - Контент -->
            <div class="col-lg-9">
                <div class="profile-content fade-in" style="animation-delay: 0.2s;">
                    
                    <!-- Уведомления -->
                    <?php if ($success_message): ?>
                        <div class="alert-custom alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= htmlspecialchars($success_message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert-custom alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error_message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert-custom alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <h5 class="alert-heading mb-2"><i class="fas fa-times-circle me-2"></i>Обнаружены ошибки:</h5>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="tab-content" id="profileTabsContent">
                        
                        <!-- Вкладка: Профиль -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel">
                            <h3 class="section-title">
                                <i class="fas fa-id-card me-2"></i>Личная информация
                            </h3>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <div class="info-label">Полное имя</div>
                                        <div class="info-value fs-5 fw-semibold text-primary">
                                            <?= htmlspecialchars($user['full_name'] ?? 'Не указано') ?>
                                        </div>
                                    </div>
                                    
                                    <div class="info-card">
                                        <div class="info-label">Email адрес</div>
                                        <div class="info-value">
                                            <i class="fas fa-envelope text-primary me-2"></i>
                                            <?= htmlspecialchars($user['email'] ?? 'Не указан') ?>
                                        </div>
                                    </div>
                                    
                                    <div class="info-card">
                                        <div class="info-label">Телефон</div>
                                        <div class="info-value">
                                            <i class="fas fa-phone text-primary me-2"></i>
                                            <?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Не указан' ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <?php if (!empty($user['company_name'])): ?>
                                    <div class="info-card">
                                        <div class="info-label">Название компании</div>
                                        <div class="info-value">
                                            <i class="fas fa-building text-primary me-2"></i>
                                            <?= htmlspecialchars($user['company_name']) ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="info-card">
                                        <div class="info-label">Страна</div>
                                        <div class="info-value">
                                            <i class="fas fa-globe text-primary me-2"></i>
                                            <?= !empty($user['country']) ? htmlspecialchars($user['country']) : 'Не указана' ?>
                                        </div>
                                    </div>
                                    
                                    <div class="info-card">
                                        <div class="info-label">Регион</div>
                                        <div class="info-value">
                                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                            <?= !empty($user['region']) ? htmlspecialchars($user['region']) : 'Не указан' ?>
                                        </div>
                                    </div>
                                    
                                    <div class="info-card">
                                        <div class="info-label">Роль в системе</div>
                                        <div class="info-value">
                                            <i class="fas fa-user-tag text-primary me-2"></i>
                                            <?php 
                                            switch($user['role']) {
                                                case 'admin': echo '<span class="fw-bold text-danger">Администратор</span>'; break;
                                                case 'manager': echo '<span class="fw-bold text-warning">Менеджер</span>'; break;
                                                default: echo '<span class="fw-bold text-success">Пользователь</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="info-card">
                                        <div class="info-label">Тип пользователя</div>
                                        <div class="info-value">
                                            <?php if ($user['user_type'] == 'legal'): ?>
                                                <i class="fas fa-gavel text-primary me-2"></i>Юридическое лицо
                                                <?php if (!empty($user['company_inn'])): ?>
                                                    <br><small class="text-muted">ИНН: <?= htmlspecialchars($user['company_inn']) ?></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <i class="fas fa-user text-success me-2"></i>Физическое лицо
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Вкладка: Редактирование -->
                        <div class="tab-pane fade" id="edit" role="tabpanel">
                            <h3 class="section-title">
                                <i class="fas fa-user-edit me-2"></i>Редактирование профиля
                            </h3>
                            
                            <form method="POST" action="" enctype="multipart/form-data">
                                <!-- Загрузка фото -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <div class="info-label">Фотография профиля</div>
                                            <div class="avatar-upload-container mb-3">
                                                <?php if (!empty($user['avatar']) && file_exists($upload_dir . $user['avatar'])): ?>
                                                    <img src="<?= $upload_dir . $user['avatar'] ?>" alt="Аватар" class="avatar-preview" style="width: 150px; height: 150px;">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder" style="width: 150px; height: 150px;">
                                                        <i class="fas fa-user-tie fa-2x"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="file-input-wrapper mb-2">
                                                <label class="file-input-label">
                                                    <i class="fas fa-upload me-2"></i>Выбрать фото
                                                    <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;">
                                                </label>
                                                <span id="fileName" class="file-name"></span>
                                            </div>
                                            
                                            <small class="text-muted d-block mb-2">Допустимые форматы: JPG, PNG, GIF. Максимальный размер: 5MB</small>
                                            
                                            <?php if (!empty($user['avatar'])): ?>
                                                <div class="avatar-actions">
                                                    <button type="submit" name="delete_avatar" class="btn btn-danger-custom btn-sm" onclick="return confirm('Удалить фото профиля?')">
                                                        <i class="fas fa-trash me-1"></i>Удалить фото
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Полное имя *</label>
                                            <input type="text" class="form-control form-control-custom" 
                                                   name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" 
                                                   required placeholder="Введите ваше полное имя">
                                        </div>
                                        
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Email *</label>
                                            <input type="email" class="form-control form-control-custom" 
                                                   name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" 
                                                   required placeholder="example@mail.ru">
                                        </div>
                                        
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Телефон</label>
                                            <input type="tel" class="form-control form-control-custom" 
                                                   name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                                                   placeholder="+7 (999) 123-45-67">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Название компании</label>
                                            <input type="text" class="form-control form-control-custom" 
                                                   name="company_name" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>" 
                                                   placeholder="ООО 'Ваша компания'">
                                        </div>
                                        
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Страна</label>
                                            <select class="form-control form-control-custom" name="country">
                                                <option value="">Выберите страну</option>
                                                <option value="KZ" <?= ($user['country'] ?? '') == 'KZ' ? 'selected' : '' ?>>Казахстан</option>
                                                <option value="RU" <?= ($user['country'] ?? '') == 'RU' ? 'selected' : '' ?>>Россия</option>
                                                <option value="BY" <?= ($user['country'] ?? '') == 'BY' ? 'selected' : '' ?>>Беларусь</option>
                                                <option value="UZ" <?= ($user['country'] ?? '') == 'UZ' ? 'selected' : '' ?>>Узбекистан</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Регион</label>
                                            <input type="text" class="form-control form-control-custom" 
                                                   name="region" value="<?= htmlspecialchars($user['region'] ?? '') ?>" 
                                                   placeholder="Ваш регион">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4 pt-3 border-top">
                                    <button type="submit" name="update_profile" class="btn btn-gradient">
                                        <i class="fas fa-save me-2"></i>Сохранить изменения
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary ms-2" onclick="location.reload()">
                                        <i class="fas fa-times me-2"></i>Отмена
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Вкладка: Смена пароля -->
                        <div class="tab-pane fade" id="password" role="tabpanel">
                            <h3 class="section-title">
                                <i class="fas fa-lock me-2"></i>Смена пароля
                            </h3>
                            
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Текущий пароль *</label>
                                            <input type="password" class="form-control form-control-custom" 
                                                   name="current_password" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Новый пароль *</label>
                                            <input type="password" class="form-control form-control-custom" 
                                                   name="new_password" required>
                                            <small class="text-muted">Минимум 6 символов</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group-custom">
                                            <label class="form-label-custom">Подтвердите пароль *</label>
                                            <input type="password" class="form-control form-control-custom" 
                                                   name="confirm_password" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-warning mt-4">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    После успешной смены пароля вы будете перенаправлены на страницу входа
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" name="change_password" class="btn btn-yellow">
                                        <i class="fas fa-key me-2"></i>Изменить пароль
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Вкладка: Отзывы -->
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <h3 class="section-title">
                                <i class="fas fa-comments me-2"></i>Мои отзывы
                                <?php if ($user['review_count'] > 0): ?>
                                    <span class="badge bg-primary ms-2"><?= $user['review_count'] ?></span>
                                <?php endif; ?>
                            </h3>
                            
                            <?php
                            $user_reviews = [];
                            try {
                                $check_stmt = $pdo->query("SHOW TABLES LIKE 'reviews'");
                                if ($check_stmt->rowCount() > 0) {
                                    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE user_id = ? ORDER BY created_at DESC");
                                    $stmt->execute([$user_id]);
                                    $user_reviews = $stmt->fetchAll();
                                }
                            } catch (Exception $e) {
                                // ignore
                            }
                            ?>
                            
                            <?php if (count($user_reviews) > 0): ?>
                                <?php foreach ($user_reviews as $review): ?>
                                <div class="review-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <small class="text-muted">
                                                <i class="far fa-calendar me-1"></i>
                                                <?= date('d.m.Y', strtotime($review['created_at'])) ?>
                                                <?php if (!empty($review['updated_at'])): ?>
                                                    <span class="ms-3">
                                                        <i class="fas fa-edit"></i> ред.
                                                    </span>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <a href="reviews.php" class="btn btn-sm btn-gradient">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                    <p class="mb-2 fs-5"><?= nl2br(htmlspecialchars($review['review_text'] ?? '')) ?></p>
                                    <?php if (!empty($review['organization'])): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-building me-1"></i>
                                            <?= htmlspecialchars($review['organization']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-comment-slash fa-4x text-muted mb-4" style="opacity: 0.5;"></i>
                                    <h4 class="text-muted mb-3">У вас пока нет отзывов</h4>
                                    <p class="text-muted mb-4">Ваши отзывы будут отображаться здесь</p>
                                    <a href="reviews.php" class="btn btn-gradient">
                                        <i class="fas fa-plus me-2"></i>Добавить первый отзыв
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Вкладка: Админ-панель -->
                        <?php if ($user['role'] == 'admin' || $user['role'] == 'manager'): ?>
                        <div class="tab-pane fade" id="admin" role="tabpanel">
                            <h3 class="section-title">
                                <i class="fas fa-cogs me-2"></i>Панель управления
                            </h3>
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <div class="admin-card">
                                        <div class="admin-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <?php
                                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
                                        $users_count = $stmt->fetch()['count'];
                                        ?>
                                        <h3 class="fw-bold mb-2 text-primary"><?= $users_count ?></h3>
                                        <p class="mb-3">Пользователей</p>
                                        <a href="admin_users.php" class="btn btn-sm btn-gradient">Управление</a>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="admin-card">
                                        <div class="admin-icon">
                                            <i class="fas fa-comments"></i>
                                        </div>
                                        <?php
                                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews");
                                        $reviews_count = $stmt->fetch()['count'];
                                        ?>
                                        <h3 class="fw-bold mb-2 text-primary"><?= $reviews_count ?></h3>
                                        <p class="mb-3">Отзывов</p>
                                        <a href="reviews.php" class="btn btn-sm btn-gradient">Все отзывы</a>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="admin-card">
                                        <div class="admin-icon">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                        <?php
                                        try {
                                            $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews WHERE DATE(created_at) = CURDATE()");
                                            $today_reviews = $stmt->fetch()['count'];
                                        } catch (Exception $e) {
                                            $today_reviews = 0;
                                        }
                                        ?>
                                        <h3 class="fw-bold mb-2 text-primary"><?= $today_reviews ?></h3>
                                        <p class="mb-3">Сегодня</p>
                                        <small class="text-muted">новых отзывов</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Быстрые действия -->
                            <div class="mt-4">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-bolt me-2"></i>Быстрые действия
                                </h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="reviews.php" class="btn btn-outline-primary">
                                        <i class="fas fa-comments me-2"></i>Управление отзывами
                                    </a>
                                    <?php if ($user['role'] == 'admin'): ?>
                                    <a href="admin_users.php" class="btn btn-outline-primary">
                                        <i class="fas fa-users me-2"></i>Управление пользователями
                                    </a>
                                    <a href="admin_settings.php" class="btn btn-outline-primary">
                                        <i class="fas fa-sliders-h me-2"></i>Настройки системы
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Активация вкладок по hash или параметру tab
        document.addEventListener('DOMContentLoaded', function() {
            // Проверяем параметр tab в URL
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            
            // Проверяем hash
            const hash = window.location.hash;
            
            let targetTab = '';
            
            if (tab) {
                targetTab = tab;
            } else if (hash) {
                targetTab = hash.substring(1);
            }
            
            if (targetTab) {
                const triggerEl = document.querySelector(`[data-bs-target="#${targetTab}"]`);
                if (triggerEl) {
                    const tabInstance = new bootstrap.Tab(triggerEl);
                    tabInstance.show();
                }
            }
            
            // Автоматическое скрытие алертов через 5 секунд
            setTimeout(function() {
                document.querySelectorAll('.alert').forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
            
            // Плавная анимация при переключении вкладок
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', function() {
                    const activePane = document.querySelector(this.getAttribute('data-bs-target'));
                    activePane.classList.add('fade-in');
                    setTimeout(() => {
                        activePane.classList.remove('fade-in');
                    }, 500);
                });
            });
            
            // Обработка загрузки файла
            const avatarInput = document.getElementById('avatarInput');
            const fileName = document.getElementById('fileName');
            const avatarUploadBtn = document.querySelector('.avatar-upload-btn');
            
            if (avatarInput) {
                avatarInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        fileName.textContent = this.files[0].name;
                        
                        // Превью загруженного изображения
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const preview = document.querySelector('.avatar-preview') || document.querySelector('.avatar-placeholder');
                            if (preview) {
                                if (preview.tagName === 'IMG') {
                                    preview.src = e.target.result;
                                } else {
                                    const parent = preview.parentNode;
                                    parent.innerHTML = `<img src="${e.target.result}" alt="Аватар" class="avatar-preview" style="width: 100%; height: 100%; object-fit: cover;">`;
                                }
                            }
                        };
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
            
            // Клик по кнопке загрузки аватара
            if (avatarUploadBtn) {
                avatarUploadBtn.addEventListener('click', function() {
                    // Переключаемся на вкладку редактирования
                    const editTab = document.querySelector('[data-bs-target="#edit"]');
                    if (editTab) {
                        new bootstrap.Tab(editTab).show();
                    }
                    
                    // Фокусируемся на поле загрузки файла
                    setTimeout(() => {
                        if (avatarInput) {
                            avatarInput.click();
                        }
                    }, 300);
                });
            }
        });
        
        // Подтверждение смены пароля
        document.addEventListener('submit', function(e) {
            if (e.target.name === 'change_password') {
                const newPassword = document.querySelector('input[name="new_password"]').value;
                const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
                
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Пароли не совпадают!');
                    return false;
                }
                
                if (newPassword.length < 6) {
                    e.preventDefault();
                    alert('Пароль должен содержать минимум 6 символов!');
                    return false;
                }
                
                if (!confirm('Вы уверены, что хотите изменить пароль?')) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Подтверждение удаления аватара
            if (e.target.name === 'delete_avatar') {
                if (!confirm('Вы уверены, что хотите удалить фото профиля?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
        
        // Проверка размера файла перед отправкой
        document.addEventListener('submit', function(e) {
            if (e.target.name === 'update_profile') {
                const avatarInput = document.getElementById('avatarInput');
                if (avatarInput && avatarInput.files.length > 0) {
                    const file = avatarInput.files[0];
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    
                    if (file.size > maxSize) {
                        e.preventDefault();
                        alert('Файл слишком большой! Максимальный размер - 5MB.');
                        return false;
                    }
                    
                    // Проверка типа файла
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (!allowedTypes.includes(file.type)) {
                        e.preventDefault();
                        alert('Допустимы только файлы JPG, PNG или GIF!');
                        return false;
                    }
                }
            }
        });
    </script>
</body>
</html>