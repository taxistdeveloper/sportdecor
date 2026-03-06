<?php
/**
 * Список пользователей (только для admin)
 */
require_once 'auth_check.php';
requireAdmin();

$pageTitle = 'Пользователи';

$conn = getDBConnection();
$users = $conn->query("SELECT id, username, role, created_at FROM admin_users ORDER BY role, username")->fetch_all(MYSQLI_ASSOC);

$roleLabels = [
    'admin' => 'Администратор',
    'director' => 'Директор',
    'manager' => 'Менеджер',
];

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-medium text-slate-600">Список пользователей</h2>
    <a href="user_edit.php" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition">
        <i class="fas fa-user-plus"></i> Добавить пользователя
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full table-mobile">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Логин</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Роль</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-slate-600">Создан</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-slate-600">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-800"><?= e($u['username']) ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-medium
                            <?= $u['role'] === 'admin' ? 'bg-red-100 text-red-800' : ($u['role'] === 'director' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700') ?>">
                            <?= e($roleLabels[$u['role']] ?? $u['role']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500 text-sm"><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if ($u['id'] != $_SESSION['admin_id']): ?>
                        <a href="user_edit.php?id=<?= $u['id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium mr-3">Редактировать</a>
                        <a href="user_delete.php?id=<?= $u['id'] ?>" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Удалить пользователя?')">Удалить</a>
                        <?php else: ?>
                        <span class="text-slate-400">Вы</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
