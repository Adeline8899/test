<?php
// Убираем session_start() отсюда, так как он уже в header.php
// Но проверяем, запущена ли сессия
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверяем есть ли сообщение об ошибке
if (isset($_SESSION['auth_error'])) {
    $error_message = $_SESSION['auth_error'];
    unset($_SESSION['auth_error']);
}

// Подключаем файлы
include 'includes/header.php';
include 'includes/database.php';

// Проверяем авторизацию
$isLoggedIn = isset($_SESSION['user_id']);
$current_user_id = $isLoggedIn ? $_SESSION['user_id'] : null;

// Получаем роль пользователя
$is_admin = false;
$is_manager = false;

if ($isLoggedIn) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$current_user_id]);
    $user = $stmt->fetch();
    
    if ($user) {
        $is_admin = ($user['role'] == 'admin');
        $is_manager = ($user['role'] == 'manager');
    }
}

// Проверяем, является ли пользователь администратором или менеджером
$can_manage_reviews = $is_admin || $is_manager;

// Показываем сообщения из сессии
if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!-- Отзывы -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Отзывы наших клиентов</h1>
        <?php if ($can_manage_reviews): ?>
            <div>
                <span class="badge bg-danger">Режим администратора</span>
                <?php if ($is_admin): ?>
                    <span class="badge bg-dark ms-1">Админ</span>
                <?php elseif ($is_manager): ?>
                    <span class="badge bg-primary ms-1">Менеджер</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Сообщения из сессии -->
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Успешно!</strong> <?= htmlspecialchars($success_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Ошибка!</strong> <?= htmlspecialchars($error_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <!-- Панель администратора -->
    <?php if ($can_manage_reviews): ?>
    <div class="card mb-4 border-danger">
        <div class="card-header bg-danger text-white">
            <i class="fas fa-shield-alt me-2"></i>Панель администратора
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users text-primary me-2"></i>
                        <div>
                            <h6 class="mb-0">Всего отзывов</h6>
                            <span class="badge bg-primary">
                                <?php 
                                try {
                                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews");
                                    $result = $stmt->fetch();
                                    echo $result ? $result['count'] : 0;
                                } catch (Exception $e) {
                                    echo "0";
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
 

<!-- Список отзывов -->
<div class="row mb-4">
    <?php
    // Получаем все отзывы из базы данных
    $reviews = [];
    try {
        $stmt = $pdo->query("
            SELECT r.id, r.user_id, r.display_name, r.review_text, r.region, 
                   r.review_date, r.created_at,
                   u.id as author_id, u.role as author_role
            FROM reviews r
            LEFT JOIN users u ON r.user_id = u.id
            ORDER BY r.created_at DESC, r.review_date DESC
        ");
        $reviews = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Ошибка получения отзывов: " . $e->getMessage());
        $reviews = [];
    }

    // Если в базе нет отзывов, показываем статические
    if (count($reviews) == 0) {
        $static_reviews = [
            [
                'id' => 0,
                'user_id' => null,
                'display_name' => 'Сафин Эльдар Наильевич',
                'review_text' => 'Отличный магазин, всегда нахожу нужные запчасти для техники. Качество на высоте!',
                'region' => 'Акмолинская область',
                'review_date' => '2025-03-31',
                'created_at' => '2025-03-31'
            ],
            [
                'id' => 0,
                'user_id' => null,
                'display_name' => 'ИП Глава К(Ф)Х Черепанов Владимир Николаевич',
                'review_text' => 'Спасибо! Все организовано, отлично! рекомендую!',
                'region' => 'Кокшетау',
                'review_date' => '2025-03-24',
                'created_at' => '2025-03-24'
            ],
            [
                'id' => 0,
                'user_id' => null,
                'display_name' => 'ИП ГАЙХ Мунгалов В.А.',
                'review_text' => 'Все быстро и четко без лишней воды....МОЛОДЦЫ...',
                'region' => 'Забайкальский край',
                'review_date' => '2025-01-21',
                'created_at' => '2025-01-21'
            ],
            [
                'id' => 0,
                'user_id' => null,
                'display_name' => 'Колганов Николай Алексеевич',
                'review_text' => 'Спасибо вам ребята! Быстро оформили заказ и доставка тоже быстрая. Цены разумные. Буду делать заказы у вас ещё. Мне понравился ваш магазин. Добра вашей компании.',
                'region' => 'Красноярский край',
                'review_date' => '2024-05-28',
                'created_at' => '2024-05-28'
            ]
        ];
        
        $reviews = $static_reviews;
    }
    
    foreach ($reviews as $review):
        $display_name = $review['display_name'] ?? 'Аноним';
        // Форматируем дату
        if (isset($review['review_date']) && $review['review_date'] != '0000-00-00') {
            $review_date = date('d.m.Y', strtotime($review['review_date']));
        } else {
            $review_date = date('d.m.Y', strtotime($review['created_at']));
        }
        $review_text = $review['review_text'] ?? '';
        $region = $review['region'] ?? '';
        $review_id = $review['id'] ?? 0;
        $review_user_id = $review['user_id'] ?? null;
        $author_role = $review['author_role'] ?? null;
        
        // Определяем, может ли пользователь редактировать/удалять отзыв
        $can_edit_review = false;
        $can_delete_review = false;
        
        if ($can_manage_reviews) {
            // Администраторы и менеджеры могут управлять всеми отзывами
            $can_edit_review = true;
            $can_delete_review = true;
        } elseif ($isLoggedIn && $review_user_id == $current_user_id) {
            // Пользователь может управлять своими отзывами
            $can_edit_review = true;
            $can_delete_review = true;
        }
        
        // Иконка рядом с именем для своих отзывов
        $is_own_review = ($isLoggedIn && $review_user_id == $current_user_id);
    ?>
    <div class="col-md-6 mb-3">
        <div class="card h-100 shadow-sm <?= $is_own_review ? 'border-primary' : '' ?>">
            <div class="card-body position-relative">
                <!-- Заголовок с информацией о пользователе -->
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center">
                            <h6 class="card-subtitle mb-1 text-muted me-2">
                                <?= htmlspecialchars($display_name) ?>
                                <?php if ($is_own_review): ?>
                                    <span class="badge bg-primary ms-1" title="Это ваш отзыв">
                                        <i class="fas fa-user me-1"></i>Мой
                                    </span>
                                <?php endif; ?>
                                <?php if ($author_role == 'admin'): ?>
                                    <span class="badge bg-dark ms-1">
                                        <i class="fas fa-crown me-1"></i>Админ
                                    </span>
                                <?php elseif ($author_role == 'manager'): ?>
                                    <span class="badge bg-primary ms-1">
                                        <i class="fas fa-user-tie me-1"></i>Менеджер
                                    </span>
                                <?php endif; ?>
                            </h6>
                        </div>
                        
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i><?= $review_date ?>
                            <?php if ($review_user_id): ?>
                                <span class="ms-2">
                                    <i class="fas fa-user me-1"></i>ID пользователя: <?= $review_user_id ?>
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <!-- Кнопка с тремя точками (только для своих отзывов и админов) -->
                    <?php if ($can_edit_review || $can_delete_review): ?>
                    <div class="review-actions position-relative">
                        <button class="dots-btn btn btn-sm btn-link text-muted p-0" 
                                type="button" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <!-- Редактировать -->
                            <?php if ($can_edit_review && $review_id > 0): ?>
                            <li>
                                <button class="dropdown-item edit-review-btn" 
                                        data-id="<?= $review_id ?>"
                                        data-text="<?= htmlspecialchars($review_text) ?>"
                                        data-region="<?= htmlspecialchars($region) ?>">
                                    <i class="fas fa-edit me-2"></i>
                                    <?= $is_own_review ? 'Редактировать мой отзыв' : 'Редактировать отзыв' ?>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            
                            <!-- Удалить -->
                            <?php if ($can_delete_review && $review_id > 0): ?>
                            <li>
                                <button class="dropdown-item text-danger delete-review-btn" 
                                        onclick="return confirmDelete(<?= $review_id ?>, <?= $can_manage_reviews ? 'true' : 'false' ?>, <?= $is_own_review ? 'true' : 'false' ?>)">
                                    <i class="fas fa-trash me-2"></i>
                                    <?= $is_own_review ? 'Удалить мой отзыв' : 'Удалить отзыв' ?>
                                </button>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Регион -->
                <?php if (!empty($region)): ?>
                <div class="mb-2">
                    <span class="badge bg-light text-dark border">
                        <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($region) ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <!-- Текст отзыва -->
                <?php if (!empty($review_text)): ?>
                <p class="card-text"><?= nl2br(htmlspecialchars($review_text)) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ... остальной код ... -->
    
    <!-- Форма для добавления/редактирования отзыва -->
    <?php if ($isLoggedIn): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4" id="form-title">Оставьте свой отзыв</h5>
                <form action="add_reviews.php" method="post" id="review-form">
                    <input type="hidden" name="review_id" id="review_id" value="">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" name="region" id="region" class="form-control" placeholder="Ваш регион (необязательно)">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <textarea name="review" id="review" class="form-control" placeholder="Ваш отзыв *" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">* - обязательные поля для заполнения</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="submit-btn">Отправить отзыв</button>
                        <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">Отменить редактирование</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <h5>Чтобы оставить отзыв, пожалуйста, <a href="login.php">войдите</a> или <a href="register.php">зарегистрируйтесь</a></h5>
            <p class="mb-0 mt-2">Посмотрите отзывы других покупателей выше</p>
        </div>
    <?php endif; ?>
</section>

<!-- JavaScript для редактирования отзывов -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-review-btn');
    const form = document.getElementById('review-form');
    
    if (editButtons.length > 0 && form) {
        const reviewInput = document.getElementById('review');
        const regionInput = document.getElementById('region');
        const reviewIdInput = document.getElementById('review_id');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelEditBtn = document.getElementById('cancel-edit-btn');
        
        // Инициализация dropdown Bootstrap
        var dropdownElementList = [].slice.call(document.querySelectorAll('.review-actions .dots-btn'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
        
        // Редактирование отзыва
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const text = this.dataset.text;
                const region = this.dataset.region || '';
                
                // Закрываем все открытые dropdown
                dropdownList.forEach(function(dropdown) {
                    dropdown.hide();
                });
                
                // Заполняем форму данными отзыва
                reviewIdInput.value = id;
                reviewInput.value = text;
                regionInput.value = region;
                
                // Меняем текст формы
                formTitle.textContent = 'Редактировать отзыв';
                submitBtn.textContent = 'Сохранить изменения';
                form.action = 'update_reviews.php';
                
                // Показываем кнопку отмены
                cancelEditBtn.style.display = 'block';
                
                // Прокручиваем к форме и фокусируемся на поле ввода
                form.scrollIntoView({ behavior: 'smooth' });
                reviewInput.focus();
            });
        });
        
        // Сброс формы при нажатии "Отменить редактирование"
        cancelEditBtn.addEventListener('click', function() {
            resetForm();
        });
        
        function resetForm() {
            reviewIdInput.value = '';
            reviewInput.value = '';
            regionInput.value = '';
            formTitle.textContent = 'Оставьте свой отзыв';
            submitBtn.textContent = 'Отправить отзыв';
            form.action = 'add_reviews.php';
            cancelEditBtn.style.display = 'none';
        }
        
        // Сброс формы после отправки
        form.addEventListener('submit', function() {
            setTimeout(resetForm, 100);
        });
        
        // Автоскрытие алертов через 5 секунд
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
    }
});

function confirmDelete(reviewId, isAdmin) {
    let message = "Вы уверены, что хотите удалить этот отзыв?";
    if (!isAdmin) {
        message = "Вы уверены, что хотите удалить свой отзыв? Это действие нельзя отменить.";
    }
    
    if (confirm(message)) {
        // Показываем индикатор загрузки
        document.body.style.cursor = 'wait';
        const originalTitle = document.title;
        document.title = "Удаление...";
        
        // Восстанавливаем после небольшой задержки
        setTimeout(function() {
            document.body.style.cursor = 'default';
            document.title = originalTitle;
        }, 1000);
        
        window.location.href = 'delete_reviews.php?id=' + reviewId;
        return true;
    }
    return false;
}
</script>

<!-- Стили для отзывов -->
<style>
.review-actions {
    position: relative;
    z-index: 1000;
}

.review-actions .dots-btn {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background-color 0.2s;
    font-size: 16px;
}

.review-actions .dots-btn:hover {
    background-color: rgba(0,0,0,0.08);
}

.review-actions .dropdown-menu {
    min-width: 200px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 4px 0;
}

.review-actions .dropdown-item {
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 4px;
    margin: 2px 4px;
    transition: background-color 0.2s;
}

.review-actions .dropdown-item:hover {
    background-color: #f8f9fa;
}

.review-actions .dropdown-item i {
    width: 20px;
    text-align: center;
}

.review-actions .dropdown-divider {
    margin: 4px 0;
}

.review-actions .text-danger {
    color: #dc3545 !important;
}

.review-actions .text-danger:hover {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid rgba(0,0,0,0.1);
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1) !important;
}

.border-primary {
    border-color: #0d6efd !important;
    border-width: 2px;
}

.badge.bg-light {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6;
    font-weight: 500;
}

.border-warning {
    border-color: #fd7e14 !important;
}

/* Стили для формы */
#review-form textarea {
    min-height: 120px;
    resize: vertical;
}

#cancel-edit-btn {
    transition: all 0.3s ease;
}
</style>

<?php include 'includes/footer.php'; ?>