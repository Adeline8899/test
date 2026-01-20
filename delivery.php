<?php
$page_title = "Доставка и оплата - МехТехСервис Кокшетау";
include 'includes/header.php';
?>

<div class="container my-5">
    <h1 class="text-center mb-5">ДОСТАВКА И ОПЛАТА</h1>
    
    <!-- Блок доставки -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="icon-box mb-3">
                            <i class="fas fa-shipping-fast fa-3x text-primary"></i>
                        </div>
                        <h2 class="card-title text-primary">Доставка по Казахстану</h2>
                        <p class="lead text-success fw-bold">Бесплатная доставка любых грузов по всему Казахстану!</p>
                    </div>
                    
                    <div class="delivery-info">
                        <h4 class="mb-3"><i class="fas fa-truck me-2 text-primary"></i> Способы доставки:</h4>
                        
                        <div class="mb-4">
                            <h5 class="text-success">Курьерская доставка "до двери"</h5>
                            <p class="mb-2"><strong>Срок доставки:</strong> в любой регион от 1 до 3 рабочих дней</p>
                            <p class="mb-2">Доставка осуществляется прямо к вашему складу, цеху или месту установки</p>
                            <p><strong>Бесплатно для всех заказов!</strong></p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success">Самовывоз со склада</h5>
                            <p class="mb-1"><strong>Адрес:</strong> г. Кокшетау, ул. Ауельбекова 179</p>
                            <p class="mb-1"><strong>График работы склада:</strong></p>
                            <ul>
                                <li>Понедельник-Пятница: 9:00 - 13:00, 14:00 - 18:00</li>
                                <li>Суббота-Воскресенье: выходные дни</li>
                            </ul>
                            <p class="mb-0">Бесплатная парковка для клиентов, помощь с погрузкой</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success">Доставка в регионы</h5>
                            <p class="mb-2"><strong>Автотранспортом:</strong> собственный автопарк</p>
                            <p class="mb-0">Доставка до терминала в вашем городе</p>
                            <p><strong>Всегда бесплатно!</strong></p>
                        </div>
                    </div>
                    
                    <div class="features mt-4">
                        <h4 class="mb-3"><i class="fas fa-check-circle me-2 text-primary"></i> Особенности нашей доставки:</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-2">
                                    <i class="fas fa-check text-success mt-1 me-2"></i>
                                    <span>Любые габариты: принимаем заказы любого размера и веса</span>
                                </div>
                                <div class="d-flex align-items-start mb-2">
                                    <i class="fas fa-check text-success mt-1 me-2"></i>
                                    <span>Спецтехника: доставка крупногабаритных запчастей</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-2">
                                    <i class="fas fa-check text-success mt-1 me-2"></i>
                                    <span>Страхование груза: все отправления застрахованы</span>
                                </div>
                                <div class="d-flex align-items-start mb-2">
                                    <i class="fas fa-check text-success mt-1 me-2"></i>
                                    <span>Погрузо-разгрузочные работы: помощь наших грузчиков</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Блок оплаты -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="icon-box mb-3">
                            <i class="fas fa-credit-card fa-3x text-primary"></i>
                        </div>
                        <h2 class="card-title text-primary">Способы оплаты</h2>
                        <p class="lead">Мы принимаем все виды оплаты!</p>
                    </div>
                    
                    <div class="row g-4">
                        <!-- Наличные -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                    </div>
                                    <h5 class="card-title">Наличными</h5>
                                    <ul class="list-unstyled text-start">
                                        <li class="mb-2">При самовывозе со склада</li>
                                        <li class="mb-2">Курьеру при получении заказа</li>
                                        <li>В нашем офисе</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Банковские карты -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <div class="payment-icons">
                                            <i class="fab fa-cc-visa fa-2x me-2" style="color: #1a1f71;"></i>
                                            <i class="fab fa-cc-mastercard fa-2x me-2" style="color: #eb001b;"></i>
                                            <i class="fas fa-credit-card fa-2x" style="color: #4dabf7;"></i>
                                        </div>
                                    </div>
                                    <h5 class="card-title">Банковскими картами</h5>
                                    <ul class="list-unstyled text-start">
                                        <li class="mb-2">Visa, MasterCard, Мир</li>
                                        <li class="mb-2">Kaspi Gold, Kaspi Red</li>
                                        <li class="mb-2">Через терминал при самовывозе</li>
                                        <li>Онлайн-оплата на сайте</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Безналичный расчет -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-file-invoice-dollar fa-2x text-info"></i>
                                    </div>
                                    <h5 class="card-title">Безналичный расчет</h5>
                                    <ul class="list-unstyled text-start">
                                        <li class="mb-2">Для юридических лиц</li>
                                        <li class="mb-2">Для индивидуальных предпринимателей</li>
                                        <li>По счету на оплату</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kaspi.kz -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <span class="badge bg-success fs-6 p-2">Kaspi.kz</span>
                                    </div>
                                    <h5 class="card-title">Kaspi.kz</h5>
                                    <p class="card-text">Самый популярный способ оплаты в Казахстане</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Рассрочка -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-warning">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                    </div>
                                    <h5 class="card-title">Рассрочка</h5>
                                    <p class="card-text">Рассрочка на 1 месяц через Kaspi.kz</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Безопасность -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-shield-alt fa-2x text-success"></i>
                                    </div>
                                    <h5 class="card-title">Безопасность</h5>
                                    <ul class="list-unstyled text-start">
                                        <li class="mb-2">SSL-шифрование</li>
                                        <li class="mb-2">3D-Secure защита</li>
                                        <li>Гарантия возврата</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Процесс оплаты -->
                    <div class="mt-5">
                        <h4 class="mb-3"><i class="fas fa-list-ol me-2 text-primary"></i> Процесс оплаты:</h4>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-laptop me-2"></i> При заказе на сайте:</h5>
                                    </div>
                                    <div class="card-body">
                                        <ol class="mb-0">
                                            <li class="mb-2">Выберите товары и добавьте в корзину</li>
                                            <li class="mb-2">Заполните форму заказа</li>
                                            <li class="mb-2">Выберите способ оплаты</li>
                                            <li class="mb-2">Оплатите заказ онлайн</li>
                                            <li>Получите подтверждение на email</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-phone me-2"></i> При заказе по телефону:</h5>
                                    </div>
                                    <div class="card-body">
                                        <ol class="mb-0">
                                            <li class="mb-2">Назовите менеджеру нужные товары</li>
                                            <li class="mb-2">Получите счет на оплату</li>
                                            <li class="mb-2">Оплатите любым удобным способом</li>
                                            <li>Получите подтверждение по SMS</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Гарантии -->
                    <div class="mt-5">
                        <h4 class="mb-3"><i class="fas fa-award me-2 text-primary"></i> Наши гарантии:</h4>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-certificate fa-2x text-warning mb-2"></i>
                                        <h6>Гарантия подлинности</h6>
                                        <p class="small">Все запчасти оригинальные или сертифицированные аналоги</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                        <h6>Гарантия доставки</h6>
                                        <p class="small">Доставим точно в срок или вернем деньги за доставку</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-lock fa-2x text-success mb-2"></i>
                                        <h6>Гарантия оплаты</h6>
                                        <p class="small">Безопасные платежи через защищенные шлюзы</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ -->
                    <div class="mt-5">
                        <h4 class="mb-3"><i class="fas fa-question-circle me-2 text-primary"></i> Часто задаваемые вопросы:</h4>
                        
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Действительно ли доставка бесплатная для любых грузов?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <strong>Да!</strong> Мы доставляем бесплатно по всему Казахстану независимо от веса и размера груза.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Можно ли оплатить заказ при получении?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <strong>Да!</strong> Оплата наличными курьеру или при самовывозе со склада.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Вы доставляете в отдаленные села и поселки?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <strong>Да!</strong> Доставляем в любые населенные пункты Казахстана.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                        Какие документы вы предоставляете для юр. лиц?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <strong>Полный пакет:</strong> счет, накладная, счет-фактура, акт выполненных работ.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Контакты -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card bg-light border-0">
                <div class="card-body p-4 text-center">
                    <h4 class="card-title mb-3">Контакты для вопросов по доставке и оплате</h4>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-white rounded">
                                <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
                                <h6>Отдел доставки</h6>
                                <p class="mb-1"><strong>Телефон:</strong> +7 776 405 2323 </p>
                                <p class="mb-0"><strong>Email:</strong> Mts_parts@mail.ru</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-white rounded">
                                <i class="fas fa-credit-card fa-2x text-primary mb-2"></i>
                                <h6>Финансовый отдел</h6>
                                <p class="mb-1"><strong>Телефон:</strong> +7 776 405 2323 </p>
                                <p class="mb-0"><strong>Email:</strong> Mts_parts@mail.ru</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <p class="mb-1"><strong>График работы:</strong> Пн-Пт: 9:00-13:00, 14:00-18:00 | Сб-Вс: выходные</p>
                        <p class="mb-1"><strong>Адрес:</strong> г. Кокшетау, ул. Ауельбекова 179</p>
                        <p class="mb-0"><strong>Email:</strong> Mts_parts@mail.ru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box {
        width: 80px;
        height: 80px;
        background: rgba(13, 110, 253, 0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .card {
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    .payment-icons i {
        transition: transform 0.3s ease;
    }
    
    .payment-icons i:hover {
        transform: scale(1.2);
    }
    
    .accordion-button:not(.collapsed) {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }
    
    .delivery-info h5 {
        border-left: 4px solid #0d6efd;
        padding-left: 15px;
        margin-bottom: 15px;
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 2rem !important;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>