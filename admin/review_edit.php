<?php
/**
 * Добавление/редактирование отзыва
 */
require_once 'auth_check.php';
requireNotDirectorOnly();
requireCanManageReviews();

$conn = getDBConnection();
$review = null;
$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM reviews WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $review = $stmt->get_result()->fetch_assoc();
    if (!$review) {
        header('Location: reviews.php');
        exit;
    }
}

$error = '';
$uploadDir = __DIR__ . '/../images/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authorName = trim($_POST['author_name'] ?? '');
    $authorPosition = trim($_POST['author_position'] ?? '');
    $text = trim($_POST['text'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $isVisible = isset($_POST['is_visible']) ? 1 : 0;

    if (empty($authorName) || empty($text)) {
        $error = 'Заполните имя автора и текст отзыва';
    } else {
        $rating = max(1, min(5, $rating));
        $imageName = $review['image'] ?? '';

        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $imageName = time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                    if (!empty($review['image']) && file_exists($uploadDir . $review['image'])) {
                        unlink($uploadDir . $review['image']);
                    }
                } else {
                    $imageName = $review['image'] ?? '';
                }
            }
        }

        if ($id) {
            $stmt = $conn->prepare("UPDATE reviews SET author_name=?, author_position=?, text=?, rating=?, image=?, is_visible=? WHERE id=?");
            $stmt->bind_param('sssissi', $authorName, $authorPosition, $text, $rating, $imageName, $isVisible, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO reviews (author_name, author_position, text, rating, image, is_visible) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssisi', $authorName, $authorPosition, $text, $rating, $imageName, $isVisible);
        }

        if ($stmt->execute()) {
            header('Location: reviews.php');
            exit;
        } else {
            $error = 'Ошибка сохранения';
        }
    }
}
$pageTitle = $review ? 'Редактировать отзыв' : 'Добавить отзыв';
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
        <label class="block text-sm font-medium text-slate-700 mb-1">Имя автора *</label>
        <input type="text" name="author_name" required value="<?= e($review['author_name'] ?? $_POST['author_name'] ?? '') ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Должность</label>
        <input type="text" name="author_position" value="<?= e($review['author_position'] ?? $_POST['author_position'] ?? '') ?>" 
               class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Текст отзыва *</label>
        <textarea name="text" required rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= e($review['text'] ?? $_POST['text'] ?? '') ?></textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Рейтинг (1-5)</label>
        <select name="rating" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>" <?= ($review['rating'] ?? 5) == $i ? 'selected' : '' ?>><?= $i ?> звёзд</option>
            <?php endfor; ?>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Фото автора</label>
        <?php if (!empty($review['image'])): ?>
        <div class="mb-2"><img src="<?= BASE_URL ?>/images/uploads/<?= e($review['image']) ?>" alt="" class="w-24 h-24 object-cover rounded-lg"></div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
    </div>
    <div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_visible" value="1" <?= ($review['is_visible'] ?? 1) ? 'checked' : '' ?> class="rounded border-slate-300">
            <span class="text-slate-700">Показывать на сайте</span>
        </label>
    </div>
    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
        <?= $review ? 'Сохранить' : 'Добавить' ?>
    </button>
</form>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
