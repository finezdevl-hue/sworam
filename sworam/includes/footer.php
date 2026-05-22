<?php
// includes/footer.php
$settings = $settings ?? getSettings();
?>
<footer class="site-footer mt-5">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <!-- Brand -->
                <div class="col-lg-4">
                    <div class="footer-brand mb-3">
                        <h4 class="text-white fw-bold"><?= e($settings['site_name'] ?? 'SWORAM') ?></h4>
                        <p class="footer-tagline"><?= e($settings['site_tagline'] ?? '') ?></p>
                    </div>
                    <p class="footer-about">Uniting Malayali families in the Pacific Northwest through culture, community, and celebration.</p>
                    <div class="social-icons mt-3">
                        <?php if (!empty($settings['social_facebook'])): ?>
                        <a href="<?= e($settings['social_facebook']) ?>" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_instagram'])): ?>
                        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_youtube'])): ?>
                        <a href="<?= e($settings['social_youtube']) ?>" target="_blank" title="YouTube"><i class="bi bi-youtube"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_whatsapp'])): ?>
                        <a href="<?= e($settings['social_whatsapp']) ?>" target="_blank" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Quick Links -->
                <div class="col-lg-2 col-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="<?= $basePath ?? '' ?>index.php">Home</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/about.php">About</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/events.php">Events</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/news.php">News</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/activities.php">Activities</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/members.php">Members</a></li>
                    </ul>
                </div>
                <!-- More Links -->
                <div class="col-lg-2 col-6">
                    <h6 class="footer-heading">Explore</h6>
                    <ul class="footer-links">
                        <li><a href="<?= $basePath ?? '' ?>pages/gallery.php">Gallery</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/shop.php">Shop</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/contact.php">Contact</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/privacy.php">Privacy Statement</a></li>
                        <li><a href="<?= $basePath ?? '' ?>pages/terms.php">Terms of Use</a></li>
                    </ul>
                </div>
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <h6 class="footer-heading">Contact Us</h6>
                    <ul class="footer-contact">
                        <?php if (!empty($settings['contact_address'])): ?>
                        <li><i class="bi bi-geo-alt-fill"></i> <?= e($settings['contact_address']) ?></li>
                        <?php endif; ?>
                        <?php if (!empty($settings['contact_phone'])): ?>
                        <li><i class="bi bi-telephone-fill"></i> <a href="tel:<?= e($settings['contact_phone']) ?>"><?= e($settings['contact_phone']) ?></a></li>
                        <?php endif; ?>
                        <?php if (!empty($settings['contact_email'])): ?>
                        <li><i class="bi bi-envelope-fill"></i> <a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0"><?= e($settings['footer_text'] ?? '© 2025 SWORAM. All Rights Reserved.') ?></p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <a href="<?= $basePath ?? '' ?>pages/privacy.php">Privacy Statement</a>
                    <span class="mx-2">|</span>
                    <a href="<?= $basePath ?? '' ?>pages/terms.php">Terms of Use</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" title="Back to top">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- GLightbox -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<!-- Custom JS -->
<script src="<?= $basePath ?? '' ?>assets/js/main.js"></script>
</body>
</html>
