-- Создание базы данных
CREATE DATABASE IF NOT EXISTS flower_shop;
USE flower_shop;

-- Таблица пользователей
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица товаров
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(100),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица заказов
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_date DATE NOT NULL,
    delivery_time TIME NOT NULL,
    delivery_address TEXT NOT NULL,
    payment_method ENUM('cash', 'card') NOT NULL,
    status ENUM('Новая', 'В рассмотрении', 'В работе', 'Выполнено', 'Отменено') DEFAULT 'Новая',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Таблица товаров в заказе
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Таблица отзывов
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Вставка товаров
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Розы красные', 'Красные розы, 51 см, 25 шт', 2500.00, 'roses_red.jpg', 'Розы', 50),
('Розы белые', 'Белые розы, 60 см, 25 шт', 2700.00, 'roses_white.jpg', 'Розы', 45),
('Тюльпаны', 'Тюльпаны разноцветные, 15 шт', 1800.00, 'tulips.jpg', 'Тюльпаны', 100),
('Пионы', 'Пионы розовые, 5 шт', 2200.00, 'peonies.jpg', 'Пионы', 30),
('Орхидеи', 'Орхидеи в горшке', 3500.00, 'orchids.jpg', 'Орхидеи', 20),
('Хризантемы', 'Хризантемы кустовые', 1500.00, 'chrysanthemums.jpg', 'Хризантемы', 60),
('Лилии', 'Лилии белые, 10 шт', 2000.00, 'lilies.jpg', 'Лилии', 40),
('Герберы', 'Герберы разноцветные, 15 шт', 1900.00, 'gerberas.jpg', 'Герберы', 55),
('Гортензии', 'Гортензии голубые', 2800.00, 'hydrangeas.jpg', 'Гортензии', 25),
('Фрезии', 'Фрезии ароматные, 10 шт', 1700.00, 'freesias.jpg', 'Фрезии', 35);

-- Вставка администратора (логин: Admin, пароль: P@ssw0rd)
INSERT INTO users (login, password, full_name, phone, email, role) 
VALUES ('Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', '8(000)000-00-00', 'admin@flowershop.com', 'admin');
-- ВНИМАНИЕ! Этот хеш для пароля "password". Чтобы исправить, запустите fix_admin.php

-- Вставка тестового пользователя
INSERT INTO users (login, password, full_name, phone, email, address, role) 
VALUES ('user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Иванов Иван Иванович', '8(999)123-45-67', 'user@test.com', 'г. Москва, ул. Цветочная, д. 10, кв. 5', 'user');