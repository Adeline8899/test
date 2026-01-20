<?php
// Добавляем в самое начало products.php
include 'includes/header.php';
include 'includes/products_data.php'; 
require_once 'includes/currency_functions.php';

// --- 1. ПОЛУЧАЕМ ВАЛЮТУ ПОЛЬЗОВАТЕЛЯ ---
$userCurrency = 'KZT'; // По умолчанию

if (isset($_SESSION['user_id'])) {
    // Получаем валюту из БД для авторизованного пользователя
    $userCurrency = CurrencyManager::getUserCurrency($pdo, $_SESSION['user_id']);
} elseif (isset($_SESSION['currency'])) {
    // Если есть в сессии (например, после регистрации)
    $userCurrency = $_SESSION['currency'];
}

// --- 2. НАСТРАИВАЕМ КУРС И СИМВОЛ ВАЛЮТЫ ---
$exchangeRate = CurrencyManager::getExchangeRate($userCurrency);
$currSymbol = CurrencyManager::getCurrencySymbol($userCurrency);

// --- 3. ДИНАМИЧЕСКИЙ СПИСОК БРЕНДОВ ПО КАТЕГОРИИ ---
$currentCategory = $_GET['category'] ?? 'all';

// Получаем бренды в зависимости от выбранной категории
if ($currentCategory !== 'all') {
    $manualBrands = $productsData->getBrandsByCategory($currentCategory);
} else {
    $manualBrands = $productsData->getBrands();
}

// --- 4. ФИЛЬТРЫ И ПОИСК ---
$selectedBrand = $_GET['brand'] ?? 'all';
$letterFilter = $_GET['letter'] ?? 'all';
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

$filters = [
    'category' => ($currentCategory !== 'all') ? $currentCategory : null,
    'brand' => ($selectedBrand !== 'all') ? $selectedBrand : null,
    'search' => $searchQuery
];

// Получаем все товары
$allProducts = $productsData->getFilteredProducts($filters);

// Фильтры по цене (теперь в выбранной валюте)
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int) $_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int) $_GET['max_price'] : 100000000;

// --- 5. ФИЛЬТРАЦИЯ С УЧЕТОМ ВЫБРАННОЙ ВАЛЮТЫ ---
$filteredProducts = array_filter($allProducts, function ($item) use ($minPrice, $maxPrice, $exchangeRate, $letterFilter, $selectedBrand) {
    // Конвертируем цену в выбранную валюту пользователя
    $priceInUserCurrency = $item['price_rb'] / $exchangeRate;
    $matchPrice = ($priceInUserCurrency >= $minPrice && $priceInUserCurrency <= $maxPrice);
    $matchBrand = ($selectedBrand === 'all' || $item['brand'] === $selectedBrand);

    $matchLetter = true;
    if ($letterFilter !== 'all') {
        $firstChar = mb_strtoupper(mb_substr(trim($item['name']), 0, 1));
        $ranges = [
            'А-Г' => ['А','Б','В','Г','A','B','C'], 
            'Д-З' => ['Д','Е','Ё','Ж','З','D','E','F','G'], 
            'И-М' => ['И','Й','К','Л','М','H','I','J','K','L'], 
            'Н-Р' => ['Н','О','П','Р','M','N','O','P'], 
            'С-Ф' => ['С','Т','У','Ф','Q','R','S','T'], 
            'Х-Ш' => ['Х','Ц','Ч','Ш','U','V','W'], 
            'Щ-Я' => ['Щ','Ъ','Ы','Ь','Э','Ю','Я','X','Y','Z']
        ];
        $matchLetter = isset($ranges[$letterFilter]) && in_array($firstChar, $ranges[$letterFilter]);
    }
    return $matchPrice && $matchLetter && $matchBrand;
});

// --- 6. ПАГИНАЦИЯ ---
$itemsPerPage = 9;
$totalItems = count($filteredProducts);
$totalPages = ceil($totalItems / $itemsPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages && $totalPages > 0) $currentPage = $totalPages;

$offset = ($currentPage - 1) * $itemsPerPage;
$displayProducts = array_slice($filteredProducts, $offset, $itemsPerPage);

$resetUrl = "products.php?category=" . urlencode($currentCategory);
?>

<style>
    /* Добавляем стиль для отображения валюты */
    .currency-badge {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    /* Существующие стили */
    #cart-toast { 
        position: fixed; 
        bottom: 20px; 
        right: 20px; 
        z-index: 10000; 
        display: none; 
        background: #28a745; 
        color: white; 
        padding: 12px 25px; 
        border-radius: 50px; 
        font-weight: bold; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
    }
    .product-card { 
        transition: 0.3s; 
        border-radius: 15px !important; 
        overflow: hidden; 
        border: 1px solid #eee !important; 
    }
    .product-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; 
    }
    .pagination .page-link { 
        width: 40px; 
        height: 40px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        border-radius: 8px !important; 
        margin: 0 3px; 
        border: none; 
        color: #333; 
    }
    .active > .page-link { 
        background-color: #0d6efd !important; 
        color: #fff !important; 
    }
    .brand-select-wrapper { 
        position: relative; 
        width: 100%; 
        user-select: none; 
    }
    .brand-select-trigger { 
        background: #fff; 
        border: 1px solid #ced4da; 
        padding: 8px 12px; 
        font-size: 14px; 
        border-radius: 4px; 
        cursor: pointer; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .brand-select-trigger:after { 
        content: ""; 
        border-left: 5px solid transparent; 
        border-right: 5px solid transparent; 
        border-top: 5px solid #666; 
    }
    .brand-options { 
        position: absolute; 
        top: 100%; 
        left: 0; 
        right: 0; 
        background: #fff; 
        border: 1px solid #ced4da; 
        border-radius: 4px; 
        margin-top: 2px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        z-index: 1050; 
        display: none; 
        max-height: 250px; 
        overflow-y: auto; 
    }
    .brand-select-wrapper.open .brand-options { 
        display: block; 
    }
    .brand-option { 
        padding: 8px 12px; 
        cursor: pointer; 
        font-size: 14px; 
        border-bottom: 1px solid #f8f9fa; 
        color: #333; 
    }
    .brand-option:hover { 
        background: #f1f1f1; 
    }
    .brand-option.selected { 
        background: #0d6efd !important; 
        color: #fff !important; 
    }
</style>

<div id="cart-toast">Добавлено в корзину!</div>

<div class="container my-4">
    <!-- Добавляем отображение текущей валюты -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold"><?= htmlspecialchars($currentCategory === 'all' ? 'Каталог товаров' : $currentCategory) ?></h1>
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="currency-badge">
                <i class="fas fa-money-bill-wave"></i>
                Цены в: <?= CurrencyManager::formatPrice(0, $userCurrency) ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- В фильтрах обновляем подпись цены -->
    <div class="row">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm p-4 sticky-top mb-4" style="top: 20px; border-radius: 15px;">
                <form method="GET" action="products.php">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($currentCategory) ?>">
                    
                    <h6 class="fw-bold mb-3 small text-uppercase">
                        Цена (<?= $currSymbol ?>)
                    </h6>
                    <div class="d-flex align-items-center mb-4">
                        <input type="number" name="min_price" class="form-control form-control-sm me-2" 
                               placeholder="От" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
                        <input type="number" name="max_price" class="form-control form-control-sm" 
                               placeholder="До" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
                    </div>

                    <!-- остальные фильтры -->
                    <h6 class="fw-bold mb-3 small text-uppercase">Бренд</h6>
                    <div class="brand-select-wrapper mb-4" id="brandWrapper">
                        <div class="brand-select-trigger" onclick="toggleDropdown()">
                            <span id="selectedBrandText"><?= ($selectedBrand === 'all') ? 'Все бренды' : htmlspecialchars($selectedBrand) ?></span>
                        </div>
                        <div class="brand-options" id="brandOptions">
                            <div class="brand-option <?= ($selectedBrand === 'all') ? 'selected' : '' ?>" onclick="setBrand('all')">Все бренды</div>
                            <?php foreach ($manualBrands as $b): ?>
                                <div class="brand-option <?= ($selectedBrand == $b) ? 'selected' : '' ?>" onclick="setBrand('<?= htmlspecialchars($b) ?>')">
                                    <?= htmlspecialchars($b) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" name="brand" id="selectedBrandInput" value="<?= htmlspecialchars($selectedBrand) ?>">

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm fw-bold">ПРИМЕНИТЬ</button>
                        <a href="products.php?category=<?= urlencode($currentCategory) ?>" class="btn btn-outline-secondary btn-sm">Сбросить фильтры</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <?php if (count($displayProducts) > 0): ?>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($displayProducts as $p): 
                        // Конвертируем цену в валюту пользователя
                        $priceInUserCurrency = $p['price_rb'] / $exchangeRate;
                        $formattedPrice = CurrencyManager::formatPrice($priceInUserCurrency, $userCurrency);
                    ?>
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="p-3 text-center bg-light" style="height: 180px;">
                                    <img src="<?= htmlspecialchars($p['img']) ?>" class="h-100 object-fit-contain" style="object-fit: contain;" alt="<?= htmlspecialchars($p['name']) ?>">
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="small fw-bold text-muted"><?= htmlspecialchars($p['brand'] ?? 'Бренд') ?></span>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($p['sku'] ?? '000') ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-3" style="min-height: 45px;"><?= htmlspecialchars($p['name']) ?></h6>
                                    <div class="h5 fw-bold text-primary mb-0"><?= $formattedPrice ?></div>
                                </div>
                                <div class="card-footer bg-white border-0 pb-3 text-center">
                                    <form class="ajax-form-add">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="selected_currency" value="<?= $userCurrency ?>">
                                        <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill">В корзину</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- пагинация -->
                <?php if ($totalPages > 1): ?>
                    <nav class="mt-5">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($currentPage == $i) ? 'active' : '' ?>">
                                    <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>

            <?php else: ?>
                <div class="text-center py-5 bg-white shadow-sm rounded-4">
                    <h5 class="text-muted">Ничего не нашли</h5>
                    <a href="<?= $resetUrl ?>" class="btn btn-primary btn-sm px-4">Сбросить всё</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() { 
        document.getElementById('brandWrapper').classList.toggle('open'); 
    }
    
    function setBrand(val) {
        document.getElementById('selectedBrandInput').value = val;
        document.getElementById('selectedBrandText').innerText = (val === 'all') ? 'Все бренды' : val;
        document.getElementById('brandWrapper').classList.remove('open');
        
        document.querySelectorAll('#brandOptions .brand-option').forEach(option => {
            option.classList.remove('selected');
            if (option.getAttribute('onclick')?.includes("'" + val + "'")) {
                option.classList.add('selected');
            }
        });
        
        if (val === 'all') {
            document.querySelector('#brandOptions .brand-option:first-child').classList.add('selected');
        }
    }
    
    window.onclick = function(e) {
        if (document.getElementById('brandWrapper') && !document.getElementById('brandWrapper').contains(e.target)) {
            document.getElementById('brandWrapper').classList.remove('open');
        }
    }

    // AJAX для корзины - ОБНОВЛЕННАЯ ВЕРСИЯ
    document.querySelectorAll('.ajax-form-add').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('ajax_mode', '1');
            
            // Показываем кнопку загрузки
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            submitBtn.disabled = true;
            
            fetch('cart.php', { 
                method: 'POST', 
                body: formData 
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Обновляем счетчик в хедере используя глобальную функцию
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.cart_count);
                    } else {
                        // Если функция не определена, обновляем напрямую
                        const badge = document.getElementById('cart-count-badge');
                        if (badge) {
                            badge.textContent = data.cart_count;
                            badge.style.display = data.cart_count > 0 ? 'block' : 'none';
                            badge.classList.add('pulse');
                            setTimeout(() => badge.classList.remove('pulse'), 500);
                        }
                    }
                    
                    // Показываем уведомление
                    const toast = document.getElementById('cart-toast');
                    if (toast) {
                        toast.textContent = 'Товар добавлен в корзину!';
                        toast.style.display = 'block';
                        toast.style.background = '#28a745';
                        setTimeout(() => { 
                            toast.style.display = 'none'; 
                        }, 2000);
                    }
                    
                    // Сохраняем в sessionStorage для обновления при переходе
                    sessionStorage.setItem('cartUpdated', 'true');
                    
                    // Можно также обновить сумму в корзине, если нужно
                    if (data.cart_total && data.cart_symbol) {
                        const cartTotalElement = document.getElementById('cart-total');
                        if (cartTotalElement) {
                            cartTotalElement.textContent = data.cart_total + ' ' + data.cart_symbol;
                        }
                    }
                } else {
                    // Показываем ошибку
                    const toast = document.getElementById('cart-toast');
                    if (toast) {
                        toast.textContent = data.message || 'Ошибка добавления';
                        toast.style.background = '#dc3545';
                        toast.style.display = 'block';
                        setTimeout(() => { 
                            toast.style.display = 'none'; 
                        }, 2000);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при добавлении товара');
            })
            .finally(() => {
                // Восстанавливаем кнопку
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>