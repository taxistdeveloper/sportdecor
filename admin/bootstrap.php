<?php
/**
 * Автоматическая миграция при первом заходе в админку
 * Добавляет колонку role и создаёт админа если нужно
 */
if (!defined('DB_HOST')) {
    require_once __DIR__ . '/../config/settings.php';
    require_once __DIR__ . '/../config/database.php';
}

try {
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) return;
    $conn->set_charset('utf8mb4');
    $conn->query("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'manager',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    $cols = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'role'");
    if ($cols && $cols->num_rows == 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'manager' AFTER password");
        $conn->query("UPDATE admin_users SET role = 'admin' WHERE username = 'admin'");
    }
    
    $cnt = $conn->query("SELECT COUNT(*) FROM admin_users")->fetch_row()[0];
    if ($cnt == 0) {
        $hash = password_hash(ADMIN_PASS, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin_users (username, password, role) VALUES (?, ?, 'admin')");
        $stmt->bind_param('ss', ADMIN_USER, $hash);
        $stmt->execute();
    }
    // Убедиться что admin всегда имеет роль admin
    $conn->query("UPDATE admin_users SET role = 'admin' WHERE username = 'admin'");

    // Статус заявок (для "Принять")
    $cols = $conn->query("SHOW COLUMNS FROM contact_requests LIKE 'status'");
    if ($cols && $cols->num_rows == 0) {
        $conn->query("ALTER TABLE contact_requests ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'new' AFTER type");
    }
} catch (Throwable $e) {
    // Игнорируем ошибки миграции
}
if (isset($conn)) $conn->close();
