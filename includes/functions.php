<?php
/**
 * Вспомогательные функции
 * Helper functions
 */

/**
 * Получить перевод по ключу
 */
function t($key) {
    static $translations = null;
    if ($translations === null) {
        $lang = defined('LANG') ? LANG : 'ru';
        $file = __DIR__ . '/../lang/' . $lang . '.php';
        $translations = file_exists($file) ? include $file : [];
    }
    return $translations[$key] ?? $key;
}

/**
 * Экранирование вывода для HTML
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Форматирование цены
 */
function formatPrice($price) {
    return number_format($price, 0, '.', ' ') . ' ₸';
}

/**
 * Генерация URL изображения
 */
function getImageUrl($image, $folder = 'uploads') {
    if (empty($image)) return BASE_URL . '/images/placeholder.svg';
    return BASE_URL . '/images/' . $folder . '/' . $image;
}

/**
 * Транслитерация для slug (русский -> латиница)
 */
function slugify($text) {
    $ru = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','п','р','с','т','у','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я'];
    $en = ['a','b','v','g','d','e','e','zh','z','i','y','k','l','m','n','o','p','r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya'];
    $text = mb_strtolower($text, 'UTF-8');
    $text = str_replace($ru, $en, $text);
    $text = preg_replace('~[^a-z0-9]+~', '-', $text);
    $text = trim($text, '-');
    return $text ?: 'n-a';
}
