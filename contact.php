<?php
/**
 * Страница контактов
 * Contact page with form and map
 */

require_once __DIR__ . '/config/settings.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
$error = '';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    $type = $_POST['type'] ?? 'contact';

    if (empty($name) || empty($phone)) {
        $error = t('form_error_fill');
    } else {
        $conn = getDBConnection();
        require_once __DIR__ . '/config/check_db.php';
        $stmt = $conn->prepare("INSERT INTO contact_requests (name, phone, email, message, type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $name, $phone, $email, $msg, $type);
        
        if ($stmt->execute()) {
            $message = t('form_success');
        } else {
            $error = t('form_error');
        }
    }
}

$productName = $_GET['product'] ?? '';
$isRequest = isset($_GET['type']) && $_GET['type'] === 'request';

$pageTitle = t('contact_title') . ' - ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-navy mb-8"><?= e(t('contact_title')) ?></h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Контактная информация -->
        <div>
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gold/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-map-marker-alt text-gold text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-navy"><?= e(t('contact_address')) ?></h3>
                        <p class="text-gray-600"><?= e(ADDRESS) ?></p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gold/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-phone text-gold text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-navy"><?= e(t('contact_phone')) ?></h3>
                        <a href="tel:<?= e(PHONE_RAW) ?>" class="text-gray-600 hover:text-gold"><?= e(PHONE) ?></a>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gold/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fab fa-whatsapp text-gold text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-navy">WhatsApp</h3>
                        <a href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" class="text-gray-600 hover:text-gold"><?= e(t('btn_write_whatsapp')) ?></a>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gold/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-envelope text-gold text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-navy">Email</h3>
                        <a href="mailto:<?= e(EMAIL) ?>" class="text-gray-600 hover:text-gold"><?= e(EMAIL) ?></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Форма -->
        <div class="bg-gray-50 rounded-xl p-8">
            <h2 class="text-xl font-bold text-navy mb-6"><?= e($isRequest ? t('contact_form_request') : t('contact_form_title')) ?></h2>
            
            <?php if ($message): ?>
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="type" value="<?= $isRequest ? 'request' : 'contact' ?>">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('contact_name')) ?> *</label>
                        <input type="text" name="name" required 
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold"
                               value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('contact_phone_label')) ?> *</label>
                        <input type="tel" name="phone" required 
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold"
                               value="<?= e($_POST['phone'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('contact_email')) ?></label>
                        <input type="email" name="email" 
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold"
                               value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1"><?= e(t('contact_message')) ?></label>
                        <textarea name="message" rows="4" 
                                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gold focus:border-gold"
                                  placeholder="<?= $productName ? e(t('contact_interested')) . ' ' . e($productName) : e(t('contact_message_placeholder')) ?>"><?= e($_POST['message'] ?? ($productName ? t('contact_interested_product') . ' ' . $productName : '')) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-paper-plane mr-2"></i> <?= e(t('btn_send')) ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Карта -->
    <div class="mt-12 rounded-xl overflow-hidden shadow-lg h-96">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2906.0!2d76.9455!3d43.2383!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDPCsDE0JzE3LjkiTiA3NsKwNTYnNDMuOCJF!5e0!3m2!1sru!2skz!4v1234567890" 
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="<?= e(t('contact_map_title')) ?>"></iframe>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
