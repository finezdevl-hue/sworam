<?php
// pages/about.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

$about = getPage('about');
$mission = getPage('mission');
$history = getPage('history');



$pageTitle = 'About SWORAM | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">About SWORAM</h1>
        <nav aria-label="breadcrumb" class="page-hero-breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= $basePath ?>index.php">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
    </div>
</section>

<!-- About Content -->
<section class="py-section">
    <div class="container">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-label">Who We Are</div>
                <div class="rich-content">
                    <?= $about['content'] ?? '<p>About content coming soon.</p>' ?>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <?php if (!empty($settings['about_image'])): ?>
                <div style="background:url('<?= $basePath . e($settings['about_image']) ?>') center/cover;border-radius:var(--radius);height:350px;"></div>
                <?php else: ?>
                <div style="background:linear-gradient(135deg,#e8f5ee,#e8f0fb);border-radius:var(--radius);height:350px;display:flex;align-items:center;justify-content:center;color:rgba(0,0,0,0.1);"><i class="bi bi-image" style="font-size:4rem"></i></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="row g-4 mb-5">
            <div class="col-12 text-center mb-3" data-aos="fade-up">
                <div class="section-label">Purpose</div>
                <h2 class="section-title">Mission &amp; Vision</h2>
                <div class="section-divider"></div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="sw-card p-4 h-100">
                    <div class="rich-content">
                        <?= $mission['content'] ?? '<h3>Mission</h3><p>To foster unity and cultural preservation.</p>' ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="sw-card p-4 h-100">
                    <div class="rich-content">
                        <?= $history['content'] ?? '<h3>Our History</h3><p>Founded by passionate Malayali families.</p>' ?>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
