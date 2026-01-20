<?php
// includes/products_data.php

include 'includes/database.php';

class ProductsData {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Получить все товары
    public function getAllProducts() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM products ORDER BY id");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Ошибка при получении товаров: " . $e->getMessage());
        }
    }
    
    // Получить товары по категории
    public function getProductsByCategory($category) {
        try {
            $sql = "SELECT * FROM products WHERE category = :category ORDER BY id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Ошибка при получении товаров по категории: " . $e->getMessage());
        }
    }
    
    // Получить уникальные категории
    public function getCategories() {
        try {
            $stmt = $this->pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            die("Ошибка при получении категорий: " . $e->getMessage());
        }
    }
    
    // Получить уникальные бренды
    public function getBrands() {
        try {
            $stmt = $this->pdo->query("SELECT DISTINCT brand FROM products ORDER BY brand");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            die("Ошибка при получении брендов: " . $e->getMessage());
        }
    }
    
    // Получить уникальные бренды по категории
    public function getBrandsByCategory($category) {
        try {
            $sql = "SELECT DISTINCT brand FROM products WHERE category = :category ORDER BY brand";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            die("Ошибка при получении брендов по категории: " . $e->getMessage());
        }
    }
    
    // Получить уникальные подкатегории по категории
    public function getSubcategoriesByCategory($category) {
        try {
            $sql = "SELECT DISTINCT subcategory FROM products WHERE category = :category AND subcategory IS NOT NULL ORDER BY subcategory";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            die("Ошибка при получении подкатегорий по категории: " . $e->getMessage());
        }
    }
    
    // Поиск товаров
    public function searchProducts($query) {
        try {
            $sql = "SELECT * FROM products 
                    WHERE name LIKE :query 
                    OR sku LIKE :query 
                    OR brand LIKE :query 
                    OR category LIKE :query 
                    ORDER BY id";
            $stmt = $this->pdo->prepare($sql);
            $searchQuery = "%{$query}%";
            $stmt->bindParam(':query', $searchQuery, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Ошибка при поиске товаров: " . $e->getMessage());
        }
    }
    
    // Получить товар по ID
    public function getProductById($id) {
        try {
            $sql = "SELECT * FROM products WHERE id = :id LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            die("Ошибка при получении товара: " . $e->getMessage());
        }
    }
    
    // Получить товары с фильтрами
    public function getFilteredProducts($filters = []) {
        try {
            $where = [];
            $params = [];
            
            // Категория
            if (!empty($filters['category']) && $filters['category'] != 'all') {
                $where[] = "category = :category";
                $params[':category'] = $filters['category'];
            }
            
            // Подкатегория
            if (!empty($filters['subcategory']) && $filters['subcategory'] != 'all') {
                $where[] = "subcategory = :subcategory";
                $params[':subcategory'] = $filters['subcategory'];
            }
            
            // Бренд
            if (!empty($filters['brand']) && $filters['brand'] != 'all') {
                $where[] = "brand = :brand";
                $params[':brand'] = $filters['brand'];
            }
            
            // Поиск
            if (!empty($filters['search'])) {
                $where[] = "(name LIKE :search OR sku LIKE :search OR brand LIKE :search)";
                $params[':search'] = "%{$filters['search']}%";
            }
            
            // Цена (для фильтрации на стороне PHP, так как цена конвертируется)
            $baseWhere = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
            $sql = "SELECT * FROM products $baseWhere ORDER BY id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            die("Ошибка при фильтрации товаров: " . $e->getMessage());
        }
    }
}

// Создаем объект для работы с товарами
$productsData = new ProductsData($pdo);

// Получаем все товары для совместимости со старым кодом
$products = $productsData->getAllProducts();
?>