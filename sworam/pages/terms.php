<?php
// pages/terms.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$page = getPage('terms');
$pageTitle = 'Terms of Use | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Terms of Use</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Terms</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="sw-card p-4 p-lg-5">
                    <div class="rich-content"><?= $page['content'] ?? '<p>Terms of Use coming soon.</p>' ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
