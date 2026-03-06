<?php
/**
 * Добавление/редактирование товара
 * С загрузкой фото
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$conn = getDBConnection();
$product = null;
$id = (int)($_GET['id'] ?? 0);
requireManagerAddOnly($id, 'products.php');

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if (!$product) {
        header('Location: products.php');
        exit;
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

$error = '';
$success = '';

// Создание папки для загрузок
$uploadDir = __DIR__ . '/../images/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $isPopular = isset($_POST['is_popular']) ? 1 : 0;

    if (empty($name) || $categoryId <= 0) {
        $error = 'Заполните название и категорию';
    } else {
        $slug = slugify($name);
        
        // Проверка уникальности slug
        $checkStmt = $conn->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
        $checkId = $id ?: 0;
        $checkStmt->bind_param('si', $slug, $checkId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            $slug .= '-' . time();
        }

        $imageName = $product['image'] ?? '';

        // Загрузка фото
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $imageName = time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                    // Удалить старое фото
                    if (!empty($product['image']) && file_exists($uploadDir . $product['image'])) {
                        unlink($uploadDir . $product['image']);
                    }
                } else {
                    $imageName = $product['image'] ?? '';
                }
            }
        }

        if ($id) {
            $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, slug=?, description=?, price=?, image=?, is_popular=? WHERE id=?");
            $stmt->bind_param('isssdsii', $categoryId, $name, $slug, $description, $price, $imageName, $isPopular, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, image, is_popular) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('isssdsi', $categoryId, $name, $slug, $description, $price, $imageName, $isPopular);
        }

        if ($stmt->execute()) {
            header('Location: products.php');
            exit;
        } else {
            $error = 'Ошибка сохранения';
        }
    }
}
$pageTitle = $product ? 'Редактировать товар' : 'Добавить товар';
include __DIR__ . '/includes/layout_start.php';
?>

<?php if ($error): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
    <i class="fas fa-exclamation-circle"></i>
    <?= e($error) ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl space-y-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Название *</label>
        <input type="text" name="name" required value="<?= e($product['name'] ?? $_POST['name'] ?? '') ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Категория *</label>
        <select name="category_id" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Выберите категорию</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Описание</label>
        <textarea name="description" rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= e($product['description'] ?? $_POST['description'] ?? '') ?></textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Цена (₸) *</label>
        <input type="number" name="price" required min="0" step="0.01" value="<?= e($product['price'] ?? $_POST['price'] ?? 0) ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Фото</label>
        <?php if (!empty($product['image'])): ?>
        <div class="mb-2">
            <img src="<?= BASE_URL ?>/images/uploads/<?= e($product['image']) ?>" alt="" class="w-24 h-24 object-cover rounded-lg">
        </div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
    </div>
    <div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_popular" value="1" <?= ($product['is_popular'] ?? 0) ? 'checked' : '' ?> class="rounded border-slate-300">
            <span class="text-slate-700">Популярный товар (показывать на главной)</span>
        </label>
    </div>
    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
        <?= $product ? 'Сохранить' : 'Добавить' ?>
    </button>
</form>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
