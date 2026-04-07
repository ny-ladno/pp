<?php
$page_title = 'Главная';
require_once 'includes/header.php';
?>

<div class="container">
    <!-- Слайдер -->
    <div class="slider-container">
        <div class="slider">
            <div class="slide active">
                <img src="assets/images/slide1.jpg" alt="Свежие цветы">
                <div class="slide-caption">
                    <h2>Свежие цветы каждый день</h2>
                    <p>Только лучшие сорта от проверенных поставщиков</p>
                </div>
            </div>
            <div class="slide">
                <img src="assets/images/slide2.jpg" alt="Букеты на заказ">
                <div class="slide-caption">
                    <h2>Букеты на любой вкус</h2>
                    <p>Индивидуальный подход к каждому заказу</p>
                </div>
            </div>
            <div class="slide">
                <img src="assets/images/slide3.jpg" alt="Доставка цветов">
                <div class="slide-caption">
                    <h2>Быстрая доставка</h2>
                    <p>Доставим ваш заказ в течение 2 часов</p>
                </div>
            </div>
            <div class="slide">
                <img src="assets/images/slide4.jpg" alt="Акции и скидки">
                <div class="slide-caption">
                    <h2>Выгодные предложения</h2>
                    <p>Скидки до 30% на первый заказ</p>
                </div>
            </div>
        </div>
        <button class="slider-btn prev">❮</button>
        <button class="slider-btn next">❯</button>
        <div class="slider-dots"></div>
    </div>

    <!-- Преимущества -->
    <div class="features-section">
        <h2 class="section-title">Почему выбирают нас?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🌺</div>
                <h3>Свежие цветы</h3>
                <p>Ежедневная поставка свежесрезанных цветов</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3>Бесплатная доставка</h3>
                <p>При заказе от 3000 рублей доставка бесплатно</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💝</div>
                <h3>Индивидуальный подход</h3>
                <p>Создаем букеты по вашим пожеланиям</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⭐</div>
                <h3>Гарантия качества</h3>
                <p>Возврат средств при недовольстве качеством</p>
            </div>
        </div>
    </div>

    <!-- Популярные товары -->
    <div class="products-section">
        <h2 class="section-title">Популярные товары</h2>
        <div class="products-grid">
            <?php
            $products = getAllProducts();
            $popular = array_slice($products, 0, 4);
            foreach($popular as $product):
            ?>
            <div class="product-card">
                <img src="assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?>...</p>
                    <div class="product-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</div>
                    <div class="product-actions">
                        <a href="catalog.php" class="btn">Подробнее</a>
                        <?php if(isLoggedIn()): ?>
                            <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-secondary">В корзину</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 2rem;">
            <a href="catalog.php" class="btn">Смотреть весь каталог</a>
        </div>
    </div>
</div>

<style>
.section-title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 2rem;
    color: var(--text-dark);
    position: relative;
}

.section-title:after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: var(--primary-color);
    margin: 0.5rem auto 0;
}

.features-section {
    margin: 4rem 0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.text-center {
    text-align: center;
}
</style>

<?php require_once 'includes/footer.php'; ?>