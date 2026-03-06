<?php
/**
 * Список отзывов в админке
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanManageReviews();

$pageTitle = 'Отзывы';

$conn = getDBConnection();
$reviews = $conn->query("SELECT * FROM reviews ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-medium text-slate-600">Список отзывов</h2>
    <a href="review_edit.php" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition">
        <i class="fas fa-plus"></i> Добавить отзыв
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Автор</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Должность</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Текст</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Рейтинг</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Виден</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $r): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($r['author_name']) ?></td>
                    <td class="px-4 py-3 text-slate-500"><?= e($r['author_position']) ?></td>
                    <td class="px-4 py-3 max-w-xs text-slate-600 text-sm truncate"><?= e(mb_substr($r['text'], 0, 60)) ?>...</td>
                    <td class="px-4 py-3">
                        <?php for ($i = 0; $i < ($r['rating'] ?? 5); $i++): ?>
                        <i class="fas fa-star text-amber-400"></i>
                        <?php endfor; ?>
                    </td>
                    <td class="px-4 py-3"><?= $r['is_visible'] ? '<span class="text-green-600 font-medium">Да</span>' : '<span class="text-slate-400">Нет</span>' ?></td>
                    <td class="px-4 py-3 text-right">
                        <a href="review_edit.php?id=<?= $r['id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium mr-3">Редактировать</a>
                        <a href="review_delete.php?id=<?= $r['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить отзыв?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
