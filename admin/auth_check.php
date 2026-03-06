<?php
/**
 * Проверка авторизации админа
 * Include в начале каждой страницы админки
 */
session_start();
if (empty($_SESSION['admin_logged'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../config/settings.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/bootstrap.php';

// Роль текущего пользователя (admin, director, manager)
$adminRole = $_SESSION['admin_role'] ?? 'admin';

function isManager() {
    return ($_SESSION['admin_role'] ?? '') === 'manager';
}

function isDirector() {
    return ($_SESSION['admin_role'] ?? '') === 'director';
}

function isAdmin() {
    return ($_SESSION['admin_role'] ?? '') === 'admin';
}

function isAdminOrDirector() {
    $role = $_SESSION['admin_role'] ?? 'admin';
    return in_array($role, ['admin', 'director']);
}

/** Директор — только отчёты. Редирект на reports если директор зашёл не туда */
function requireNotDirectorOnly($redirect = 'reports.php') {
    if (isDirector()) {
        header('Location: ' . $redirect);
        exit;
    }
}

/** Только администратор может управлять пользователями */
function requireAdmin() {
    $role = $_SESSION['admin_role'] ?? 'admin';
    if ($role !== 'admin') {
        header('Location: dashboard.php');
        exit;
    }
}

/** Менеджер может только добавлять, не редактировать. $redirect — страница для редиректа */
function requireManagerAddOnly($id, $redirect = 'dashboard.php') {
    if (isManager() && $id) {
        header('Location: ' . $redirect);
        exit;
    }
}

/** Менеджер не может удалять */
function requireCanDelete() {
    if (isManager()) {
        header('Location: dashboard.php');
        exit;
    }
}

/** Менеджер не может управлять отзывами */
function requireCanManageReviews() {
    if (isManager()) {
        header('Location: dashboard.php');
        exit;
    }
}
