<?php
/**
 * Добавление/редактирование элемента галереи
 */
require_once 'auth_check.php';
requireNotDirectorOnly();

$conn = getDBConnection();
$item = null;
$id = (int)($_GET['id'] ?? 0);
requireManagerAddOnly($id, 'gallery.php');

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    if (!$item) {
        header('Location: gallery.php');
        exit;
    }
}

$error = '';
$uploadDir = __DIR__ . '/../images/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $imageName = $item['image'] ?? '';

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $imageName = time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                if (!empty($item['image']) && file_exists($uploadDir . $item['image'])) {
                    unlink($uploadDir . $item['image']);
                }
            } else {
                $imageName = $item['image'] ?? '';
            }
        }
    }

    if ($id) {
        if (empty($imageName) && !empty($item['image'])) $imageName = $item['image'];
        $stmt = $conn->prepare("UPDATE gallery SET image=?, title=?, sort_order=? WHERE id=?");
        $stmt->bind_param('ssii', $imageName, $title, $sortOrder, $id);
        if ($stmt->execute()) {
            header('Location: gallery.php');
            exit;
        }
        $error = 'Ошибка сохранения';
    } else {
        if (empty($imageName)) {
            $error = 'Загрузите фото';
        } else {
            $stmt = $conn->prepare("INSERT INTO gallery (image, title, sort_order) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $imageName, $title, $sortOrder);
            if ($stmt->execute()) {
                header('Location: gallery.php');
                exit;
            }
            $error = 'Ошибка сохранения';
        }
    }
}
$pageTitle = $item ? 'Редактировать' : 'Добавить в галерею';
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
        <label class="block text-sm font-medium text-slate-700 mb-1">Фото <?= $item ? '' : '*' ?></label>
        <?php if (!empty($item['image'])): ?>
        <div class="mb-2">
            <img src="<?= getImageUrl($item['image']) ?>" alt="" class="w-32 h-32 object-cover rounded-lg">
        </div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" <?= $item ? '' : 'required' ?> class="w-full px-4 py-2 border border-slate-200 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Название</label>
        <input type="text" name="title" value="<?= e($item['title'] ?? $_POST['title'] ?? '') ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Порядок сортировки</label>
        <input type="number" name="sort_order" value="<?= e($item['sort_order'] ?? $_POST['sort_order'] ?? 0) ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
        <?= $item ? 'Сохранить' : 'Добавить' ?>
    </button>
</form>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
