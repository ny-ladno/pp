<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$db = getDB();

// Правильный пароль для администратора
$correct_password = 'P@ssw0rd';
$correct_hash = password_hash($correct_password, PASSWORD_DEFAULT);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Исправление пароля администратора</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: green;
            background: #e8f5e9;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            color: red;
            background: #ffebee;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .btn {
            background: #949CFF;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
        code {
            background: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class='card'>
        <h1>🔧 Исправление пароля администратора</h1>";

// Проверяем существование администратора
$stmt = $db->prepare("SELECT * FROM users WHERE login = 'Admin'");
$stmt->execute();
$admin = $stmt->fetch();

if ($admin) {
    // Обновляем пароль существующего администратора
    $update = $db->prepare("UPDATE users SET password = ? WHERE login = 'Admin'");
    if ($update->execute([$correct_hash])) {
        echo "<div class='success'>✅ Пароль администратора успешно обновлен!</div>";
        echo "<p><strong>Логин:</strong> <code>Admin</code></p>";
        echo "<p><strong>Пароль:</strong> <code>P@ssw0rd</code></p>";
        
        // Проверяем, что пароль работает
        if (password_verify($correct_password, $correct_hash)) {
            echo "<div class='success'>✅ Проверка пароля пройдена!</div>";
        }
    } else {
        echo "<div class='error'>❌ Ошибка при обновлении пароля</div>";
    }
} else {
    // Создаем нового администратора
    $insert = $db->prepare("INSERT INTO users (login, password, full_name, phone, email, role) VALUES (?, ?, ?, ?, ?, 'admin')");
    if ($insert->execute(['Admin', $correct_hash, 'Администратор', '8(000)000-00-00', 'admin@flowershop.com'])) {
        echo "<div class='success'>✅ Администратор успешно создан!</div>";
        echo "<p><strong>Логин:</strong> <code>Admin</code></p>";
        echo "<p><strong>Пароль:</strong> <code>P@ssw0rd</code></p>";
    } else {
        echo "<div class='error'>❌ Ошибка при создании администратора</div>";
    }
}

// Показываем всех пользователей в системе
echo "<h2>📋 Пользователи в системе:</h2>";
$users = $db->query("SELECT id, login, full_name, role FROM users ORDER BY id");
echo "<table style='width:100%; border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th style='padding: 8px; text-align: left;'>ID</th><th style='padding: 8px; text-align: left;'>Логин</th><th style='padding: 8px; text-align: left;'>ФИО</th><th style='padding: 8px; text-align: left;'>Роль</th></tr>";
foreach ($users as $user) {
    $role_class = $user['role'] == 'admin' ? 'style="color: green; font-weight: bold;"' : '';
    echo "<tr>";
    echo "<td style='padding: 8px;'>{$user['id']}</td>";
    echo "<td style='padding: 8px;'>{$user['login']}</td>";
    echo "<td style='padding: 8px;'>{$user['full_name']}</td>";
    echo "<td style='padding: 8px;' $role_class>{$user['role']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<a href='login.php' class='btn'>🔑 Перейти на страницу входа</a>";
echo "</div></body></html>";
?>