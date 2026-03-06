<?php
/**
 * Список товаров в админке
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$pageTitle = 'Товары';

$conn = getDBConnection();
$products = $conn->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 mb-4 md:mb-6">
    <h2 class="text-base md:text-lg font-medium text-slate-600">Список товаров</h2>
    <a href="product_edit.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition touch-target">
        <i class="fas fa-plus"></i> Добавить товар
    </a>
</div>

<!-- Мобильные карточки -->
<div class="md:hidden space-y-3">
    <?php foreach ($products as $p): ?>
    <div class="bg-white rounded-xl border border-slate-200 p-4 active:bg-slate-50">
        <div class="flex gap-4">
            <div class="shrink-0">
                <?php if (!empty($p['image'])): ?>
                <img src="<?= BASE_URL ?>/images/uploads/<?= e($p['image']) ?>" alt="" class="w-16 h-16 object-cover rounded-lg">
                <?php else: ?>
                <div class="w-16 h-16 bg-slate-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-image text-slate-400"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-slate-800 truncate"><?= e($p['name']) ?></p>
                <p class="text-sm text-slate-500"><?= e($p['category_name']) ?></p>
                <p class="text-sm font-medium text-slate-700 mt-1"><?= formatPrice($p['price']) ?></p>
                <?php if ($p['is_popular']): ?><span class="inline-block mt-1 px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded">Популярный</span><?php endif; ?>
            </div>
        </div>
        <?php if (isAdminOrDirector()): ?>
        <div class="flex gap-2 mt-3 pt-3 border-t border-slate-100">
            <a href="product_edit.php?id=<?= $p['id'] ?>" class="flex-1 py-2 text-center bg-blue-100 text-blue-700 rounded-lg font-medium text-sm">Редактировать</a>
            <a href="product_delete.php?id=<?= $p['id'] ?>" class="flex-1 py-2 text-center bg-red-100 text-red-700 rounded-lg font-medium text-sm" onclick="return confirm('Удалить товар?')">Удалить</a>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- Десктопная таблица -->
<div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Фото</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Название</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Категория</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Цена</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Популярный</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <?php if (!empty($p['image'])): ?>
                        <img src="<?= BASE_URL ?>/images/uploads/<?= e($p['image']) ?>" alt="" class="w-12 h-12 object-cover rounded-lg">
                        <?php else: ?>
                        <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-slate-400"></i>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($p['name']) ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= e($p['category_name']) ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= formatPrice($p['price']) ?></td>
                    <td class="px-4 py-3"><?= $p['is_popular'] ? '<span class="text-green-600 font-medium">Да</span>' : '<span class="text-slate-400">Нет</span>' ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if (isAdminOrDirector()): ?>
                        <a href="product_edit.php?id=<?= $p['id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium mr-3">Редактировать</a>
                        <a href="product_delete.php?id=<?= $p['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить товар?')">Удалить</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
