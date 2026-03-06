<?php
/**
 * Подвал сайта (Footer)
 */
if (!function_exists('t')) require_once __DIR__ . '/../includes/functions.php';
?>
    <!-- Footer -->
    <footer class="bg-navy-dark text-white mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- О компании -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-gold rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-navy text-xl"></i>
                        </div>
                        <span class="font-bold text-xl"><?= e(SITE_NAME) ?></span>
                    </div>
                    <p class="text-gray-300 text-sm"><?= e(t('footer_about')) ?></p>
                </div>

                <!-- Меню -->
                <div>
                    <h4 class="font-semibold mb-4 text-gold"><?= e(t('nav_navigation')) ?></h4>
                    <ul class="space-y-2">
                        <li><a href="<?= BASE_URL ?>/" class="hover:text-gold transition"><?= e(t('nav_home')) ?></a></li>
                        <li><a href="<?= BASE_URL ?>/catalog.php" class="hover:text-gold transition"><?= e(t('nav_catalog')) ?></a></li>
                        <li><a href="<?= BASE_URL ?>/#categories" class="hover:text-gold transition"><?= e(t('nav_categories')) ?></a></li>
                        <li><a href="<?= BASE_URL ?>/#gallery" class="hover:text-gold transition"><?= e(t('nav_gallery')) ?></a></li>
                        <li><a href="<?= BASE_URL ?>/contact.php" class="hover:text-gold transition"><?= e(t('nav_contacts')) ?></a></li>
                    </ul>
                </div>

                <!-- Контакты -->
                <div>
                    <h4 class="font-semibold mb-4 text-gold"><?= e(t('section_contacts')) ?></h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><i class="fas fa-map-marker-alt text-gold mr-2"></i><?= e(ADDRESS) ?></li>
                        <li><a href="tel:<?= e(PHONE_RAW) ?>" class="hover:text-gold"><i class="fas fa-phone text-gold mr-2"></i><?= e(PHONE) ?></a></li>
                        <li><a href="mailto:<?= e(EMAIL) ?>" class="hover:text-gold"><i class="fas fa-envelope text-gold mr-2"></i><?= e(EMAIL) ?></a></li>
                    </ul>
                    <div class="flex gap-3 mt-4">
                        <a href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" class="text-2xl hover:text-gold transition"><i class="fab fa-whatsapp"></i></a>
                        <a href="<?= e(TELEGRAM) ?>" target="_blank" class="text-2xl hover:text-gold transition"><i class="fab fa-telegram"></i></a>
                        <a href="<?= e(INSTAGRAM) ?>" target="_blank" class="text-2xl hover:text-gold transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-600 mt-8 pt-8 text-center text-gray-400 text-sm">
                &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. <?= e(t('footer_rights')) ?>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
