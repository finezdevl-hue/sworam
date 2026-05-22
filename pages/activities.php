<?php
// pages/activities.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();
$stmt = $db->query("SELECT * FROM activities WHERE status=1 ORDER BY sort_order ASC");
$activities = $stmt->fetchAll();
$pageTitle = 'Activities | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Our Activities</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Activities</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <?php if ($activities): ?>
        <div class="row g-4">
            <?php foreach ($activities as $i => $a): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="sw-card h-100">
                    <div class="card-img-wrapper">
                        <?php if (!empty($a['image']) && file_exists('../' . $a['image'])): ?>
                            <img src="../<?= e($a['image']) ?>" alt="<?= e($a['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder activities"><i class="bi bi-stars"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw">
                        <h5 class="card-title-sw"><?= e($a['title']) ?></h5>
                        <div class="rich-content" style="font-size:.9rem"><?= $a['description'] ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:4rem">✨</div><p class="text-muted">Activities coming soon.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
