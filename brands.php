<?php
include 'includes/header.php';
?>

<!-- Страница брендов -->
<section class="py-5">
    <div class="container">
        <!-- Заголовок -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary mb-3">Бренды нашего магазина</h1>
            <p class="lead text-muted mx-auto" style="max-width: 800px;">
                Мы работаем только с проверенными производителями сельхозтехники и запчастей. 
                В нашем ассортименте представлены оригинальные запчасти и качественные аналоги.
            </p>
        </div>

        <!-- Основные бренды двигателей -->
        <div class="mb-5">
            <h2 class="text-center mb-4">
                <i class="fas fa-engine me-2 text-danger"></i>
                Двигатели и моторные масла
                <i class="fas fa-oil-can ms-2 text-danger"></i>
            </h2>
            <div class="row g-4">
                <!-- John Deere Engines -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-primary">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-tractor fa-3x text-primary"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">John Deere</h3>
                            <p class="card-text text-muted mb-4">
                                Двигатели для тракторов, комбайнов и другой сельхозтехники. 
                                Высокая надежность и топливная эффективность.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-primary me-2">Дизельные</span>
                                <span class="badge bg-success">Турбо</span>
                            </div>
                        </div>
                        <div class="card-footer bg-primary text-white text-center py-2">
                            <i class="fas fa-cogs me-1"></i> Мощность: 50-600 л.с.
                        </div>
                    </div>
                </div>

                <!-- Caterpillar -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-warning">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-cogs fa-3x text-warning"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">Caterpillar</h3>
                            <p class="card-text text-muted mb-4">
                                Промышленные дизельные двигатели для тяжелой техники. 
                                Лидер в сегменте строительной и горной техники.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-warning me-2 text-dark">Промышленные</span>
                                <span class="badge bg-dark">Высокий крутящий момент</span>
                            </div>
                        </div>
                        <div class="card-footer bg-warning text-dark text-center py-2">
                            <i class="fas fa-industry me-1"></i> Применение: Спецтехника
                        </div>
                    </div>
                </div>

                <!-- Deutz -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-success">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-fan fa-3x text-success"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">Deutz</h3>
                            <p class="card-text text-muted mb-4">
                                Немецкие двигатели с воздушным охлаждением. 
                                Идеальное решение для работы в сложных условиях.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-success me-2">Воздушное охлаждение</span>
                                <span class="badge bg-info">Немецкое качество</span>
                            </div>
                        </div>
                        <div class="card-footer bg-success text-white text-center py-2">
                            <i class="fas fa-snowflake me-1"></i> Особенность: Безводное охлаждение
                        </div>
                    </div>
                </div>

                <!-- IVECO -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-info">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-truck fa-3x text-info"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">IVECO</h3>
                            <p class="card-text text-muted mb-4">
                                Итальянские дизельные двигатели для грузовиков, 
                                автобусов и промышленной техники.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-info me-2">Италия</span>
                                <span class="badge bg-primary">Дизельные</span>
                            </div>
                        </div>
                        <div class="card-footer bg-info text-white text-center py-2">
                            <i class="fas fa-truck-loading me-1"></i> Применение: Коммерческий транспорт
                        </div>
                    </div>
                </div>

                <!-- CUMMINS -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-danger">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-bolt fa-3x text-danger"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">CUMMINS</h3>
                            <p class="card-text text-muted mb-4">
                                Американские двигатели мирового стандарта. 
                                Мощные, надежные, с высоким КПД.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-danger me-2">США</span>
                                <span class="badge bg-warning text-dark">Высокая мощность</span>
                            </div>
                        </div>
                        <div class="card-footer bg-danger text-white text-center py-2">
                            <i class="fas fa-bolt me-1"></i> Особенность: Высокий КПД
                        </div>
                    </div>
                </div>

                <!-- PERKINS -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-secondary">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-cog fa-3x text-secondary"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">PERKINS</h3>
                            <p class="card-text text-muted mb-4">
                                Британские двигатели для сельхозтехники и генераторов. 
                                Известны своей долговечностью и экономичностью.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-secondary me-2">Великобритания</span>
                                <span class="badge bg-success">Экономичные</span>
                            </div>
                        </div>
                        <div class="card-footer bg-secondary text-white text-center py-2">
                            <i class="fas fa-leaf me-1"></i> Особенность: Экономичность
                        </div>
                    </div>
                </div>

                <!-- Pemco -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-dark">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-flask fa-3x text-dark"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">PEMCO</h3>
                            <p class="card-text text-muted mb-4">
                                Высококачественные моторные масла для сельхозтехники. 
                                Обеспечивают защиту двигателя при экстремальных нагрузках.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-dark me-2">Моторные масла</span>
                                <span class="badge bg-info">Смазочные материалы</span>
                            </div>
                        </div>
                        <div class="card-footer bg-dark text-white text-center py-2">
                            <i class="fas fa-award me-1"></i> Стандарты: API, ACEA
                        </div>
                    </div>
                </div>

                <!-- KIXX -->
                <div class="col-md-3">
                    <div class="card brand-card h-100 border-info">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-oil-can fa-3x text-info"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">KIXX</h3>
                            <p class="card-text text-muted mb-4">
                                Корейские моторные масла премиум-класса для всех типов техники.
                                Защита двигателя в экстремальных условиях.
                            </p>
                            <div class="brand-tags">
                                <span class="badge bg-info me-2">Корея</span>
                                <span class="badge bg-primary">Премиум</span>
                                <span class="badge bg-success">Полный синтез</span>
                            </div>
                        </div>
                        <div class="card-footer bg-info text-white text-center py-2">
                            <i class="fas fa-shield-alt me-1"></i> Защита: Высокотемпературная
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Описание после брендов -->
            <div class="mt-5">
                <div class="alert alert-primary" role="alert">
                    <h4 class="alert-heading text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Мы предлагаем оригинальные запасные части и качественные аналоги для двигателей сельхозтехники и спецтехники
                    </h4>
                    <p class="mb-0 text-center">
                        В нашем ассортименте представлены все необходимые комплектующие: поршневые группы, 
                        топливная аппаратура, системы охлаждения, фильтры и расходные материалы.
                    </p>
                </div>
            </div>
        </div>

        <!-- Запчасти для сельхозтехники -->
        <div class="mb-5">
            <h2 class="text-center mb-4">
                <i class="fas fa-tractor me-2 text-primary"></i>
                Запчасти для сельскохозяйственной техники
                <i class="fas fa-tools ms-2 text-primary"></i>
            </h2>
            <div class="row g-4">
                <!-- John Deere Parts -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/John_Deere_logo.svg/240px-John_Deere_logo.svg.png" 
                                     alt="John Deere" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">John Deere</h4>
                            <p class="card-text text-muted small">
                                Оригинальные запчасти для тракторов, комбайнов, 
                                посевной и уборочной техники.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Тракторы</span>
                                <span class="badge bg-success">Комбайны</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CLAAS -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f6/Claas_Logo_2021.svg/240px-Claas_Logo_2021.svg.png" 
                                     alt="CLAAS" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">CLAAS</h4>
                            <p class="card-text text-muted small">
                                Запчасти для кормоуборочных комбайнов, 
                                зерноуборочных комплексов и тракторов.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-success">Комбайны</span>
                                <span class="badge bg-warning text-dark">Кормоуборочные</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Holland -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4d/New_Holland_Agriculture_logo.svg/240px-New_Holland_Agriculture_logo.svg.png" 
                                     alt="New Holland" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">New Holland</h4>
                            <p class="card-text text-muted small">
                                Комплектующие для тракторов, комбайнов 
                                и пресс-подборщиков голландского производства.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Тракторы</span>
                                <span class="badge bg-info">Пресс-подборщики</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Challenger -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-bullseye fa-3x text-danger"></i>
                            </div>
                            <h4 class="card-title h5 mb-3">CHALLENGER</h4>
                            <p class="card-text text-muted small">
                                Запчасти для гусеничных тракторов и 
                                тяжелой сельскохозяйственной техники.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-dark">Гусеничные</span>
                                <span class="badge bg-secondary">Тяжелая техника</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Laverda -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <i class="fas fa-wheat-alt fa-3x text-warning"></i>
                            </div>
                            <h4 class="card-title h5 mb-3">LAVERDA</h4>
                            <p class="card-text text-muted small">
                                Итальянские запчасти для зерноуборочных 
                                и кормоуборочных комбайнов.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-warning text-dark">Италия</span>
                                <span class="badge bg-success">Комбайны</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Case IH -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/db/Case_IH_logo.svg/240px-Case_IH_logo.svg.png" 
                                     alt="Case IH" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">Case IH</h4>
                            <p class="card-text text-muted small">
                                Американские запчасти для тракторов, 
                                комбайнов и посевной техники.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-danger">США</span>
                                <span class="badge bg-primary">Тракторы</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Massey Ferguson -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Massey_Ferguson_logo.svg/240px-Massey_Ferguson_logo.svg.png" 
                                     alt="Massey Ferguson" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">Massey Ferguson</h4>
                            <p class="card-text text-muted small">
                                Британские запчасти для универсальных 
                                тракторов и сельхозтехники.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-info">Великобритания</span>
                                <span class="badge bg-success">Универсальные</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fendt -->
                <div class="col-md-3">
                    <div class="card brand-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="brand-logo mb-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7a/Fendt_logo_2015.svg/240px-Fendt_logo_2015.svg.png" 
                                     alt="Fendt" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h4 class="card-title h5 mb-3">Fendt</h4>
                            <p class="card-text text-muted small">
                                Немецкие премиальные запчасти для 
                                современных тракторов Vario.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-dark">Германия</span>
                                <span class="badge bg-warning text-dark">Премиум</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Преимущества работы с нами -->
        <div class="card border-0 bg-light mb-5">
            <div class="card-body p-5">
                <h2 class="text-center mb-4 text-primary">
                    <i class="fas fa-medal me-2"></i>
                    Почему выбирают наши бренды
                    <i class="fas fa-award ms-2"></i>
                </h2>
                <div class="row g-4">
                    <div class="col-md-3 text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <h5>Гарантия качества</h5>
                        <p class="text-muted small">Только оригинальные и сертифицированные запчасти</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                        </div>
                        <h5>Быстрая доставка</h5>
                        <p class="text-muted small">Поставки напрямую от производителей</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-headset fa-2x text-info"></i>
                        </div>
                        <h5>Техподдержка</h5>
                        <p class="text-muted small">Консультации по подбору и установке</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-tag fa-2x text-warning"></i>
                        </div>
                        <h5>Лучшие цены</h5>
                        <p class="text-muted small">Конкурентные цены за счет прямых поставок</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Кнопка для заказа -->
            <div class="text-center">
                <div class="d-inline-block p-4 rounded-3 shadow-lg" style="background: linear-gradient(135deg, rgba(0, 68, 148, 0.95) 0%, rgba(0, 85, 185, 0.9) 100%); border: 1px solid rgba(255, 255, 255, 0.1);">
                    <h3 class="text-white mb-3">Нужна консультация по брендам?</h3>
                    <p class="text-white mb-4">Наши специалисты помогут подобрать оптимальное решение для вашей техники</p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="contacts.php" class="btn btn-light btn-lg">
                            <i class="fas fa-phone-alt me-2"></i>Заказать звонок
                        </a>
                        <a href="catalog.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-search me-2"></i>Перейти в каталог
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Стили для страницы брендов */
.brand-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
    border-radius: 15px;
    overflow: hidden;
}

.brand-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    border-color: var(--bs-primary);
}

.brand-card .card-footer {
    border-bottom-left-radius: 13px;
    border-bottom-right-radius: 13px;
}

.brand-logo img {
    transition: transform 0.3s ease;
}

.brand-card:hover .brand-logo img {
    transform: scale(1.1);
}

.feature-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: 50%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

h1, h2 {
    position: relative;
}

h1:after, h2:after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background: linear-gradient(to right, var(--bs-primary), var(--bs-info));
    margin: 10px auto;
    border-radius: 2px;
}

@media (max-width: 768px) {
    .brand-card {
        margin-bottom: 20px;
    }
    
    h1 {
        font-size: 2rem;
    }
    
    h2 {
        font-size: 1.5rem;
    }
}

/* Анимация появления */
.brand-card {
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Задержка анимации для каждого элемента */
.brand-card:nth-child(1) { animation-delay: 0.1s; }
.brand-card:nth-child(2) { animation-delay: 0.2s; }
.brand-card:nth-child(3) { animation-delay: 0.3s; }
.brand-card:nth-child(4) { animation-delay: 0.4s; }
.brand-card:nth-child(5) { animation-delay: 0.5s; }
.brand-card:nth-child(6) { animation-delay: 0.6s; }
.brand-card:nth-child(7) { animation-delay: 0.7s; }
.brand-card:nth-child(8) { animation-delay: 0.8s; }
</style>

<script>
// Простая анимация при скролле
document.addEventListener('DOMContentLoaded', function() {
    // Анимация для заголовков
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);

    // Наблюдаем за всеми карточками брендов
    document.querySelectorAll('.brand-card').forEach(card => {
        observer.observe(card);
    });

    // Плавный скролл к разделам
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>