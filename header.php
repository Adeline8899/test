<?php
// Проверяем, запущена ли уже сессия
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// --- ОБНОВЛЕННЫЙ ПОДСЧЕТ ТОВАРОВ И ВАЛЮТЫ ---
$cart_count = 0;
$cart_total = 0;
$cart_symbol = '₸'; // По умолчанию

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['price']) && isset($item['quantity'])) {
            $cart_total += $item['price'] * $item['quantity'];
            $cart_count += $item['quantity'];
            // Если в корзине есть товар, берем его символ валюты
            if (isset($item['currency_symbol'])) {
                $cart_symbol = $item['currency_symbol'];
            }
        }
    }
}

// Проверка авторизации пользователя
$isLoggedIn = isset($_SESSION['user_id']);
$userType = $_SESSION['user_type'] ?? 'physical';
$userName = $_SESSION['user']['full_name'] ?? $_SESSION['user']['username'] ?? '';
$userId = $_SESSION['user_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>МехТехСервис Кокшетау - интернет-магазин сельхоззапчастей</title>
    <!-- ОСТАВИЛ ТОЛЬКО ОДИН BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #0056b3;
            --light-blue: #e3f2fd;
            --dark-gray: #333333;
            --light-gray: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: #333;
        }

        /* Верхняя синяя полоса */
        .top-header {
            background-color: #0056b3;
            color: #fff;
            padding: 10px 0;
            font-family: Arial, sans-serif;
        }

        .header-flex-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-brand-box {
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .header-brand-box .highlight {
            color: #ffd100;
        }

        .header-actions-box {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-contacts-group {
            display: flex;
            gap: 15px;
        }

        .top-link {
            color: #fff !important;
            text-decoration: none !important;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-callback-fixed {
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.1);
            color: #fff !important;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            text-decoration: none !important;
            transition: 0.3s;
        }

        .btn-callback-fixed:hover {
            background: #fff;
            color: #0056b3 !important;
        }

        /* --- ЛИЧНЫЙ КАБИНЕТ --- */
        .user-dropdown-container {
            position: relative;
            display: inline-block;
        }

        .user-trigger {
            background: none;
            border: none;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 10px 5px;
        }

        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            min-width: 200px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: none;
            z-index: 1000;
            padding: 8px 0;
            margin-top: 0;
        }

        .user-dropdown-menu::before {
            content: "";
            position: absolute;
            top: -15px;
            left: 0;
            right: 0;
            height: 15px;
            background: transparent;
        }

        .user-dropdown-container:hover .user-dropdown-menu {
            display: block;
        }

        .drop-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px;
            color: #333 !important;
            text-decoration: none !important;
            font-size: 14px;
            transition: 0.2s;
        }

        .drop-item:hover {
            background: #f8f9fa;
            color: #0056b3 !important;
        }

        /* --- MAIN HEADER (Белый) --- */
        .main-header {
            padding: 25px 0;
            background: #fff;
        }

        .main-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ЛОГОТИП */
        .logo-section {
            flex: 0 0 250px;
            margin-top: -5px;
        }

        .logo-img-fixed {
            max-width: 220px;
            height: auto;
            display: block;
        }

        /* ПОИСК */
        .search-section {
            flex: 1;
            margin: 0 30px;
        }

        .search-form {
            display: flex;
            border: 2px solid #0056b3;
            border-radius: 4px;
            overflow: hidden;
        }

        .search-input {
            flex: 1;
            border: none;
            padding: 10px 15px;
            outline: none;
        }

        .search-btn-icon {
            background: #0056b3;
            color: #fff;
            border: none;
            padding: 0 20px;
            cursor: pointer;
        }

        /* Основная шапка */
        .main-header {
            background-color: white;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }

        /* ВЫПАДАЮЩИЙ КАТАЛОГ - ИСПРАВЛЕННЫЙ Z-INDEX */
        .catalog-dropdown {
            position: relative;
            list-style: none;
            z-index: 9999 !important;
        }

        .catalog-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 270px;
            background: #fff;
            border: 1px solid #d1d1d1;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 5px 0;
            margin: 0;
            display: none;
            z-index: 1000;
            border-radius: 4px;
        }

        .catalog-dropdown:hover .catalog-menu {
            display: block;
        }

        .cat-item {
            position: relative;
            list-style: none;
        }

        .cat-item>a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .cat-item:hover>a {
            background: #f0f7ff;
            color: #0056b3;
        }

        .arrow-right::after {
            content: '›';
            font-size: 18px;
            color: #ccc;
            font-weight: normal;
        }

        .cat-submenu {
            position: absolute;
            top: -5px;
            left: 100%;
            width: 230px;
            background: #fff;
            border: 1px solid #d1d1d1;
            box-shadow: 15px 5px 35px rgba(0, 0, 0, 0.1);
            display: none;
            padding: 10px 0;
            border-radius: 0 4px 4px 0;
        }

        .cat-item:hover .cat-submenu {
            display: block;
        }

        .submenu-header {
            padding: 5px 20px 8px;
            font-size: 11px;
            color: #a0a0a0;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #f0f0f0;
            margin-bottom: 5px;
        }

        .cat-submenu a {
            display: block;
            padding: 8px 20px;
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        .cat-submenu a:hover {
            background: #f8f9fa;
            color: #007bff;
            padding-left: 25px;
        }

        .catalog-footer {
            padding: 10px 15px;
            margin-top: 5px;
        }

        .btn-minimal-blue {
            display: block;
            text-align: center;
            background: #0056b3;
            color: #fff !important;
            padding: 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-minimal-blue:hover {
            background: #1764b5ff;
        }

        /* Меню навигации */
        .main-nav {
            background-color: var(--primary-blue);
        }

        .main-nav .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 12px 20px !important;
            transition: background-color 0.3s;
        }

        .main-nav .nav-link:hover {
            background-color: #004494;
        }

        /* КОРЗИНА - ИСПРАВЛЕНО: убрал margin-left: 101px и другие странные отступы */
        .cart-section {
            position: relative;
        }

        .cart-widget-minimal {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px;
            text-decoration: none !important;
            color: inherit;
            margin-right: 20px;
        }

        .cart-icon-top {
            position: relative;
            font-size: 32px;
            color: #0056b3;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ffd100;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50%;
            border: 2px solid #fff;
            min-width: 22px;
            text-align: center;
            font-weight: bold;
            display: <?= $cart_count > 0 ? 'block' : 'none' ?>;
            transition: all 0.3s ease;
            transform-origin: center;
        }

        .cart-badge.pulse {
            animation: pulse 0.5s ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }

        /* Убрал странные стили для col-md-3 */
        .cart-container {
            display: flex;
            align-items: center;
        }

        /* Прячем панель Google сверху */
        .skiptranslate,
        .goog-te-banner-frame,
        #goog-gt-tt,
        .goog-te-balloon-frame {
            display: none !important;
            visibility: hidden !important;
        }

        /* Сбрасываем принудительные отступы сверху */
        body {
            top: 0 !important;
            position: static !important;
        }

        html {
            margin-top: 0 !important;
        }

        /* Убираем подсветку текста при наведении */
        .goog-text-highlight {
            background: none !important;
            box-shadow: none !important;
        }

        .my-lang-wrapper {
            display: inline-block;
            position: relative;
            margin: 10px;
        }

        .my-lang-btn {
            background: #0056b3;
            color: white !important;
            border: 1px solid #fff;
            padding: 8px 15px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            text-transform: uppercase;
        }

        .my-lang-btn:hover {
            background: #004494;
        }

        @media (max-width: 991px) {
            .catalog-menu {
                width: 100%;
                position: static;
                box-shadow: none;
                border: none;
                border-top: 1px solid #ddd;
                display: none;
            }

            .catalog-dropdown.active .catalog-menu {
                display: block;
            }

            .user-dropdown-menu {
                position: fixed;
                top: 60px;
                right: 15px;
                left: 15px;
            }
            
            .main-row {
                flex-wrap: wrap;
            }
            
            .logo-section {
                flex: 0 0 100%;
                text-align: center;
                margin-top: 0;
                margin-bottom: 15px;
            }
            
            .search-section {
                margin: 10px 0;
                order: 3;
                width: 100%;
            }
            
            .cart-section {
                order: 2;
            }
            
            .my-lang-wrapper {
                order: 4;
                margin: 10px 0;
            }
        }
    </style>
</head>

<body>
    <div class="top-header">
        <div class="container">
            <div class="header-flex-wrapper">
                <div class="header-brand-box">
                    ИНТЕРНЕТ-МАГАЗИН <span class="highlight">СЕЛЬХОЗЗАПЧАСТЕЙ</span>
                </div>
                <div class="header-actions-box">
                    <div class="header-contacts-group">
                        <a href="tel:+77764052323" class="top-link"><i class="fas fa-phone-alt"></i> +7 776 405 2323</a>
                        <a href="mailto:Mts_parts@mail.ru" class="top-link"><i class="fas fa-envelope"></i>
                            Mts_parts@mail.ru</a>
                    </div>
                    <a href="+77764052323" class="btn-callback-fixed" id="callbackHeaderBtn">
                        <i class="fas fa-headset"></i> <span>Заказать звонок</span>
                    </a>
                    <div class="user-auth-area">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="user-dropdown-container">
                                <button class="user-trigger">
                                    <i class="fas fa-user-circle"></i>
                                    <div class="user-txt">
                                        <span
                                            class="u-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Физ. лицо'); ?></span>
                                    </div>
                                    <i class="fas fa-caret-down"></i>
                                </button>
                                <div class="user-dropdown-menu">
                                    <a href="profile.php" class="drop-item"><i class="fas fa-user-cog"></i> Личный
                                        кабинет</a>
                                    <a href="orders.php" class="drop-item"><i class="fas fa-box"></i> Мои заказы</a>
                                    <div class="drop-divider"></div>
                                    <a href="logout.php" class="drop-item logout-red"><i class="fas fa-sign-out-alt"></i>
                                        Выйти</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="auth-guest-group" style="display: flex; gap: 10px; align-items: center;">
                                <a href="login.php" style="color: white; text-decoration: none; font-weight: 600;">
                                    <i class="fas fa-sign-in-alt"></i> Вход
                                </a>
                                <span style="color: rgba(255,255,255,0.4);">|</span>
                                <a href="register.php" style="color: white; text-decoration: none; font-weight: 600;">
                                    <i class="fas fa-user-plus"></i> Регистрация
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="main-header">
        <div class="container">
            <div class="main-row">
                <div class="logo-section">
                    <a href="index.php">
                        <img src="image/Logo_RGB.png" alt="MTS" class="logo-img-fixed">
                    </a>
                </div>

                <div class="search-section">
                    <form action="products.php" method="get" class="search-form">
                        <input type="text" name="search" placeholder="Поиск по названию, артикулу или категории..."
                            class="search-input">
                        <button type="submit" class="search-btn-icon"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <div class="cart-section">
                    <a href="cart.php" class="cart-widget-minimal">
                        <div class="cart-icon-top">
                            <i class="fas fa-shopping-basket"></i>
                            <span class="cart-badge" id="cart-count-badge"><?= $cart_count ?></span>
                        </div>
                    </a>
                </div>

                <div class="my-lang-wrapper">
                    <button class="my-lang-btn" onclick="setLanguage('ru')">RU</button>
                    <button class="my-lang-btn" onclick="setLanguage('kk')">KAZ</button>
                </div>

                <div id="google_translate_element"></div>
            </div>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg main-nav">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <i class="fas fa-bars text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item catalog-dropdown">
                        <a class="nav-link dropdown-toggle" href="catalog.php" id="catalogDropdown">
                            <i class="fas fa-bars me-2"></i> КАТАЛОГ
                        </a>

                        <ul class="catalog-menu">
                            <li class="cat-item">
                                <a href="products.php?category=Запчасти+и+двигатели+на+трактора">Запчасти и двигатели на
                                    трактора<span class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Бренды тракторов</div>
                                    <a href="#">Caterpillar</a>
                                    <a href="#">Cummins</a>
                                    <a href="#">Deutz</a>
                                    <a href="#">John Deere</a>
                                    <a href="#">New Holland</a>

                                </div>
                            </li>

                            <li class="cat-item">
                                <a href="products.php?category=Запчасти+на+комбайны">Запчасти на комбайны <span
                                        class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Бренды комбайнов</div>
                                        <a href="#">Claas</a>
                                        <a href="#">Caterpillar</a>
                                        <a href="#">Challenger</a>
                                        <a href="#">John Deere</a>
                                        <a href="#">Laverda</a>
                                        <a href="#">New Holland</a>
                                </div>
                            </li>

                            <li class="cat-item">
                                <a href="products.php?category=Запчасти+на+сеноуборочную+технику">Сеноуборочная техника
                                    <span class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Техника</div>
                                    <a href="#">Косилки</a>
                                    <a href="#">Грабли</a>
                                    <a href="#">Пресс-подборщики</a>
                                </div>
                            </li>

                            <li class="cat-item">
                                <a href="products.php?category=Автокосметика">Автокосметика <span
                                        class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Масла</div>
                                    <a href="#">Pemco</a>
                                    <a href="#">Kixx</a>

                                </div>
                            </li>

                            <li class="cat-item">
                                <a href="products.php?category=Аккумуляторы">Аккумуляторы <span
                                        class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Бренды АКБ</div>
                                    <a href="#">Varta</a>
                                    <a href="#">Mutlu</a>
                                    <a href="#">Titan</a>

                                </div>
                            </li>

                            <li class="cat-item">
                                <a href="products.php?category=Запчасти+на+посевную+технику">Запчасти на Посевную
                                    Технику <span class="arrow-right"></span></a>
                                <div class="cat-submenu">
                                    <div class="submenu-header">Компоненты</div>
                                    <a href="#">Насосы НШ</a>
                                    <a href="#">Гидроцилиндры</a>
                                    <a href="#">РВД шланги</a>
                                </div>
                            </li>

                            <li class="catalog-footer">
                                <a href="catalog.php" class="btn-minimal-blue">Весь каталог</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="schemes.php"><i
                                class="fas fa-project-diagram me-1"></i> СХЕМЫ</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><i class="fas fa-info-circle me-1"></i> О
                            КОМПАНИИ</a></li>
                    <li class="nav-item"><a class="nav-link" href="brands.php"><i class="fas fa-tags me-1"></i>
                            БРЕНДЫ</a></li>
                    <li class="nav-item"><a class="nav-link" href="delivery.php"><i class="fas fa-truck me-1"></i>
                            ДОСТАВКА</a></li>
                    <li class="nav-item"><a class="nav-link" href="warranty.php"><i class="fas fa-shield-alt me-1"></i>
                            ГАРАНТИИ</a></li>
                    <li class="nav-item"><a class="nav-link" href="reviews.php"><i class="fas fa-star me-1"></i>
                            ОТЗЫВЫ</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacts.php"><i
                                class="fas fa-address-book me-1"></i> КОНТАКТЫ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-fluid py-3">
        <div class="container">

            <script>
                // Глобальная функция для обновления счетчика корзины
                function updateCartCount(count) {
                    const badge = document.getElementById('cart-count-badge');
                    if (badge) {
                        // Добавляем анимацию при изменении
                        if (parseInt(badge.textContent) !== count) {
                            badge.classList.add('pulse');
                            setTimeout(() => badge.classList.remove('pulse'), 500);
                        }
                        
                        badge.textContent = count;
                        badge.style.display = count > 0 ? 'block' : 'none';
                    }
                }

                // Функция для обновления всего хедера
                function updateHeaderCart() {
                    fetch('get_cart_count.php')
                        .then(response => response.json())
                        .then(data => {
                            updateCartCount(data.count);
                        })
                        .catch(error => console.error('Error:', error));
                }

                document.addEventListener('DOMContentLoaded', function () {
                    const catalogDropdown = document.querySelector('.catalog-dropdown');
                    const catalogLink = document.getElementById('catalogDropdown');

                    if (window.innerWidth <= 991) {
                        catalogLink.addEventListener('click', function (e) {
                            e.preventDefault();
                            catalogDropdown.classList.toggle('active');
                        });
                    }

                    document.getElementById('callbackHeaderBtn').addEventListener('click', function (e) {
                        e.preventDefault();
                        alert('Открыть форму обратного звонка');
                    });

                    // Проверяем, нужно ли обновить счетчик после добавления товара
                    if (sessionStorage.getItem('cartUpdated')) {
                        updateHeaderCart();
                        sessionStorage.removeItem('cartUpdated');
                    }
                });
                
                // Функция, которую вызывает сам Google при загрузке
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'ru',
                        includedLanguages: 'ru,kk',
                        autoDisplay: false
                    }, 'google_translate_element');
                }

                // Главная функция смены языка
                function setLanguage(lang) {
                    const combo = document.querySelector('.goog-te-combo');
                    if (combo) {
                        combo.value = lang;
                        combo.dispatchEvent(new Event('change'));
                    } else {
                        // Если пользователь нажал слишком быстро, пока Google не загрузился
                        console.log("Ожидание загрузки переводчика...");
                        setTimeout(() => setLanguage(lang), 500);
                    }
                }

                // Принудительное удаление полоски Google, если она вылезет
                (function hideGooglePanel() {
                    const frame = document.querySelector('.goog-te-banner-frame');
                    if (frame) frame.style.display = 'none';
                    document.body.style.top = '0';
                    setTimeout(hideGooglePanel, 500);
                })();
                
                // Обновляем счетчик при загрузке страницы
                if (performance.navigation.type === 1 || performance.navigation.type === 0) {
                    fetch('get_cart_count.php')
                        .then(response => response.json())
                        .then(data => {
                            updateCartCount(data.count);
                        })
                        .catch(error => console.error('Error:', error));
                }

                // Для кэшированных страниц
                window.addEventListener('pageshow', function(event) {
                    if (event.persisted) {
                        updateHeaderCart();
                    }
                });
                
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'ru',
                        includedLanguages: 'ru,kk',
                        autoDisplay: false,
                        setCookie: true // Google сам запомнит выбор в куки браузера
                    }, 'google_translate_element');
                }
            </script>
            <script type="text/javascript"
                src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>