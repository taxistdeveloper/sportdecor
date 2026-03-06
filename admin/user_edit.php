<?php
/**
 * Добавление/редактирование пользователя
 */
require_once 'auth_check.php';
requireAdmin();

$conn = getDBConnection();
$user = null;
$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $stmt = $conn->prepare("SELECT id, username, role FROM admin_users WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        header('Location: users.php');
        exit;
    }
}

$error = '';
$roleLabels = ['admin' => 'Администратор', 'director' => 'Директор', 'manager' => 'Менеджер'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'manager';

    if (!in_array($role, ['admin', 'director', 'manager'])) $role = 'manager';

    if (empty($username)) {
        $error = 'Введите логин';
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ? AND id != ?");
        $checkId = $id ?: 0;
        $checkStmt->bind_param('si', $username, $checkId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            $error = 'Такой логин уже занят';
        } elseif (!$id && empty($password)) {
            $error = 'Введите пароль для нового пользователя';
        } else {
            if ($id) {
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE admin_users SET username=?, password=?, role=? WHERE id=?");
                    $stmt->bind_param('sssi', $username, $hash, $role, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE admin_users SET username=?, role=? WHERE id=?");
                    $stmt->bind_param('ssi', $username, $role, $id);
                }
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO admin_users (username, password, role) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $username, $hash, $role);
            }
            if ($stmt->execute()) {
                header('Location: users.php');
                exit;
            }
            $error = 'Ошибка сохранения';
        }
    }
}
$pageTitle = $user ? 'Редактировать пользователя' : 'Добавить пользователя';
include __DIR__ . '/includes/layout_start.php';
?>

<?php if ($error): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
    <i class="fas fa-exclamation-circle"></i>
    <?= e($error) ?>
</div>
<?php endif; ?>

<form method="POST" class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl space-y-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Логин *</label>
        <input type="text" name="username" required value="<?= e($user['username'] ?? $_POST['username'] ?? '') ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Пароль <?= $user ? '(оставьте пустым, чтобы не менять)' : '*' ?></label>
        <input type="password" name="password" <?= $user ? '' : 'required' ?> 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="<?= $user ? '••••••••' : '' ?>">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Роль</label>
        <select name="role" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <?php foreach ($roleLabels as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($user['role'] ?? $_POST['role'] ?? 'manager') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
        <?= $user ? 'Сохранить' : 'Добавить' ?>
    </button>
</form>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
