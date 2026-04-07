<?php
$page_title = 'Вход';
require_once 'includes/header.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (loginUser($login, $password)) {
        header('Location: index.php?message=' . urlencode('Добро пожаловать!'));
        exit();
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2>Авторизация</h2>
        
        <?php if($error): ?>
            <div class="error-message" style="background:#ffebee; padding:15px; border-radius:8px; margin-bottom:20px; color:#d32f2f;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" data-validate>
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required>
            </div>
            
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Войти</button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="register.php">Еще не зарегистрированы? Регистрация</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>