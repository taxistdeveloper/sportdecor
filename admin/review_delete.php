<?php
/**
 * Удаление отзыва
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanManageReviews();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: reviews.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT image FROM reviews WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if ($r) {
    $conn->prepare("DELETE FROM reviews WHERE id = ?")->bind_param('i', $id)->execute();
    $uploadDir = __DIR__ . '/../images/uploads/';
    if (!empty($r['image']) && file_exists($uploadDir . $r['image'])) {
        unlink($uploadDir . $r['image']);
    }
}

header('Location: reviews.php');
exit;
