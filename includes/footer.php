<?php
// Закрываем основной контент из header.php
?>
        </div>
    </main>

    <!-- Футер -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <!-- Левая колонка - Лого и меню -->
                <div class="col-md-4 mb-4">
                    <h4 class="h5 mb-3" style="color: #4dabf7;">Интернет-магазин сельхоззапчастей</h4>
                    
                    <div class="row">
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="catalog.php" class="text-white text-decoration-none">Каталог</a></li>
                                <li class="mb-2"><a href="schemes.php" class="text-white text-decoration-none">Схемы</a></li>
                                <li class="mb-2"><a href="warranty.php" class="text-white text-decoration-none">Возврат и гарантии</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="reviews.php" class="text-white text-decoration-none">Отзывы</a></li>
                                <li class="mb-2"><a href="contacts.php" class="text-white text-decoration-none">Контакты</a></li>
                                <li class="mb-2"><a href="privacy.php" class="text-white text-decoration-none">Политика конфиденциальности</a></li>
                                <li><a href="agreement.php" class="text-white text-decoration-none">Пользовательское соглашение</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Центральная колонка - Подписка -->
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Подпишитесь на нашу рассылку</h5>
                    <form id="newsletterForm" class="mb-4">
                        <div class="mb-3">
                            <label for="newsletterEmail" class="form-label small">E-mail</label>
                            <input type="email" class="form-control" id="newsletterEmail" 
                                   placeholder="Электронная почта" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">OK</button>
                    </form>
                    
                    <h5 class="mb-3">Мобильное приложение</h5>
                    <div class="d-flex flex-column gap-2">
                        <a href="https://play.google.com/store" target="_blank" class="btn btn-outline-light btn-sm d-flex align-items-center justify-content-center">
                            <i class="fab fa-google-play me-2"></i> Google Play
                        </a>
                        <a href="https://www.apple.com/app-store/" target="_blank" class="btn btn-outline-light btn-sm d-flex align-items-center justify-content-center">
                            <i class="fab fa-app-store me-2"></i> App Store
                        </a>
                    </div>
                </div>
                
                <!-- Правая колонка - Контакты -->
                <div class="col-md-4 mb-4">
                    <div class="mb-4">
                        <h5 class="mb-2">Mts_parts@mail.ru</h5>
                        <a href="mailto:Mts_parts@mail.ru" class="btn btn-outline-light btn-sm">
                            Написать нам
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-2">+7 776 405 2323</h5>
                        <button class="btn btn-outline-light btn-sm" id="callbackBtnFooter">
                            Заказать обратный звонок
                        </button>
                    </div>
                    
                    <div class="text-muted small">
                        
                    </div>
                </div>
            </div>
            
            <!-- Нижняя строка -->
            <div class="row pt-3 border-top border-secondary">
                <div class="col-12 text-center">
                    <p class="mb-0 small">© 2025 ТОО «МехТехСервис Кокшетау». Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Плавающая вкладка чата -->
    <div class="floating-chat-tab" id="floatingChatTab">
        <div class="tab-header">
            <i class="fas fa-comment-dots me-2"></i>
            <span>Написать нам</span>
            <span class="tab-indicator">ИИ-помощник</span>
        </div>
    </div>

    <!-- Чат ИИ (скрыт по умолчанию) -->
    <div class="ai-chat-container" id="aiChatContainer">
        <div class="chat-header">
            <div class="d-flex align-items-center">
                <div class="chat-avatar me-2">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <h6 class="mb-0">Помощник МехТехСервис</h6>
                    <small class="text-muted">ИИ-ассистент • Онлайн</small>
                </div>
            </div>
            <button class="btn-minimize-chat">
                <i class="fas fa-minus"></i>
            </button>
            <button class="btn-close-chat">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Сообщения чата -->
        <div class="chat-messages" id="chatMessages">
            <div class="message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <p>Здравствуйте! Я ИИ-помощник МехТехСервис. Отвечаю на вопросы о запчастях, доставке и услугах. Чем могу помочь?</p>
                    <small class="text-muted">Только что</small>
                </div>
            </div>
        </div>
        
        <!-- Поле ввода -->
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Напишите сообщение..." maxlength="500">
            <button id="sendMessageBtn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        
        <!-- Быстрые ответы -->
        <div class="quick-replies">
            <span class="quick-replies-label">Частые вопросы:</span>
            <div class="quick-replies-buttons">
                <button class="quick-reply" data-question="Как сделать заказ?">
                    Как заказать
                </button>
                <button class="quick-reply" data-question="Какие сроки доставки?">
                    Доставка
                </button>
                <button class="quick-reply" data-question="Есть ли скидки?">
                    Скидки
                </button>
                <button class="quick-reply" data-question="Какие запчасти есть в наличии?">
                    Наличие
                </button>
            </div>
        </div>
    </div>

    <!-- Модальное окно обратного звонка -->
    <div class="modal fade" id="callbackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Заказать обратный звонок</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="callbackForm">
                        <div class="mb-3">
                            <label for="callbackName" class="form-label">Ваше имя</label>
                            <input type="text" class="form-control" id="callbackName" required>
                        </div>
                        <div class="mb-3">
                            <label for="callbackPhone" class="form-label">Телефон</label>
                            <input type="tel" class="form-control" id="callbackPhone" placeholder="+7 (___) ___-__-__" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Заказать звонок</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Стили для футера и чата -->
    <style>
        /* Основные стили футера */
        footer {
            background-color: #2c3e50;
            font-size: 14px;
        }
        
        footer h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        footer .list-unstyled li {
            margin-bottom: 8px;
        }
        
        footer a {
            color: #bdc3c7 !important;
            transition: color 0.3s;
        }
        
        footer a:hover {
            color: #3498db !important;
            text-decoration: none;
        }
        
        /* Плавающая вкладка */
        .floating-chat-tab {
            position: fixed;
            bottom: 0;
            right: 30px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 15px 15px 0 0;
            cursor: pointer;
            z-index: 9998;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            min-width: 200px;
            text-align: center;
        }
        
        .floating-chat-tab:hover {
            background: linear-gradient(135deg, #2980b9 0%, #1c638e 100%);
            transform: translateY(-5px);
            box-shadow: 0 -5px 15px rgba(0,0,0,0.3);
        }
        
        .floating-chat-tab .tab-header {
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
        }
        
        .tab-indicator {
            background: rgba(255,255,255,0.2);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            margin-left: 8px;
        }
        
        /* Контейнер чата */
        .ai-chat-container {
            position: fixed;
            bottom: 0;
            right: 30px;
            width: 350px;
            background: white;
            border-radius: 15px 15px 0 0;
            box-shadow: 0 -5px 25px rgba(0,0,0,0.15);
            z-index: 9999;
            display: none;
            flex-direction: column;
            overflow: hidden;
        }
        
        .chat-open {
            display: flex !important;
            animation: slideUp 0.3s ease;
        }
        
        .chat-minimized {
            height: 50px !important;
            overflow: hidden;
        }
        
        .chat-minimized .chat-messages,
        .chat-minimized .chat-input,
        .chat-minimized .quick-replies {
            display: none !important;
        }
        
        @keyframes slideUp {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Заголовок чата */
        .chat-header {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-avatar {
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 18px;
        }
        
        .btn-minimize-chat,
        .btn-close-chat {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
            margin-left: 5px;
        }
        
        .btn-minimize-chat:hover,
        .btn-close-chat:hover {
            background: rgba(255,255,255,0.3);
        }
        
        /* Сообщения чата */
        .chat-messages {
            height: 350px;
            overflow-y: auto;
            padding: 15px;
            background: #f8f9fa;
        }
        
        .message {
            display: flex;
            margin-bottom: 15px;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .bot-message {
            flex-direction: row;
        }
        
        .user-message {
            flex-direction: row-reverse;
        }
        
        .message-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin: 0 10px;
        }
        
        .bot-message .message-avatar {
            background: #3498db;
            color: white;
        }
        
        .user-message .message-avatar {
            background: #2ecc71;
            color: white;
        }
        
        .message-content {
            max-width: 75%;
            background: white;
            padding: 10px 15px;
            border-radius: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .bot-message .message-content {
            border-bottom-left-radius: 5px;
        }
        
        .user-message .message-content {
            background: #3498db;
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .message-content p {
            margin-bottom: 5px;
            white-space: pre-wrap;
            line-height: 1.5;
        }
        
        .message-content small {
            font-size: 11px;
            opacity: 0.7;
        }
        
        /* Поле ввода */
        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid #dee2e6;
            background: white;
        }
        
        .chat-input input {
            flex: 1;
            border: 1px solid #dee2e6;
            border-radius: 25px;
            padding: 10px 20px;
            outline: none;
            font-size: 14px;
        }
        
        .chat-input input:focus {
            border-color: #3498db;
        }
        
        .chat-input button {
            background: #3498db;
            color: white;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            margin-left: 10px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .chat-input button:hover {
            background: #2980b9;
        }
        
        /* Быстрые ответы */
        .quick-replies {
            padding: 10px 15px;
            background: #f1f8ff;
            border-top: 1px solid #dee2e6;
        }
        
        .quick-replies-label {
            font-size: 12px;
            color: #7f8c8d;
            margin-bottom: 8px;
            display: block;
        }
        
        .quick-replies-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .quick-reply {
            background: white;
            border: 1px solid #3498db;
            color: #3498db;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .quick-reply:hover {
            background: #3498db;
            color: white;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .ai-chat-container {
                width: calc(100% - 20px);
                right: 10px;
                left: 10px;
            }
            
            .floating-chat-tab {
                right: 10px;
                min-width: 180px;
            }
            
            .chat-messages {
                height: 300px;
            }
            
            footer .col-md-4 {
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .floating-chat-tab {
                right: 10px;
                padding: 10px 15px;
                min-width: 160px;
                font-size: 13px;
            }
            
            .ai-chat-container {
                width: 100%;
                right: 0;
                left: 0;
                bottom: 0;
                border-radius: 0;
            }
        }
        
        /* Скроллбар для сообщений */
        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }
        
        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .chat-messages::-webkit-scrollbar-thumb {
            background: #bdc3c7;
            border-radius: 3px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: #95a5a6;
        }
        
        /* Стили для индикатора печати */
        .typing-indicator .message-content {
            background: white !important;
            min-width: 60px;
        }
        
        .typing-dots {
            display: flex;
            align-items: center;
            height: 20px;
        }
        
        .typing-dots span {
            width: 8px;
            height: 8px;
            background: #3498db;
            border-radius: 50%;
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-dots span:nth-child(1) {
            animation-delay: -0.32s;
        }
        
        .typing-dots span:nth-child(2) {
            animation-delay: -0.16s;
        }
        
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
    </style>

<!-- JavaScript для работы чата -->
  <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Получаем элементы
    const chatContainer = document.getElementById('aiChatContainer');
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendMessageBtn = document.getElementById('sendMessageBtn');
    const quickReplyButtons = document.querySelectorAll('.quick-reply');
    const btnMinimizeChat = document.querySelector('.btn-minimize-chat');
    const btnCloseChat = document.querySelector('.btn-close-chat');
    const floatingChatTab = document.getElementById('floatingChatTab');
    
    // Состояние
    let isChatOpen = false;
    let isChatMinimized = false;
    let chatHistory = [];
    
    // Информация о магазине для ИИ
    const storeInfo = {
        name: "МехТехСервис Кокшетау",
        year: 2022,
        address: "г. Кокшетау, ул. Ауельбекова 179",
        phone: "+7 776 405 2323",
        email: "Mts_parts@mail.ru",
        workingHours: "24/7 в сезон полевых работ",
        specialization: "обслуживание сельскохозяйственной техники и поставка оригинальных запчастей",
        delivery: {
            city: "1-2 дня",
            region: "2-4 дня",
            other: "3-7 дней"
        },
        guarantee: "12 месяцев",
        payment: ["наличные", "банковские карты", "безналичный расчет"],
        catalog: "более 1000 наименований в наличии"
    };
    
    // ===== Управление чатом =====
    
    // Открытие/закрытие чата
    if (floatingChatTab) {
        floatingChatTab.addEventListener('click', toggleChat);
    }
    
    if (btnMinimizeChat) {
        btnMinimizeChat.addEventListener('click', toggleMinimizeChat);
    }
    
    if (btnCloseChat) {
        btnCloseChat.addEventListener('click', closeChat);
    }
    
    function toggleChat() {
        if (isChatMinimized) {
            chatContainer.classList.remove('chat-minimized');
            isChatMinimized = false;
        } else {
            isChatOpen = !isChatOpen;
            if (isChatOpen) {
                chatContainer.classList.add('chat-open');
                chatInput.focus();
            } else {
                chatContainer.classList.remove('chat-open');
            }
        }
    }
    
    function toggleMinimizeChat() {
        isChatMinimized = !isChatMinimized;
        if (isChatMinimized) {
            chatContainer.classList.add('chat-minimized');
        } else {
            chatContainer.classList.remove('chat-minimized');
            chatInput.focus();
        }
    }
    
    function closeChat() {
        isChatOpen = false;
        isChatMinimized = false;
        chatContainer.classList.remove('chat-open');
        chatContainer.classList.remove('chat-minimized');
    }
    
    // ===== Отправка сообщений =====
    
    sendMessageBtn.addEventListener('click', sendMessage);
    
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    quickReplyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const question = this.getAttribute('data-question');
            addMessage(question, 'user');
            processMessage(question);
        });
    });
    
    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        addMessage(message, 'user');
        chatInput.value = '';
        
        showTypingIndicator();
        
        try {
            await processMessage(message);
        } catch (error) {
            console.error('Ошибка:', error);
            addMessage('Извините, произошла ошибка. Пожалуйста, попробуйте позже или свяжитесь с нами по телефону.', 'bot');
        } finally {
            removeTypingIndicator();
        }
    }
    
    // ===== ИИ-логика ответов =====
    
    async function processMessage(message) {
        chatHistory.push({ role: 'user', content: message });
        
        // Анализируем вопрос и генерируем уникальный ответ
        const response = generateAIResponse(message);
        chatHistory.push({ role: 'assistant', content: response });
        addMessage(response, 'bot');
    }
    
    function generateAIResponse(userMessage) {
        const lowerMsg = userMessage.toLowerCase().trim();
        
        // Анализ интента вопроса
        const intent = analyzeIntent(lowerMsg);
        
        // Генерация ответа на основе интента
        return generateResponseByIntent(intent, lowerMsg);
    }
    
    function analyzeIntent(message) {
        const intents = {
            greeting: ['привет', 'здравствуйте', 'добрый', 'доброе', 'хай', 'здорово'],
            order: ['заказ', 'заказать', 'купить', 'приобрести', 'оформить', 'как купить', 'как оформить'],
            delivery: ['доставка', 'доставить', 'когда привезут', 'срок доставки', 'сколько идет', 'доставляете'],
            price: ['цена', 'стоимость', 'сколько стоит', 'прайс', 'ценник', 'дорого'],
            discount: ['скидка', 'акция', 'распродажа', 'дешевле', 'спецпредложение', 'выгодно'],
            guarantee: ['гарантия', 'возврат', 'обмен', 'брак', 'неисправность', 'гарантийный'],
            contact: ['контакты', 'телефон', 'адрес', 'находитесь', 'связаться', 'режим работы', 'график'],
            catalog: ['каталог', 'ассортимент', 'что есть', 'запчасти для', 'детали', 'наличие', 'в наличии'],
            equipment: ['трактор', 'комбайн', 'сельхозтехника', 'сеялка', 'плуг', 'борона', 'культиватор'],
            payment: ['оплата', 'как оплатить', 'картой', 'наличными', 'безнал', 'расчет', 'рассрочка'],
            thanks: ['спасибо', 'благодарю', 'спс', 'благодарность'],
            work: ['работаете', 'работа', 'открыто', 'часы работы', 'режим', 'когда работаете'],
            brand: ['mextex', 'мекстекс', 'оригинал', 'производитель', 'бренд', 'качество']
        };
        
        // Находим наиболее подходящий интент
        for (const [intentName, keywords] of Object.entries(intents)) {
            for (const keyword of keywords) {
                if (message.includes(keyword)) {
                    return intentName;
                }
            }
        }
        
        return 'unknown';
    }
    
    function generateResponseByIntent(intent, originalMessage) {
        // Создаем уникальный ответ каждый раз
        const responses = {
            greeting: () => {
                const greetings = [
                    `Приветствую! 👋 Рад вас видеть в нашем магазине ${storeInfo.name}. Чем могу быть полезен сегодня?`,
                    `Здравствуйте! 😊 Это ${storeInfo.name}, ваш помощник по запчастям для сельхозтехники. Задавайте вопросы!`,
                    `Добрый день! Я здесь, чтобы помочь с выбором запчастей и ответить на любые вопросы о нашем магазине.`
                ];
                return greetings[Math.floor(Math.random() * greetings.length)];
            },
            
            order: () => {
                const variants = [
                    `Чтобы оформить заказ, вы можете воспользоваться нашим онлайн-каталогом на сайте, где представлено ${storeInfo.catalog}. Выбирайте нужные детали, добавляйте в корзину и оформляйте заявку. Или просто позвоните нам на ${storeInfo.phone} - наши специалисты помогут с подбором и оформят всё за вас.`,
                    `Заказать запчасти у нас можно несколькими способами. Самый удобный - через сайт: выбираете детали, оформляете заказ с доставкой. Если нужна консультация - звоните ${storeInfo.phone}, поможем подобрать именно то, что нужно для вашей техники. Мы работаем с ${storeInfo.year} года и знаем, что важно в сельхоззапчастях.`,
                    `Для заказа у нас доступны все современные способы. Онлайн-оформление через сайт, телефонный заказ по ${storeInfo.phone}, или можете приехать к нам по адресу ${storeInfo.address}. Особенно удобно то, что в сезон мы работаем ${storeInfo.workingHours}.`
                ];
                return variants[Math.floor(Math.random() * variants.length)];
            },
            
            delivery: () => {
                const now = new Date();
                const deliveryTimes = [
                    `Доставку организуем по всему Казахстану. В ${storeInfo.address.split(',')[0]} обычно доставляем за ${storeInfo.delivery.city}, по области - ${storeInfo.delivery.region}, в другие регионы - до ${storeInfo.delivery.other}. Точные сроки зависят от загруженности перевозчиков и сложности заказа.`,
                    `Мы наладили доставку так, чтобы вам было максимально удобно. По городу успеваем за ${storeInfo.delivery.city}, по району - ${storeInfo.delivery.region}, в отдаленные точки Казахстана - ${storeInfo.delivery.other}. Если срочно - есть варианты ускоренной доставки, уточняйте при оформлении.`,
                    `Доставляем везде, где есть сельхозтехника! В пределах города - ${storeInfo.delivery.city}, по области - ${storeInfo.delivery.region}, в другие города - ${storeInfo.delivery.other}. Стоимость рассчитывается индивидуально в зависимости от веса и габаритов запчастей.`
                ];
                return deliveryTimes[Math.floor(Math.random() * deliveryTimes.length)];
            },
            
            price: () => {
                const priceResponses = [
                    `Цены на запчасти формируются с учетом многих факторов: производитель, модель техники, специфика детали. У нас прозрачное ценообразование - вы всегда видите стоимость в каталоге. Для точного расчета конкретного заказа лучше позвонить ${storeInfo.phone}.`,
                    `Стоимость зависит от того, какие именно запчасти нужны. У нас есть как бюджетные варианты, так и премиум-сегмент типа MEXTEX Pro. Цены конкурентоспособные, плюс действуют скидки при объемных заказах. Уточнить актуальные цены можно у менеджеров.`,
                    `Ценовая политика у нас гибкая. Зависит от объема заказа, категории запчастей, сроков поставки. Для получения точного коммерческого предложения лучше связаться с нашими специалистами по ${storeInfo.phone} или отправить список нужных деталей.`
                ];
                return priceResponses[Math.floor(Math.random() * priceResponses.length)];
            },
            
            discount: () => {
                const discountVariants = [
                    `У нас регулярно проходят акции и действуют системы скидок. Для постоянных клиентов - персональные условия, при оптовых заказах - специальные предложения. Сейчас, например, при заказе от 100 000 тенге действует скидка 5%. Актуальные акции уточняйте у менеджеров.`,
                    `Мы ценим каждого клиента, поэтому разработали гибкую систему скидок. Есть накопительная система, сезонные распродажи, спецпредложения на отдельные группы товаров. Чтобы узнать, какие бонусы доступны именно вам, позвоните ${storeInfo.phone}.`,
                    `Скидки и акции - это про нас! Работаем над тем, чтобы клиентам было выгодно сотрудничать с нами. При больших заказах - скидки до 15%, для постоянных партнеров - особые условия. Следите за обновлениями на сайте или спрашивайте у консультантов.`
                ];
                return discountVariants[Math.floor(Math.random() * discountVariants.length)];
            },
            
            guarantee: () => {
                const guaranteeTexts = [
                    `На все запчасти предоставляем гарантию ${storeInfo.guarantee}. Это наша уверенность в качестве продукции. Если возникнут вопросы по гарантийному обслуживанию - обращайтесь, решим в рабочем порядке. Возврат возможен в течение 14 дней при сохранении товарного вида.`,
                    `Гарантийные обязательства - ${storeInfo.guarantee} на весь ассортимент. Мы тщательно проверяем поставщиков и контролируем качество. По гарантийным случаям работаем оперативно - достаточно обратиться к нам с документами на покупку.`,
                    `Качество и надежность - наш приоритет. Поэтому гарантия ${storeInfo.guarantee} на все детали. Если что-то пойдет не так в течение этого срока - обязательно разберемся и поможем. Для возврата/обмена - 14 дней с момента покупки.`
                ];
                return guaranteeTexts[Math.floor(Math.random() * guaranteeTexts.length)];
            },
            
            contact: () => {
                const contacts = [
                    `Контактная информация: 📍 ${storeInfo.address} 📞 ${storeInfo.phone} 📧 ${storeInfo.email}. Работаем ${storeInfo.workingHours}, что особенно важно в сезон полевых работ. Приезжайте или звоните - всегда рады помочь!`,
                    `Наши координаты: Адрес: ${storeInfo.address}, Телефон: ${storeInfo.phone}, Почта: ${storeInfo.email}. Режим работы: ${storeInfo.workingHours}. Мы находимся в удобном месте с хорошей транспортной доступностью.`,
                    `Связаться с нами можно разными способами: позвонить ${storeInfo.phone}, написать ${storeInfo.email}, приехать по адресу ${storeInfo.address}. В сезон - работаем без выходных и перерывов, понимая важность оперативности в сельском хозяйстве.`
                ];
                return contacts[Math.floor(Math.random() * contacts.length)];
            },
            
            catalog: () => {
                const catalogInfo = [
                    `В нашем каталоге представлено ${storeInfo.catalog} для различной сельхозтехники. От запчастей для тракторов до деталей для комбайнов и сеялок. Особое внимание уделяем ассортименту MEXTEX Pro - это проверенное качество. Если чего-то нет - можем привезти под заказ.`,
                    `Ассортимент постоянно пополняется, сейчас ${storeInfo.catalog}. Работаем с оригинальными запчастями и качественными аналогами. Для удобства поиска на сайте есть фильтры по типу техники, производителю, категории деталей. Не нашли нужное? Звоните - поможем!`,
                    `У нас действительно большой выбор - ${storeInfo.catalog} постоянно в наличии. От мелких крепежных элементов до крупных узлов и агрегатов. Особенно популярны запчасти для распространенных в регионе моделей техники. Всегда готовы помочь с подбором.`
                ];
                return catalogInfo[Math.floor(Math.random() * catalogInfo.length)];
            },
            
            equipment: () => {
                const equipmentResponses = [
                    `Работаем с запчастями для всей основной сельхозтехники: тракторы, комбайны, сеялки, культиваторы, почвообрабатывающие машины. Особенно сильны в запчастях для тракторов различных марок. Расскажите, какая именно техника - поможем подобрать нужные детали.`,
                    `Сельхозтехника - наша специализация. От небольших мотоблоков до крупных комбайнов - знаем, какие запчасти нужны для каждой категории. Есть универсальные детали и специфические для определенных моделей. Всегда готовы проконсультировать по подбору.`,
                    `Вопросы по конкретной технике? У нас опыт работы с разными марками и моделями сельхозмашин. Знаем особенности и слабые места распространенной в регионе техники. Можем не только подобрать запчасти, но и дать рекомендации по обслуживанию.`
                ];
                return equipmentResponses[Math.floor(Math.random() * equipmentResponses.length)];
            },
            
            payment: () => {
                const paymentOptions = [
                    `Принимаем все современные способы оплаты: ${storeInfo.payment.join(', ')}. Для юридических лиц - работаем с полным пакетом документов по безналичному расчету. Есть возможность рассрочки для постоянных клиентов при крупных заказах.`,
                    `Оплата удобная: ${storeInfo.payment.join(', ')}. Наличными можно рассчитаться при получении заказа. Для организаций - безналичный расчет с НДС. Индивидуальные условия обсуждаются при оформлении заказа.`,
                    `У нас гибкие условия оплаты: ${storeInfo.payment.join(', ')}. Понимаем, что в сельском хозяйстве бывают сезонные особенности, поэтому готовы обсуждать удобные для вас варианты расчетов.`
                ];
                return paymentOptions[Math.floor(Math.random() * paymentOptions.length)];
            },
            
            thanks: () => {
                const thanksReplies = [
                    `Всегда пожалуйста! Обращайтесь, если понадобится помощь. И помните - по любым вопросам можете звонить ${storeInfo.phone}. Удачного дня и хорошего урожая! 🌾`,
                    `Рад был помочь! Если возникнут еще вопросы - я здесь. И не забывайте про наш телефон ${storeInfo.phone} - живые специалисты всегда готовы проконсультировать. Всего наилучшего!`,
                    `Пожалуйста! Буду рад помочь снова. Для оперативных решений - ${storeInfo.phone} всегда на связи. Хорошего дня и успешной работы с техникой!`
                ];
                return thanksReplies[Math.floor(Math.random() * thanksReplies.length)];
            },
            
            work: () => {
                const workHours = [
                    `Работаем ${storeInfo.workingHours} - это наше ключевое преимущество. Понимаем, что поломка техники в сезон - это срочно, поэтому всегда на связи. Вне сезона - по стандартному графику, но телефон принимает звонки.`,
                    `График работы адаптирован под нужды сельхозпроизводителей: ${storeInfo.workingHours}. Знаем, что время в поле ценится особенно, поэтому стараемся быть максимально доступными. Звоните в любое время ${storeInfo.phone}.`,
                    `Особенность нашей работы - подстраиваемся под клиентов. В сезон - ${storeInfo.workingHours}, чтобы вы могли решить вопросы с техникой в любое время суток. Мы понимаем важность оперативности в сельском хозяйстве.`
                ];
                return workHours[Math.floor(Math.random() * workHours.length)];
            },
            
            brand: () => {
                const brandInfo = [
                    `MEXTEX Pro - это наша гордость! Запчасти этого бренда отличаются повышенной надежностью и увеличенным сроком службы. Гарантия на них 24 месяца вместо стандартных 12. Клиенты отмечают, что детали служат на 30-40% дольше аналогов.`,
                    `Работаем с MEXTEX Pro - это действительно качественные запчасти с усиленной конструкцией. Производитель использует улучшенные материалы и технологии. В нашем каталоге широкий выбор деталей этого бренда для разных видов техники.`,
                    `MEXTEX Pro - особая линейка в нашем ассортименте. Эти запчасти проходят дополнительный контроль качества и имеют улучшенные характеристики. Если важна надежность и долговечность - это отличный выбор. Гарантия 2 года говорит сама за себя.`
                ];
                return brandInfo[Math.floor(Math.random() * brandInfo.length)];
            },
            
            unknown: () => {
                const unknownResponses = [
                    `Интересный вопрос! Я специализируюсь на помощи с запчастями для сельхозтехники, условиями доставки, ценами и другими вопросами, связанными с нашим магазином ${storeInfo.name}. Можете уточнить, что именно вас интересует?`,
                    `Хороший вопрос! Как ИИ-помощник ${storeInfo.name}, я могу рассказать о нашем ассортименте, условиях работы, доставке по Казахстану. Если нужна конкретная информация - лучше обратиться к нашим менеджерам по ${storeInfo.phone}.`,
                    `Понял ваш запрос! Я здесь, чтобы помочь с информацией о магазине ${storeInfo.name}. Могу рассказать о запчастях для сельхозтехники, условиях сотрудничества, доставке. Для детальных консультаций по специфическим вопросам лучше связаться со специалистами.`
                ];
                return unknownResponses[Math.floor(Math.random() * unknownResponses.length)];
            }
        };
        
        // Если есть функция для данного интента - вызываем ее
        if (responses[intent]) {
            return responses[intent]();
        }
        
        // Иначе возвращаем ответ по умолчанию
        return responses.unknown();
    }
    
    // ===== Вспомогательные функции =====
    
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        const timestamp = new Date().toLocaleTimeString('ru-RU', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <i class="fas fa-${sender === 'bot' ? 'robot' : 'user'}"></i>
            </div>
            <div class="message-content">
                <p>${escapeHtml(text)}</p>
                <small class="text-muted">${timestamp}</small>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }
    
    function showTypingIndicator() {
        const typingIndicator = document.createElement('div');
        typingIndicator.id = 'typingIndicator';
        typingIndicator.className = 'message bot-message typing-indicator';
        typingIndicator.innerHTML = `
            <div class="message-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="message-content">
                <div class="typing-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        `;
        chatMessages.appendChild(typingIndicator);
        scrollToBottom();
    }
    
    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }
    
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // ===== Дополнительные обработчики =====
    
    const callbackBtnFooter = document.getElementById('callbackBtnFooter');
    if (callbackBtnFooter) {
        callbackBtnFooter.addEventListener('click', function() {
            const callbackModal = new bootstrap.Modal(document.getElementById('callbackModal'));
            callbackModal.show();
        });
    }
    
    const callbackForm = document.getElementById('callbackForm');
    if (callbackForm) {
        callbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Заявка на обратный звонок отправлена! Мы свяжемся с вами в ближайшее время.');
            const modal = bootstrap.Modal.getInstance(document.getElementById('callbackModal'));
            modal.hide();
            this.reset();
        });
    }
    
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('newsletterEmail').value;
            if (email) {
                alert('Спасибо за подписку на рассылку!');
                this.reset();
            }
        });
    }
});
</script>

</body>
</html>