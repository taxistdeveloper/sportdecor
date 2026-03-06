<?php
/**
 * Страница товара
 * Single product page
 */

require_once __DIR__ . '/config/settings.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: ' . BASE_URL . '/catalog.php');
    exit;
}

$conn = getDBConnection();
require_once __DIR__ . '/config/check_db.php';
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.slug = ?
");
$stmt->bind_param('s', $slug);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: ' . BASE_URL . '/catalog.php');
    exit;
}

// Похожие товары (из той же категории)
$stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$stmt->bind_param('ii', $product['category_id'], $product['id']);
$stmt->execute();
$relatedProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = e($product['name']) . ' - ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- Хлебные крошки -->
    <nav class="text-sm text-gray-500 mb-6">
        <a href="<?= BASE_URL ?>/" class="hover:text-gold"><?= e(t('nav_home')) ?></a>
        <span class="mx-2">/</span>
        <a href="<?= BASE_URL ?>/catalog.php" class="hover:text-gold"><?= e(t('nav_catalog')) ?></a>
        <span class="mx-2">/</span>
        <a href="<?= BASE_URL ?>/catalog.php?category=<?= e($product['category_slug']) ?>" class="hover:text-gold"><?= e($product['category_name']) ?></a>
        <span class="mx-2">/</span>
        <span class="text-navy"><?= e($product['name']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Изображение -->
        <div class="bg-gray-100 rounded-xl overflow-hidden aspect-square">
            <?php if (!empty($product['image'])): ?>
            <img src="<?= getImageUrl($product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-cover">
            <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-image text-8xl text-gray-300"></i>
            </div>
            <?php endif; ?>
        </div>

        <!-- Информация -->
        <div>
            <span class="text-sm text-gold font-medium"><?= e($product['category_name']) ?></span>
            <h1 class="text-3xl font-bold text-navy mt-2"><?= e($product['name']) ?></h1>
            <p class="text-3xl font-bold text-gold mt-4"><?= formatPrice($product['price']) ?></p>
            
            <?php if (!empty($product['description'])): ?>
            <div class="mt-6 text-gray-600">
                <h3 class="font-semibold text-navy mb-2"><?= e(t('product_description')) ?></h3>
                <p><?= nl2br(e($product['description'])) ?></p>
            </div>
            <?php endif; ?>

            <div class="mt-8 flex flex-wrap gap-4">
                <?php
                    $productUrl = BASE_URL . '/product.php?slug=' . $product['slug'];
                    $waMessage = t('wa_hello') . " {$product['name']}\n" . t('wa_price') . " " . formatPrice($product['price']) . "\n" . t('wa_link') . " {$productUrl}";
                ?>
                <a href="https://wa.me/<?= e(WHATSAPP) ?>?text=<?= urlencode($waMessage) ?>" 
                   target="_blank" class="btn btn-primary inline-flex items-center gap-2">
                    <i class="fab fa-whatsapp text-xl"></i> <?= e(t('btn_order_whatsapp')) ?>
                </a>
                <a href="tel:<?= e(PHONE_RAW) ?>" class="btn btn-outline inline-flex items-center gap-2">
                    <i class="fas fa-phone"></i> <?= e(t('btn_call')) ?>
                </a>
                <a href="<?= BASE_URL ?>/contact.php?product=<?= urlencode($product['name']) ?>" class="btn btn-outline inline-flex items-center gap-2">
                    <i class="fas fa-envelope"></i> <?= e(t('btn_leave_request')) ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Похожие товары -->
    <?php if (!empty($relatedProducts)): ?>
    <section class="mt-16">
        <h2 class="text-2xl font-bold text-navy mb-6"><?= e(t('product_similar')) ?></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($relatedProducts as $p): ?>
            <a href="<?= BASE_URL ?>/product.php?slug=<?= e($p['slug']) ?>" class="block bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="aspect-square bg-gray-100 overflow-hidden">
                    <?php if (!empty($p['image'])): ?>
                    <img src="<?= getImageUrl($p['image']) ?>" alt="<?= e($p['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-image text-4xl text-gray-300"></i></div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-navy group-hover:text-gold"><?= e($p['name']) ?></h3>
                    <p class="text-gold font-bold mt-1"><?= formatPrice($p['price']) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
