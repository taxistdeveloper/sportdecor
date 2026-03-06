<?php
/**
 * Общий head для админ-панели
 */
$pageTitle = $pageTitle ?? 'Админ панель';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
<meta name="theme-color" content="#0f172a">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="mobile-web-app-capable" content="yes">
<title><?= e($pageTitle) ?> - <?= SITE_NAME ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        screens: { 'max-md': { 'max': '767px' } }
      }
    }
  }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Inter', sans-serif; }
  .admin-sidebar-link.active { background: rgba(59, 130, 246, 0.2); color: #93c5fd; border-left: 3px solid #3b82f6; }
  .admin-sidebar-link:hover:not(.active) { background: #1e293b; color: #e2e8f0; }
  /* Safe area for notched phones */
  .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0); }
  .safe-top { padding-top: env(safe-area-inset-top, 0); }
  /* Sidebar overlay mobile - display:none когда закрыт, иначе блокирует клики */
  .admin-sidebar { transition: transform 0.3s ease; }
  .admin-sidebar.open { transform: translateX(0) !important; }
  @media (max-width: 767px) {
    .admin-sidebar:not(.open) { pointer-events: none; }
  }
  .admin-sidebar-overlay { display: none; transition: opacity 0.3s ease; }
  .admin-sidebar-overlay.open { display: block; opacity: 1; }
  @media (min-width: 768px) {
    .admin-sidebar-overlay { display: none !important; }
  }
  /* Bottom nav */
  .bottom-nav { box-shadow: 0 -4px 20px rgba(0,0,0,0.08); }
  @media (min-width: 768px) {
    .bottom-nav { display: none !important; }
  }
  /* Touch targets min 44px */
  .touch-target { min-height: 44px; min-width: 44px; }
  /* Кнопка меню - надёжный тап на мобильных */
  #menu-toggle { -webkit-tap-highlight-color: rgba(59, 130, 246, 0.3); user-select: none; }
  /* Smooth scroll iOS */
  .overflow-x-auto { -webkit-overflow-scrolling: touch; }
  /* Mobile table min-width */
  .table-mobile { min-width: 600px; }
</style>
