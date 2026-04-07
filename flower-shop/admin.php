<?php
$page_title = 'Панель администратора';
require_once 'includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php?error=' . urlencode('Доступ запрещен'));
    exit();
}

// Пагинация
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$status_filter = isset($_GET['status']) && !empty($_GET['status']) ? $_GET['status'] : null;
$total_orders = getTotalOrdersCount($status_filter);
$total_pages = ceil($total_orders / $limit);

// Убеждаемся, что страница существует
if ($page < 1) $page = 1;
if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
$offset = ($page - 1) * $limit;

$orders = getAllOrders($status_filter, $limit, $offset);

// Обновление статуса
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    
    if (updateOrderStatus($order_id, $new_status)) {
        header('Location: admin.php?message=' . urlencode('Статус заказа обновлен') . '&page=' . $page . (!empty($status_filter) ? '&status=' . urlencode($status_filter) : ''));
        exit();
    }
}
?>

<div class="container">
    <div class="card">
        <h2>Управление заказами</h2>
        
        <!-- Фильтрация -->
        <div class="filters">
            <select id="statusFilter" class="filter-select">
                <option value="">Все заказы</option>
                <option value="Новая" <?php echo $status_filter == 'Новая' ? 'selected' : ''; ?>>Новая</option>
                <option value="В рассмотрении" <?php echo $status_filter == 'В рассмотрении' ? 'selected' : ''; ?>>В рассмотрении</option>
                <option value="В работе" <?php echo $status_filter == 'В работе' ? 'selected' : ''; ?>>В работе</option>
                <option value="Выполнено" <?php echo $status_filter == 'Выполнено' ? 'selected' : ''; ?>>Выполнено</option>
                <option value="Отменено" <?php echo $status_filter == 'Отменено' ? 'selected' : ''; ?>>Отменено</option>
            </select>
        </div>
        
        <?php if(empty($orders)): ?>
            <p style="text-align: center; padding: 2rem;">Заказов не найдено</p>
        <?php else: ?>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>№ заказа</th>
                            <th>Пользователь</th>
                            <th>Телефон</th>
                            <th>Сумма</th>
                            <th>Дата доставки</th>
                            <th>Статус</th>
                            <th>Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                            <tr>
                                <td data-label="№ заказа"><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td data-label="Пользователь"><?php echo htmlspecialchars($order['full_name']); ?></td>
                                <td data-label="Телефон"><?php echo htmlspecialchars($order['phone']); ?></td>
                                <td data-label="Сумма"><?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽</td>
                                <td data-label="Дата доставки"><?php echo date('d.m.Y', strtotime($order['delivery_date'])); ?></td>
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
                                <td data-label="Действие">
                                    <form method="POST" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" class="filter-select" style="width: auto;">
                                            <option value="Новая" <?php echo $order['status'] == 'Новая' ? 'selected' : ''; ?>>Новая</option>
                                            <option value="В рассмотрении" <?php echo $order['status'] == 'В рассмотрении' ? 'selected' : ''; ?>>В рассмотрении</option>
                                            <option value="В работе" <?php echo $order['status'] == 'В работе' ? 'selected' : ''; ?>>В работе</option>
                                            <option value="Выполнено" <?php echo $order['status'] == 'Выполнено' ? 'selected' : ''; ?>>Выполнено</option>
                                            <option value="Отменено" <?php echo $order['status'] == 'Отменено' ? 'selected' : ''; ?>>Отменено</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn" style="padding: 0.5rem 1rem;">Обновить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Пагинация -->
            <?php if($total_pages > 1): ?>
                <div class="pagination">
                    <?php if($page > 1): ?>
                        <a href="?page=<?php echo $page-1; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?>" class="page-btn">&laquo; Назад</a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?>" class="page-btn <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    
                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?php echo $page+1; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?>" class="page-btn">Вперед &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('statusFilter')?.addEventListener('change', function() {
    window.location.href = '?status=' + this.value + '&page=1';
});
</script>

<?php require_once 'includes/footer.php'; ?>