<?php
/**
 * Инициализация базы данных
 * Создание таблиц при первом запуске
 * Запустите этот файл один раз: /config/init_db.php
 */

require_once __DIR__ . '/database.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die('Ошибка подключения: ' . $conn->connect_error);
}

// Создание базы данных
$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db(DB_NAME);

// Таблица категорий
$conn->query("
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Таблица товаров
$conn->query("
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    is_popular TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_popular (is_popular),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Таблица отзывов
$conn->query("
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL,
    author_position VARCHAR(100),
    text TEXT NOT NULL,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    is_visible TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Таблица галереи
$conn->query("
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(255),
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Таблица заявок (контакты)
$conn->query("
CREATE TABLE IF NOT EXISTS contact_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    message TEXT,
    type VARCHAR(50) DEFAULT 'contact',
    status VARCHAR(20) NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Таблица пользователей админки (admin, director, manager)
$conn->query("
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'manager',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Вставка категорий по умолчанию
$categories = [
    ['Кубки', 'kubki', 1],
    ['Медали', 'medali', 2],
    ['Статуэтки', 'statuetki', 3],
    ['Дипломы', 'diplomy', 4],
    ['Корпоративные награды', 'korporativnye-nagrady', 5],
    ['Сувениры', 'suveniry', 6]
];

$stmt = $conn->prepare("INSERT IGNORE INTO categories (name, slug, sort_order) VALUES (?, ?, ?)");
foreach ($categories as $cat) {
    $stmt->bind_param('ssi', $cat[0], $cat[1], $cat[2]);
    $stmt->execute();
}

// Стоковые изображения категорий
$catImages = [
    'kubki' => 'cat-kubki.jpg',
    'medali' => 'cat-medali.jpg',
    'statuetki' => 'cat-statuetki.jpg',
    'diplomy' => 'cat-diplomy.jpg',
    'korporativnye-nagrady' => 'cat-korporativnye.jpg',
    'suveniry' => 'cat-suveniry.jpg'
];
$updStmt = $conn->prepare("UPDATE categories SET image = ? WHERE slug = ?");
foreach ($catImages as $slug => $img) {
    $updStmt->bind_param('ss', $img, $slug);
    $updStmt->execute();
}

// Вставка демо-товаров (только если таблица пуста)
$check = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
if ($check == 0) {
    $conn->query("
    INSERT INTO products (category_id, name, slug, description, price, image, is_popular, sort_order) VALUES
    (1, 'Кубок чемпиона золотой', 'kubok-chempiona-zolotoy', 'Кубок для спортивных соревнований', 15000, 'cup1.jpg', 1, 1),
    (2, 'Медаль олимпийская', 'medal-olimpiyskaya', 'Медаль с лентой', 2500, 'medal1.jpg', 1, 2),
    (3, 'Статуэтка спортсмен', 'statuetka-sportsmen', 'Статуэтка атлета', 8500, 'statue1.jpg', 1, 3),
    (4, 'Диплом ламинированный', 'diplom-laminirovannyy', 'Диплом А4 с ламинацией', 1500, 'diplom1.jpg', 1, 4)
    ");
}

// Демо отзывы
$conn->query("
INSERT IGNORE INTO reviews (author_name, author_position, text, rating) VALUES
('Алексей Петров', 'Директор спортивной школы', 'Отличное качество кубков! Заказывали для турнира, все довольны.', 5),
('Мария Иванова', 'Организатор мероприятий', 'Быстрая доставка, индивидуальный подход. Рекомендую!', 5),
('Дмитрий Козлов', 'HR-менеджер', 'Заказывали корпоративные награды - сделали точно в срок.', 5)
");

// Админ по умолчанию (если таблица пуста)
require_once __DIR__ . '/settings.php';
$cnt = $conn->query("SELECT COUNT(*) FROM admin_users")->fetch_row()[0];
if ($cnt == 0) {
    $hash = password_hash(ADMIN_PASS, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->bind_param('ss', ADMIN_USER, $hash);
    $stmt->execute();
}

$conn->close();
echo 'База данных успешно инициализирована! <a href="/sportdecor/admin/">В админку</a>';
