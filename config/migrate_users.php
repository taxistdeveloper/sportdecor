<?php
/**
 * Миграция: добавление ролей пользователям
 * Запустите один раз: /config/migrate_users.php
 * Роли: admin, director, manager
 */
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/settings.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('Ошибка: ' . $conn->connect_error);
}

// Добавить колонку role если её нет
$check = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'role'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE admin_users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'manager' AFTER password");
    $conn->query("UPDATE admin_users SET role = 'admin' WHERE username = 'admin'");
}

// Перехешировать пароли, если они в открытом виде (не начинаются с $2y$)
$users = $conn->query("SELECT id, password FROM admin_users");
while ($u = $users->fetch_assoc()) {
    if (!preg_match('/^\$2[ayb]\$/', $u['password'])) {
        $hash = password_hash($u['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hash, $u['id']);
        $stmt->execute();
    }
}

// Создать админа по умолчанию если таблица пуста
$cnt = $conn->query("SELECT COUNT(*) FROM admin_users")->fetch_row()[0];
if ($cnt == 0) {
    $hash = password_hash(ADMIN_PASS, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->bind_param('ss', ADMIN_USER, $hash);
    $stmt->execute();
}

$conn->close();
echo 'Миграция выполнена! <a href="/sportdecor/admin/">В админку</a>';
