<?php
/**
 * Список категорий в админке
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$pageTitle = 'Категории';

$conn = getDBConnection();
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as products_count 
    FROM categories c 
    LEFT JOIN products p ON p.category_id = c.id 
    GROUP BY c.id 
    ORDER BY c.sort_order, c.name
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-medium text-slate-600">Список категорий</h2>
    <a href="category_edit.php" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition">
        <i class="fas fa-plus"></i> Добавить категорию
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Фото</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Название</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Slug</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Товаров</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Порядок</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <?php if (!empty($c['image'])): ?>
                        <img src="<?= getImageUrl($c['image'], 'categories') ?>" alt="" class="w-12 h-12 object-cover rounded-lg">
                        <?php else: ?>
                        <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-folder text-slate-400"></i>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($c['name']) ?></td>
                    <td class="px-4 py-3 text-slate-500 text-sm"><?= e($c['slug']) ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= $c['products_count'] ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= $c['sort_order'] ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if (isAdminOrDirector()): ?>
                        <a href="category_edit.php?id=<?= $c['id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium mr-3">Редактировать</a>
                        <?php if ($c['products_count'] == 0): ?>
                        <a href="category_delete.php?id=<?= $c['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить категорию?')">Удалить</a>
                        <?php else: ?>
                        <span class="text-slate-400 cursor-not-allowed" title="Сначала удалите товары">Удалить</span>
                        <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
