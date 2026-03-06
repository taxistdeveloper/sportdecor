<?php
/**
 * Каталог товаров
 * Catalog page with filters and search
 */

require_once __DIR__ . '/config/settings.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
require_once __DIR__ . '/config/check_db.php';

// Параметры фильтрации
$categorySlug = $_GET['category'] ?? '';
$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'name_asc';

// Получение категорий для фильтра
$categories = $conn->query("SELECT * FROM categories ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

// Построение запроса
$where = ['1=1'];
$params = [];
$types = '';

if ($categorySlug) {
    $where[] = 'c.slug = ?';
    $params[] = $categorySlug;
    $types .= 's';
}

if ($search) {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $searchTerm = '%' . $search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'ss';
}

$orderBy = match($sort) {
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name_desc' => 'p.name DESC',
    default => 'p.name ASC'
};

$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE " . implode(' AND ', $where) . " 
        ORDER BY $orderBy";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $products = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = t('catalog_title') . ' - ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-navy mb-8"><?= e(t('catalog_title')) ?></h1>

    <!-- Фильтры и поиск -->
    <div class="bg-gray-50 rounded-xl p-6 mb-8">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <!-- Поиск -->
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('catalog_search')) ?></label>
                <div class="relative">
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="<?= e(t('catalog_search_placeholder')) ?>" 
                           class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Категория -->
            <div class="md:w-48">
                <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('catalog_category')) ?></label>
                <select name="category" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold">
                    <option value=""><?= e(t('catalog_all_categories')) ?></option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat['slug']) ?>" <?= $categorySlug === $cat['slug'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Сортировка -->
            <div class="md:w-48">
                <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('catalog_sort')) ?></label>
                <select name="sort" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold">
                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>><?= e(t('catalog_sort_name_asc')) ?></option>
                    <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>><?= e(t('catalog_sort_name_desc')) ?></option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>><?= e(t('catalog_sort_price_asc')) ?></option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>><?= e(t('catalog_sort_price_desc')) ?></option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter mr-2"></i> <?= e(t('btn_apply')) ?>
                </button>
                <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-outline"><?= e(t('btn_reset')) ?></a>
            </div>
        </form>
    </div>

    <!-- Результаты -->
    <?php if (empty($products)): ?>
    <div class="text-center py-16 bg-gray-50 rounded-xl">
        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
        <p class="text-xl text-gray-600"><?= e(t('catalog_not_found')) ?></p>
        <p class="text-gray-500 mt-2"><?= e(t('catalog_not_found_hint')) ?></p>
        <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-primary mt-4"><?= e(t('btn_reset_filters')) ?></a>
    </div>
    <?php else: ?>
    <p class="text-gray-600 mb-6"><?= e(t('catalog_found')) ?> <?= count($products) ?></p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
            <a href="<?= BASE_URL ?>/product.php?slug=<?= e($product['slug']) ?>" class="block">
                <div class="aspect-square bg-gray-100 overflow-hidden">
                    <?php if (!empty($product['image'])): ?>
                    <img src="<?= getImageUrl($product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-5xl text-gray-300"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <span class="text-xs text-gray-500"><?= e($product['category_name']) ?></span>
                    <h3 class="font-semibold text-navy group-hover:text-gold transition"><?= e($product['name']) ?></h3>
                    <p class="text-gold font-bold mt-2"><?= formatPrice($product['price']) ?></p>
                    <span class="inline-flex items-center gap-2 mt-3 text-sm text-navy font-medium">
                        <?= e(t('btn_order')) ?> <i class="fas fa-shopping-cart"></i>
                    </span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
