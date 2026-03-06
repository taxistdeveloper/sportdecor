<?php
/**
 * Удаление заявки (только admin/director)
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
if (isManager()) {
    header('Location: requests.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $conn = getDBConnection();
    $conn->prepare("DELETE FROM contact_requests WHERE id = ?")->bind_param('i', $id)->execute();
}
header('Location: requests.php');
exit;
