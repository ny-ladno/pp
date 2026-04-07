<?php
require_once 'db.php';

// Валидация
function validateLogin($login) {
    return preg_match('/^[a-zA-Z0-9]{6,}$/', $login);
}

function validatePassword($password) {
    return strlen($password) >= 8;
}

function validatePhone($phone) {
    return preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validateFullName($name) {
    return preg_match('/^[а-яА-ЯёЁ\s]+$/u', $name);
}

function isLoginUnique($login) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->execute([$login]);
    return $stmt->rowCount() == 0;
}

// Пользователи
function createUser($login, $password, $full_name, $phone, $email, $address = '') {
    $db = getDB();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO users (login, password, full_name, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$login, $hashed_password, $full_name, $phone, $email, $address]);
}

function loginUser($login, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
        return true;
    }
    return false;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

// Товары
function getAllProducts($category = null) {
    $db = getDB();
    if ($category) {
        $stmt = $db->prepare("SELECT * FROM products WHERE category = ? AND stock > 0 ORDER BY name");
        $stmt->execute([$category]);
    } else {
        $stmt = $db->prepare("SELECT * FROM products WHERE stock > 0 ORDER BY name");
        $stmt->execute();
    }
    return $stmt->fetchAll();
}

function getProduct($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategories() {
    $db = getDB();
    $stmt = $db->prepare("SELECT DISTINCT category FROM products WHERE stock > 0 ORDER BY category");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Корзина
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 0;
    }
    $_SESSION['cart'][$product_id] += $quantity;
}

function removeFromCart($product_id) {
    unset($_SESSION['cart'][$product_id]);
}

function updateCart($product_id, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($product_id);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function getCartItems() {
    $items = [];
    $total = 0;
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProduct($product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;
            $items[] = $product;
            $total += $product['subtotal'];
        }
    }
    
    return ['items' => $items, 'total' => $total];
}

function clearCart() {
    $_SESSION['cart'] = [];
}

// Заказы
function createOrder($user_id, $delivery_date, $delivery_time, $delivery_address, $payment_method) {
    $db = getDB();
    $cart = getCartItems();
    
    if (empty($cart['items'])) {
        return false;
    }
    
    $order_number = 'ORD-' . time() . '-' . rand(100, 999);
    $total_amount = $cart['total'];
    
    try {
        $db->beginTransaction();
        
        $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, total_amount, delivery_date, delivery_time, delivery_address, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $order_number, $total_amount, $delivery_date, $delivery_time, $delivery_address, $payment_method]);
        
        $order_id = $db->lastInsertId();
        
        $stmt2 = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart['items'] as $item) {
            $stmt2->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            
            // Уменьшаем количество товара
            $stmt3 = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt3->execute([$item['quantity'], $item['id']]);
        }
        
        $db->commit();
        clearCart();
        return $order_id;
    } catch (Exception $e) {
        $db->rollBack();
        return false;
    }
}

function getUserOrders($user_id, $status_filter = null) {
    $db = getDB();
    if ($status_filter) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? AND status = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id, $status_filter]);
    } else {
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
    }
    return $stmt->fetchAll();
}

// ИСПРАВЛЕННАЯ ФУНКЦИЯ - main fix
function getAllOrders($status_filter = null, $limit = 10, $offset = 0) {
    $db = getDB();
    
    // Приводим к целым числам
    $limit = (int)$limit;
    $offset = (int)$offset;
    
    if ($status_filter && !empty($status_filter)) {
        $sql = "SELECT o.*, u.full_name, u.phone, u.email, u.address as user_address 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.status = :status 
                ORDER BY o.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':status', $status_filter, PDO::PARAM_STR);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    } else {
        $sql = "SELECT o.*, u.full_name, u.phone, u.email, u.address as user_address 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    return $stmt->fetchAll();
}

function getOrderDetails($order_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT o.*, u.full_name, u.phone, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if ($order) {
        $stmt2 = $db->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt2->execute([$order_id]);
        $order['items'] = $stmt2->fetchAll();
    }
    
    return $order;
}

function updateOrderStatus($order_id, $status) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

function getTotalOrdersCount($status_filter = null) {
    $db = getDB();
    if ($status_filter && !empty($status_filter)) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE status = ?");
        $stmt->execute([$status_filter]);
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) FROM orders");
        $stmt->execute();
    }
    return (int)$stmt->fetchColumn();
}

// Отзывы
function addReview($user_id, $order_id, $rating, $comment) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO reviews (user_id, order_id, rating, comment) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$user_id, $order_id, $rating, $comment]);
}

function getOrderReviews($order_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.order_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll();
}
?>