<?php
$page_title = 'Корзина';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php?error=' . urlencode('Пожалуйста, войдите в систему'));
    exit();
}

// Добавление в корзину
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    addToCart($product_id);
    header('Location: cart.php?message=' . urlencode('Товар добавлен в корзину'));
    exit();
}

// Удаление из корзины
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    removeFromCart($product_id);
    header('Location: cart.php?message=' . urlencode('Товар удален из корзины'));
    exit();
}

// Обновление количества
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        updateCart($product_id, (int)$quantity);
    }
    header('Location: cart.php?message=' . urlencode('Корзина обновлена'));
    exit();
}

$cart = getCartItems();
?>

<div class="container">
    <h1 class="section-title">🛒 Корзина</h1>
    
    <?php if(empty($cart['items'])): ?>
        <!-- Красивый дизайн для пустой корзины -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <h2>Ваша корзина пуста</h2>
            <p>Похоже, вы еще не выбрали ни одного цветка. <br>В нашем каталоге вы найдете свежие и красивые букеты на любой вкус!</p>
            <div class="empty-cart-actions">
                <a href="catalog.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Перейти в каталог
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> На главную
                </a>
            </div>
            
            <!-- Рекомендуемые товары -->
            <div class="recommended-products">
                <h3>🔥 Возможно, вас заинтересуют</h3>
                <div class="products-grid">
                    <?php
                    $products = getAllProducts();
                    $recommended = array_slice($products, 0, 3);
                    foreach($recommended as $product):
                    ?>
                    <div class="product-card">
                        <img src="assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 50)); ?>...</p>
                            <div class="product-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</div>
                            <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-secondary">
                                <i class="fas fa-cart-plus"></i> В корзину
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <form method="POST">
                <div class="table-container">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart['items'] as $item): ?>
                                <tr class="cart-item">
                                    <td data-label="Товар">
                                        <div class="cart-product">
                                            <img src="assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-product-image">
                                            <div>
                                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                                <small><?php echo htmlspecialchars($item['category']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Цена"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</td>
                                    <td data-label="Количество">
                                        <div class="quantity-control">
                                            <button type="button" class="quantity-btn minus" data-id="<?php echo $item['id']; ?>">-</button>
                                            <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="quantity-input" data-id="<?php echo $item['id']; ?>">
                                            <button type="button" class="quantity-btn plus" data-id="<?php echo $item['id']; ?>">+</button>
                                        </div>
                                    </td>
                                    <td data-label="Сумма" class="item-subtotal"><?php echo number_format($item['subtotal'], 0, '', ' '); ?> ₽</td>
                                    <td data-label="">
                                        <a href="?remove=<?php echo $item['id']; ?>" class="remove-item" onclick="return confirm('Удалить товар из корзины?')">
                                            <i class="fas fa-trash-alt"></i> Удалить
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="cart-footer">
                    <div class="cart-total">
                        <span>Итого:</span>
                        <strong><?php echo number_format($cart['total'], 0, '', ' '); ?> ₽</strong>
                    </div>
                    <div class="cart-actions">
                        <a href="catalog.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Продолжить покупки
                        </a>
                        <button type="submit" name="update_cart" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i> Обновить корзину
                        </button>
                        <a href="order.php" class="btn btn-primary">
                            Оформить заказ <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<style>
/* Стили для пустой корзины */
.empty-cart {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    animation: fadeIn 0.5s ease;
}

.empty-cart-icon {
    font-size: 5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.empty-cart-icon i {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.empty-cart h2 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
}

.empty-cart p {
    color: var(--text-light);
    margin-bottom: 2rem;
    font-size: 1.1rem;
}

.empty-cart-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 3rem;
}

.btn-primary, .btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    transition: var(--transition);
}

.btn-primary {
    background: var(--primary-color);
    color: var(--white);
}

.btn-primary:hover {
    background: #7a84e6;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(148, 156, 255, 0.3);
}

.btn-secondary {
    background: var(--secondary-color);
    color: var(--text-dark);
}

.btn-secondary:hover {
    background: #e6d970;
    transform: translateY(-2px);
}

.recommended-products {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid var(--gray);
}

.recommended-products h3 {
    margin-bottom: 1.5rem;
    color: var(--text-dark);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

/* Стили для заполненной корзины */
.cart-product {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.cart-product-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border: 1px solid var(--gray);
    background: var(--white);
    border-radius: 5px;
    cursor: pointer;
    transition: var(--transition);
}

.quantity-btn:hover {
    background: var(--primary-color);
    color: var(--white);
}

.quantity-input {
    width: 60px;
    text-align: center;
    padding: 0.25rem;
}

.remove-item {
    color: var(--error);
    text-decoration: none;
    transition: var(--transition);
}

.remove-item:hover {
    color: #d32f2f;
}

.cart-footer {
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 2px solid var(--gray);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.cart-total {
    font-size: 1.5rem;
}

.cart-total strong {
    color: var(--primary-color);
    font-size: 1.8rem;
}

.cart-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

/* Адаптив для корзины */
@media (max-width: 768px) {
    .cart-product {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-footer {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-actions {
        justify-content: center;
    }
    
    .empty-cart-actions {
        flex-direction: column;
    }
    
    .empty-cart h2 {
        font-size: 1.4rem;
    }
    
    .recommended-products .products-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Обработчики для кнопок количества
document.querySelectorAll('.quantity-btn.minus').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const input = document.querySelector(`.quantity-input[data-id="${id}"]`);
        if (input && parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            input.dispatchEvent(new Event('change'));
        }
    });
});

document.querySelectorAll('.quantity-btn.plus').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const input = document.querySelector(`.quantity-input[data-id="${id}"]`);
        if (input) {
            input.value = parseInt(input.value) + 1;
            input.dispatchEvent(new Event('change'));
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>