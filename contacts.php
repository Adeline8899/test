<?php
// Устанавливаем заголовок страницы
$page_title = "Контакты - МехТехСервис Кокшетау";
include 'includes/header.php';
?>

<div class="container my-5">
    <h1 class="mb-4 text-center">Контакты</h1>
    
    <div class="row">
        <!-- Левая колонка - Контактная информация -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-primary">
                        <i class="bi bi-geo-alt"></i> Наши контакты
                    </h3>
                    
                    <div class="contact-info mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-5 me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Адрес офиса и склада:</h5>
                                <p class="mb-0">Республика Казахстан, г. Кокшетау<br>
                                ул. Ауельбекова, 179 </p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-telephone-fill text-primary fs-5 me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Телефоны:</h5>
                                    
                                <p class="mb-1">
                                    <strong>Городской номер:</strong><br>
                                    <a href="tel:+771624052323" class="text-decoration-none">+7 (7162) 405 23 23</a>
                                </p>
                                <p class="mb-0">
                                    <strong>Мобильный:</strong><br>
                                    <a href="tel:+77764052323" class="text-decoration-none">+7 776 405 23 23</a> (WhatsApp)
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-envelope-fill text-primary fs-5 me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Электронная почта:</h5>
                                <p class="mb-1">
                                    <strong>Общие вопросы и заказы, а так же техническая поддержка и гарантии:</strong><br>
                                    <a href="mailto:Mts_parts@mail.ru" class="text-decoration-none">Mts_parts@mail.ru</a>
                                </p>
                            
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-clock-fill text-primary fs-5 me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Режим работы:</h5>
                                <p class="mb-1"><strong>Офис и call-центр:</strong><br>
                                Пн-Пт: 9:00 - 18:00<br>
                                Сб: выходной<br>
                                Вс: выходной</p>
                                <p class="mb-0"><strong>Склад самовывоза:</strong><br>
                                Пн-Пт: 9:00 - 18:00<br>
                                Сб: выходной<br>
                                Вс: выходной</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <i class="bi bi-chat-dots-fill text-primary fs-5 me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Мессенджеры:</h5>
                                <div class="d-flex flex-wrap gap-3 mt-2">
                                    <!-- Личный WhatsApp -->
                                    <a href="https://wa.me/77057579357?text=Здравствуйте!%20У%20меня%20вопрос%20по%20запчастям" 
                                       target="_blank" 
                                       class="btn btn-success">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                    
                                    <!-- Группа WhatsApp -->
                                    <a href="https://chat.whatsapp.com/EyKdQfd637Y12B15reRnhq" 
                                       target="_blank" 
                                       class="btn btn-outline-success">
                                        <i class="bi bi-people"></i> Группа WhatsApp
                                    </a>
                                </div>
                                <p class="small text-muted mt-2">
                                    <i class="bi bi-info-circle"></i> Вступайте в нашу группу WhatsApp для общения, получения новостей и акций
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Правая колонка - Карта и форма -->
        <div class="col-lg-6">
            <!-- Карта -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h3 class="card-title mb-3 text-primary">
                        <i class="bi bi-map"></i> Мы на карте
                    </h3>
                    <div class="map-container" style="height: 300px; border-radius: 8px; overflow: hidden;">
                        <iframe
                            src="https://yandex.ru/map-widget/v1/?ll=69.414759%2C53.286507&z=16&pt=69.414759,53.286507,pm2rdm"
                            width="100%"
                            height="100%"
                            frameborder="0"
                            allowfullscreen="true">
                        </iframe>
                    </div>
                    <div class="mt-3">
                        <a href="https://yandex.kz/maps/org/mekhtekh_servis/133283392688/?ll=69.414385%2C53.286477&z=16.78" 
                           target="_blank" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-box-arrow-up-right"></i> Открыть в Яндекс.Картах
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Форма обратной связи -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-3 text-primary">
                        <i class="bi bi-chat-left-text"></i> Обратная связь
                    </h3>
                    
                    <?php
                    // Обработка формы
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $name = htmlspecialchars(trim($_POST['name']));
                        $phone = htmlspecialchars(trim($_POST['phone']));
                        $email = htmlspecialchars(trim($_POST['email']));
                        $message = htmlspecialchars(trim($_POST['message']));
                        $subject = htmlspecialchars(trim($_POST['subject']));
                        
                        // Простая валидация
                        $errors = [];
                        
                        if (empty($name)) {
                            $errors[] = "Введите ваше имя";
                        }
                        
                        if (empty($phone)) {
                            $errors[] = "Введите номер телефона";
                        }
                        
                        if (empty($message)) {
                            $errors[] = "Введите сообщение";
                        }
                        
                        if (empty($errors)) {
                            // В реальном проекте здесь будет отправка email
                            // mail($to, $subject, $message, $headers);
                            
                            // Сохраняем в базу данных или файл (для примера)
                            $feedback_data = [
                                'date' => date('Y-m-d H:i:s'),
                                'name' => $name,
                                'phone' => $phone,
                                'email' => $email,
                                'subject' => $subject,
                                'message' => $message
                            ];
                            
                            // Показать сообщение об успехе
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <strong>Спасибо, ' . $name . '!</strong> Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                  </div>';
                        } else {
                            // Показать ошибки
                            echo '<div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    <strong>Ошибка!</strong><br>' . implode('<br>', $errors) . '
                                  </div>';
                        }
                    }
                    ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Ваше имя *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo isset($name) ? $name : ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Телефон *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo isset($phone) ? $phone : ''; ?>" 
                                   pattern="[\+\-\(\)\s\d]{10,}" required>
                            <div class="form-text">Формат: +7 (XXX) XXX-XX-XX</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($email) ? $email : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Тема обращения</label>
                            <select class="form-select" id="subject" name="subject">
                                <option value="general" <?php echo (isset($subject) && $subject == 'general') ? 'selected' : ''; ?>>Общий вопрос</option>
                                <option value="order" <?php echo (isset($subject) && $subject == 'order') ? 'selected' : ''; ?>>Вопрос по заказу</option>
                                <option value="product" <?php echo (isset($subject) && $subject == 'product') ? 'selected' : ''; ?>>Вопрос по товару</option>
                                <option value="delivery" <?php echo (isset($subject) && $subject == 'delivery') ? 'selected' : ''; ?>>Доставка</option>
                                <option value="warranty" <?php echo (isset($subject) && $subject == 'warranty') ? 'selected' : ''; ?>>Гарантия и возврат</option>
                                <option value="cooperation" <?php echo (isset($subject) && $subject == 'cooperation') ? 'selected' : ''; ?>>Сотрудничество</option>
                                <option value="whatsapp" <?php echo (isset($subject) && $subject == 'whatsapp') ? 'selected' : ''; ?>>Вопрос по WhatsApp группе</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Сообщение *</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required><?php echo isset($message) ? $message : ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agree" name="agree" required checked>
                            <label class="form-check-label" for="agree">
                                Я согласен на обработку персональных данных в соответствии с 
                                <a href="privacy.php" target="_blank">Политикой конфиденциальности</a>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send"></i> Отправить сообщение
                        </button>
                    </form>
                    
                    <!-- Блок с приглашением в WhatsApp группу -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-whatsapp text-success fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-1">Присоединяйтесь к нашему сообществу!</h6>
                                <p class="small text-muted mb-2">Общайтесь с другими клиентами, получайте новости и акции первыми</p>
                                <a href="https://chat.whatsapp.com/EyKdQfd637Y12B15reRnhq" 
                                   target="_blank" 
                                   class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-people"></i> Вступить в WhatsApp группу
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Дополнительная информация -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-primary mb-3">
                        <i class="bi bi-info-circle"></i> Дополнительная информация
                    </h4>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="text-center p-3 border rounded">
                                <i class="bi bi-truck text-primary fs-1 mb-3"></i>
                                <h5>Доставка</h5>
                                <p class="mb-0">Доставка по всему Казахстану - абсолютно бесплатно</p>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="text-center p-3 border rounded">
                                <i class="bi bi-credit-card text-primary fs-1 mb-3"></i>
                                <h5>Оплата</h5>
                                <p class="mb-0">Наличные, банковские карты, безналичный расчет для юр. лиц</p>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="text-center p-3 border rounded">
                                <i class="bi bi-shield-check text-primary fs-1 mb-3"></i>
                                <h5>Гарантия</h5>
                                <p class="mb-0">Гарантия на все запчасти от 6 месяцев до 2 лет</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Блок "Как добраться" -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-primary mb-3">
                        <i class="bi bi-signpost"></i> Как добраться
                    </h4>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>На общественном транспорте:</h6>
                            <ul>
                                <li>Автобусы: №16, №1, №10 - остановка "Алтынсарина"</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>На автомобиле:</h6>
                            <ul>
                                <li>Вы можете найти нас в приложении 2GIS и Yandex Map</li>
                                <li>Есть бесплатная парковка на территории</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Подключаем Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
.contact-info h5 {
    font-size: 1rem;
    color: #333;
    margin-bottom: 0.3rem;
}

.contact-info p {
    color: #666;
    margin-bottom: 0;
}

.card {
    border: none;
    border-radius: 12px;
}

.card-title i {
    margin-right: 10px;
}

.btn-success, .btn-primary {
    padding: 8px 20px;
}

.btn-outline-success {
    border-color: #25D366;
    color: #25D366;
}

.btn-outline-success:hover {
    background-color: #25D366;
    border-color: #25D366;
    color: white;
}

.alert {
    border-radius: 8px;
}

.map-placeholder {
    background: linear-gradient(135deg, #f8f9fa 25%, #e9ecef 25%, #e9ecef 50%, #f8f9fa 50%, #f8f9fa 75%, #e9ecef 75%, #e9ecef);
    background-size: 20px 20px;
}

/* Стили для кнопок WhatsApp */
.bi-whatsapp {
    color: #25D366;
}

/* Адаптивные стили для кнопок */
@media (max-width: 576px) {
    .d-flex.gap-3 {
        flex-direction: column;
    }
    
    .d-flex.gap-3 .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>

<script>
// Маска для телефона
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        if (value.length > 0) {
            if (value[0] === '7' || value[0] === '8') {
                value = '+7' + value.substring(1);
            } else {
                value = '+7' + value;
            }
            
            let formatted = value.substring(0, 2);
            
            if (value.length > 2) {
                formatted += ' (' + value.substring(2, 5);
            }
            if (value.length > 5) {
                formatted += ') ' + value.substring(5, 8);
            }
            if (value.length > 8) {
                formatted += '-' + value.substring(8, 10);
            }
            if (value.length > 10) {
                formatted += '-' + value.substring(10, 12);
            }
            
            e.target.value = formatted;
        }
    });
    
    // Обработка выбора темы
    const subjectSelect = document.getElementById('subject');
    const messageTextarea = document.getElementById('message');
    
    subjectSelect.addEventListener('change', function(e) {
        const selectedOption = e.target.options[e.target.selectedIndex].text;
        
        if (messageTextarea.value === '') {
            messageTextarea.placeholder = `Опишите ваш вопрос по теме "${selectedOption}"...`;
        }
        
        // Если выбрана тема WhatsApp группы, показываем подсказку
        if (e.target.value === 'whatsapp') {
            if (messageTextarea.value === '') {
                messageTextarea.placeholder = "Напишите, с каким вопросом по WhatsApp группе вы обратились...";
            }
        }
    });
    
    // QR код для WhatsApp группы (опционально)
    const whatsappGroupBtn = document.querySelector('a[href*="chat.whatsapp.com"]');
    if (whatsappGroupBtn) {
        whatsappGroupBtn.addEventListener('click', function(e) {
            // Можно добавить отслеживание статистики
            console.log('Клиент переходит в WhatsApp группу');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>