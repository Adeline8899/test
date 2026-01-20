<?php
// about.php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О компании - МехТехСервис Кокшетау</title>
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
            --success-green: #28a745;
            --warning-orange: #ffc107;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark-gray);
            line-height: 1.6;
        }
        
        /* Временный header */
        .temp-header {
            background-color: var(--primary-blue);
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .temp-header a {
            color: white;
            text-decoration: none;
        }
        
        /* Основной контейнер */
        .about-container {
            max-width: 1200px;
            margin: 0 auto 40px;
            padding: 0 15px;
        }
        
        /* Заголовок страницы */
        .page-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 40px 20px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        
        .page-header:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }
        
        .page-header h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .page-header p {
            font-size: 20px;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        
        /* Навигация по разделам */
        .about-nav {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 40px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            position: sticky;
            top: 20px;
            z-index: 100;
        }
        
        .about-nav h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
        }
        
        .nav-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            color: var(--dark-gray);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            background: var(--light-gray);
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .nav-link:hover {
            background: var(--light-blue);
            color: var(--primary-blue);
            transform: translateX(5px);
            border-left-color: var(--primary-blue);
        }
        
        .nav-link i {
            margin-right: 10px;
            color: var(--primary-blue);
            font-size: 18px;
            width: 24px;
            text-align: center;
        }
        
        /* Основное содержимое */
        .about-content {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        /* Секции */
        .section {
            margin-bottom: 50px;
            padding-bottom: 40px;
            border-bottom: 1px solid var(--border-color);
            scroll-margin-top: 100px;
        }
        
        .section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-blue);
        }
        
        .section-icon {
            background: var(--light-blue);
            color: var(--primary-blue);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 25px;
            font-size: 24px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 86, 179, 0.1);
        }
        
        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0;
        }
        
        /* Карточки преимуществ */
        .advantages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        .advantage-card {
            background: var(--light-gray);
            border-radius: 10px;
            padding: 30px 25px;
            text-align: center;
            border-top: 4px solid var(--primary-blue);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .advantage-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            background: white;
        }
        
        .advantage-icon {
            font-size: 48px;
            color: var(--primary-blue);
            margin-bottom: 20px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .advantage-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 15px;
        }
        
        /* Статистика */
        .stats-container {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            border-radius: 12px;
            padding: 50px 30px;
            margin: 40px 0;
            color: white;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        
        .stat-item {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 18px;
            opacity: 0.9;
        }
        
        /* Сервисы */
        .services-container {
            margin: 40px 0;
        }
        
        .service-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
            padding: 25px;
            background: var(--light-gray);
            border-radius: 10px;
            border-left: 5px solid var(--primary-blue);
            transition: all 0.3s;
        }
        
        .service-item:hover {
            background: var(--light-blue);
            transform: translateX(10px);
        }
        
        .service-icon {
            background: var(--primary-blue);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 25px;
            flex-shrink: 0;
            font-size: 22px;
        }
        
        .service-content {
            flex: 1;
        }
        
        .service-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 10px;
        }
        
        /* Контактная информация */
        .contact-section {
            background: var(--light-blue);
            border-radius: 12px;
            padding: 40px;
            margin-top: 40px;
            border: 2px solid var(--primary-blue);
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .contact-card h4 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
        }
        
        .contact-card h4 i {
            margin-right: 10px;
        }
        
        .contact-info {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        
        .contact-info i {
            color: var(--primary-blue);
            margin-right: 15px;
            margin-top: 3px;
            width: 20px;
        }
        
        /* Миссия и ценности */
        .mission-values {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .mission-card, .values-card {
            background: var(--light-gray);
            border-radius: 10px;
            padding: 30px;
            border-top: 4px solid var(--primary-blue);
        }
        
        .values-card {
            border-top-color: var(--success-green);
        }
        
        .mission-card h3, .values-card h3 {
            color: var(--dark-gray);
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .values-list {
            list-style: none;
            padding: 0;
        }
        
        .values-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        
        .values-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--success-green);
            font-weight: bold;
            font-size: 18px;
        }
        
        /* Кнопка обратной связи */
        .cta-button {
            text-align: center;
            margin: 50px 0 30px;
        }
        
        .btn-primary-large {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border: none;
            padding: 18px 45px;
            font-size: 20px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }
        
        .btn-primary-large:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 86, 179, 0.3);
            color: white;
        }
        
        /* Адаптивность */
        @media (max-width: 992px) {
            .page-header h1 {
                font-size: 36px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .section-icon {
                margin-bottom: 20px;
                margin-right: 0;
            }
            
            .nav-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 30px 15px;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
            
            .page-header p {
                font-size: 18px;
            }
            
            .about-content {
                padding: 25px;
            }
            
            .nav-links {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .advantages-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .service-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            
            .service-icon {
                margin-right: 0;
                margin-bottom: 20px;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .mission-values {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-number {
                font-size: 36px;
            }
        }
        
        /* Временный footer */
        .temp-footer {
            background-color: #333;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-column h5 {
            color: white;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .footer-column a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s;
        }
        
        .footer-column a:hover {
            color: white;
            text-decoration: underline;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #aaa;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Временный header -->
    <div class="temp-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <a href="index.php" style="font-size: 24px; font-weight: bold;">
                        <i class="fas fa-tractor me-2"></i>МехТехСервис Кокшетау
                    </a>
                </div>
                <div class="col-md-8 text-end">
                    <a href="index.php" class="me-3">Главная</a>
                    <a href="catalog.php" class="me-3">Каталог</a>
                    <a href="about.php" class="me-3">О компании</a>
                    <a href="cart.php" class="me-3">Корзина</a>
                    <a href="login.php">Вход</a>
                </div>
            </div>
        </div>
    </div>

    <div class="about-container">
        <!-- Заголовок страницы -->
        <div class="page-header">
            <h1><i class="fas fa-building me-3"></i>О компании</h1>
            <p>ТОО «МехТехСервис Кокшетау» - надежный партнер в сфере сельскохозяйственной техники и запчастей</p>
        </div>
        
        <!-- Навигация по разделам -->
        <div class="about-nav">
            <h3><i class="fas fa-list me-2"></i>Быстрая навигация</h3>
            <div class="nav-links">
                <a href="#about-us" class="nav-link">
                    <i class="fas fa-info-circle"></i> О нас
                </a>
                <a href="#services" class="nav-link">
                    <i class="fas fa-cogs"></i> Услуги
                </a>
                <a href="#advantages" class="nav-link">
                    <i class="fas fa-star"></i> Преимущества
                </a>
                <a href="#mission" class="nav-link">
                    <i class="fas fa-bullseye"></i> Миссия
                </a>
                <a href="#activities" class="nav-link">
                    <i class="fas fa-briefcase"></i> Деятельность
                </a>
                <a href="#contact" class="nav-link">
                    <i class="fas fa-map-marker-alt"></i> Контакты
                </a>
            </div>
        </div>
        
        <!-- Основное содержимое -->
        <div class="about-content">
            <!-- Раздел 1: О нас -->
            <div class="section" id="about-us">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h2 class="section-title">О компании «МехТехСервис Кокшетау»</h2>
                </div>
                
                <div class="row">
                    <div class="col-lg-8">
                        <p><strong>ТОО «МехТехСервис Кокшетау»</strong> - динамично развивающаяся компания, основанная в 2022 году и специализирующаяся на комплексном обслуживании сельскохозяйственной техники и поставке оригинальных запчастей.</p>
                        
                        <p>Мы расположены в сердце сельскохозяйственного региона Казахстана - городе Кокшетау, что позволяет нам глубоко понимать потребности аграриев и оперативно реагировать на вызовы агропромышленного комплекса.</p>
                        
                        <p>Наша компания объединила лучших специалистов с многолетним опытом работы в сфере сельхозтехники, что позволяет нам предлагать клиентам не просто товары, а комплексные решения для эффективной работы в поле.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-card">
                            <h4><i class="fas fa-map-marked-alt"></i> Наш адрес</h4>
                            <div class="contact-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Адрес:</strong><br>
                                    г. Кокшетау, 020000<br>
                                    АКМОЛИНСКАЯ ОБЛАСТЬ<br>
                                    ул. Е.Н.АУЕЛЬБЕКОВА, Д. 179
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Телефон:</strong><br>
                                    +7 776 405 2323
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email:</strong><br>
                                    Mts_parts@mail.ru
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Статистика -->
                <div class="stats-container">
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number">3+</div>
                            <div class="stat-label">Лет на рынке</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">1000+</div>
                            <div class="stat-label">Постоянных клиентов</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">5000+</div>
                            <div class="stat-label">Наименований товаров</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Поддержка клиентов</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 2: Услуги -->
            <div class="section" id="services">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h2 class="section-title">Наши услуги</h2>
                </div>
                
                <div class="services-container">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-engine"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Капитальный ремонт дизельных двигателей</h3>
                            <p><strong>Качественный ремонт американских и европейских дизельных двигателей</strong>. Специализируемся на капитальном ремонте ДВС, КПП, редукторов и форсунок для сельхозтехники.</p>
                            <ul>
                                <li>Капитальный ремонт двигателей всех типов</li>
                                <li>Восстановление ДВС, КПП, редукторов</li>
                                <li>Ремонт и регулировка форсунок</li>
                                <li>Диагностика и дефектовка систем</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Ремонт головок блоков цилиндров (ГБЦ)</h3>
                            <p><strong>Профессиональный ремонт ГБЦ</strong> с применением современного оборудования. Восстанавливаем геометрию, проводим замену седел клапанов, направляющих втулок.</p>
                            <ul>
                                <li>Фрезерование и шлифовка привалочных плоскостей</li>
                                <li>Замена направляющих втулок и седел клапанов</li>
                                <li>Гидравлические испытания на герметичность</li>
                                <li>Комплексная диагностика ГБЦ</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Запасные части для двигателей</h3>
                            <p><strong>Оригинальные запчасти для двигателей ведущих производителей</strong>. Предлагаем полный спектр деталей для капитального и текущего ремонта.</p>
                            <ul>
                                <li>Запасные части для двигателей John Deere</li>
                                <li>Детали для Caterpillar и Deutz</li>
                                <li>Поршневые группы, коленчатые валы, шатуны</li>
                                <li>Топливная аппаратура и системы охлаждения</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-oil-can"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Европейские моторные масла PEMCO</h3>
                            <p><strong>Качественные европейские масла</strong> для всех типов сельхозтехники и спецтехники. Обеспечиваем защиту двигателей в экстремальных условиях.</p>
                            <ul>
                                <li>Моторные масла PEMCO - полный синтез и полусинтез</li>
                                <li>Трансмиссионные и гидравлические масла</li>
                                <li>Специальные смазки для сельхозтехники</li>
                                <li>Консультации по подбору масел</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-tire"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Шины премиум-класса</h3>
                            <p><strong>Качественные шины производства Турции и Индии</strong> для сельхозтехники, строительной и спецтехники. Оптимальное сочетание цены и качества.</p>
                            <ul>
                                <li>Шины для тракторов и комбайнов</li>
                                <li>Покрышки для погрузчиков и экскаваторов</li>
                                <li>Всесезонные и специальные шины</li>
                                <li>Шиномонтаж и балансировка</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-globe-europe"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Поставки запчастей из Европы для комбайнов</h3>
                            <p><strong>Прямые поставки оригинальных запчастей из Европы</strong> для современных комбайнов. Работаем напрямую с производителями.</p>
                            <ul>
                                <li>Запчасти для комбайнов CLAAS, John Deere, New Holland</li>
                                <li>Детали для Challenger и Laverda</li>
                                <li>Ремонтные комплекты и узлы агрегатов</li>
                                <li>Электронные модули и датчики</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5 p-4" style="background: var(--light-blue); border-radius: 10px; border-left: 5px solid var(--primary-blue);">
                    <h4 class="text-primary mb-3"><i class="fas fa-check-circle me-2"></i>Преимущества наших услуг:</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Опытные специалисты</strong> с многолетним стажем работы</p>
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Современное оборудование</strong> для диагностики и ремонта</p>
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Гарантия качества</strong> на все виды работ и запчасти</p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Прямые поставки</strong> от европейских производителей</p>
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Конкурентные цены</strong> за счет работы без посредников</p>
                            <p><i class="fas fa-check text-success me-2"></i> <strong>Срочное выполнение</strong> заказов в сезон уборочной кампании</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 3: Основные виды деятельности -->
            <div class="section" id="activities">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h2 class="section-title">Основные виды деятельности</h2>
                </div>
                
                <div class="services-container">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Розничная торговля</h3>
                            <p><strong>Розничная торговля автомобильными деталями, узлами и принадлежностями</strong> в торговых объектах с торговой площадью менее 2000 кв.м. Мы предлагаем широкий ассортимент оригинальных запчастей для сельскохозяйственной техники ведущих мировых производителей.</p>
                            <p>Наш магазин площадью 1500 кв.м. оборудован современными системами хранения и выдачи товаров, что позволяет оперативно обслуживать клиентов и поддерживать оптимальные запасы.</p>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Техническое обслуживание и ремонт</h3>
                            <p><strong>Техническое обслуживание и ремонт автомобилей</strong>, за исключением произведенных станциями технического обслуживания, находящимися на придорожной полосе. Наша сервисная станция оснащена современным диагностическим оборудованием и инструментами.</p>
                            <p>Мы специализируемся на обслуживании и ремонте тракторов, комбайнов, сеялок и другой сельскохозяйственной техники, предлагая полный спектр услуг от диагностики до капитального ремонта.</p>
                        </div>
                    </div>
                    
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Продажа сельхозтехники</h3>
                            <p><strong>Реализация новой и восстановленной сельскохозяйственной техники</strong>. Мы являемся официальными дилерами ведущих производителей сельхозтехники в Казахстане и предлагаем выгодные условия приобретения с гарантийным обслуживанием.</p>
                            <p>Наша компания предоставляет полный цикл услуг: от подбора техники под конкретные задачи клиента до обучения операторов и послепродажного обслуживания.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 4: Наши преимущества -->
            <div class="section" id="advantages">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h2 class="section-title">Наши преимущества</h2>
                </div>
                
                <div class="advantages-grid">
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="advantage-title">Гарантия качества</h4>
                        <p>Все запчасти проходят тщательную проверку и имеют сертификаты качества. Мы работаем только с проверенными поставщиками и производителями.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4 class="advantage-title">Быстрая доставка</h4>
                        <p>Доставка по Акмолинской области - 1-2 дня, по Казахстану - 3-5 дней. Имеем собственный транспорт для срочных поставок.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="advantage-title">Профессиональная консультация</h4>
                        <p>Наши специалисты с опытом работы от 10 лет помогут подобрать оптимальное решение для вашей техники.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4 class="advantage-title">Индивидуальный подход</h4>
                        <p>Разрабатываем индивидуальные условия сотрудничества для каждого клиента, включая отсрочку платежа и специальные цены.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4 class="advantage-title">Собственный сервис</h4>
                        <p>Имеем современный сервисный центр с оборудованием для ремонта любой сложности. Гарантия на все виды работ.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h4 class="advantage-title">Широкий ассортимент</h4>
                        <p>Более 5000 наименований запчастей в наличии. Поставляем детали для всех основных марок сельхозтехники.</p>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 5: Миссия и ценности -->
            <div class="section" id="mission">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h2 class="section-title">Миссия и ценности компании</h2>
                </div>
                
                <div class="mission-values">
                    <div class="mission-card">
                        <h3><i class="fas fa-bullseye me-2"></i>Наша миссия</h3>
                        <p>Способствовать развитию агропромышленного комплекса Казахстана, обеспечивая сельхозпроизводителей надежной техникой, качественными запчастями и профессиональным сервисом, повышая тем самым эффективность и рентабельность сельскохозяйственного производства.</p>
                        <p>Мы стремимся быть не просто поставщиком, а надежным партнером, который понимает специфику сельскохозяйственного бизнеса и готов предложить комплексные решения для его развития.</p>
                    </div>
                    
                    <div class="values-card">
                        <h3><i class="fas fa-heart me-2"></i>Наши ценности</h3>
                        <ul class="values-list">
                            <li><strong>Качество</strong> - мы гарантируем высокое качество всех товаров и услуг</li>
                            <li><strong>Надежность</strong> - мы выполняем свои обязательства в срок</li>
                            <li><strong>Профессионализм</strong> - наши специалисты постоянно повышают квалификацию</li>
                            <li><strong>Клиентоориентированность</strong> - интересы клиента всегда на первом месте</li>
                            <li><strong>Инновации</strong> - внедряем современные технологии и решения</li>
                            <li><strong>Ответственность</strong> - отвечаем за результат своей работы</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 6: Сертификаты и партнеры -->
            <div class="section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h2 class="section-title">Сертификаты и партнеры</h2>
                </div>
                
                <p>ТОО «МехТехСервис Кокшетау» является официальным дилером и сервисным партнером ведущих производителей сельскохозяйственной техники:</p>
                
                <div class="advantages-grid" style="margin-top: 30px;">
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4 class="advantage-title">Сертифицированный дилер</h4>
                        <p>Имеем официальные дилерские сертификаты от производителей сельхозтехники. Все товары сопровождаются гарантийными талонами.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4 class="advantage-title">Прямые поставки</h4>
                        <p>Работаем напрямую с производителями, что позволяет предлагать конкурентные цены без посредников.</p>
                    </div>
                    
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="advantage-title">Партнерская сеть</h4>
                        <p>Сотрудничаем с более чем 20 производителями запчастей и 50 поставщиками по всему миру.</p>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 7: Контактная информация -->
            <div class="section" id="contact">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h2 class="section-title">Контактная информация</h2>
                </div>
                
                <div class="contact-section">
                    <div class="contact-grid">
                        <div class="contact-card">
                            <h4><i class="fas fa-clock"></i> Режим работы</h4>
                            <div class="contact-info">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>Понедельник - Пятница:</strong><br>
                                    9:00 - 18:00
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>Суббота:</strong><br>
                                   Выходной
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>Воскресенье:</strong><br>
                                    Выходной
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <h4><i class="fas fa-phone"></i> Контакты</h4>
                            <div class="contact-info">
                                <i class="fas fa-phone-alt"></i>
                                <div>
                                    <strong>Телефон:</strong><br>
                                    +7 776 405 2323
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email:</strong><br>
                                    Mts_parts@mail.ru<br>
                                    
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-globe"></i>
                                <div>
                                    <strong>Сайт:</strong><br>
                                    www.mechtehservis.kz
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <h4><i class="fas fa-map-marked-alt"></i> Адрес</h4>
                            <div class="contact-info">
                                <i class="fas fa-map-pin"></i>
                                <div>
                                    <strong>Юридический адрес:</strong><br>
                                    020000, АКМОЛИНСКАЯ ОБЛАСТЬ,<br>
                                    ГОРОД КОКШЕТАУ,<br>
                                    УЛ. Е.Н.АУЕЛЬБЕКОВА, Д. 179
                                </div>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-warehouse"></i>
                                <div>
                                    <strong>Склад и сервис:</strong><br>
                                    Тот же адрес<br>
                                    Площадь: 1500 кв.м.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Кнопка обратной связи -->
            <div class="cta-button">
                <a href="contacts.php" class="btn-primary-large">
                    <i class="fas fa-comments"></i> Связаться с нами
                </a>
            </div>
        </div>
    </div>
    
    <!-- Временный footer -->
    <div class="temp-footer">
        <div class="container">
            <div class="footer-links">
                <div class="footer-column">
                    <h5>ТОО «МехТехСервис Кокшетау»</h5>
                    <p style="color: #ccc; margin-bottom: 15px;">Надежный партнер в сфере сельскохозяйственной техники и запчастей с 2022 года</p>
                </div>
                
                <div class="footer-column">
                    <h5>Каталог</h5>
                    <a href="catalog.php">Все товары</a>
                    <a href="brands.php">Бренды</a>
                    <a href="contacts.php">Контакты</a>
                    <a href="about.php">О компании</a>
                </div>
                
                <div class="footer-column">
                    <h5>Услуги</h5>
                    <a href="about.php#services">Ремонт двигателей</a>
                    <a href="about.php#services">Запчасти</a>
                    <a href="about.php#services">Моторные масла</a>
                    <a href="about.php#services">Шины</a>
                </div>
                
                <div class="footer-column">
                    <h5>Контакты</h5>
                    <a href="contacts.php">Контактная информация</a>
                    <a href="contacts.php">Обратная связь</a>
                    <a href="contacts.php">Как добраться</a>
                    <a href="contacts.php">Реквизиты</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 ТОО «МехТехСервис Кокшетау». Все права защищены.</p>
                <p>г. Кокшетау, ул. Ауельбекова 179 | Телефон: +7 776 405 23 23</p>
            </div>
        </div>
    </div>
</body>
</html>