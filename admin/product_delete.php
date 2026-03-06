<?php
/**
 * Удаление товара
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanDelete();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: products.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($product) {
    $conn->prepare("DELETE FROM products WHERE id = ?")->bind_param('i', $id)->execute();
    
    // Удаление фото
    $uploadDir = __DIR__ . '/../images/uploads/';
    if (!empty($product['image']) && file_exists($uploadDir . $product['image'])) {
        unlink($uploadDir . $product['image']);
    }
}

header('Location: products.php');
exit;
