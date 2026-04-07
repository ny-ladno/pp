<?php
$page_title = 'Мои заказы';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php?error=' . urlencode('Пожалуйста, войдите в систему'));
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$orders = getUserOrders($_SESSION['user_id'], $status_filter);

// Добавление отзыва
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_review'])) {
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);
    
    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        if (addReview($_SESSION['user_id'], $order_id, $rating, $comment)) {
            $review_success = 'Отзыв успешно добавлен!';
        } else {
            $review_error = 'Ошибка при добавлении отзыва';
        }
    }
}
?>

<div class="container">
    <div class="card">
        <h2>Мои заказы</h2>
        
        <!-- Фильтрация -->
        <div class="filters">
            <select id="statusFilter" class="filter-select">
                <option value="">Все статусы</option>
                <option value="Новая" <?php echo $status_filter == 'Новая' ? 'selected' : ''; ?>>Новая</option>
                <option value="В рассмотрении" <?php echo $status_filter == 'В рассмотрении' ? 'selected' : ''; ?>>В рассмотрении</option>
                <option value="В работе" <?php echo $status_filter == 'В работе' ? 'selected' : ''; ?>>В работе</option>
                <option value="Выполнено" <?php echo $status_filter == 'Выполнено' ? 'selected' : ''; ?>>Выполнено</option>
                <option value="Отменено" <?php echo $status_filter == 'Отменено' ? 'selected' : ''; ?>>Отменено</option>
            </select>
        </div>
        
        <?php if(empty($orders)): ?>
            <p>У вас пока нет заказов. <a href="catalog.php">Перейти в каталог</a></p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>№ заказа</th>
                            <th>Сумма</th>
                            <th>Дата доставки</th>
                            <th>Время</th>
                            <th>Статус</th>
                            <th>Отзыв</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                            <tr>
                                <td data-label="№ заказа"><?php echo $order['order_number']; ?></td>
                                <td data-label="Сумма"><?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽</td>
                                <td data-label="Дата доставки"><?php echo date('d.m.Y', strtotime($order['delivery_date'])); ?></td>
                                <td data-label="Время"><?php echo $order['delivery_time']; ?></td>
                                <td data-label="Статус">
                                    <span class="status status-<?php 
                                        echo $order['status'] == 'Новая' ? 'new' : 
                                            ($order['status'] == 'В рассмотрении' ? 'review' : 
                                            ($order['status'] == 'В работе' ? 'work' : 
                                            ($order['status'] == 'Выполнено' ? 'done' : 'cancel'))); 
                                    ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td data-label="Отзыв">
                                    <?php if($order['status'] == 'Выполнено'): ?>
                                        <button class="btn btn-secondary" onclick="showReviewModal(<?php echo $order['id']; ?>)">Оставить отзыв</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Модальное окно для отзыва -->
<div id="reviewModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000;">
    <div style="background:white; max-width:500px; margin:50px auto; padding:20px; border-radius:10px;">
        <h3>Оставить отзыв</h3>
        <form method="POST">
            <input type="hidden" name="order_id" id="review_order_id">
            <div class="form-group">
                <label>Оценка</label>
                <select name="rating" required>
                    <option value="5">⭐ 5 - Отлично</option>
                    <option value="4">⭐⭐⭐ 4 - Хорошо</option>
                    <option value="3">⭐⭐⭐ 3 - Средне</option>
                    <option value="2">⭐⭐ 2 - Плохо</option>
                    <option value="1">⭐ 1 - Ужасно</option>
                </select>
            </div>
            <div class="form-group">
                <label>Комментарий</label>
                <textarea name="comment" rows="4" required placeholder="Поделитесь впечатлениями о качестве цветов и доставки"></textarea>
            </div>
            <button type="submit" name="add_review" class="btn">Отправить отзыв</button>
            <button type="button" class="btn btn-secondary" onclick="closeReviewModal()">Отмена</button>
        </form>
    </div>
</div>

<script>
function showReviewModal(orderId) {
    document.getElementById('review_order_id').value = orderId;
    document.getElementById('reviewModal').style.display = 'block';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
}

document.getElementById('statusFilter')?.addEventListener('change', function() {
    window.location.href = '?status=' + this.value;
});
</script>

<?php require_once 'includes/footer.php'; ?>