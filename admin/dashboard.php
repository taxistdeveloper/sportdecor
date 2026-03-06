<?php
/**
 * Главная панель администратора
 * Управление всем сайтом
 */
require_once 'auth_check.php';

// Директор — только отчёты, редирект
if (isDirector()) {
    header('Location: reports.php');
    exit;
}

$pageTitle = 'Панель управления';

$conn = getDBConnection();

// Статистика
$stats = [
    'categories' => $conn->query("SELECT COUNT(*) FROM categories")->fetch_row()[0],
    'products'   => $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0],
    'reviews'    => $conn->query("SELECT COUNT(*) FROM reviews")->fetch_row()[0],
    'gallery'    => $conn->query("SELECT COUNT(*) FROM gallery")->fetch_row()[0],
    'requests'   => $conn->query("SELECT COUNT(*) FROM contact_requests")->fetch_row()[0],
    'new_requests' => $conn->query("SELECT COUNT(*) FROM contact_requests WHERE DATE(created_at) = CURDATE()")->fetch_row()[0],
    'users'      => $conn->query("SELECT COUNT(*) FROM admin_users")->fetch_row()[0],
];

// Последние заявки
$recentRequests = $conn->query("
    SELECT * FROM contact_requests 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Популярные товары (для быстрого доступа)
$popularCount = $conn->query("SELECT COUNT(*) FROM products WHERE is_popular = 1")->fetch_row()[0];

include __DIR__ . '/includes/layout_start.php';
?>

<!-- Карточки статистики -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 md:gap-4 mb-6 md:mb-8">
    <a href="categories.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Категории</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['categories'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-folder text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Управление категориями</p>
    </a>

    <a href="products.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Товары</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['products'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-box text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2 truncate">Попул.: <?= $popularCount ?></p>
    </a>

    <?php if (isAdminOrDirector()): ?>
    <a href="reviews.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Отзывы</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['reviews'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-star text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Отзывы</p>
    </a>
    <?php endif; ?>

    <a href="gallery.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Галерея</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['gallery'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-images text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Фото</p>
    </a>

    <a href="requests.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Заявки</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['requests'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-envelope text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">
            <?php if ($stats['new_requests'] > 0): ?>
                <span class="text-green-600 font-semibold">+<?= $stats['new_requests'] ?> сегодня</span>
            <?php else: ?>
                Заявки с сайта
            <?php endif; ?>
        </p>
    </a>

    <?php if (isAdminOrDirector()): ?>
    <a href="reports.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Отчёты</p>
                <p class="text-lg font-bold text-slate-800">Открыть</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Статистика и аналитика</p>
    </a>
    <?php endif; ?>

    <?php if (($_SESSION['admin_role'] ?? '') === 'admin'): ?>
    <a href="users.php" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Пользователи</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800"><?= $stats['users'] ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Админ, менеджеры, директора</p>
    </a>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/" target="_blank" class="bg-white rounded-xl border border-slate-200 p-4 md:p-5 hover:shadow-md hover:border-blue-200 transition group active:bg-slate-50">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-slate-500 text-xs md:text-sm">Сайт</p>
                <p class="text-lg font-bold text-slate-800">Открыть</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition shrink-0">
                <i class="fas fa-external-link-alt text-blue-600 text-xl"></i>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-2">Просмотр сайта</p>
    </a>
</div>

<!-- Последние заявки и быстрые действия -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="bg-slate-800 text-white px-6 py-4 flex justify-between items-center">
            <h2 class="font-semibold">Последние заявки</h2>
            <a href="requests.php" class="text-blue-400 hover:text-blue-300 text-sm">Все заявки →</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($recentRequests)): ?>
            <p class="p-6 text-slate-500">Заявок пока нет</p>
            <?php else: ?>
            <?php foreach ($recentRequests as $r): ?>
            <div class="p-4 hover:bg-slate-50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-medium text-slate-800"><?= e($r['name']) ?></p>
                        <p class="text-sm text-slate-600"><?= e($r['phone']) ?></p>
                        <?php if (!empty($r['message'])): ?>
                        <p class="text-sm text-slate-500 mt-1 line-clamp-2"><?= e(mb_substr($r['message'], 0, 80)) ?>...</p>
                        <?php endif; ?>
                    </div>
                    <span class="text-xs text-slate-400"><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Быстрые действия</h2>
        <div class="space-y-2">
            <a href="product_edit.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-plus text-blue-600"></i>
                </div>
                <span class="text-slate-700">Добавить товар</span>
            </a>
            <a href="category_edit.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-folder-plus text-blue-600"></i>
                </div>
                <span class="text-slate-700">Добавить категорию</span>
            </a>
            <?php if (isAdminOrDirector()): ?>
            <a href="review_edit.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-star text-blue-600"></i>
                </div>
                <span class="text-slate-700">Добавить отзыв</span>
            </a>
            <?php endif; ?>
            <a href="gallery_edit.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-image text-blue-600"></i>
                </div>
                <span class="text-slate-700">Добавить в галерею</span>
            </a>
            <?php if (($_SESSION['admin_role'] ?? '') === 'admin'): ?>
            <a href="user_edit.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-blue-600"></i>
                </div>
                <span class="text-slate-700">Добавить пользователя</span>
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
