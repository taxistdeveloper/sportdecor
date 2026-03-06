<?php
/**
 * Удаление категории
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanDelete();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: categories.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT c.*, COUNT(p.id) as cnt FROM categories c LEFT JOIN products p ON p.category_id = c.id WHERE c.id = ? GROUP BY c.id");
$stmt->bind_param('i', $id);
$stmt->execute();
$cat = $stmt->get_result()->fetch_assoc();

if ($cat && $cat['cnt'] == 0) {
    $conn->prepare("DELETE FROM categories WHERE id = ?")->bind_param('i', $id)->execute();
    $uploadDir = __DIR__ . '/../images/categories/';
    if (!empty($cat['image']) && file_exists($uploadDir . $cat['image'])) {
        unlink($uploadDir . $cat['image']);
    }
}

header('Location: categories.php');
exit;
