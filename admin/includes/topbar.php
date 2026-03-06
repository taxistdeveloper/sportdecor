<?php
/**
 * Верхняя панель админки
 */
?>
<header class="sticky top-0 z-50 bg-white border-b border-slate-200 px-4 md:px-6 py-3 safe-top">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" id="menu-toggle" class="md:hidden w-12 h-12 flex items-center justify-center text-slate-600 -ml-2 cursor-pointer" aria-label="Открыть меню">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <h1 class="text-lg md:text-xl font-semibold text-slate-800 truncate"><?= e($pageTitle ?? 'Панель управления') ?></h1>
        </div>
        <div class="flex items-center gap-2 md:gap-4 shrink-0">
            <a href="<?= BASE_URL ?>/" target="_blank" class="hidden sm:flex text-slate-500 hover:text-blue-600 text-sm items-center gap-2">
                <i class="fas fa-external-link-alt"></i>
                <span class="hidden md:inline">Сайт</span>
            </a>
            <span class="text-slate-400 text-xs md:text-sm hidden sm:inline"><?= date('d.m.Y H:i') ?></span>
        </div>
    </div>
</header>
