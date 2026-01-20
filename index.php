<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- БАННЕР-КАРУСЕЛЬ С ФОТО -->
<section class="hero-banner mb-4">
    <div class="container-fluid px-0">
        <div class="swiper heroSwiper">
            <div class="swiper-wrapper">
                <!-- Слайд 1 -->
                <div class="swiper-slide">
                    <div class="hero-slide d-flex align-items-center">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-7 text-white">
                                    <div class="hero-badge mb-3">
                                        ОРИГИНАЛЬНЫЕ ЗАПЧАСТИ
                                    </div>
                                    <h1 class="hero-title mb-3">
                                        Сельхозтехника в идеальном состоянии
                                    </h1>
                                    <p class="hero-text mb-4">
                                        Запчасти, обслуживание и консультации для вашей техники. <br class="d-none d-md-block">
                                        Работаем 24/7 в период полевых работ.
                                    </p>
                                    <a href="catalog.php" class="btn btn-primary btn-lg px-4 px-md-5 py-3 fw-bold">
                                        Смотреть каталог
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Слайд 2 -->
                <div class="swiper-slide">
                    <div class="hero-slide d-flex align-items-center" style="background-image: url('images/image (1).jpg');">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-7 text-white">
                                    <div class="hero-badge mb-3">
                                        АКЦИЯ
                                    </div>
                                    <h1 class="hero-title mb-3">
                                        Сезонная скидка 15% на все запчасти
                                    </h1>
                                    <p class="hero-text mb-4">
                                        Только до конца месяца! Подготовьте технику к новому сезону <br class="d-none d-md-block">
                                        с выгодой от МехТехСервис.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Слайд 3 -->
                <div class="swiper-slide">
                    <div class="hero-slide d-flex align-items-center" style="background-image: url('images/image (2).jpg');">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-7 text-white">
                                    <div class="hero-badge mb-3">
                                        НОВИНКА
                                    </div>
                                    <h1 class="hero-title mb-3">
                                        MEXTEX Pro - новый стандарт качества
                                    </h1>
                                    <p class="hero-text mb-4">
                                        Литые и штампованные лапы повышенной прочности. <br class="d-none d-md-block">
                                        Гарантия 2 года на все детали серии Pro.
                                    </p>
                                    <a href="brands.php?brand=mextex" class="btn btn-lg px-4 px-md-5 py-3 fw-bold hero-btn">
                                        Узнать больше
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Пагинация (точки) -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Главный экран с видео-галереей -->
<section class="reels-section mb-5">
    <div class="container">
        <div class="main-canvas">
            <div class="row g-4 g-lg-5 align-items-center">
                
                <div class="col-lg-7">
                    <div class="company-card">
                        <div class="status-badges">
                            <span class="badge-blue">Работаем</span>
                            <span class="badge-year">с 2022 года</span>
                        </div>

                        <h1 class="company-name">TOO «MexTexСервис Кокшетау»</h1>

                        <div class="info-line">
                            <div class="info-item"><i class="bi bi-geo-alt"></i>г. Кокшетау</div>
                            <div class="info-item"><i class="bi bi-gear"></i>Более 4 лет</div>
                            <div class="info-item"><i class="bi bi-patch-check"></i>Оригинал</div>
                        </div>

                        <div class="tractor-box">
                            <div class="floating-tag tag-1"><i class="bi bi-box-seam"></i> Оригинал</div>
                            <div class="floating-tag tag-2"><i class="bi bi-lightning"></i> Оперативность</div>
                            <div class="floating-tag tag-3"><i class="bi bi-shield-check"></i> Качество</div>
                            
                            <img src="images/tractor.render.png" alt="Техника">
                        </div>

                        <div class="company-desc">
                            <h5 class="fw-bold mb-3">О компании</h5>
                            <p class="text-muted mb-4">
                                TOO «MexTexСервис» является официальным поставщиком запчастей высокого качества. Мы обеспечиваем надежность вашей техники и своевременную доставку в любую точку.
                            </p>
                            <a href="https://web.whatsapp.com/" class="btn-contact-main">Связаться с нами</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="video-header">
                        <a href="https://instagram.com/..." class="btn-inst-top">
                            <i class="bi bi-instagram me-1"></i> Перейти в Instagram
                        </a>
                    </div>

                    <div class="video-title-block">
                        <h2>Видео продукции</h2>
                        <p>Листайте вверх/вниз</p>
                    </div>

                    <div class="position-relative">
                        <div class="reels-frame">
                            <div class="swiper myReels">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <video loop muted playsinline>
                                            <source src="videos/WhatsApp Video 2025-12-02 at 21.56.29.mp4"
                                                type="video/mp4">
                                        </video>                                      
                                    </div>

                                    <div class="swiper-slide">
                                        <video loop muted playsinline>
                                            <source src="videos/WhatsApp Video 2025-12-02 at 21.56.30.mp4"
                                                type="video/mp4">
                                        </video>                                       
                                    </div>
                                    
                                    <div class="swiper-slide">
                                        <video loop muted playsinline>
                                            <source src="videos/WhatsApp Video 2025-12-02 at 21.56.31.mp4"
                                                type="video/mp4">
                                        </video>                                        
                                    </div>
                                    
                                    <div class="swiper-slide">
                                        <video loop muted playsinline>
                                            <source src="videos/WhatsApp Video 2025-12-02 at 21.56.29 (1).mp4"
                                                type="video/mp4">
                                        </video>                                        
                                    </div>

                                    <div class="swiper-slide">
                                        <video loop muted playsinline>
                                            <source src="videos/WhatsApp Video 2025-12-02 at 22.56.30 (video-converter.com).mp4"
                                                type="video/mp4">
                                        </video>                                        
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="nav-reels-btns d-none d-md-flex">
                            <button class="btn-reel-nav prev-reel"><i class="bi bi-chevron-up"></i></button>
                            <button class="btn-reel-nav next-reel"><i class="bi bi-chevron-down"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Остальной код без изменений... -->
<section class="mb-5">
    <h2 class="mb-4 text-center fw-bold">Специальные предложения</h2>
</section>

<section class="mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="overflow-hidden border-0 shadow-lg contact-card">
                    <div class="row g-0">
                        <div class="col-lg-7 p-3 p-md-4 p-lg-5">
                            <h3 class="fw-bold mb-4">Напишите нам</h3>
                            <form action="send_message.php" method="post">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="name" class="form-control custom-input" placeholder="Ваше имя" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="tel" name="phone" class="form-control custom-input" placeholder="Телефон" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <textarea name="message" class="form-control custom-input" placeholder="Ваше сообщение..." rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark btn-lg px-4 px-md-5 py-3 shadow-sm">
                                    Отправить сообщение
                                </button>
                            </form>
                        </div>

                        <div class="col-lg-5 p-3 p-md-4 p-lg-5 text-white contact-info">
                            <h3 class="fw-bold mb-4 text-white">Контакты</h3>
                            <div class="contact-item d-flex align-items-center mb-4">
                                <div class="icon-box me-3">📞</div>
                                <div>
                                    <small>Позвонить нам</small>
                                    <a href="tel:+77764052323" class="text-white text-decoration-none fw-bold">+7 776 405 2323</a>
                                </div>
                            </div>

                            <div class="contact-item d-flex align-items-center mb-4">
                                <div class="icon-box me-3">📧</div>
                                <div>
                                    <small>Написать на почту</small>
                                    <a href="mailto:Mts_parts@mail.ru" class="text-white text-decoration-none fw-bold">Mts_parts@mail.ru</a>
                                </div>
                            </div>

                            <div class="contact-item d-flex align-items-center">
                                <div class="icon-box me-3">📍</div>
                                <div>
                                    <small>Наш офис</small>
                                    <span class="fw-bold">г. Кокшетау, ул. Ауельбекова 179</span>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-top border-white border-opacity-25">
                                <p class="small mb-0 opacity-75">Мы онлайн и готовы ответить на любые вопросы по запчастям.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Инициализация главного баннера-карусели
    const heroSwiper = new Swiper('.heroSwiper', {
        direction: 'horizontal',
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        speed: 1000,
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });

    // Инициализация вертикального видео-свайпера
    const reelsSwiper = new Swiper('.myReels', {
        direction: 'vertical',
        mousewheel: true,
        keyboard: true,
        slidesPerView: 1,
        spaceBetween: 0,
        navigation: {
            nextEl: '.next-reel',
            prevEl: '.prev-reel',
        },
        on: {
            slideChange: function () {
                const videos = document.querySelectorAll('.swiper-slide video');
                videos.forEach(v => v.pause());
                
                const activeVideo = this.slides[this.activeIndex].querySelector('video');
                if (activeVideo) activeVideo.play();
            },
        },
        breakpoints: {
            320: {
                direction: 'horizontal', // На мобилках меняем на горизонтальный свайп
            },
            992: {
                direction: 'vertical', // На планшетах и ПК оставляем вертикальный
            }
        }
    });

    // Запуск первого видео при клике
    document.querySelector('.myReels').addEventListener('click', function(e) {
        if (!e.target.closest('.btn-reel-nav')) {
            const activeVideo = document.querySelector('.swiper-slide-active video');
            if (activeVideo) {
                if (activeVideo.paused) activeVideo.play(); 
                else activeVideo.pause();
            }
        }
    });
</script>

<style>
    /* ===== ОСНОВНЫЕ СТИЛИ ===== */
    body { 
        background-color: #f8f9fa; 
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* ===== БАННЕР-КАРУСЕЛЬ ===== */
    .hero-slide {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    var(--bg-image, url('images/image.jpg'));
        background-size: cover;
        background-position: center;
        min-height: 400px;
        padding: 40px 0;
    }

    .hero-badge {
        background: rgba(0, 68, 148, 0.9);
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .hero-title {
        font-family: 'Rubik', sans-serif;
        font-weight: 700;
        font-size: 1.75rem;
        line-height: 1.3;
    }

    .hero-text {
        font-size: 1rem;
        line-height: 1.5;
    }

    .hero-btn {
        background-color: #0066cc;
        border-color: #0066cc;
        color: white;
    }

    /* ===== ГЛАВНЫЙ КОНТЕЙНЕР ===== */
    .main-canvas {
        background: #ffffff;
        border-radius: 20px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* ===== КАРТОЧКА КОМПАНИИ ===== */
    .company-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
    }

    .status-badges { 
        display: flex; 
        flex-wrap: wrap;
        gap: 8px; 
        margin-bottom: 15px; 
    }

    .badge-blue, .badge-year {
        border-radius: 8px;
        padding: 5px 12px;
        font-weight: 600;
        font-size: 12px;
    }

    .badge-blue { 
        background: #0061d4; 
        color: white; 
    }
    
    .badge-year { 
        background: #e8f2ff; 
        color: #0061d4; 
    }

    .company-name { 
        font-size: 1.5rem; 
        font-weight: 700; 
        color: #1a1a1a; 
        margin-bottom: 15px; 
        line-height: 1.3;
    }
    
    .info-line { 
        display: flex; 
        flex-wrap: wrap;
        gap: 15px; 
        margin-bottom: 20px; 
    }
    
    .info-item { 
        display: flex; 
        align-items: center; 
        color: #666; 
        font-size: 13px; 
        font-weight: 500; 
    }
    
    .info-item i { 
        margin-right: 6px; 
        color: #0061d4; 
        font-size: 14px; 
    }

    /* Трактор с метками */
    .tractor-box {
        background: #f4f7fa;
        border-radius: 15px;
        padding: 15px;
        position: relative;
        margin-bottom: 20px;
        min-height: 200px;
    }
    
    .tractor-box img { 
        width: 100%; 
        height: auto; 
        border-radius: 10px; 
    }
    
    .floating-tag {
        position: absolute;
        background: white;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 4px;
        border: 1px solid #eef0f2;
        z-index: 2;
        max-width: 120px;
    }

    /* Позиции меток для мобильных */
    .tag-1 { top: 10%; left: 5%; }
    .tag-2 { top: 10%; right: 5%; }
    .tag-3 { top: 25%; right: 2%; }

    .btn-contact-main {
        background: #0061d4;
        color: white;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
        display: inline-block;
        text-decoration: none;
        transition: 0.3s;
        font-size: 14px;
        width: 100%;
        text-align: center;
    }

    .company-desc p {
        line-height: 1.5;
        font-size: 14px;
    }

    /* ===== ВИДЕО-БЛОК ===== */
    .video-header { 
        display: flex; 
        justify-content: flex-end; 
        margin-bottom: 10px; 
    }
    
    .btn-inst-top { 
        background: #0061d4; 
        color: white; 
        border-radius: 6px; 
        padding: 5px 12px; 
        font-size: 12px; 
        text-decoration: none; 
        font-weight: 600; 
    }

    .video-title-block { 
        text-align: center;
        margin-bottom: 15px; 
    }
    
    .video-title-block h2 { 
        font-size: 1.25rem; 
        font-weight: 700; 
        margin-bottom: 4px; 
    }
    
    .video-title-block p { 
        font-size: 12px; 
        color: #888; 
    }

    .reels-frame {
        width: 100%;
        max-width: 100%;
        height: 400px;
        background: #000;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        margin: 0 auto;
    }
    
    .myReels { 
        height: 100%; 
        width: 100%; 
    }
    
    .swiper-slide video { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
    }
    
    .video-text-overlay {
        position: absolute; 
        bottom: 0; 
        left: 0; 
        right: 0;
        padding: 15px 10px; 
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        color: white; 
        z-index: 10; 
        pointer-events: none;
    }

    .video-text-overlay h6 {
        font-size: 14px;
    }

    .video-text-overlay p {
        font-size: 11px;
    }

    .nav-reels-btns {
        position: absolute;
        right: -50px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-reel-nav {
        width: 36px; 
        height: 36px; 
        border-radius: 50%; 
        background: white;
        display: flex; 
        align-items: center; 
        justify-content: center;
        border: none; 
        box-shadow: 0 3px 10px rgba(0,0,0,0.1); 
        color: #333; 
        transition: 0.3s;
    }

    /* ===== ФОРМА ОБРАТНОЙ СВЯЗИ ===== */
    .contact-card {
        border-radius: 15px;
    }

    .contact-info {
        background: linear-gradient(135deg, #004494, #0066cc);
    }

    .contact-item small {
        opacity: 0.8; 
        display: block;
        font-size: 12px;
    }
    
    .contact-item a, 
    .contact-item span {
        font-size: 14px;
    }

    .icon-box {
        font-size: 18px;
    }

    .custom-input {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px;
        font-size: 14px;
    }

    /* ===== МЕДИА-ЗАПРОСЫ ДЛЯ АДАПТИВНОСТИ ===== */
    @media (min-width: 576px) {
        .hero-slide {
            min-height: 450px;
            padding: 60px 0;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-text {
            font-size: 1.1rem;
        }
        
        .btn-contact-main {
            width: auto;
        }
        
        .floating-tag {
            font-size: 11px;
            padding: 6px 12px;
        }
    }

    @media (min-width: 768px) {
        .main-canvas {
            border-radius: 30px;
            padding: 40px;
            margin: 40px 0;
        }
        
        .company-card {
            padding: 35px;
            border-radius: 20px;
        }
        
        .company-name {
            font-size: 1.75rem;
        }
        
        .reels-frame {
            height: 500px;
            border-radius: 20px;
        }
        
        .video-title-block {
            text-align: right;
        }
        
        .tag-1 { top: 15%; left: 5%; }
        .tag-2 { top: 15%; right: 5%; }
        .tag-3 { top: 30%; right: 2%; }
    }

    @media (min-width: 992px) {
        .hero-slide {
            min-height: 500px;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-text {
            font-size: 1.25rem;
        }
        
        .main-canvas {
            border-radius: 40px;
            padding: 60px;
            margin: 50px 0;
        }
        
        .company-card {
            padding: 40px;
        }
        
        .company-name {
            font-size: 2rem;
        }
        
        .reels-frame {
            height: 650px;
            max-width: 380px;
            margin-left: auto;
            border-radius: 25px;
        }
        
        .floating-tag {
            font-size: 12px;
            padding: 8px 14px;
        }
    }

    @media (min-width: 1200px) {
        .hero-title {
            font-size: 3rem;
        }
    }

    /* Для очень маленьких экранов */
    @media (max-width: 360px) {
        .info-line {
            flex-direction: column;
            gap: 8px;
        }
        
        .company-name {
            font-size: 1.25rem;
        }
        
        .floating-tag {
            padding: 4px 8px;
            font-size: 9px;
        }
        
        .reels-frame {
            height: 350px;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>