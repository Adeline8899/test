<?php include 'includes/header.php'; ?>

<div class="container my-4">
    <h1 class="mb-4">Каталог товаров</h1>

    <div class="row">
        <?php
        // Массив товаров с изображениями
        $products = [
            "Запчасти и двигатели на трактора" => "images/WhatsApp Image 2025-12-25 at 08.19.38.jpeg", // Было
            "Запчасти на сеноуборочную технику" => "images/WhatsApp Image 2025-12-25 at 08.19.39.jpeg", // (Если не было, добавлено)// Добавлено
            "Запчасти и двигатели на комбайны" => "images/WhatsApp Image 2025-12-25 at 08.19.39 (1).jpeg", // Было
            "Автокосметика" => "images/WhatsApp Image 2025-12-25 at 08.19.40.jpeg", // Было
            "Запчасти на посевную технику" => "images/WhatsApp Image 2025-12-25 at 08.19.40 (1).jpeg", // Было
            "Аккумуляторы" => "images/WhatsApp Image 2025-12-25 at 08.19.40 (2).jpeg", // Было
            
        ];
        
        // ВАЖНО: Убедитесь, что у вас есть изображения по указанным путям!
        // Я предположил имена файлов для новых категорий (например, senouborochnaya.png).

        foreach ($products as $name => $image):
            // 1. Создаем URL-безопасный "слаг" для передачи в параметре
            $category_slug = urlencode($name);

            // 2. Определяем URL
            $url = "products.php?category=" . $category_slug;
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <a href="<?= $url ?>" class="text-decoration-none d-block h-100">
                <div class="card product-card border-0 shadow-sm h-100">
                    <div class="product-image-wrapper">
                        <img src="<?= $image ?>" class="product-image" alt="<?= htmlspecialchars($name) ?>">
                    </div>
                    <div class="card-body text-center">
                        <p class="product-name mb-0"><?= htmlspecialchars($name) ?></p>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
/* Сетка карточек как на Interpole */
.product-card {
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.15);
}
.product-image-wrapper {
    overflow: hidden;
}
.product-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s;
}
.product-card:hover .product-image {
    transform: scale(1.05);
}
.product-name {
    font-size: 1rem;
    font-weight: 500;
    color: #333;
}
</style>

<?php include 'includes/footer.php'; ?>