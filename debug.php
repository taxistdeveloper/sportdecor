<?php
/**
 * Диагностика — показывает реальную ошибку PHP
 * Удалите этот файл после проверки!
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Проверка SportDecor</h2>";

echo "<p><b>PHP:</b> " . phpversion() . " OK</p>";

echo "<p><b>Путь:</b> " . __DIR__ . "</p>";

try {
    require_once __DIR__ . '/config/settings.php';
    echo "<p><b>Settings:</b> OK (BASE_URL=" . BASE_URL . ")</p>";
} catch (Throwable $e) {
    echo "<p><b>Settings:</b> ОШИБКА " . $e->getMessage() . "</p>";
}

try {
    require_once __DIR__ . '/config/database.php';
    echo "<p><b>Database config:</b> OK</p>";
} catch (Throwable $e) {
    echo "<p><b>Database config:</b> ОШИБКА " . $e->getMessage() . "</p>";
}

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        echo "<p><b>Подключение к БД:</b> ОШИБКА " . htmlspecialchars($conn->connect_error) . "</p>";
        echo "<p><i>MAMP: проверьте, что MySQL запущен. Порт по умолчанию 3306.</i></p>";
    } else {
        echo "<p><b>Подключение к БД:</b> OK</p>";
        $tables = $conn->query("SHOW TABLES");
        $count = $tables ? $tables->num_rows : 0;
        echo "<p><b>Таблиц в БД:</b> " . $count . "</p>";
        if ($count == 0) {
            echo "<p style='color:orange'><b>База пуста!</b> Запустите <a href='config/init_db.php'>init_db.php</a></p>";
        }
        $conn->close();
    }
} catch (Throwable $e) {
    echo "<p><b>БД:</b> ОШИБКА " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr><p><a href='index.php'>Главная</a> | <a href='admin/'>Админка</a></p>";
