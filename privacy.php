<?php
// privacy.php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Политика конфиденциальности - ТОО «МехТехСервис Кокшетау»</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0056b3;
            --light-blue: #e3f2fd;
            --dark-gray: #333333;
            --light-gray: #f8f9fa;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
            color: #333;
        }
        
        .privacy-container {
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .privacy-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004494 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .privacy-header h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }
        
        .privacy-header p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .privacy-content {
            padding: 40px;
        }
        
        .privacy-nav {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-blue);
        }
        
        .privacy-nav h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        .privacy-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            column-count: 3;
        }
        
        .privacy-nav li {
            margin-bottom: 10px;
            break-inside: avoid;
        }
        
        .privacy-nav a {
            color: #555;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .privacy-nav a:hover {
            color: var(--primary-blue);
            padding-left: 5px;
        }
        
        .privacy-nav i {
            margin-right: 10px;
            color: var(--primary-blue);
            font-size: 12px;
        }
        
        @media (max-width: 992px) {
            .privacy-nav ul {
                column-count: 2;
            }
        }
        
        @media (max-width: 768px) {
            .privacy-nav ul {
                column-count: 1;
            }
        }
        
        .policy-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        
        .policy-section:last-child {
            border-bottom: none;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            color: var(--primary-blue);
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .section-number {
            background: var(--primary-blue);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
        }
        
        .subsection {
            margin: 25px 0;
        }
        
        .subsection-header {
            color: #444;
            font-size: 20px;
            margin: 25px 0 15px;
            font-weight: 600;
        }
        
        .subsection-number {
            color: var(--primary-blue);
            font-weight: bold;
        }
        
        .policy-section p {
            margin-bottom: 15px;
            text-align: justify;
        }
        
        .policy-section ul {
            margin-bottom: 20px;
            padding-left: 20px;
        }
        
        .policy-section li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 10px;
        }
        
        .policy-section li:before {
            content: "•";
            color: var(--primary-blue);
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
        .policy-section ol {
            margin-bottom: 20px;
            padding-left: 25px;
        }
        
        .policy-section ol li {
            margin-bottom: 8px;
            padding-left: 5px;
        }
        
        .policy-section ol li:before {
            content: none;
        }
        
        .highlight-box {
            background: #f0f8ff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid var(--primary-blue);
        }
        
        .contact-info-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-top: 30px;
            border: 1px solid #dee2e6;
        }
        
        .contact-info-box h4 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }
        
        .contact-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
        }
        
        .contact-icon {
            background: var(--primary-blue);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .contact-text strong {
            display: block;
            color: #555;
            margin-bottom: 5px;
        }
        
        /* Форма согласия */
        .consent-form-section {
            background: #f0f8ff;
            padding: 30px;
            border-radius: 10px;
            margin: 50px 0;
            border: 1px solid #d1e7ff;
        }
        
        .consent-form-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(0,86,179,0.25);
            outline: none;
        }
        
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        .checkbox-group input[type="checkbox"] {
            margin-right: 15px;
            margin-top: 3px;
            width: 20px;
            height: 20px;
            accent-color: var(--primary-blue);
        }
        
        .checkbox-group label {
            flex: 1;
            font-weight: normal;
            margin-bottom: 0;
            cursor: pointer;
            line-height: 1.5;
        }
        
        .checkbox-group a {
            color: var(--primary-blue);
            text-decoration: none;
        }
        
        .checkbox-group a:hover {
            text-decoration: underline;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #004494 100%);
            color: white;
            border: none;
            padding: 15px 40px;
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
            box-shadow: 0 5px 15px rgba(0,86,179,0.3);
        }
        
        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .note-box {
            background: #fff8e1;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #ffc107;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .effective-date {
            text-align: center;
            color: #666;
            font-style: italic;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-weight: bold;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .privacy-container {
                margin: 20px 15px;
            }
            
            .privacy-content {
                padding: 20px;
            }
            
            .consent-form-section {
                padding: 20px;
            }
            
            .contact-details {
                grid-template-columns: 1fr;
            }
        }
        
        /* Временные стили для header/footer */
        .temp-header {
            background-color: var(--primary-blue);
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .temp-header a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .temp-footer {
            background-color: #333;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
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
                    <a href="cart.php" class="me-3">Корзина</a>
                    <a href="login.php" class="me-3">Вход</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="privacy-container">
        <div class="privacy-header">
            <h1><i class="fas fa-shield-alt me-2"></i>ПОЛИТИКА КОНФИДЕНЦИАЛЬНОСТИ</h1>
            <p>ТОО «МехТехСервис Кокшетау»</p>
        </div>
        
        <div class="privacy-content">
            <!-- Навигация по разделам -->
            <div class="privacy-nav">
                <h3><i class="fas fa-list me-2"></i>Содержание политики</h3>
                <ul>
                    <li><a href="#section1"><i class="fas fa-chevron-right"></i> 1. Общие положения</a></li>
                    <li><a href="#section2"><i class="fas fa-chevron-right"></i> 2. Нормативная база</a></li>
                    <li><a href="#section3"><i class="fas fa-chevron-right"></i> 3. Персональные данные</a></li>
                    <li><a href="#section4"><i class="fas fa-chevron-right"></i> 4. Цели обработки данных</a></li>
                    <li><a href="#section5"><i class="fas fa-chevron-right"></i> 5. Права пользователя</a></li>
                    <li><a href="#section6"><i class="fas fa-chevron-right"></i> 6. Условия обработки</a></li>
                    <li><a href="#section7"><i class="fas fa-chevron-right"></i> 7. Передача данных</a></li>
                    <li><a href="#section8"><i class="fas fa-chevron-right"></i> 8. Защита данных</a></li>
                    <li><a href="#section9"><i class="fas fa-chevron-right"></i> 9. Cookie-файлы</a></li>
                    <li><a href="#section10"><i class="fas fa-chevron-right"></i> 10. Данные несовершеннолетних</a></li>
                    <li><a href="#section11"><i class="fas fa-chevron-right"></i> 11. Международная передача</a></li>
                    <li><a href="#section12"><i class="fas fa-chevron-right"></i> 12. Изменение политики</a></li>
                    <li><a href="#section13"><i class="fas fa-chevron-right"></i> 13. Контактная информация</a></li>
                    <li><a href="#section14"><i class="fas fa-chevron-right"></i> 14. Реквизиты компании</a></li>
                </ul>
            </div>
            
            <!-- Основной контент политики -->
            <div class="policy-section" id="section1">
                <div class="section-header">
                    <div class="section-number">1</div>
                    <h2>ОБЩИЕ ПОЛОЖЕНИЯ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">1.1.</span> Настоящая Политика конфиденциальности (далее – «Политика») действует в отношении информации, которую ТОО «МехТехСервис Кокшетау» (далее – «Компания») может получить о Пользователе во время использования сайта, мобильного приложения, сервисов, программ и услуг.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">1.2.</span> Использование Услуг Компании означает безоговорочное согласие Пользователя с настоящей Политикой и указанными в ней условиями обработки его персональных данных.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">1.3.</span> В случае несогласия с условиями Политики Пользователь должен прекратить использование Услуг.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section2">
                <div class="section-header">
                    <div class="section-number">2</div>
                    <h2>НОРМАТИВНАЯ БАЗА</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">2.1.</span> Обработка персональных данных осуществляется в соответствии с:
                    </div>
                    <ul>
                        <li>Законом РК «О персональных данных и их защите» от 21 мая 2013 года №94-V</li>
                        <li>Законом РК «Об информатизации» от 24 ноября 2015 года №418-V</li>
                        <li>Правилами обработки и защиты персональных данных</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section3">
                <div class="section-header">
                    <div class="section-number">3</div>
                    <h2>ПЕРСОНАЛЬНЫЕ ДАННЫЕ ПОЛЬЗОВАТЕЛЕЙ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">3.1.</span> Персональные данные, предоставляемые Пользователем:
                    </div>
                    <ul>
                        <li>Фамилия, имя, отчество</li>
                        <li>Контактный телефон</li>
                        <li>Адрес электронной почты</li>
                        <li>Почтовый адрес доставки</li>
                        <li>Реквизиты платежных документов</li>
                        <li>Иная информация, предоставленная при регистрации или оформлении заказа</li>
                    </ul>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">3.2.</span> Данные, собираемые автоматически:
                    </div>
                    <ul>
                        <li>IP-адрес</li>
                        <li>Информация из cookie-файлов</li>
                        <li>Данные о браузере и устройстве</li>
                        <li>Время доступа и адрес запрашиваемой страницы</li>
                        <li>Геолокационные данные (при использовании мобильного приложения)</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section4">
                <div class="section-header">
                    <div class="section-number">4</div>
                    <h2>ЦЕЛИ СБОРА И ОБРАБОТКИ ПЕРСОНАЛЬНЫХ ДАННЫХ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">4.1.</span> Компания обрабатывает персональные данные для:
                    </div>
                    <ul>
                        <li>Регистрации Пользователя на сайте</li>
                        <li>Обработки заказов и оказания услуг</li>
                        <li>Осуществления доставки товаров</li>
                        <li>Обратной связи с Пользователем</li>
                        <li>Отправки уведомлений о статусе заказов</li>
                        <li>Информирования о акциях и специальных предложениях</li>
                        <li>Проведения маркетинговых исследований</li>
                        <li>Улучшения качества предоставляемых услуг</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section5">
                <div class="section-header">
                    <div class="section-number">5</div>
                    <h2>ПРАВА И ОБЯЗАННОСТИ ПОЛЬЗОВАТЕЛЯ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">5.1.</span> Пользователь имеет право:
                    </div>
                    <ul>
                        <li>На доступ к своим персональным данным</li>
                        <li>На уточнение (обновление, изменение) персональных данных</li>
                        <li>На блокирование или уничтожение персональных данных</li>
                        <li>На отзыв согласия на обработку персональных данных</li>
                        <li>На получение информации regarding обработки персональных данных</li>
                    </ul>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">5.2.</span> Для реализации своих прав Пользователь должен:
                    </div>
                    <ul>
                        <li>Направить письменный запрос по адресу Компании</li>
                        <li>Предоставить документ, удостоверяющий личность</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section6">
                <div class="section-header">
                    <div class="section-number">6</div>
                    <h2>УСЛОВИЯ ОБРАБОТКИ ПЕРСОНАЛЬНЫХ ДАННЫХ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">6.1.</span> Обработка персональных данных осуществляется с согласия Пользователя, которое выражается:
                    </div>
                    <ul>
                        <li>Путем проставления соответствующей отметки при регистрации</li>
                        <li>Путем совершения конклюдентных действий (использование услуг сайта)</li>
                    </ul>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">6.2.</span> Срок хранения персональных данных:
                    </div>
                    <ul>
                        <li>Для клиентов - в течение 5 лет с момента последней транзакции</li>
                        <li>Для потенциальных клиентов - до отзыва согласия</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section7">
                <div class="section-header">
                    <div class="section-number">7</div>
                    <h2>ПЕРЕДАЧА ПЕРСОНАЛЬНЫХ ДАННЫХ ТРЕТЬИМ ЛИЦАМ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">7.1.</span> Компания не передает персональные данные третьим лицам, за исключением:
                    </div>
                    <ul>
                        <li>Случаев, прямо предусмотренных законодательством РК</li>
                        <li>Курьерских служб для осуществления доставки</li>
                        <li>Платежных систем для обработки транзакций</li>
                        <li>Партнеров при проведении совместных акций (с уведомлением Пользователя)</li>
                    </ul>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">7.2.</span> При передаче данных третьим лицам Компания требует соблюдения конфиденциальности.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section8">
                <div class="section-header">
                    <div class="section-number">8</div>
                    <h2>МЕРЫ ЗАЩИТЫ ПЕРСОНАЛЬНЫХ ДАННЫХ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">8.1.</span> Компания принимает необходимые организационные и технические меры для защиты персональных данных от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">8.2.</span> Защита персональных данных обеспечивается:
                    </div>
                    <ul>
                        <li>Системой разграничения прав доступа</li>
                        <li>Использованием защищенных протоколов передачи данных</li>
                        <li>Регулярным обновлением программного обеспечения</li>
                        <li>Антивирусной защитой</li>
                    </ul>
                </div>
            </div>
            
            <div class="policy-section" id="section9">
                <div class="section-header">
                    <div class="section-number">9</div>
                    <h2>COOKIE-ФАЙЛЫ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">9.1.</span> Сайт использует cookie-файлы для:
                    </div>
                    <ul>
                        <li>Идентификации Пользователя</li>
                        <li>Персонализации контента</li>
                        <li>Сбора аналитической информации</li>
                        <li>Улучшения функциональности сайта</li>
                    </ul>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">9.2.</span> Пользователь может отключить использование cookie-файлов в настройках браузера.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section10">
                <div class="section-header">
                    <div class="section-number">10</div>
                    <h2>ОБРАБОТКА ДАННЫХ НЕСОВЕРШЕННОЛЕТНИХ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">10.1.</span> Услуги Компании не предназначены для несовершеннолетних лиц.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">10.2.</span> Компания не собирает и не обрабатывает персональные данные лиц, не достигших 18 лет.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section11">
                <div class="section-header">
                    <div class="section-number">11</div>
                    <h2>МЕЖДУНАРОДНАЯ ПЕРЕДАЧА ДАННЫХ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">11.1.</span> Обработка персональных данных осуществляется на территории Республики Казахстан.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">11.2.</span> Компания не осуществляет трансграничную передачу персональных данных.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section12">
                <div class="section-header">
                    <div class="section-number">12</div>
                    <h2>ИЗМЕНЕНИЕ ПОЛИТИКИ КОНФИДЕНЦИАЛЬНОСТИ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">12.1.</span> Компания оставляет за собой право вносить изменения в настоящую Политику.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">12.2.</span> Новая редакция Политики вступает в силу с момента ее размещения на сайте.
                    </div>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">12.3.</span> При существенных изменениях Пользователь будет уведомлен по электронной почте.
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section13">
                <div class="section-header">
                    <div class="section-number">13</div>
                    <h2>КОНТАКТНАЯ ИНФОРМАЦИЯ</h2>
                </div>
                
                <div class="subsection">
                    <div class="subsection-header">
                        <span class="subsection-number">13.1.</span> По всем вопросам, связанным с защитой персональных данных, обращайтесь:
                    </div>
                    
                    <div class="contact-info-box">
                        <h4>ТОО «МехТехСервис Кокшетау»</h4>
                        <div class="contact-details">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Адрес:</strong>
                                    Республика Казахстан, г. Кокшетау, ул. Ауельбекова 179
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Телефон:</strong>
                                    +7 776 405 2323
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Email:</strong>
                                    Mts_parts@mail.ru
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="policy-section" id="section14">
                <div class="section-header">
                    <div class="section-number">14</div>
                    <h2>РЕКВИЗИТЫ КОМПАНИИ</h2>
                </div>
                
                <div class="highlight-box">
                    <div class="subsection-header">
                        <span class="subsection-number">14.1.</span> Полное наименование:
                    </div>
                    <p>Товарищество с ограниченной ответственностью «МехТехСервис Кокшетау»</p>
                    
                    <div class="subsection-header">
                        <span class="subsection-number">14.2.</span> БИН:
                    </div>
                    <p>220240003274</p>
                    
                    <div class="subsection-header">
                        <span class="subsection-number">14.3.</span> Юридический адрес:
                    </div>
                    <p>020000, АКМОЛИНСКАЯ ОБЛАСТЬ, ГОРОД КОКШЕТАУ, УЛ. Е.Н.АУЕЛЬБЕКОВА, Д. 179</p>
                    
                    <div class="subsection-header">
                        <span class="subsection-number">14.4.</span> Банковские реквизиты:
                    </div>
                    <p>____________________________</p>
                </div>
            </div>
            
            <!-- Форма для подтверждения согласия -->
            <div class="consent-form-section" id="form-section">
                <h3><i class="fas fa-file-signature me-2"></i>Дать согласие на обработку персональных данных</h3>
                
                <form id="privacyConsentForm" method="POST" action="process_privacy_consent.php">
                    <div class="form-group">
                        <label for="consentName">Имя *</label>
                        <input type="text" id="consentName" name="name" class="form-control" placeholder="Введите ваше имя" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="consentEmail">E-mail *</label>
                        <input type="email" id="consentEmail" name="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="consentPhone">Телефон</label>
                        <input type="tel" id="consentPhone" name="phone" class="form-control" placeholder="+7 777 123 45 67">
                    </div>
                    
                    <div class="note-box">
                        <p><i class="fas fa-info-circle me-2"></i><strong>Обратите внимание:</strong> на указанный адрес электронной почты будет отправлено подтверждение вашего согласия. Если вы не получили письмо, проверьте папки «Рассылки», «Спам» и другие папки вашей почтовой программы.</p>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="newsCheckbox" name="news_consent">
                        <label for="newsCheckbox">
                            <strong>Я хочу получать на адрес электронной почты новостные материалы и информацию об акциях ТОО «МехТехСервис Кокшетау».</strong> Вы будете получать информацию о новых поступлениях, специальных предложениях и скидках.
                        </label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="privacyCheckbox" name="privacy_consent" required>
                        <label for="privacyCheckbox">
                            <strong>Я ознакомлен(а) с Политикой конфиденциальности ТОО «МехТехСервис Кокшетау» и даю согласие на обработку моих персональных данных в соответствии с ней.</strong>
                        </label>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="submitBtn" disabled>
                        <i class="fas fa-paper-plane me-2"></i>Дать согласие на обработку персональных данных
                    </button>
                </form>
            </div>
            
            <div class="effective-date">
                <p>Дата вступления в силу: 01.12.2025 года</p>
            </div>
        </div>
    </div>
    
    <!-- Временный footer -->
    <div class="temp-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>МехТехСервис Кокшетау</h5>
                    <p>Интернет-магазин сельхоззапчастей</p>
                </div>
                <div class="col-md-4">
                    <h5>Контакты</h5>
                    <p>+7 776 405 2323</p>
                    <p>Mts_parts@mail.ru</p>
                </div>
                <div class="col-md-4">
                    <h5>Документы</h5>
                    <p><a href="privacy.php" style="