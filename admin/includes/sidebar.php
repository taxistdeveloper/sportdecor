<?php
/**
 * Боковая панель админки
 * На мобильных — выдвижная шторка
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Overlay для мобильных -->
<div id="sidebar-overlay" class="admin-sidebar-overlay fixed inset-0 bg-black/50 z-40 md:hidden" aria-hidden="true"></div>

<aside id="admin-sidebar" class="admin-sidebar fixed left-0 top-0 z-50 w-64 h-screen bg-slate-900 border-r border-slate-700/50 flex flex-col -translate-x-full md:translate-x-0">
    <div class="p-4 border-b border-slate-700/50 flex items-center justify-between">
        <a href="dashboard.php" class="flex items-center gap-3 text-white font-semibold">
            <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center">
                <i class="fas fa-shield-alt text-white"></i>
            </div>
            <span class="text-lg"><?= SITE_NAME ?></span>
        </a>
        <button type="button" id="sidebar-close" class="md:hidden touch-target flex items-center justify-center text-slate-400 hover:text-white">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
    <p class="text-slate-400 text-xs px-4 pb-2">Панель управления</p>

    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <a href="dashboard.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Главная</span>
        </a>

        <?php if (!isDirector()): ?>
        <div class="pt-2">
            <p class="px-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Контент</p>
        </div>
        <a href="categories.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= in_array($currentPage, ['categories', 'category_edit']) ? 'active' : '' ?>">
            <i class="fas fa-folder w-5 text-center"></i>
            <span>Категории</span>
        </a>
        <a href="products.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= in_array($currentPage, ['products', 'product_edit']) ? 'active' : '' ?>">
            <i class="fas fa-box w-5 text-center"></i>
            <span>Товары</span>
        </a>
        <?php if (isAdmin()): ?>
        <a href="reviews.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= in_array($currentPage, ['reviews', 'review_edit']) ? 'active' : '' ?>">
            <i class="fas fa-star w-5 text-center"></i>
            <span>Отзывы</span>
        </a>
        <?php endif; ?>
        <a href="gallery.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= in_array($currentPage, ['gallery', 'gallery_edit']) ? 'active' : '' ?>">
            <i class="fas fa-images w-5 text-center"></i>
            <span>Галерея</span>
        </a>
        <a href="requests.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= $currentPage === 'requests' ? 'active' : '' ?>">
            <i class="fas fa-envelope w-5 text-center"></i>
            <span>Заявки</span>
        </a>
        <?php endif; ?>

        <?php if (isAdminOrDirector()): ?>
        <div class="pt-2">
            <p class="px-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Аналитика</p>
        </div>
        <a href="reports.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= $currentPage === 'reports' ? 'active' : '' ?>">
            <i class="fas fa-chart-bar w-5 text-center"></i>
            <span>Отчёты</span>
        </a>
        <?php endif; ?>

        <?php if (isAdmin()): ?>
        <div class="pt-2">
            <p class="px-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Система</p>
        </div>
        <a href="users.php" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition <?= in_array($currentPage, ['users', 'user_edit']) ? 'active' : '' ?>">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Пользователи</span>
        </a>
        <?php endif; ?>

        <div class="pt-4 border-t border-slate-700/50 mt-4">
            <a href="<?= BASE_URL ?>/" target="_blank" class="admin-sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-slate-300 transition">
                <i class="fas fa-external-link-alt w-5 text-center"></i>
                <span>Открыть сайт</span>
            </a>
        </div>
    </nav>

    <div class="p-4 border-t border-slate-700/50">
        <div class="flex items-center gap-3 px-3 py-2 text-slate-400 text-sm">
            <div class="w-8 h-8 rounded-full bg-slate-600 flex items-center justify-center">
                <i class="fas fa-user text-slate-400"></i>
            </div>
            <div class="min-w-0">
                <p class="font-medium text-white truncate"><?= e($_SESSION['admin_username'] ?? '') ?></p>
                <p class="text-xs"><?= e($_SESSION['admin_role'] ?? 'admin') ?></p>
            </div>
        </div>
        <a href="logout.php" class="flex items-center gap-3 px-3 py-3 rounded-lg text-red-400 hover:bg-red-500/10 hover:text-red-300 transition mt-2 touch-target">
            <i class="fas fa-sign-out-alt w-5 text-center"></i>
            <span>Выход</span>
        </a>
    </div>
</aside>

<script>
(function() {
  var sidebar = document.getElementById('admin-sidebar');
  var overlay = document.getElementById('sidebar-overlay');
  var toggle = document.getElementById('menu-toggle');
  var closeBtn = document.getElementById('sidebar-close');
  function openSidebar(e) {
    if (e) e.preventDefault();
    sidebar.classList.add('open');
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    document.body.style.overflow = '';
  }
  if (toggle) {
    toggle.addEventListener('click', openSidebar);
  }
  if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
  if (overlay) overlay.addEventListener('click', closeSidebar);
  document.querySelectorAll('.admin-sidebar-link').forEach(function(link) {
    link.addEventListener('click', function() { if (window.innerWidth < 768) closeSidebar(); });
  });
})();
</script>
