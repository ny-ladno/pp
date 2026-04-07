<?php
$page_title = 'Регистрация';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    
    if (!validateLogin($login)) {
        $error = 'Логин должен содержать минимум 6 символов (латиница и цифры)';
    } elseif (!validatePassword($password)) {
        $error = 'Пароль должен содержать минимум 8 символов';
    } elseif (!validateFullName($full_name)) {
        $error = 'ФИО должно содержать только кириллицу и пробелы';
    } elseif (!validatePhone($phone)) {
        $error = 'Неверный формат телефона. Используйте: 8(XXX)XXX-XX-XX';
    } elseif (!validateEmail($email)) {
        $error = 'Неверный формат email';
    } elseif (!isLoginUnique($login)) {
        $error = 'Пользователь с таким логином уже существует';
    } else {
        if (createUser($login, $password, $full_name, $phone, $email, $address)) {
            header('Location: login.php?message=' . urlencode('Регистрация успешна! Войдите в систему.'));
            exit();
        } else {
            $error = 'Ошибка при регистрации';
        }
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2>Регистрация</h2>
        
        <?php if($error): ?>
            <div class="error-message" style="background:#ffebee; padding:15px; border-radius:8px; margin-bottom:20px; color:#d32f2f;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" data-validate>
            <div class="form-group">
                <label>Логин *</label>
                <input type="text" id="login" name="login" required pattern="[a-zA-Z0-9]{6,}">
                <small>Только латиница и цифры, минимум 6 символов</small>
            </div>
            
            <div class="form-group">
                <label>Пароль *</label>
                <input type="password" id="password" name="password" required minlength="8">
                <small>Минимум 8 символов</small>
            </div>
            
            <div class="form-group">
                <label>ФИО *</label>
                <input type="text" id="full_name" name="full_name" required pattern="[а-яА-ЯёЁ\s]+">
                <small>Только кириллица и пробелы</small>
            </div>
            
            <div class="form-group">
                <label>Телефон *</label>
                <input type="tel" id="phone" name="phone" placeholder="8(999)123-45-67" required pattern="8\(\d{3}\)\d{3}-\d{2}-\d{2}">
                <small>Формат: 8(XXX)XXX-XX-XX</small>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Адрес доставки</label>
                <textarea name="address" rows="3" placeholder="Город, улица, дом, квартира"></textarea>
            </div>
            
            <button type="submit" class="btn">Создать пользователя</button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="login.php">Уже зарегистрированы? Войдите</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>