<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/products_data.php';
include 'includes/db_connect.php'; 
require_once 'includes/currency_functions.php'; // Добавляем

// Получаем валюту пользователя
$userCurrency = 'KZT';
if (isset($_SESSION['user_id'])) {
    $userCurrency = CurrencyManager::getUserCurrency($pdo, $_SESSION['user_id']);
} elseif (isset($_SESSION['currency'])) {
    $userCurrency = $_SESSION['currency'];
}

$exchangeRate = CurrencyManager::getExchangeRate($userCurrency);
$currencySymbol = CurrencyManager::getCurrencySymbol($userCurrency);

// --- ЛОГИКА ОБРАБОТКИ ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['ajax_action'])) {
    $product_id = $_POST['product_id'] ?? $_GET['id'] ?? null;
    $action = $_POST['action'] ?? $_GET['ajax_action'] ?? null;
    
    // Используем валюту пользователя из сессии
    $selected_currency = $userCurrency;
    
    if ($product_id) {
        if ($action === 'add' || $action === 'increase') {
            if (!isset($_SESSION['cart'][$product_id])) {
                $foundProduct = null;
                foreach ($products as $p) {
                    if ($p['id'] == $product_id) { $foundProduct = $p; break; }
                }
                if ($foundProduct) {
                    // Конвертируем цену в валюту пользователя
                    $price = CurrencyManager::convertFromKzt($foundProduct['price_rb'], $selected_currency);
                    $_SESSION['cart'][$product_id] = [
                        'name' => $foundProduct['name'],
                        'price' => $price,
                        'currency_symbol' => CurrencyManager::getCurrencySymbol($selected_currency),
                        'currency_code' => $selected_currency, // Сохраняем код валюты
                        'img' => $foundProduct['img'],
                        'quantity' => 1
                    ];
                }
            } else {
                $_SESSION['cart'][$product_id]['quantity']++;
            }
        } elseif ($action === 'decrease') {
            if (isset($_SESSION['cart'][$product_id])) {
                if ($_SESSION['cart'][$product_id]['quantity'] > 1) {
                    $_SESSION['cart'][$product_id]['quantity']--;
                } else {
                    unset($_SESSION['cart'][$product_id]);
                }
            }
        } elseif ($action === 'remove') {
            unset($_SESSION['cart'][$product_id]);
        }

        if (isset($_GET['ajax_action']) || isset($_POST['ajax_mode'])) {
            $total = 0; 
            $count = 0;
            $symbol = $currencySymbol;
            
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $item) {
                    $total += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
                    $count += ($item['quantity'] ?? 0);
                    if (isset($item['currency_symbol'])) {
                        $symbol = $item['currency_symbol'];
                    }
                }
            }
            
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'new_quantity' => $_SESSION['cart'][$product_id]['quantity'] ?? 0,
                'new_total' => number_format($total, 0, '', ' '),
                'cart_count' => $count,
                'cart_total' => number_format($total, 0, '', ' '),
                'cart_symbol' => $symbol,
                'cart_empty' => empty($_SESSION['cart'])
            ]);
            exit;
        }
    }
    if (isset($_POST['action'])) {
        header("Location: cart.php");
        exit;
    }
}

include 'includes/header.php';
function getCardLogo($number) {
    $n = str_replace(' ', '', $number);
    if (strpos($n, '4') === 0) return 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg';
    if (preg_match('/^(5[1-5]|222[1-9]|2[3-6]|27[0-1]|2720)/', $n)) return 'https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg';
    if (strpos($n, '220') === 0) return 'https://upload.wikimedia.org/wikipedia/commons/b/b9/Mir-logo.svg';
    if (strpos($n, '62') === 0) return 'https://upload.wikimedia.org/wikipedia/commons/1/1b/UnionPay_logo.svg';
    return '';
}
?>

<style>
    .qty-box { display: inline-flex; align-items: center; background: #f1f3f5; border-radius: 8px; padding: 2px; }
    .btn-qty { border: none; background: transparent; width: 24px; height: 24px; color: #0d6efd; font-weight: bold; cursor: pointer; }
    .qty-num { min-width: 25px; text-align: center; font-size: 14px; font-weight: 600; }
    .product-img { width: 60px; height: 60px; object-fit: contain; }
    .pay-card-box { border: 1px solid #dee2e6; border-radius: 10px; padding: 12px; margin-bottom: 8px; cursor: pointer; transition: 0.2s; background: #fff; position: relative; }
    .pay-card-box:hover { border-color: #0d6efd; background: #f8fbff; }
    .card-logo-img { width: 35px; height: 20px; object-fit: contain; }
    .is-invalid { border-color: #dc3545 !important; }
    .error-hint { color: #dc3545; font-size: 11px; display: none; margin-top: 2px; }
    .is-invalid + .error-hint { display: block; }
</style>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Корзина</h2>
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="text-center py-5 border rounded bg-light">
            <h4>Корзина пуста</h4><a href="catalog.php" class="btn btn-primary mt-3">В каталог</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <?php 
                $total = 0; 
                $symbol = '₸';
                foreach ($_SESSION['cart'] as $id => $item): 
                    // Исправление: защита от пустых ключей
                    $itemPrice = $item['price'] ?? 0;
                    $itemQty = $item['quantity'] ?? 0;
                    $itemName = $item['name'] ?? 'Товар без названия';
                    $itemImg = $item['img'] ?? 'img/no-image.png';
                    $itemSymbol = $item['currency_symbol'] ?? '₸';
                    
                    $total += $itemPrice * $itemQty;
                    $symbol = $itemSymbol; 
                ?>
                    <div class="card mb-3 border-0 shadow-sm item-row" data-id="<?= $id ?>">
                        <div class="card-body py-2 d-flex align-items-center">
                            <img src="<?= $itemImg ?>" class="product-img me-3">
                            <div class="flex-grow-1"><h6 class="m-0 fw-bold"><?= $itemName ?></h6></div>
                            <div class="qty-box mx-3">
                                <button class="btn-qty" onclick="updateCart('<?= $id ?>', 'decrease')">−</button>
                                <span class="qty-num" id="qty-<?= $id ?>"><?= $itemQty ?></span>
                                <button class="btn-qty" onclick="updateCart('<?= $id ?>', 'increase')">+</button>
                            </div>
                            <div class="fw-bold me-3 text-nowrap"><?= number_format($itemPrice, 0, '', ' ') ?> <?= $symbol ?></div>
                            <button onclick="updateCart('<?= $id ?>', 'remove')" class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px; border-radius: 15px;">
                    <h5 class="fw-bold mb-4">Оплата</h5>
                    
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Способ оплаты</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="pay_m" id="m_cash" checked onclick="toggleCards(false)">
                            <label class="form-check-label fw-bold" for="m_cash">Наличными</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="pay_m" id="m_card" onclick="toggleCards(true)">
                            <label class="form-check-label fw-bold" for="m_card">Банковской картой</label>
                        </div>
                    </div>

                    <div id="cards_area" style="display:none;">
                        <div id="saved_list">
                            <?php
                            $uid = $_SESSION['user_id'] ?? 1;
                            $res = $pdo->prepare("SELECT * FROM user_cards WHERE user_id = ?");
                            $res->execute([$uid]);
                            foreach ($res->fetchAll() as $c): 
                                $logo = getCardLogo($c['card_number_masked']);
                            ?>
                                <div class="pay-card-box d-flex align-items-center">
                                    <input type="radio" name="target_card" class="me-2" value="<?= $c['id'] ?>">
                                    <span class="small fw-bold">•••• <?= substr(str_replace(' ','',$c['card_number_masked']), -4) ?></span>
                                    <?php if ($logo): ?>
                                        <img src="<?= $logo ?>" class="card-logo-img ms-auto">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="text-primary small fw-bold mb-3 mt-2" style="cursor:pointer" onclick="toggleNewCard()">+ Добавить новую карту</div>
                        
                        <div id="new_card_form" style="display:none; background:#f8f9fa; padding:15px; border-radius:12px; border: 1px dashed #0d6efd;" class="mb-3">
                            <div class="mb-2">
                                <div class="position-relative">
                                    <input type="text" id="cn" class="form-control form-control-sm" placeholder="Номер карты" maxlength="19">
                                    <div id="live-logo" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:25px; height:15px; display:flex; align-items:center;"></div>
                                </div>
                                <span class="error-hint">Неверный номер</span>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="text" id="ce" class="form-control form-control-sm" placeholder="ММ/ГГ" maxlength="5">
                                    <span class="error-hint">Срок?</span>
                                </div>
                                <div class="col-6">
                                    <input type="password" id="cv" class="form-control form-control-sm" placeholder="CVV" maxlength="3">
                                    <span class="error-hint">Код?</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-dark btn-sm w-100 fw-bold" onclick="validateAndSaveCard()">СОХРАНИТЬ КАРТУ</button>
                        </div>
                    </div>

                    <div class="mb-4 pt-2 border-top">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Вариант оплаты</label>
                        <div class="btn-group w-100">
                            <input type="radio" class="btn-check" name="p_time" id="t_now" value="now">
                            <label class="btn btn-outline-primary btn-sm" for="t_now">Сразу</label>
                            <input type="radio" class="btn-check" name="p_time" id="t_rec" value="receive" checked>
                            <label class="btn btn-outline-primary btn-sm" for="t_rec">При получении</label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between h4 border-top pt-3">
                        <span>Итого:</span>
                        <span class="text-primary fw-bold"><span id="total-sum"><?= number_format($total, 0, '', ' ') ?></span> <?= $symbol ?></span>
                    </div>
                    <button type="button" class="btn btn-primary w-100 py-3 fw-bold mt-3 shadow">ПОДТВЕРДИТЬ ЗАКАЗ</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateCart(id, action) {
        fetch(`cart.php?ajax_action=${action}&id=${id}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Обновляем счетчик в хедере
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.cart_count);
                    } else {
                        // Если функция не определена, обновляем напрямую
                        const badge = document.getElementById('cart-count-badge');
                        if (badge) {
                            badge.textContent = data.cart_count;
                            badge.style.display = data.cart_count > 0 ? 'block' : 'none';
                        }
                    }
                    
                    if (data.cart_empty) { 
                        location.reload(); 
                        return; 
                    }
                    if (data.new_quantity === 0 || action === 'remove') { 
                        let row = document.querySelector(`.item-row[data-id="${id}"]`);
                        if(row) row.remove();
                    } else { 
                        let qtyEl = document.getElementById(`qty-${id}`);
                        if(qtyEl) qtyEl.innerText = data.new_quantity; 
                    }
                    document.getElementById('total-sum').innerText = data.new_total;
                    
                    // Сохраняем в sessionStorage для обновления при переходе
                    sessionStorage.setItem('cartUpdated', 'true');
                }
            });
    }

    function toggleCards(s) { document.getElementById('cards_area').style.display = s ? 'block' : 'none'; }
    function toggleNewCard() { 
        let f = document.getElementById('new_card_form');
        f.style.display = f.style.display === 'none' ? 'block' : 'none';
    }

    document.getElementById('cn').addEventListener('input', function(e) {
        let v = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/g, '');
        let log = document.getElementById('live-logo');
        let img = '';
        if (v.startsWith('4')) img = 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg';
        else if (v.startsWith('5') || v.startsWith('2')) img = 'https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg';
        else if (v.startsWith('220')) img = 'https://upload.wikimedia.org/wikipedia/commons/b/b9/Mir-logo.svg';
        log.innerHTML = img ? `<img src="${img}" style="width:100%; height:100%; object-fit:contain;">` : '';
        
        let parts = []; for (let i = 0; i < v.length; i += 4) parts.push(v.substring(i, i + 4));
        e.target.value = parts.join(' ');
        this.classList.remove('is-invalid');
    });

    document.getElementById('ce').addEventListener('input', function(e) {
        let v = e.target.value.replace(/[^0-9]/g, '');
        if (v.length >= 2) e.target.value = v.substring(0, 2) + '/' + v.substring(2, 4);
        this.classList.remove('is-invalid');
    });

    function validateAndSaveCard() {
        const cn = document.getElementById('cn');
        const ce = document.getElementById('ce');
        const cv = document.getElementById('cv');
        let valid = true;

        if (cn.value.length < 19) { cn.classList.add('is-invalid'); valid = false; }
        if (ce.value.length < 5) { ce.classList.add('is-invalid'); valid = false; }
        if (cv.value.length < 3) { cv.classList.add('is-invalid'); valid = false; }

        if (!valid) return;

        let fd = new FormData();
        fd.append('card_number', cn.value); fd.append('expiry', ce.value);
        fetch('save_card_ajax.php', {method:'POST', body:fd}).then(() => location.reload());
    }
</script>

<?php include 'includes/footer.php'; ?>