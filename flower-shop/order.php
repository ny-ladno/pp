<?php
$page_title = 'Оформление заказа';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php?error=' . urlencode('Пожалуйста, войдите в систему'));
    exit();
}

$cart = getCartItems();
if (empty($cart['items'])) {
    header('Location: catalog.php?error=' . urlencode('Сначала добавьте товары в корзину'));
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delivery_date = $_POST['delivery_date'];
    $delivery_time = $_POST['delivery_time'];
    $delivery_address = trim($_POST['delivery_address']);
    $payment_method = $_POST['payment_method'];
    
    if (empty($delivery_date) || strtotime($delivery_date) < strtotime(date('Y-m-d'))) {
        $error = 'Выберите корректную дату доставки';
    } elseif (empty($delivery_time)) {
        $error = 'Выберите время доставки';
    } elseif (empty($delivery_address)) {
        $error = 'Введите адрес доставки';
    } else {
        $order_id = createOrder($_SESSION['user_id'], $delivery_date, $delivery_time, $delivery_address, $payment_method);
        if ($order_id) {
            header('Location: profile.php?message=' . urlencode('Заказ успешно оформлен!'));
            exit();
        } else {
            $error = 'Ошибка при оформлении заказа';
        }
    }
}

// Получаем адрес пользователя из БД
$db = getDB();
$stmt = $db->prepare("SELECT address FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$user_address = $user['address'] ?? '';
?>

<div class="container">
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h2>Оформление заказа</h2>
        
        <div class="order-summary" style="background: var(--gray-light); padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
            <h3>Ваш заказ</h3>
            <?php foreach($cart['items'] as $item): ?>
                <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                    <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                    <span><?php echo number_format($item['subtotal'], 0, '', ' '); ?> ₽</span>
                </div>
            <?php endforeach; ?>
            <div style="border-top: 2px solid var(--gray); margin-top: 1rem; padding-top: 1rem; font-weight: bold; font-size: 1.2rem;">
                <span>Итого:</span>
                <span><?php echo number_format($cart['total'], 0, '', ' '); ?> ₽</span>
            </div>
        </div>
        
        <?php if($error): ?>
            <div class="error-message" style="background:#ffebee; padding:15px; border-radius:8px; margin-bottom:20px; color:#d32f2f;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" data-validate>
            <div class="form-group">
                <label>Дата доставки *</label>
                <input type="date" name="delivery_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label>Время доставки *</label>
                <input type="time" name="delivery_time" required>
            </div>
            
            <div class="form-group">
                <label>Адрес доставки *</label>
                <textarea name="delivery_address" rows="3" required placeholder="Город, улица, дом, квартира"><?php echo htmlspecialchars($user_address); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Способ оплаты *</label>
                <select name="payment_method" required>
                    <option value="cash">Наличными при получении</option>
                    <option value="card">Банковской картой онлайн</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Подтвердить заказ</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>