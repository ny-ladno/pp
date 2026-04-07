<?php
$page_title = 'Каталог';
require_once 'includes/header.php';

$categories = getCategories();
$selected_category = isset($_GET['category']) ? $_GET['category'] : null;
$products = getAllProducts($selected_category);
?>

<div class="container">
    <h1 class="section-title">Каталог цветов</h1>
    
    <!-- Фильтр по категориям -->
    <div class="category-filters">
        <a href="catalog.php" class="category-btn <?php echo !$selected_category ? 'active' : ''; ?>">Все</a>
        <?php foreach($categories as $cat): ?>
            <a href="?category=<?php echo urlencode($cat['category']); ?>" class="category-btn <?php echo $selected_category == $cat['category'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['category']); ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <!-- Товары -->
    <div class="products-grid">
        <?php if(empty($products)): ?>
            <p>Товаров не найдено</p>
        <?php else: ?>
            <?php foreach($products as $product): ?>
                <div class="product-card">
                    <img src="assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="product-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</div>
                        <div class="product-actions">
                            <?php if(isLoggedIn()): ?>
                                <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-secondary">В корзину</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-secondary">Войдите чтобы купить</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.category-filters {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.category-btn {
    padding: 0.5rem 1.5rem;
    background: var(--white);
    border: 2px solid var(--primary-color);
    border-radius: 25px;
    text-decoration: none;
    color: var(--text-dark);
    transition: var(--transition);
}

.category-btn:hover,
.category-btn.active {
    background: var(--primary-color);
    color: var(--white);
}
</style>

<?php require_once 'includes/footer.php'; ?>