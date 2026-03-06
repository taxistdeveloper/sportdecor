<?php
/**
 * Общая навигация админ-панели
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="bg-navy text-white p-4">
    <div class="container mx-auto flex justify-between items-center flex-wrap gap-4">
        <a href="dashboard.php" class="font-bold text-lg flex items-center gap-2">
            <i class="fas fa-trophy text-gold"></i>
            Админ панель
        </a>
        <div class="flex flex-wrap gap-4 items-center">
            <a href="dashboard.php" class="hover:text-gold <?= $currentPage === 'dashboard' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-home mr-1"></i> Главная
            </a>
            <?php if (!isDirector()): ?>
            <a href="categories.php" class="hover:text-gold <?= $currentPage === 'categories' || $currentPage === 'category_edit' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-folder mr-1"></i> Категории
            </a>
            <a href="products.php" class="hover:text-gold <?= $currentPage === 'products' || $currentPage === 'product_edit' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-box mr-1"></i> Товары
            </a>
            <?php if (isAdmin()): ?>
            <a href="reviews.php" class="hover:text-gold <?= $currentPage === 'reviews' || $currentPage === 'review_edit' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-star mr-1"></i> Отзывы
            </a>
            <?php endif; ?>
            <a href="gallery.php" class="hover:text-gold <?= $currentPage === 'gallery' || $currentPage === 'gallery_edit' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-images mr-1"></i> Галерея
            </a>
            <a href="requests.php" class="hover:text-gold <?= $currentPage === 'requests' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-envelope mr-1"></i> Заявки
            </a>
            <?php endif; ?>
            <?php if (isAdminOrDirector()): ?>
            <a href="reports.php" class="hover:text-gold <?= $currentPage === 'reports' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-chart-bar mr-1"></i> Отчёты
            </a>
            <?php endif; ?>
            <?php if (isAdmin()): ?>
            <a href="users.php" class="hover:text-gold <?= $currentPage === 'users' || $currentPage === 'user_edit' ? 'text-gold font-semibold' : '' ?>">
                <i class="fas fa-users mr-1"></i> Пользователи
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/" target="_blank" class="hover:text-gold">
                <i class="fas fa-external-link-alt mr-1"></i> Сайт
            </a>
            <span class="text-gray-400 text-sm"><?= e($_SESSION['admin_username'] ?? '') ?> (<?= e($_SESSION['admin_role'] ?? 'admin') ?>)</span>
            <a href="logout.php" class="hover:text-red-300">
                <i class="fas fa-sign-out-alt mr-1"></i> Выход
            </a>
        </div>
    </div>
</nav>
