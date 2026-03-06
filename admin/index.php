<?php
/**
 * Админ панель - авторизация
 * Admin panel - login
 */

session_start();
require_once __DIR__ . '/../config/settings.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/bootstrap.php';

// Если уже авторизован - редирект
if (!empty($_SESSION['admin_logged'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $conn = getDBConnection();
        $user = null;

        // Проверяем наличие таблицы и колонки role
        $cols = @$conn->query("SHOW COLUMNS FROM admin_users LIKE 'role'");
        $hasRole = ($cols && $cols->num_rows > 0);
        if ($hasRole) {
            $stmt = $conn->prepare("SELECT id, username, password, role FROM admin_users WHERE username = ?");
        } else {
            $stmt = $conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        }
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
        }

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_role'] = $user['role'] ?? 'admin';
            $_SESSION['admin_username'] = $user['username'];
            $role = $_SESSION['admin_role'];
            header('Location: ' . ($role === 'director' ? 'reports.php' : 'dashboard.php'));
            exit;
        }

        // Fallback: старый логин из settings (если таблица пуста)
        if ($username === ADMIN_USER && $password === ADMIN_PASS) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_id'] = 0;
            $_SESSION['admin_role'] = 'admin';
            $_SESSION['admin_username'] = $username;
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Вход - Админ панель</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .login-bg { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4 pt-[env(safe-area-inset-top)] pb-[env(safe-area-inset-bottom)]">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-slate-800 px-8 py-6 text-center">
                <div class="w-16 h-16 rounded-xl bg-blue-500 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h1 class="text-xl font-bold text-white"><?= SITE_NAME ?></h1>
                <p class="text-slate-400 text-sm mt-1">Панель управления</p>
            </div>
            <div class="p-8">
                <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>
                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Логин</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="username" required
                                class="w-full pl-10 pr-4 py-3 md:py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-base"
                                placeholder="Введите логин">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Пароль</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="password" name="password" required
                                class="w-full pl-10 pr-4 py-3 md:py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-base"
                                placeholder="Введите пароль">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2 min-h-[48px]">
                        <i class="fas fa-sign-in-alt"></i>
                        Войти
                    </button>
                </form>
            </div>
        </div>
        <p class="text-center text-slate-500 text-sm mt-6">© <?= date('Y') ?> <?= SITE_NAME ?></p>
    </div>
</body>
</html>
