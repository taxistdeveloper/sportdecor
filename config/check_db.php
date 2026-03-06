<?php
/**
 * Проверка инициализации БД — вызывает die() с подсказкой если таблиц нет
 */
if (!defined('BASE_URL')) require_once __DIR__ . '/settings.php';
if (!function_exists('getDBConnection')) require_once __DIR__ . '/database.php';
$conn = getDBConnection();
$check = $conn->query("SHOW TABLES LIKE 'categories'");
if (!$check || $check->num_rows == 0) {
    die('База данных не инициализирована. Откройте <a href="' . BASE_URL . '/config/init_db.php">init_db.php</a> для создания таблиц.');
}
