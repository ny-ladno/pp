<?php
if (!isset($skip_session)) {
    require_once 'functions.php';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="index.php">🌸 FlowerShop</a>
            </div>
            
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Главная</a>
                <a href="catalog.php" class="nav-link">Каталог</a>
                <?php if(isLoggedIn()): ?>
                    <a href="cart.php" class="nav-link cart-link">
                        🛒 Корзина
                        <?php 
                        $cart_count = array_sum($_SESSION['cart'] ?? []);
                        if($cart_count > 0): ?>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="profile.php" class="nav-link">Мои заказы</a>
                    <a href="order.php" class="nav-link">Оформить заказ</a>
                    <?php if(isAdmin()): ?>
                        <a href="admin.php" class="nav-link">Админ панель</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            
            <div class="nav-right">
                <?php if(isLoggedIn()): ?>
                    <div class="user-dropdown">
                        <button class="user-btn">
                            <i class="fas fa-user-circle"></i>
                            <span class="user-name"><?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu">
                            <div class="dropdown-header">
                                <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                                <small><?php echo htmlspecialchars($_SESSION['user_login']); ?></small>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-list"></i> Мои заказы
                            </a>
                            <a href="cart.php" class="dropdown-item">
                                <i class="fas fa-shopping-cart"></i> Корзина
                                <?php if($cart_count > 0): ?>
                                    <span class="badge"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="order.php" class="dropdown-item">
                                <i class="fas fa-truck"></i> Оформить заказ
                            </a>
                            <?php if(isAdmin()): ?>
                                <a href="admin.php" class="dropdown-item">
                                    <i class="fas fa-cog"></i> Админ панель
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item logout-item">
                                <i class="fas fa-sign-out-alt"></i> Выход
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.php" class="auth-link login-link">Вход</a>
                        <a href="register.php" class="auth-link register-link">Регистрация</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="burger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
    <main>