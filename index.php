<?php

/**
 * Главная страница
 * Home page
 */

require_once __DIR__ . '/config/settings.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
require_once __DIR__ . '/config/check_db.php';

// Получение категорий
$categories = $conn->query("SELECT * FROM categories ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

// Популярные товары (если нет - показываем любые)
$popularProducts = $conn->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_popular = 1 
    ORDER BY p.sort_order 
    LIMIT 8
")->fetch_all(MYSQLI_ASSOC);
if (empty($popularProducts)) {
    $popularProducts = $conn->query("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.id 
        LIMIT 8
    ")->fetch_all(MYSQLI_ASSOC);
}

// Отзывы
$reviews = $conn->query("SELECT * FROM reviews WHERE is_visible = 1 ORDER BY id DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

// Галерея
$gallery = $conn->query("SELECT * FROM gallery ORDER BY sort_order LIMIT 8")->fetch_all(MYSQLI_ASSOC);
// Если галерея пуста - используем изображения товаров
if (empty($gallery) && !empty($popularProducts)) {
    $gallery = array_map(function ($p) {
        return ['image' => $p['image'], 'title' => $p['name']];
    }, array_slice($popularProducts, 0, 8));
}

$pageTitle = SITE_NAME . ' - ' . t('site_title');
include __DIR__ . '/includes/header.php';
?>

<!-- Hero секция -->
<section class="relative bg-navy text-white overflow-hidden min-h-[90vh] flex items-center">
    <!-- Фоновые эффекты -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-gold/20 via-transparent to-gold/5"></div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-gold/10 to-transparent"></div>
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M30 0L30 60M0 30L60 30\' stroke=\'%23D4AF37\' stroke-width=\'0.5\' fill=\'none\'/%3E%3C/svg%3E');"></div>
    </div>
    <!-- Декоративные элементы -->
    <div class="absolute top-20 right-[15%] w-32 h-32 rounded-full bg-gold/10 blur-3xl"></div>
    <div class="absolute bottom-32 left-[10%] w-48 h-48 rounded-full bg-gold/5 blur-3xl"></div>
    <div class="absolute top-1/2 right-0 w-64 h-64 border border-gold/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>

    <div class="container mx-auto px-4 py-16 md:py-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gold/20 text-gold text-sm font-medium mb-6 border border-gold/30">
                    <i class="fas fa-award"></i> <?= e(t('hero_badge')) ?>
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-6 leading-[1.1] tracking-tight">
                    <?= e(t('hero_title')) ?>
                </h1>
                <div class="w-20 h-1 bg-gradient-to-r from-gold to-gold/50 rounded-full mb-6"></div>
                <p class="text-lg md:text-xl text-gray-300 mb-8 leading-relaxed">
                    <?= e(t('hero_desc')) ?>
                </p>
                <div class="flex flex-wrap gap-4 mb-8">
                    <span class="flex items-center gap-2 text-gray-400 text-sm"><i class="fas fa-check text-gold"></i> <?= e(t('hero_cups')) ?></span>
                    <span class="flex items-center gap-2 text-gray-400 text-sm"><i class="fas fa-check text-gold"></i> <?= e(t('hero_medals')) ?></span>
                    <span class="flex items-center gap-2 text-gray-400 text-sm"><i class="fas fa-check text-gold"></i> <?= e(t('hero_figurines')) ?></span>
                    <span class="flex items-center gap-2 text-gray-400 text-sm"><i class="fas fa-check text-gold"></i> <?= e(t('hero_diplomas')) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/catalog.php" class="group inline-flex items-center gap-3 bg-gold hover:bg-gold-dark text-navy font-semibold px-8 py-4 rounded-xl transition-all duration-300 shadow-lg shadow-gold/20 hover:shadow-gold/30 hover:scale-[1.02] active:scale-[0.98]">
                    <i class="fas fa-th-large text-lg group-hover:rotate-12 transition-transform"></i>
                    <?= e(t('btn_view_catalog')) ?>
                </a>
            </div>
            <div class="relative lg:pl-8">
                <?php
                $heroImage = !empty($popularProducts[0]['image']) ? getImageUrl($popularProducts[0]['image']) : BASE_URL . '/images/placeholder.svg';
                ?>
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-br from-gold/30 to-gold/5 rounded-3xl blur-2xl opacity-60 group-hover:opacity-80 transition-opacity"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl ring-2 ring-gold/40 ring-offset-4 ring-offset-navy">
                        <img src="<?= $heroImage ?>" alt="<?= e(t('hero_alt')) ?>" class="w-full aspect-[4/3] object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-gold/90 rounded-2xl flex items-center justify-center shadow-xl">
                        <i class="fas fa-trophy text-4xl text-navy"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Декоративная волна -->
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
        <svg viewBox="0 0 1440 120" fill="white" class="w-full drop-shadow-lg">
            <path d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,58.7C960,64,1056,64,1152,58.7C1248,53,1344,43,1392,37.3L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
        </svg>
    </div>
</section>

<!-- Категории товаров -->
<section id="categories" class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_categories')) ?></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>/catalog.php?category=<?= e($cat['slug']) ?>" class="group block bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="aspect-[4/3] bg-gray-200 overflow-hidden">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?= getImageUrl($cat['image'], 'categories') ?>" alt="<?= e($cat['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-navy to-navy-dark">
                                <i class="fas fa-trophy text-6xl text-gold opacity-50"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-navy group-hover:text-gold transition"><?= e($cat['name']) ?></h3>
                        <span class="inline-flex items-center gap-2 mt-2 text-gold font-medium">
                            <?= e(t('link_more')) ?> <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Популярные товары -->
<section class="py-16 md:py-24">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_popular')) ?></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($popularProducts as $product): ?>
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
        <div class="text-center mt-10">
            <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-primary"><?= e(t('btn_full_catalog')) ?></a>
        </div>
    </div>
</section>

<!-- Индивидуальное изготовление -->
<section class="py-16 md:py-24 bg-navy text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4"><?= e(t('section_custom')) ?></h2>
        <p class="text-xl text-gray-200 mb-8 max-w-2xl mx-auto">
            <?= e(t('section_custom_desc')) ?>
        </p>
        <a href="<?= BASE_URL ?>/contact.php?type=request" class="inline-flex items-center gap-2 bg-gold hover:bg-gold-dark text-navy font-semibold px-8 py-4 rounded-lg transition">
            <i class="fas fa-paper-plane"></i> <?= e(t('btn_leave_request')) ?>
        </a>
    </div>
</section>

<!-- Почему выбирают нас -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_why_us')) ?></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-gold/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-boxes-stacked text-2xl text-gold"></i>
                </div>
                <h3 class="font-semibold text-navy mb-2"><?= e(t('why_assortment')) ?></h3>
                <p class="text-gray-600 text-sm"><?= e(t('why_assortment_desc')) ?></p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gold/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-industry text-2xl text-gold"></i>
                </div>
                <h3 class="font-semibold text-navy mb-2"><?= e(t('why_production')) ?></h3>
                <p class="text-gray-600 text-sm"><?= e(t('why_production_desc')) ?></p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gold/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck text-2xl text-gold"></i>
                </div>
                <h3 class="font-semibold text-navy mb-2"><?= e(t('why_delivery')) ?></h3>
                <p class="text-gray-600 text-sm"><?= e(t('why_delivery_desc')) ?></p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gold/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-2xl text-gold"></i>
                </div>
                <h3 class="font-semibold text-navy mb-2"><?= e(t('why_speed')) ?></h3>
                <p class="text-gray-600 text-sm"><?= e(t('why_speed_desc')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Галерея работ -->
<section id="gallery" class="py-16 md:py-24">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_gallery')) ?></h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php
            $galleryItems = !empty($gallery) ? $gallery : $popularProducts;
            foreach (array_slice($galleryItems, 0, 8) as $item):
                $img = $item['image'] ?? 'placeholder.jpg';
                $title = $item['title'] ?? $item['name'] ?? '';
            ?>
                <div class="aspect-square rounded-lg overflow-hidden shadow-md hover:shadow-xl transition group">
                    <?php if (!empty($img) && $img !== 'placeholder.jpg'): ?>
                        <img src="<?= getImageUrl($img) ?>" alt="<?= e($title) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-navy to-navy-dark flex items-center justify-center">
                            <i class="fas fa-trophy text-4xl text-gold opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Отзывы клиентов -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_reviews')) ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($reviews as $review): ?>
                <div class="bg-white rounded-xl p-6 shadow-md">
                    <div class="flex gap-1 text-gold mb-3">
                        <?php for ($i = 0; $i < ($review['rating'] ?? 5); $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-600 mb-4"><?= e($review['text']) ?></p>
                    <div>
                        <p class="font-semibold text-navy"><?= e($review['author_name']) ?></p>
                        <?php if (!empty($review['author_position'])): ?>
                            <p class="text-sm text-gray-500"><?= e($review['author_position']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Контакты (превью) -->
<section class="py-16 md:py-24">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-navy text-center mb-12"><?= e(t('section_contacts')) ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="text-center p-4">
                <i class="fas fa-map-marker-alt text-3xl text-gold mb-2"></i>
                <p class="font-semibold text-navy"><?= e(t('contact_address')) ?></p>
                <p class="text-gray-600"><?= e(ADDRESS) ?></p>
            </div>
            <div class="text-center p-4">
                <i class="fas fa-phone text-3xl text-gold mb-2"></i>
                <p class="font-semibold text-navy"><?= e(t('contact_phone')) ?></p>
                <a href="tel:<?= e(PHONE_RAW) ?>" class="text-gray-600 hover:text-gold"><?= e(PHONE) ?></a>
            </div>
            <div class="text-center p-4">
                <i class="fab fa-whatsapp text-3xl text-gold mb-2"></i>
                <p class="font-semibold text-navy">WhatsApp</p>
                <a href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" class="text-gray-600 hover:text-gold"><?= e(t('btn_write')) ?></a>
            </div>
            <div class="text-center p-4">
                <i class="fas fa-envelope text-3xl text-gold mb-2"></i>
                <p class="font-semibold text-navy">Email</p>
                <a href="mailto:<?= e(EMAIL) ?>" class="text-gray-600 hover:text-gold"><?= e(EMAIL) ?></a>
            </div>
        </div>
        <div class="text-center">
            <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary"><?= e(t('btn_contact')) ?></a>
        </div>
    </div>
</section>
ttt
<?php include __DIR__ . '/includes/footer.php'; ?>