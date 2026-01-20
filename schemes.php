<?php
// schemes.php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Схемы сельхозтехники - МехТехСервис Кокшетау</title>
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
        .schemes-container {
            max-width: 1200px;
            margin: 0 auto 40px;
            padding: 0 15px;
        }
        
        /* Заголовок страницы */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-blue);
        }
        
        .page-header h1 {
            color: var(--primary-blue);
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .page-header p {
            font-size: 18px;
            color: var(--medium-gray);
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Форма фильтров */
        .filters-container {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .filters-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .filters-subtitle {
            font-size: 16px;
            color: var(--medium-gray);
            text-align: center;
            margin-bottom: 25px;
            font-style: italic;
        }
        
        /* Таблица фильтров */
        .filters-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .filters-table th {
            background: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
            text-align: center;
            padding: 15px;
            border: 1px solid var(--border-color);
            font-size: 16px;
        }
        
        .filters-table td {
            padding: 12px;
            border: 1px solid var(--border-color);
            text-align: center;
            background: white;
        }
        
        .filter-select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 15px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
            outline: none;
        }
        
        /* Категории схем */
        .categories-container {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .categories-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 25px;
            text-align: center;
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .category-btn {
            background: var(--light-gray);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 15px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-gray);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-btn:hover {
            background: var(--light-blue);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .category-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }
        
        /* Результаты поиска - ТЕКСТОВЫЙ ФОРМАТ */
        .results-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .results-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-blue);
        }
        
        /* Список схем в текстовом формате */
        .schemes-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .scheme-item {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid var(--primary-blue);
            transition: all 0.3s;
        }
        
        .scheme-item:hover {
            background: var(--light-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
        }
        
        .scheme-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .scheme-model {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .scheme-details {
            margin-bottom: 15px;
        }
        
        .detail-item {
            display: flex;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--medium-gray);
            min-width: 100px;
        }
        
        .detail-value {
            color: var(--dark-gray);
        }
        
        .scheme-action {
            text-align: right;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }
        
        .btn-view {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: var(--secondary-blue);
            transform: translateY(-1px);
        }
        
        /* Список деталей (как на втором скриншоте) */
        .parts-list-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .parts-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-blue);
        }
        
        .parts-subtitle {
            font-size: 16px;
            color: var(--medium-gray);
            margin-bottom: 25px;
            font-style: italic;
        }
        
        .parts-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 10px;
        }
        
        .part-item {
            padding: 10px 15px;
            border-left: 3px solid var(--primary-blue);
            background: var(--light-gray);
            margin-bottom: 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        
        .part-item:hover {
            background: var(--light-blue);
            transform: translateX(5px);
        }
        
        /* Кнопка поиска */
        .search-btn-container {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        
        .btn-search {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border: none;
            padding: 12px 35px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 86, 179, 0.2);
        }
        
        /* Сообщение о пустых результатах */
        .empty-results {
            text-align: center;
            padding: 40px;
            background: var(--light-gray);
            border-radius: 8px;
            color: var(--medium-gray);
        }
        
        .empty-results i {
            font-size: 40px;
            color: #ccc;
            margin-bottom: 15px;
        }
        
        /* Разделитель */
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, var(--border-color), transparent);
            margin: 30px 0;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 28px;
            }
            
            .filters-table {
                display: block;
                overflow-x: auto;
            }
            
            .schemes-list {
                grid-template-columns: 1fr;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
            
            .parts-list {
                grid-template-columns: 1fr;
            }
            
            .filters-container, .categories-container, .results-container, .parts-list-container {
                padding: 20px;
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
                    <a href="schemes.php" class="me-3">Схемы</a>
                    <a href="cart.php" class="me-3">Корзина</a>
                    <a href="login.php">Вход</a>
                </div>
            </div>
        </div>
    </div>

    <div class="schemes-container">
        <!-- Заголовок страницы -->
        <div class="page-header">
            <h1><i class="fas fa-project-diagram me-2"></i>Схемы сельхозтехники</h1>
            <p>Каталог схем и чертежей для ремонта и обслуживания сельскохозяйственной техники</p>
        </div>
        
        <!-- Форма фильтров -->
        <div class="filters-container">
            <h2 class="filters-title"><i class="fas fa-filter me-2"></i>Поиск схем</h2>
            <p class="filters-subtitle">Для показа схемы выберите все нужные параметры</p>
            
            <table class="filters-table">
                <thead>
                    <tr>
                        <th>Тип техники</th>
                        <th>Марка</th>
                        <th>Модель</th>
                        <th>Схема</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select class="filter-select" id="equipmentType">
                                <option value="all">Все</option>
                                <option value="combine">Комбайны</option>
                                <option value="tractor">Тракторы</option>
                                <option value="trailer">Прицепная и навесная техника</option>
                                <option value="engine">Двигатели</option>
                                <option value="truck">Грузовые</option>
                            </select>
                        </td>
                        <td>
                            <select class="filter-select" id="brand">
                                <option value="all">Все</option>
                                <option value="acros">ACROS</option>
                                <option value="vector">VECTOR</option>
                                <option value="don">ДОН</option>
                                <option value="case">Case</option>
                                <option value="claas">Claas</option>
                                <option value="mtz">МТЗ (Беларус)</option>
                                <option value="johndeere">John Deere</option>
                                <option value="newholland">New Holland</option>
                                <option value="buhler">Buhler</option>
                                <option value="gomselmash">Гомсельмаш</option>
                            </select>
                        </td>
                        <td>
                            <select class="filter-select" id="model">
                                <option value="all">Все</option>
                                <option value="acros-550">ACROS 550</option>
                                <option value="vector-450">VECTOR 450</option>
                                <option value="don-1500">ДОН 1500</option>
                                <option value="mtz-82">МТЗ-82</option>
                                <option value="kzs-1218a1">КЗС-1218А-1</option>
                                <option value="pales-gs12">ПАЛЕССЕ GS12</option>
                            </select>
                        </td>
                        <td>
                            <select class="filter-select" id="schemeType">
                                <option value="all">Все</option>
                                <option value="electrical">Электрическая схема</option>
                                <option value="hydraulic">Гидравлическая схема</option>
                                <option value="kinematic">Кинематическая схема</option>
                                <option value="assembly">Сборочный чертеж</option>
                                <option value="exploded">Взрыв-схема</option>
                                <option value="supplement">Дополнение</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="search-btn-container">
                <button class="btn-search" id="searchSchemesBtn">
                    <i class="fas fa-search"></i> Найти схемы
                </button>
            </div>
        </div>
        
        <div class="divider"></div>
        
        <!-- Категории схем -->
        <div class="categories-container">
            <h2 class="categories-title"><i class="fas fa-folder me-2"></i>Категории схем</h2>
            
            <div class="categories-grid">
                <button class="category-btn active" data-category="combine">Комбайны</button>
                <button class="category-btn" data-category="tractor">Тракторы</button>
                <button class="category-btn" data-category="trailer">Прицепная и навесная техника</button>
                <button class="category-btn" data-category="engine">Двигатели</button>
                <button class="category-btn" data-category="truck">Грузовые</button>
            </div>
        </div>
        
        <!-- Результаты поиска -->
        <div class="results-container" id="resultsContainer">
            <h3 class="results-title"><i class="fas fa-list me-2"></i>Найденные схемы</h3>
            
            <div class="schemes-list" id="schemesList">
                <!-- Схемы будут добавляться через JavaScript -->
            </div>
            
            <div class="empty-results" id="emptyResults" style="display: none;">
                <i class="fas fa-file-alt"></i>
                <h4>Схемы не найдены</h4>
                <p>Измените параметры поиска или выберите другую категорию</p>
            </div>
        </div>
        
        <!-- Список деталей для конкретной модели (пример) -->
        <div class="parts-list-container" id="partsListContainer" style="display: none;">
            <h3 class="parts-title" id="partsTitle"></h3>
            <p class="parts-subtitle">Детали и узлы для выбранной модели</p>
            
            <ul class="parts-list" id="partsList">
                <!-- Список деталей будет добавляться через JavaScript -->
            </ul>
        </div>
    </div>
    
    <!-- Временный footer -->
    <div class="temp-footer">
        <div class="container">
            <div class="footer-links">
                <div class="footer-column">
                    <h5>Интернет-магазин сельхоззапчастей</h5>
                    <p style="color: #ccc; margin-bottom: 15px;">Качественные запчасти для сельскохозяйственной техники от производителей</p>
                </div>
                
                <div class="footer-column">
                    <h5>Каталог</h5>
                    <a href="catalog.php">Все товары</a>
                    <a href="catalog.php?category=tractors">Запчасти на тракторы</a>
                    <a href="catalog.php?category=combines">Запчасти на комбайны</a>
                    <a href="catalog.php?category=hydraulics">Гидравлика</a>
                </div>
                
                <div class="footer-column">
                    <h5>Информация</h5>
                    <a href="schemes.php"><i class="fas fa-project-diagram me-2"></i>Схемы</a>
                    <a href="reviews.php"><i class="fas fa-star me-2"></i>Отзывы</a>
                    <a href="delivery.php"><i class="fas fa-truck me-2"></i>Доставка и оплата</a>
                    <a href="warranty.php"><i class="fas fa-shield-alt me-2"></i>Возврат и гарантии</a>
                </div>
                
                <div class="footer-column">
                    <h5>Контакты</h5>
                    <a href="contacts.php"><i class="fas fa-address-book me-2"></i>Контакты</a>
                    <a href="privacy.php"><i class="fas fa-shield-alt me-2"></i>Политика конфиденциальности</a>
                    <a href="agreement.php"><i class="fas fa-file-contract me-2"></i>Пользовательское соглашение</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 МехТехСервис Кокшетау. Все права защищены.</p>
                <p>Телефон: +7 776 405 2323 | Email: Mts_parts@mail.ru</p>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchBtn = document.getElementById('searchSchemesBtn');
            const schemesList = document.getElementById('schemesList');
            const emptyResults = document.getElementById('emptyResults');
            const categoryBtns = document.querySelectorAll('.category-btn');
            const partsListContainer = document.getElementById('partsListContainer');
            const partsList = document.getElementById('partsList');
            const partsTitle = document.getElementById('partsTitle');
            
            // Данные для схем (текстовый формат как на скриншоте)
            const schemesData = [
                {
                    id: 1,
                    title: "Электрическая схема комбайна",
                    model: "ACROS 550",
                    type: "combine",
                    brand: "acros",
                    modelValue: "acros-550",
                    schemeType: "electrical",
                    details: {
                        год: "2015",
                        мощность: "250 л.с.",
                        страна: "Россия"
                    }
                },
                {
                    id: 2,
                    title: "Гидравлическая схема трактора",
                    model: "МТЗ-82",
                    type: "tractor",
                    brand: "mtz",
                    modelValue: "mtz-82",
                    schemeType: "hydraulic",
                    details: {
                        год: "2018",
                        мощность: "82 л.с.",
                        страна: "Беларусь"
                    }
                },
                {
                    id: 3,
                    title: "Кинематическая схема комбайна",
                    model: "VECTOR 450",
                    type: "combine",
                    brand: "vector",
                    modelValue: "vector-450",
                    schemeType: "kinematic",
                    details: {
                        год: "2020",
                        мощность: "320 л.с.",
                        страна: "Россия"
                    }
                },
                {
                    id: 4,
                    title: "Дополнение к комбайну",
                    model: "Гомсельмаш КЗС-1218А-1 (ПАЛЕССЕ GS12 A1)",
                    type: "combine",
                    brand: "gomselmash",
                    modelValue: "kzs-1218a1",
                    schemeType: "supplement",
                    details: {
                        год: "2021",
                        тип: "Дополнение",
                        страна: "Беларусь"
                    }
                },
                {
                    id: 5,
                    title: "Сборочный чертеж двигателя",
                    model: "John Deere 6.8L",
                    type: "engine",
                    brand: "johndeere",
                    modelValue: "other",
                    schemeType: "assembly",
                    details: {
                        год: "2019",
                        объем: "6.8 л",
                        страна: "США"
                    }
                }
            ];
            
            // Данные для деталей (второй скриншот)
            const partsData = {
                "kzs-1218a1": [
                    "Гомсельмаш КЗС-1218А-1 (ПАЛЕССЕ GS12 A1) Дополнение",
                    "Шнек с отводом КЗК-12-02060005-01",
                    "Камера наклонная КЗК-12-1820000-01 (общий вид)",
                    "Камера наклонная КЗК-12-1820000-01",
                    "Установка накладок и уплотнения",
                    "Установка транспортера КЗК-12-1807200",
                    "Основание КЗК-12-1820250",
                    "Установка вала верхнего КЗК-12-1823000",
                    "Вал верхний КЗК-12-1823000",
                    "Муфта предохранительная КЗК-12А-1-1803100",
                    "Установка ограждений КЗК-12-1800140 и КЗК-12-1800160",
                    "Установка вала КЗК-12-1800611",
                    "Гидрорезерс КЗК-12-1804100",
                    "Гидроцилиндр КЗК-12-1790200A",
                    "Гидромотор КЗК-12-1790990A",
                    "Механизм продольного копирования КЗК-9-1815000",
                    "Установка вала нижнего КЗК-12-1836000Б",
                    "Вал нижний КЗК-12-1836000Б",
                    "Камера наклонная. Привод транспортера",
                    "Установка рамки переходной КЗК-12-1818000A-01",
                    "Рамка переходная КЗК-12-1818000A-01",
                    "Рычаг КЗК-12-1808500",
                    "Система гидравлическая камеры наклонной КЗК-12-1790000A"
                ]
            };
            
            // Функция для отображения схем в текстовом формате
            function displaySchemes(filteredSchemes) {
                schemesList.innerHTML = '';
                
                if (filteredSchemes.length === 0) {
                    emptyResults.style.display = 'block';
                    partsListContainer.style.display = 'none';
                    return;
                }
                
                emptyResults.style.display = 'none';
                
                filteredSchemes.forEach(scheme => {
                    const schemeItem = document.createElement('div');
                    schemeItem.className = 'scheme-item';
                    
                    schemeItem.innerHTML = `
                        <div class="scheme-title">${scheme.title}</div>
                        <div class="scheme-model">${scheme.model}</div>
                        <div class="scheme-details">
                            ${Object.entries(scheme.details).map(([key, value]) => `
                                <div class="detail-item">
                                    <span class="detail-label">${key}:</span>
                                    <span class="detail-value">${value}</span>
                                </div>
                            `).join('')}
                        </div>
                        <div class="scheme-action">
                            <button class="btn-view" onclick="viewScheme(${scheme.id}, '${scheme.modelValue}')">
                                <i class="fas fa-eye me-2"></i>Посмотреть схему
                            </button>
                        </div>
                    `;
                    
                    schemesList.appendChild(schemeItem);
                });
            }
            
            // Функция для отображения списка деталей
            function displayParts(modelKey, modelName) {
                if (partsData[modelKey]) {
                    partsTitle.textContent = modelName;
                    partsList.innerHTML = '';
                    
                    partsData[modelKey].forEach(part => {
                        const partItem = document.createElement('li');
                        partItem.className = 'part-item';
                        partItem.textContent = part;
                        partsList.appendChild(partItem);
                    });
                    
                    partsListContainer.style.display = 'block';
                    
                    // Прокрутка к списку деталей
                    partsListContainer.scrollIntoView({ behavior: 'smooth' });
                } else {
                    partsListContainer.style.display = 'none';
                }
            }
            
            // Функция для поиска схем
            function searchSchemes() {
                const equipmentType = document.getElementById('equipmentType').value;
                const brand = document.getElementById('brand').value;
                const model = document.getElementById('model').value;
                const schemeType = document.getElementById('schemeType').value;
                
                let filteredSchemes = schemesData;
                
                // Фильтрация по типу техники
                if (equipmentType !== 'all') {
                    filteredSchemes = filteredSchemes.filter(scheme => scheme.type === equipmentType);
                }
                
                // Фильтрация по марке
                if (brand !== 'all') {
                    filteredSchemes = filteredSchemes.filter(scheme => scheme.brand === brand);
                }
                
                // Фильтрация по модели
                if (model !== 'all') {
                    filteredSchemes = filteredSchemes.filter(scheme => scheme.modelValue === model);
                }
                
                // Фильтрация по типу схемы
                if (schemeType !== 'all') {
                    filteredSchemes = filteredSchemes.filter(scheme => scheme.schemeType === schemeType);
                }
                
                displaySchemes(filteredSchemes);
                
                // Скрываем список деталей при новом поиске
                partsListContainer.style.display = 'none';
            }
            
            // Обработчик кнопки поиска
            searchBtn.addEventListener('click', searchSchemes);
            
            // Обработчики категорий
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Удаляем активный класс у всех кнопок
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    
                    // Добавляем активный класс текущей кнопке
                    this.classList.add('active');
                    
                    // Устанавливаем тип техники в фильтре
                    const category = this.getAttribute('data-category');
                    document.getElementById('equipmentType').value = category;
                    
                    // Выполняем поиск
                    searchSchemes();
                });
            });
            
            // Обработчики изменения фильтров
            const filterSelects = document.querySelectorAll('.filter-select');
            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    // Снимаем выделение с категорий
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    
                    // Выполняем поиск при изменении любого фильтра
                    searchSchemes();
                });
            });
            
            // Функция для просмотра схемы
            window.viewScheme = function(schemeId, modelKey) {
                // Находим выбранную схему
                const scheme = schemesData.find(s => s.id === schemeId);
                
                // Показываем alert с информацией
                alert(`Открытие схемы: ${scheme.title}\nМодель: ${scheme.model}\n\nВ реальном проекте здесь будет открытие PDF-файла или увеличенное изображение.`);
                
                // Если для этой модели есть список деталей, показываем его
                if (modelKey && partsData[modelKey]) {
                    displayParts(modelKey, scheme.model);
                }
                
                // В реальном проекте:
                // window.open(`scheme_viewer.php?id=${schemeId}`, '_blank');
                // или
                // window.location.href = `scheme_pdf.php?id=${schemeId}`;
            };
            
            // Выполняем начальный поиск при загрузке
            searchSchemes();
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>