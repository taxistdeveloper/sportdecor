<?php
/**
 * Принять заявку (отметить как обработанную)
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $conn = getDBConnection();
    $cols = $conn->query("SHOW COLUMNS FROM contact_requests LIKE 'status'");
    if ($cols && $cols->num_rows > 0) {
        $conn->prepare("UPDATE contact_requests SET status = 'accepted' WHERE id = ?")->bind_param('i', $id)->execute();
    } else {
        $conn->prepare("DELETE FROM contact_requests WHERE id = ?")->bind_param('i', $id)->execute();
    }
}
header('Location: requests.php');
exit;
