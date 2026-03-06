<?php
/**
 * Заявки с сайта (контакты)
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$pageTitle = 'Заявки';

$conn = getDBConnection();
$cols = @$conn->query("SHOW COLUMNS FROM contact_requests LIKE 'status'");
$hasStatus = ($cols && $cols->num_rows > 0);
$requests = $conn->query("
    SELECT * FROM contact_requests 
    ORDER BY created_at DESC
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout_start.php';
?>

<!-- Мобильные карточки -->
<div class="md:hidden space-y-3">
    <?php if (empty($requests)): ?>
    <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Заявок пока нет</div>
    <?php else: ?>
    <?php foreach ($requests as $r): ?>
    <?php $st = $r['status'] ?? 'new'; ?>
    <div class="bg-white rounded-xl border border-slate-200 p-4 active:bg-slate-50">
        <div class="flex justify-between items-start gap-2">
            <div class="min-w-0">
                <p class="font-medium text-slate-800"><?= e($r['name']) ?></p>
                <a href="tel:<?= e($r['phone']) ?>" class="text-blue-600 text-sm"><?= e($r['phone']) ?></a>
                <p class="text-xs text-slate-500 mt-1"><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></p>
            </div>
            <span class="shrink-0 px-2 py-1 rounded text-xs font-medium <?= $st === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' ?>">
                <?= $st === 'accepted' ? 'Принята' : 'Новая' ?>
            </span>
        </div>
        <?php if (!empty($r['message'])): ?>
        <p class="text-sm text-slate-600 mt-2 line-clamp-2"><?= e(mb_substr($r['message'], 0, 100)) ?><?= mb_strlen($r['message']) > 100 ? '...' : '' ?></p>
        <?php endif; ?>
        <div class="flex gap-2 mt-3 pt-3 border-t border-slate-100">
            <?php $isNew = !$hasStatus || $st !== 'accepted'; ?>
            <?php if ($isNew): ?>
            <a href="request_accept.php?id=<?= $r['id'] ?>" class="flex-1 py-2 text-center bg-green-100 text-green-700 rounded-lg font-medium text-sm">Принять</a>
            <?php endif; ?>
            <?php if (isAdminOrDirector()): ?>
            <a href="request_delete.php?id=<?= $r['id'] ?>" class="flex-1 py-2 text-center bg-red-100 text-red-700 rounded-lg font-medium text-sm" onclick="return confirm('Удалить заявку?')">Удалить</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Десктопная таблица -->
<div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Дата</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Имя</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Телефон</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Email</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Тип</th>
                    <?php if ($hasStatus): ?><th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Статус</th><?php endif; ?>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Сообщение</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                <tr><td colspan="<?= $hasStatus ? 8 : 7 ?>" class="px-4 py-12 text-center text-slate-500">Заявок пока нет</td></tr>
                <?php else: ?>
                <?php foreach ($requests as $r): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3 text-sm text-slate-500"><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></td>
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($r['name']) ?></td>
                    <td class="px-4 py-3">
                        <a href="tel:<?= e($r['phone']) ?>" class="text-blue-600 hover:text-blue-700"><?= e($r['phone']) ?></a>
                    </td>
                    <td class="px-4 py-3 text-slate-600"><?= e($r['email']) ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-medium <?= $r['type'] === 'request' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700' ?>">
                            <?= $r['type'] === 'request' ? 'Заявка' : 'Контакты' ?>
                        </span>
                    </td>
                    <?php if ($hasStatus): ?>
                    <td class="px-4 py-3">
                        <?php $st = $r['status'] ?? 'new'; ?>
                        <span class="px-2 py-1 rounded text-xs font-medium <?= $st === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' ?>">
                            <?= $st === 'accepted' ? 'Принята' : 'Новая' ?>
                        </span>
                    </td>
                    <?php endif; ?>
                    <td class="px-4 py-3 max-w-xs text-slate-600 text-sm"><?= e($r['message']) ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php $isNew = !$hasStatus || ($r['status'] ?? 'new') !== 'accepted'; ?>
                        <?php if ($isNew): ?>
                        <a href="request_accept.php?id=<?= $r['id'] ?>" class="text-green-600 hover:text-green-700 font-medium mr-3">Принять</a>
                        <?php endif; ?>
                        <?php if (isAdminOrDirector()): ?>
                        <a href="request_delete.php?id=<?= $r['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить заявку?')">Удалить</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
