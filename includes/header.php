<?php
/**
 * Шапка сайта (Header)
 * Подключается на всех страницах
 */
if (!defined('BASE_URL')) require_once __DIR__ . '/../config/settings.php';
if (!function_exists('t')) require_once __DIR__ . '/../includes/functions.php';
$currentUrl = $_SERVER['REQUEST_URI'];
$langUrl = function($lang) use ($currentUrl) {
    $parsed = parse_url($currentUrl);
    $path = $parsed['path'] ?? '/';
    $query = [];
    if (!empty($parsed['query'])) parse_str($parsed['query'], $query);
    $query['lang'] = $lang;
    $url = $path . '?' . http_build_query($query);
    if (!empty($parsed['fragment'])) $url .= '#' . $parsed['fragment'];
    return $url;
};
?>
<!DOCTYPE html>
<html lang="<?= LANG === 'kz' ? 'kk' : 'ru' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? SITE_NAME . ' - ' . t('site_title')) ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#D4AF37',
                        'gold-dark': '#B8960C',
                        'navy': '#1e3a5f',
                        'navy-dark': '#0f2744'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white text-gray-800">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Логотип -->
                <a href="<?= BASE_URL ?>/" class="flex items-center gap-2">
                    <div class="w-12 h-12 bg-navy rounded-lg flex items-center justify-center">
                        <i class="fas fa-trophy text-gold text-2xl"></i>
                    </div>
                    <span class="font-bold text-xl text-navy"><?= e(SITE_NAME) ?></span>
                </a>

                <!-- Меню (десктоп) -->
                <nav class="hidden lg:flex items-center gap-8">
                    <a href="<?= BASE_URL ?>/" class="hover:text-gold transition"><?= e(t('nav_home')) ?></a>
                    <a href="<?= BASE_URL ?>/catalog.php" class="hover:text-gold transition"><?= e(t('nav_catalog')) ?></a>
                    <a href="<?= BASE_URL ?>/#categories" class="hover:text-gold transition"><?= e(t('nav_categories')) ?></a>
                    <a href="<?= BASE_URL ?>/#gallery" class="hover:text-gold transition"><?= e(t('nav_gallery')) ?></a>
                    <a href="<?= BASE_URL ?>/contact.php" class="hover:text-gold transition"><?= e(t('nav_contacts')) ?></a>
                </nav>

                <!-- Переключатель языка RU / ҚАЗ -->
                <div class="hidden md:flex items-center gap-1 border border-gray-200 rounded-lg overflow-hidden">
                    <a href="<?= e($langUrl('ru')) ?>" class="px-3 py-1.5 text-sm font-medium <?= LANG === 'ru' ? 'bg-navy text-white' : 'bg-white text-navy hover:bg-gray-100' ?>">RU</a>
                    <a href="<?= e($langUrl('kz')) ?>" class="px-3 py-1.5 text-sm font-medium <?= LANG === 'kz' ? 'bg-navy text-white' : 'bg-white text-navy hover:bg-gray-100' ?>">ҚАЗ</a>
                </div>

                <!-- Кнопки и контакты -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="tel:<?= e(PHONE_RAW) ?>" class="text-navy font-semibold hover:text-gold transition">
                        <i class="fas fa-phone mr-1"></i><?= e(PHONE) ?>
                    </a>
                    <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-primary"><?= e(t('btn_catalog')) ?></a>
                    <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline"><?= e(t('btn_contact')) ?></a>
                </div>

                <!-- Соцсети -->
                <div class="hidden md:flex items-center gap-2">
                    <a href="<?= e(TELEGRAM) ?>" target="_blank" class="text-navy hover:text-gold transition p-2"><i class="fab fa-telegram text-lg"></i></a>
                    <a href="<?= e(INSTAGRAM) ?>" target="_blank" class="text-navy hover:text-gold transition p-2"><i class="fab fa-instagram text-lg"></i></a>
                    <a href="<?= e(FACEBOOK) ?>" target="_blank" class="text-navy hover:text-gold transition p-2"><i class="fab fa-facebook text-lg"></i></a>
                </div>

                <!-- Мобильное меню -->
                <button id="mobileMenuBtn" class="lg:hidden p-2 text-navy">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Мобильное меню (выпадающее) -->
            <div id="mobileMenu" class="hidden lg:hidden pb-4">
                <nav class="flex flex-col gap-2">
                    <a href="<?= BASE_URL ?>/" class="py-2 hover:text-gold"><?= e(t('nav_home')) ?></a>
                    <a href="<?= BASE_URL ?>/catalog.php" class="py-2 hover:text-gold"><?= e(t('nav_catalog')) ?></a>
                    <a href="<?= BASE_URL ?>/#categories" class="py-2 hover:text-gold"><?= e(t('nav_categories')) ?></a>
                    <a href="<?= BASE_URL ?>/#gallery" class="py-2 hover:text-gold"><?= e(t('nav_gallery')) ?></a>
                    <a href="<?= BASE_URL ?>/contact.php" class="py-2 hover:text-gold"><?= e(t('nav_contacts')) ?></a>
                    <div class="flex gap-2 py-2">
                        <a href="<?= e($langUrl('ru')) ?>" class="px-2 py-1 rounded text-sm <?= LANG === 'ru' ? 'bg-navy text-white' : 'bg-gray-100' ?>">RU</a>
                        <a href="<?= e($langUrl('kz')) ?>" class="px-2 py-1 rounded text-sm <?= LANG === 'kz' ? 'bg-navy text-white' : 'bg-gray-100' ?>">ҚАЗ</a>
                    </div>
                    <a href="tel:<?= e(PHONE_RAW) ?>" class="py-2 font-semibold"><?= e(PHONE) ?></a>
                </nav>
            </div>
        </div>
    </header>
