<?php
// warranty.php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Возврат и гарантии - МехТехСервис Кокшетау</title>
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
        .warranty-container {
            max-width: 1200px;
            margin: 0 auto 40px;
            padding: 0 15px;
        }
        
        /* Заголовок страницы */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-blue);
        }
        
        .page-header h1 {
            color: var(--primary-blue);
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .page-header p {
            font-size: 18px;
            color: var(--medium-gray);
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Навигация по разделам */
        .warranty-nav {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .warranty-nav h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .nav-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            color: var(--dark-gray);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            background: var(--light-gray);
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background: var(--light-blue);
            color: var(--primary-blue);
            transform: translateX(5px);
        }
        
        .nav-link i {
            margin-right: 10px;
            color: var(--primary-blue);
        }
        
        /* Основное содержимое */
        .warranty-content {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }
        
        /* Секции */
        .section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-icon {
            background: var(--light-blue);
            color: var(--primary-blue);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 22px;
            flex-shrink: 0;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0;
        }
        
        /* Подсекции */
        .subsection {
            margin-bottom: 30px;
        }
        
        .subsection-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-blue);
        }
        
        /* Карточки для сравнения */
        .comparison-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 25px 0;
        }
        
        .comparison-card {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 25px;
            border-top: 4px solid var(--primary-blue);
        }
        
        .comparison-card.legal {
            border-top-color: var(--success-green);
        }
        
        .comparison-card.individual {
            border-top-color: var(--warning-orange);
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            margin-right: 10px;
        }
        
        /* Списки */
        .content-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
        }
        
        .content-list li {
            margin-bottom: 12px;
            padding-left: 25px;
            position: relative;
        }
        
        .content-list li:before {
            content: "•";
            color: var(--primary-blue);
            font-size: 20px;
            position: absolute;
            left: 0;
            top: -2px;
        }
        
        /* Важная информация */
        .important-info {
            background: #fff8e1;
            border-left: 4px solid var(--warning-orange);
            padding: 20px;
            border-radius: 6px;
            margin: 25px 0;
        }
        
        .important-info h4 {
            color: #856404;
            margin-bottom: 10px;
        }
        
        /* Контактная информация */
        .contact-box {
            background: var(--light-blue);
            border-radius: 8px;
            padding: 25px;
            margin-top: 30px;
            border: 1px solid var(--border-color);
        }
        
        .contact-box h4 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }
        
        .contact-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        
        /* Бейдж */
        .badge {
            display: inline-block;
            padding: 5px 12px;
            background: var(--primary-blue);
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        /* Кнопка печати */
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary-blue);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .print-btn:hover {
            background: var(--secondary-blue);
            transform: scale(1.1);
        }
        
        /* Дата обновления */
        .update-date {
            text-align: center;
            color: var(--medium-gray);
            font-style: italic;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 28px;
            }
            
            .warranty-content {
                padding: 25px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .section-icon {
                margin-bottom: 15px;
                margin-right: 0;
            }
            
            .comparison-cards {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                grid-template-columns: 1fr;
            }
            
            .contact-details {
                grid-template-columns: 1fr;
            }
            
            .print-btn {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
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
        
        /* Стили для печати */
        @media print {
            .temp-header, .temp-footer, .warranty-nav, .print-btn {
                display: none !important;
            }
            
            body {
                background: white;
                font-size: 12pt;
            }
            
            .warranty-container {
                margin: 0;
                padding: 0;
            }
            
            .warranty-content {
                box-shadow: none;
                border: none;
                padding: 0;
            }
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
                    <a href="warranty.php" class="me-3">Возврат и гарантии</a>
                    <a href="cart.php" class="me-3">Корзина</a>
                    <a href="login.php">Вход</a>
                </div>
            </div>
        </div>
    </div>

    <div class="warranty-container">
        <!-- Заголовок страницы -->
        <div class="page-header">
            <h1><i class="fas fa-shield-alt me-2"></i>Возврат и гарантии</h1>
            <p>Политика возврата товаров и гарантийные обязательства ТОО «МехТехСервис Кокшетау»</p>
        </div>
        
        <!-- Навигация по разделам -->
        <div class="warranty-nav">
            <h3><i class="fas fa-list me-2"></i>Быстрая навигация</h3>
            <div class="nav-links">
                <a href="#return-conditions" class="nav-link">
                    <i class="fas fa-exchange-alt"></i> Условия возврата
                </a>
                <a href="#exchange-quality" class="nav-link">
                    <i class="fas fa-check-circle"></i> Товар надлежащего качества
                </a>
                <a href="#exchange-defective" class="nav-link">
                    <i class="fas fa-exclamation-circle"></i> Товар ненадлежащего качества
                </a>
                <a href="#warranty-obligations" class="nav-link">
                    <i class="fas fa-certificate"></i> Гарантийные обязательства
                </a>
                <a href="#refund-procedure" class="nav-link">
                    <i class="fas fa-money-bill-wave"></i> Возврат денежных средств
                </a>
                <a href="#contacts" class="nav-link">
                    <i class="fas fa-phone"></i> Контакты
                </a>
            </div>
        </div>
        
        <!-- Основное содержимое -->
        <div class="warranty-content">
            <!-- Раздел 1: Условия возврата -->
            <div class="section" id="return-conditions">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h2 class="section-title">Условия возврата и обмена товара</h2>
                </div>
                
                <p>Возврат и обмен товара производится в соответствии с <strong>Законом Республики Казахстан «О защите прав потребителей»</strong>, <strong>Гражданским кодексом РК</strong> и <strong>Правилами продажи товаров дистанционным способом</strong>.</p>
            </div>
            
            <!-- Раздел 2: Обмен и возврат товара надлежащего качества -->
            <div class="section" id="exchange-quality">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="section-title">Обмен и возврат товара надлежащего качества</h2>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Для физических лиц</h3>
                    <p>Вы можете отказаться от заказанного товара* в любое время до его получения или в течение <strong>14 дней</strong> после получения заказа.</p>
                    
                    <p><strong>Условия возврата товара надлежащего качества:</strong></p>
                    <ul class="content-list">
                        <li>Сохранен товарный вид и потребительские свойства</li>
                        <li>Отсутствуют следы эксплуатации</li>
                        <li>Сохранены оригинальная упаковка и ярлыки</li>
                        <li>Имеются все комплектующие и документы</li>
                    </ul>
                    
                    <p>При возврате товара надлежащего качества вам возвращается стоимость товара. <strong>Стоимость доставки и обратной пересылки не компенсируется.</strong></p>
                    
                    <div class="important-info">
                        <h4><i class="fas fa-exclamation-triangle me-2"></i>Важно!</h4>
                        <p>*Кроме товаров, не подлежащих возврату и обмену в соответствии с законодательством РК</p>
                    </div>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Для юридических лиц</h3>
                    <p>Обмен и возврат товара происходит в соответствии с нормами <strong>Гражданского кодекса РК</strong> и условиями договора.</p>
                </div>
            </div>
            
            <!-- Раздел 3: Обмен и возврат товара ненадлежащего качества -->
            <div class="section" id="exchange-defective">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h2 class="section-title">Обмен и возврат товара ненадлежащего качества</h2>
                </div>
                
                <div class="comparison-cards">
                    <div class="comparison-card individual">
                        <div class="card-title">
                            <i class="fas fa-user"></i> Для физических лиц
                        </div>
                        <p>Вы можете заменить товар ненадлежащего качества или вернуть его в течение гарантийного срока, установленного производителем, но не менее <strong>14 дней</strong> с момента получения товара.</p>
                        
                        <p><strong>Основания для возврата:</strong></p>
                        <ul class="content-list">
                            <li>Обнаружение производственных дефектов</li>
                            <li>Несоответствие заявленным характеристикам</li>
                            <li>Некомплектность поставки</li>
                            <li>Повреждение при транспортировке</li>
                        </ul>
                    </div>
                    
                    <div class="comparison-card legal">
                        <div class="card-title">
                            <i class="fas fa-building"></i> Для юридических лиц
                        </div>
                        <p>Обмен и возврат товара ненадлежащего качества происходит в соответствии с нормами <strong>Гражданского кодекса РК</strong> и условиями договора.</p>
                    </div>
                </div>
            </div>
            
            <!-- Раздел 4: Гарантийные обязательства -->
            <div class="section" id="warranty-obligations">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h2 class="section-title">Гарантийные обязательства</h2>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Срок гарантии</h3>
                    <div style="margin: 20px 0;">
                        <span class="badge"><i class="fas fa-cogs me-1"></i> Запчасти и комплектующие</span>
                        <p style="margin: 10px 0 20px;">От <strong>6 месяцев до 2 лет</strong> (в соответствии с гарантией производителя)</p>
                        
                        <span class="badge"><i class="fas fa-tools me-1"></i> Выполненные работы</span>
                        <p style="margin: 10px 0 0;"><strong>6 месяцев</strong> с момента выполнения</p>
                    </div>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Гарантийный ремонт</h3>
                    <p>В течение гарантийного срока осуществляется <strong>бесплатный ремонт</strong> или <strong>замена defective товаров</strong>.</p>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Возврат денежных средств</h3>
                    <p>Мы вернем вам деньги в течение <strong>10 рабочих дней</strong> в соответствии с законодательством Республики Казахстан.</p>
                </div>
            </div>
            
            <!-- Раздел 5: Порядок возврата денежных средств -->
            <div class="section" id="refund-procedure">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h2 class="section-title">Порядок возврата денежных средств</h2>
                </div>
                
                <div class="comparison-cards">
                    <div class="comparison-card individual">
                        <div class="card-title">
                            <i class="fas fa-user"></i> Для физических лиц
                        </div>
                        
                        <p><strong>Оплата наличными:</strong><br>
                        Возврат денежных средств осуществляется наличными в офисе компании или через кассу банка.</p>
                        
                        <p><strong>Оплата банковской картой:</strong><br>
                        Возврат денежных средств осуществляется на банковскую карту, с которой был оплачен заказ.</p>
                        
                        <p><strong>Оплата через платежные системы:</strong><br>
                        Возврат осуществляется на счет в платежной системе, через которую была произведена оплата.</p>
                    </div>
                    
                    <div class="comparison-card legal">
                        <div class="card-title">
                            <i class="fas fa-building"></i> Для юридических лиц
                        </div>
                        
                        <p><strong>Оплата наличными:</strong><br>
                        Возврат денежных средств осуществляется наличными в офисе компании согласно правилам возврата товара в розничной торговле.</p>
                        
                        <p><strong>Оплата по безналичному расчету:</strong><br>
                        Возврат осуществляется на расчетный счет покупателя на основании официального письма с просьбой о возврате.</p>
                    </div>
                </div>
                
                <div class="subsection">
                    <h3 class="subsection-title">Процедура возврата</h3>
                    
                    <p><strong>Необходимые документы:</strong></p>
                    <ul class="content-list">
                        <li>Заявление на возврат товара</li>
                        <li>Документ, удостоверяющий личность</li>
                        <li>Товарный или кассовый чек</li>
                        <li>Гарантийный талон (при наличии)</li>
                    </ul>
                    
                    <p><strong>Порядок действий:</strong></p>
                    <ol class="content-list" style="counter-reset: item;">
                        <li style="padding-left: 25px; position: relative; margin-bottom: 10px;">
                            <span style="position: absolute; left: 0;">1.</span> Обратитесь в наш офис или свяжитесь с менеджером
                        </li>
                        <li style="padding-left: 25px; position: relative; margin-bottom: 10px;">
                            <span style="position: absolute; left: 0;">2.</span> Предоставьте товар и необходимые документы
                        </li>
                        <li style="padding-left: 25px; position: relative; margin-bottom: 10px;">
                            <span style="position: absolute; left: 0;">3.</span> Напишите заявление на возврат
                        </li>
                        <li style="padding-left: 25px; position: relative; margin-bottom: 10px;">
                            <span style="position: absolute; left: 0;">4.</span> Получите денежные средства в течение 10 рабочих дней
                        </li>
                    </ol>
                </div>
            </div>
            
            <!-- Раздел 6: Важная информация -->
            <div class="section">
                <div class="important-info">
                    <h4><i class="fas fa-info-circle me-2"></i>Важная информация</h4>
                    <ul class="content-list">
                        <li>Товары, снятые с производства, подлежат замене на аналогичные или возврату денежных средств</li>
                        <li>Возврат товаров, изготовленных по индивидуальному заказу, возможен только при выявлении производственных дефектов</li>
                        <li>Претензии по качеству товара принимаются только при наличии оригинальной упаковки</li>
                    </ul>
                </div>
            </div>
            
            <!-- Раздел 7: Контакты -->
            <div class="section" id="contacts">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h2 class="section-title">Контакты для вопросов по возврату и гарантии</h2>
                </div>
                
                <div class="contact-box">
                    <h4>ТОО «МехТехСервис Кокшетау»</h4>
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Электронная почта:</strong>
                                Mts_parts@mail.ru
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
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Адрес офиса:</strong>
                                г. Кокшетау, 020000, АКМОЛИНСКАЯ ОБЛАСТЬ, ГОРОД КОКШЕТАУ, УЛ. Е.Н.АУЕЛЬБЕКОВА, Д. 179
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Дата обновления -->
            <div class="update-date">
                <p>Дата последнего обновления: «02» 12. 2025. года</p>
                <p><strong>ТОО «МехТехСервис Кокшетау»</strong></p>
            </div>
        </div>
    </div>
    
    <!-- Кнопка печати -->
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i>
    </button>
    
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
            // Плавная прокрутка к якорям
            document.querySelectorAll('.nav-link').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Подсветка текущего раздела при прокрутке
            const sections = document.querySelectorAll('.section');
            const navLinks = document.querySelectorAll('.nav-link');
            
            window.addEventListener('scroll', function() {
                let current = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (scrollY >= (sectionTop - 150)) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + current) {
                        link.classList.add('active');
                        link.style.background = 'var(--primary-blue)';
                        link.style.color = 'white';
                    } else {
                        link.style.background = '';
                        link.style.color = '';
                    }
                });
            });
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>