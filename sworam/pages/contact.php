<?php
// pages/contact.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name) $errors[] = 'Name is required.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (!$message) $errors[] = 'Message is required.';

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        $success = true;
    }
}

$pageTitle = 'Contact | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Contact Us</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Contact</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="section-label">Get In Touch</div>
                <h2 class="section-title" style="font-size:1.8rem">We'd Love to Hear From You</h2>
                <div class="section-divider left"></div>
                <p class="text-muted mb-4">Have questions about SWORAM? Want to join our community? Reach out to us!</p>

                <?php if (!empty($settings['contact_address'])): ?>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <strong>Address</strong>
                        <div class="text-muted small"><?= e($settings['contact_address']) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($settings['contact_phone'])): ?>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <strong>Phone</strong>
                        <div class="text-muted small"><a href="tel:<?= e($settings['contact_phone']) ?>"><?= e($settings['contact_phone']) ?></a></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($settings['contact_email'])): ?>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <strong>Email</strong>
                        <div class="text-muted small"><a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a></div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Social Links -->
                <div class="mt-4">
                    <strong class="d-block mb-2">Follow Us</strong>
                    <div class="d-flex gap-2">
                        <?php if (!empty($settings['social_facebook'])): ?>
                        <a href="<?= e($settings['social_facebook']) ?>" target="_blank" class="contact-icon" style="text-decoration:none;color:var(--sw-primary);transition:all .3s"><i class="bi bi-facebook"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_instagram'])): ?>
                        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" class="contact-icon" style="text-decoration:none;color:var(--sw-primary);transition:all .3s"><i class="bi bi-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_youtube'])): ?>
                        <a href="<?= e($settings['social_youtube']) ?>" target="_blank" class="contact-icon" style="text-decoration:none;color:var(--sw-primary);transition:all .3s"><i class="bi bi-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="contact-form-wrapper">
                    <?php if ($success): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle me-2"></i> Thank you! Your message has been sent. We'll get back to you soon.
                    </div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                    <div class="alert alert-danger rounded-3">
                        <?php foreach ($errors as $err): ?><div><i class="bi bi-exclamation-circle me-1"></i><?= e($err) ?></div><?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-500">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-sw" placeholder="John Doe" value="<?= isset($_POST['name']) ? e($_POST['name']) : '' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control form-control-sw" placeholder="you@example.com" value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Phone Number</label>
                                <input type="tel" name="phone" class="form-control form-control-sw" placeholder="+1 (xxx) xxx-xxxx" value="<?= isset($_POST['phone']) ? e($_POST['phone']) : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Subject</label>
                                <input type="text" name="subject" class="form-control form-control-sw" placeholder="How can we help?" value="<?= isset($_POST['subject']) ? e($_POST['subject']) : '' ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-500">Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control form-control-sw" rows="6" placeholder="Write your message here..." required><?= isset($_POST['message']) ? e($_POST['message']) : '' ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-sw-primary px-4 py-2" style="font-size:1rem">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map -->
        <?php if (!empty($settings['map_embed'])): ?>
        <div class="mt-5 map-wrapper" data-aos="fade-up">
            <?= $settings['map_embed'] ?>
        </div>
        <?php else: ?>
        <div class="mt-5 p-4 text-center bg-light-sw rounded-3" style="border-radius:var(--radius)!important">
            <i class="bi bi-map" style="font-size:3rem;color:var(--sw-primary)"></i>
            <p class="text-muted mt-2">Map embed will appear here once configured in Site Settings.</p>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
