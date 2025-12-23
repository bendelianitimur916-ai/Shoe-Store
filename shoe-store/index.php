<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Получаем популярные товары
$db = Database::connect();
$stmt = $db->query("
    SELECT p.*, pi.image_url as main_image 
    FROM products p 
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
    WHERE p.status = 'active' 
    ORDER BY p.created_at DESC 
    LIMIT 8
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получаем категории
$categories = $db->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Главная</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container">
        <!-- Герой секция -->
        <section class="hero">
            <h1>Магазин качественной обуви</h1>
            <p>Более 1000 моделей обуви для всей семьи</p>
            <a href="catalog.php" class="btn btn-primary">Смотреть каталог</a>
        </section>
        
        <!-- Категории -->
        <section class="categories">
            <h2>Категории</h2>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                <a href="catalog.php?category=<?= urlencode($category) ?>" class="category-card">
                    <i class="fas fa-shoe-prints"></i>
                    <span><?= htmlspecialchars($category) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Популярные товары -->
        <section class="featured-products">
            <h2>Новинки</h2>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= $product['main_image'] ?: 'assets/images/no-image.jpg' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="product-brand"><?= htmlspecialchars($product['brand']) ?></p>
                        <div class="product-price"><?= formatPrice($product['price']) ?> ₽</div>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-small">Подробнее</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>