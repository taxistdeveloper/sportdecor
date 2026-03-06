<?php

/**
 * Общие настройки сайта
 * Site settings
 */

// Язык (ru / kz)
$allowedLangs = ['ru', 'kz'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs)) {
    setcookie('lang', $_GET['lang'], time() + 31536000, '/');
    $_COOKIE['lang'] = $_GET['lang'];
}
define('LANG', $_COOKIE['lang'] ?? 'ru');

// Название компании
define('SITE_NAME', 'SportDecor');
define('SITE_TITLE', 'Наградная продукция для соревнований и мероприятий');

// Контакты
define('PHONE', '+7 (777) 999-46-75');
define('PHONE_RAW', '7779994675');
define('EMAIL', 'info@sportdecor.kz');
define('ADDRESS', 'г. Астана, ул. Примерная, 1');
define('WHATSAPP', '7779994675');

// Соцсети
define('TELEGRAM', 'https://t.me/sportdecor');
define('INSTAGRAM', 'https://instagram.com/sportdecor');
define('FACEBOOK', 'https://facebook.com/sportdecor');

// Пути (измените при размещении в другой папке)
define('BASE_URL', '/sportdecor');
define('UPLOAD_PATH', __DIR__ . '/../images/uploads/');
define('UPLOAD_URL', BASE_URL . '/images/uploads/');

// Админ
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Смените в продакшене!
