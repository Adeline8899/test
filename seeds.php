<?php
// seeds.php - заполнение начальными данными
include 'includes/database.php';

echo "Заполнение базы данных начальными данными...<br>";

try {
    // Добавляем бренды
    $brands = [
        ['John Deere', 'john_deere', 'Американский производитель сельхозтехники'],
        ['New Holland', 'new_holland', 'Производитель сельскохозяйственной техники'],
        ['Caterpillar', 'caterpillar', 'Американский производитель тяжелой техники'],
        ['Deutz', 'deutz', 'Немецкий производитель двигателей'],
        ['Challenger', 'challenger', 'Бренд сельхозтехники'],
        ['Claas', 'claas', 'Немецкий производитель сельхозтехники'],
        ['Laverda', 'laverda', 'Итальянский производитель комбайнов'],
        ['ACROS', 'acros', 'Российский производитель комбайнов'],
        ['VECTOR', 'vector', 'Российский производитель комбайнов'],
        ['МТЗ (Беларус)', 'mtz', 'Белорусский производитель тракторов']
    ];
    
    foreach ($brands as $brand) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO brands (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute($brand);
        echo "Добавлен бренд: {$brand[0]}<br>";
    }
    
    // Добавляем категории (используем slug из каталога header.php)
    $categories = [
        // Запчасти для двигателей
        ['John Deere', 'john_deere', 'Запчасти для двигателей John Deere'],
        ['New Holland', 'new_holland', 'Запчасти для двигателей New Holland'],
        ['Caterpillar', 'caterpillar', 'Запчасти для двигателей Caterpillar'],
        ['Deutz', 'deutz', 'Запчасти для двигателей Deutz'],
        ['Challenger', 'challenger', 'Запчасти для двигателей Challenger'],
        ['Claas', 'claas', 'Запчасти для двигателей Claas'],
        ['Laverda', 'laverda', 'Запчасти для двигателей Laverda'],
        
        // Запчасти на комбайны
        ['John Deere (комбайны)', 'john_deere_combine', 'Запчасти для комбайнов John Deere'],
        ['New Holland (комбайны)', 'new_holland_combine', 'Запчасти для комбайнов New Holland'],
        ['Caterpillar (комбайны)', 'caterpillar_combine', 'Запчасти для комбайнов Caterpillar'],
        ['Deutz (комбайны)', 'deutz_combine', 'Запчасти для комбайнов Deutz'],
        ['Challenger (комбайны)', 'challenger_combine', 'Запчасти для комбайнов Challenger'],
        ['Claas (комбайны)', 'claas_combine', 'Запчасти для комбайнов Claas'],
        ['Laverda (комбайны)', 'laverda_combine', 'Запчасти для комбайнов Laverda'],
        ['ACROS', 'acros', 'Запчасти для комбайнов ACROS'],
        ['VECTOR', 'vector', 'Запчасти для комбайнов VECTOR'],
        
        // Посевная техника
        ['Сеялки', 'seeders', 'Запчасти для сеялок'],
        ['Посадочные машины', 'planters', 'Запчасти для посадочных машин'],
        ['Культиваторы', 'cultivators', 'Запчасти для культиваторов'],
        
        // Сеноуборочная техника
        ['Косилки', 'mowers', 'Запчасти для косилок'],
        ['Грабли', 'rakes', 'Запчасти для граблей'],
        ['Пресс-подборщики', 'presses', 'Запчасти для пресс-подборщиков'],
        ['Тюкователи', 'balers', 'Запчасти для тюкователей'],
        
        // Автокосметика
        ['Очистители', 'cleaners', 'Автокосметика - очистители'],
        ['Полироли', 'polishes', 'Автокосметика - полироли'],
        ['Присадки', 'additives', 'Автокосметика - присадки'],
        ['Масла', 'oils', 'Автокосметика - масла'],
        
        // Аккумуляторы
        ['Автомобильные аккумуляторы', 'batteries_car', 'Аккумуляторы для автомобилей'],
        ['Грузовые аккумуляторы', 'batteries_truck', 'Аккумуляторы для грузовиков'],
        ['Тракторные аккумуляторы', 'batteries_tractor', 'Аккумуляторы для тракторов']
    ];
    
    foreach ($categories as $category) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute($category);
        echo "Добавлена категория: {$category[0]}<br>";
    }
    
    // Тестовые товары
    $products = [
        [
            'Фильтр масляный John Deere AR802585',
            'filter-john-deere-ar802585',
            'Масляный фильтр для двигателей John Deere. Совместим с моделями: 6030, 7030, 7930.',
            8500.00,
            9500.00,
            'AR802585',
            'john_deere',
            1, // brand_id для John Deere
            10,
            'images/products/filter-john-deere.jpg',
            'Оригинальный масляный фильтр John Deere. Высокое качество, гарантия производителя.'
        ],
        [
            'Ремень привода New Holland 86560434',
            'belt-new-holland-86560434',
            'Ремень привода для комбайнов New Holland. Длина: 1250мм, ширина: 15мм.',
            12000.00,
            13500.00,
            '86560434',
            'new_holland_combine',
            2, // brand_id для New Holland
            5,
            'images/products/belt-new-holland.jpg',
            'Ремень привода оригинального качества. Подходит для комбайнов серии CX/CR.'
        ],
        [
            'Свеча зажигания Caterpillar 1902613',
            'spark-plug-caterpillar-1902613',
            'Свеча зажигания для двигателей Caterpillar. Искровой промежуток: 0.8мм.',
            4500.00,
            5200.00,
            '1902613',
            'caterpillar',
            3, // brand_id для Caterpillar
            15,
            'images/products/spark-plug-caterpillar.jpg',
            'Оригинальная свеча зажигания Caterpillar. Медь-никелевое покрытие.'
        ],
        [
            'Топливный фильтр Deutz 04175060',
            'fuel-filter-deutz-04175060',
            'Топливный фильтр тонкой очистки Deutz. Производительность: 50 л/ч.',
            6800.00,
            NULL,
            '04175060',
            'deutz',
            4, // brand_id для Deutz
            8,
            'images/products/filter-deutz.jpg',
            'Топливный фильтр для двигателей Deutz серии 1012/1013.'
        ],
        [
            'Аккумулятор 190Ач для трактора',
            'battery-tractor-190ah',
            'Тяговый аккумулятор для тракторов. Емкость: 190Ач, напряжение: 12В.',
            45000.00,
            52000.00,
            'BAT-TR-190',
            'batteries_tractor',
            NULL, // без бренда
            3,
            'images/products/battery-tractor.jpg',
            'Мощный аккумулятор для сельхозтехники. Пусковой ток: 1500А.'
        ]
    ];
    
    foreach ($products as $product) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO products 
            (name, slug, description, price, old_price, sku, category_slug, brand_id, quantity, image, full_description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($product);
        echo "Добавлен товар: {$product[0]}<br>";
    }
    
    echo "<br><strong>База данных успешно заполнена!</strong>";
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}