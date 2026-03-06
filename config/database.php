<?php
/**
 * Конфигурация подключения к базе данных MySQL
 * Database connection configuration
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'sportdecor');
define('DB_USER', 'root');
define('DB_PASS', 'root');

/**
 * Создание подключения к БД
 * @return mysqli
 */
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    
    if ($conn->connect_error) {
        die('Ошибка подключения к БД: ' . $conn->connect_error);
    }
    
    return $conn;
}
