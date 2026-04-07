<?php
// Конфигурация базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flower_shop');

// Конфигурация сайта
define('SITE_NAME', 'FlowerShop');
define('SITE_URL', 'http://localhost/flower-shop/');

// Управление сессией
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', 1800);
    ini_set('session.cookie_lifetime', 1800);
    session_start();
}

// Корзина в сессии
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Настройки ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>