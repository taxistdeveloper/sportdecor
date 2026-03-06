<?php
/**
 * Нижняя навигация для мобильных (как в приложении)
 * Директор: Главная, Отчёты, Ещё
 * Остальные: Главная, Товары, Заявки, Ещё
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-slate-200 safe-bottom">
    <div class="flex items-center justify-around h-16 max-h-[calc(4rem+env(safe-area-inset-bottom))]">
        <a href="dashboard.php" class="flex flex-col items-center justify-center flex-1 py-2 text-center min-w-0 touch-target <?= $currentPage === 'dashboard' ? 'text-blue-600' : 'text-slate-500' ?>">
            <i class="fas fa-home text-xl mb-0.5"></i>
            <span class="text-xs">Главная</span>
        </a>
        <?php if (isDirector()): ?>
        <a href="reports.php" class="flex flex-col items-center justify-center flex-1 py-2 text-center min-w-0 touch-target <?= $currentPage === 'reports' ? 'text-blue-600' : 'text-slate-500' ?>">
            <i class="fas fa-chart-bar text-xl mb-0.5"></i>
            <span class="text-xs">Отчёты</span>
        </a>
        <?php else: ?>
        <a href="products.php" class="flex flex-col items-center justify-center flex-1 py-2 text-center min-w-0 touch-target <?= in_array($currentPage, ['products', 'product_edit']) ? 'text-blue-600' : 'text-slate-500' ?>">
            <i class="fas fa-box text-xl mb-0.5"></i>
            <span class="text-xs">Товары</span>
        </a>
        <a href="requests.php" class="flex flex-col items-center justify-center flex-1 py-2 text-center min-w-0 touch-target <?= $currentPage === 'requests' ? 'text-blue-600' : 'text-slate-500' ?>">
            <i class="fas fa-envelope text-xl mb-0.5"></i>
            <span class="text-xs">Заявки</span>
        </a>
        <?php endif; ?>
        <button type="button" id="bottom-menu-btn" class="flex flex-col items-center justify-center flex-1 py-2 text-center min-w-0 text-slate-500 touch-target">
            <i class="fas fa-ellipsis-h text-xl mb-0.5"></i>
            <span class="text-xs">Ещё</span>
        </button>
    </div>
</nav>

<script>
(function() {
  var btn = document.getElementById('bottom-menu-btn');
  var toggle = document.getElementById('menu-toggle');
  if (btn && toggle) btn.addEventListener('click', function() { toggle.click(); });
})();
</script>
