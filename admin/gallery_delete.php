<?php
/**
 * Удаление из галереи
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanDelete();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: gallery.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT image FROM gallery WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if ($item) {
    $conn->prepare("DELETE FROM gallery WHERE id = ?")->bind_param('i', $id)->execute();
    $uploadDir = __DIR__ . '/../images/uploads/';
    if (!empty($item['image']) && file_exists($uploadDir . $item['image'])) {
        unlink($uploadDir . $item['image']);
    }
}

header('Location: gallery.php');
exit;
