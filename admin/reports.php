<?php
/**
 * Отчёты — только для директора и администратора
 */
require_once 'auth_check.php';
if (isManager()) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Отчёты';

$conn = getDBConnection();
$hasStatus = $conn->query("SHOW COLUMNS FROM contact_requests LIKE 'status'")->num_rows > 0;

// Период
$period = $_GET['period'] ?? 'month';
$dateFrom = match($period) {
    'week' => date('Y-m-d', strtotime('-7 days')),
    'month' => date('Y-m-d', strtotime('-1 month')),
    'quarter' => date('Y-m-d', strtotime('-3 months')),
    'year' => date('Y-m-d', strtotime('-1 year')),
    default => date('Y-m-d', strtotime('-1 month'))
};

// Заявки за период
$requestsTotal = $conn->query("SELECT COUNT(*) FROM contact_requests WHERE created_at >= '$dateFrom'")->fetch_row()[0];
$requestsAccepted = $hasStatus ? $conn->query("SELECT COUNT(*) FROM contact_requests WHERE created_at >= '$dateFrom' AND status = 'accepted'")->fetch_row()[0] : 0;
$requestsNew = $requestsTotal - $requestsAccepted;

// Заявки по типам
$requestsByType = $conn->query("
    SELECT type, COUNT(*) as cnt 
    FROM contact_requests 
    WHERE created_at >= '$dateFrom' 
    GROUP BY type
")->fetch_all(MYSQLI_ASSOC);

// Товары по категориям
$productsByCategory = $conn->query("
    SELECT c.name, COUNT(p.id) as cnt 
    FROM categories c 
    LEFT JOIN products p ON p.category_id = c.id 
    GROUP BY c.id, c.name 
    ORDER BY cnt DESC
")->fetch_all(MYSQLI_ASSOC);

// Популярные товары
$popularProducts = $conn->query("
    SELECT p.name, c.name as category_name, p.price 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_popular = 1 
    ORDER BY p.sort_order
")->fetch_all(MYSQLI_ASSOC);

// Общая статистика
$totals = [
    'categories' => $conn->query("SELECT COUNT(*) FROM categories")->fetch_row()[0],
    'products' => $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0],
    'reviews' => $conn->query("SELECT COUNT(*) FROM reviews")->fetch_row()[0],
    'gallery' => $conn->query("SELECT COUNT(*) FROM gallery")->fetch_row()[0],
    'requests_all' => $conn->query("SELECT COUNT(*) FROM contact_requests")->fetch_row()[0],
];

$periodLabels = [
    'week' => 'За 7 дней',
    'month' => 'За месяц',
    'quarter' => 'За квартал',
    'year' => 'За год',
];

include __DIR__ . '/includes/layout_start.php';
?>

<div class="flex justify-between items-center mb-6 flex-wrap gap-4">
    <h2 class="text-lg font-medium text-slate-600">Аналитика и статистика</h2>
    <div class="flex gap-2">
        <?php foreach ($periodLabels as $p => $label): ?>
        <a href="?period=<?= $p ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?= $period === $p ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
            <?= e($label) ?>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Общая статистика -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Общая статистика</h2>
        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-slate-50 rounded-lg">
                <p class="text-slate-500 text-sm">Категорий</p>
                <p class="text-2xl font-bold text-slate-800"><?= $totals['categories'] ?></p>
            </div>
            <div class="p-4 bg-slate-50 rounded-lg">
                <p class="text-slate-500 text-sm">Товаров</p>
                <p class="text-2xl font-bold text-slate-800"><?= $totals['products'] ?></p>
            </div>
            <div class="p-4 bg-slate-50 rounded-lg">
                <p class="text-slate-500 text-sm">Отзывов</p>
                <p class="text-2xl font-bold text-slate-800"><?= $totals['reviews'] ?></p>
            </div>
            <div class="p-4 bg-slate-50 rounded-lg">
                <p class="text-slate-500 text-sm">В галерее</p>
                <p class="text-2xl font-bold text-slate-800"><?= $totals['gallery'] ?></p>
            </div>
            <div class="p-4 bg-slate-50 rounded-lg col-span-2">
                <p class="text-slate-500 text-sm">Всего заявок</p>
                <p class="text-2xl font-bold text-slate-800"><?= $totals['requests_all'] ?></p>
            </div>
        </div>
    </div>

    <!-- Заявки за период -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Заявки <?= e($periodLabels[$period] ?? '') ?></h2>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                <span class="text-slate-700">Всего заявок</span>
                <span class="text-xl font-bold text-slate-800"><?= $requestsTotal ?></span>
            </div>
            <?php if ($hasStatus): ?>
            <div class="flex justify-between items-center p-4 bg-amber-50 rounded-lg">
                <span class="text-slate-700">Новые</span>
                <span class="text-xl font-bold text-amber-700"><?= $requestsNew ?></span>
            </div>
            <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                <span class="text-slate-700">Принятые</span>
                <span class="text-xl font-bold text-green-700"><?= $requestsAccepted ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Заявки по типам -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Заявки по типам</h2>
        <?php if (empty($requestsByType)): ?>
        <p class="text-slate-500">Нет данных за выбранный период</p>
        <?php else: ?>
        <table class="w-full">
            <?php foreach ($requestsByType as $r): ?>
            <tr class="border-t border-slate-100">
                <td class="py-2 text-slate-700"><?= e($r['type'] === 'request' ? 'Заявка' : ($r['type'] ?: 'Контакты')) ?></td>
                <td class="py-2 text-right font-semibold text-slate-800"><?= $r['cnt'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>

    <!-- Товары по категориям -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Товары по категориям</h2>
        <table class="w-full">
            <?php foreach ($productsByCategory as $p): ?>
            <tr class="border-t border-slate-100">
                <td class="py-2 text-slate-700"><?= e($p['name']) ?></td>
                <td class="py-2 text-right font-semibold text-slate-800"><?= $p['cnt'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Популярные товары -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 lg:col-span-2">
        <h2 class="font-semibold text-slate-800 mb-4">Популярные товары на главной</h2>
        <?php if (empty($popularProducts)): ?>
        <p class="text-slate-500">Нет популярных товаров</p>
        <?php else: ?>
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-slate-600">Товар</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-slate-600">Категория</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-slate-600">Цена</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($popularProducts as $p): ?>
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-2 text-slate-700"><?= e($p['name']) ?></td>
                    <td class="px-4 py-2 text-slate-600"><?= e($p['category_name']) ?></td>
                    <td class="px-4 py-2 text-right font-medium"><?= formatPrice($p['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
