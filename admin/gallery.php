<?php
/**
 * Список галереи в админке
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$pageTitle = 'Галерея';

$conn = getDBConnection();
$items = $conn->query("SELECT * FROM gallery ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-medium text-slate-600">Галерея работ</h2>
    <a href="gallery_edit.php" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition">
        <i class="fas fa-plus"></i> Добавить фото
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Фото</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Название</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Порядок</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <?php if (!empty($item['image'])): ?>
                        <img src="<?= getImageUrl($item['image']) ?>" alt="" class="w-16 h-16 object-cover rounded-lg">
                        <?php else: ?>
                        <div class="w-16 h-16 bg-slate-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-slate-400"></i>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($item['title']) ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= $item['sort_order'] ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if (isAdminOrDirector()): ?>
                        <a href="gallery_edit.php?id=<?= $item['id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium mr-3">Редактировать</a>
                        <a href="gallery_delete.php?id=<?= $item['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить?')">Удалить</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
