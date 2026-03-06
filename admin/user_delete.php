<?php
/**
 * Удаление пользователя
 */
require_once 'auth_check.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0 && $id != $_SESSION['admin_id']) {
    $conn = getDBConnection();
    $conn->prepare("DELETE FROM admin_users WHERE id = ?")->bind_param('i', $id)->execute();
}
header('Location: users.php');
exit;
