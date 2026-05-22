<?php
// pages/members.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();
$stmt = $db->query("SELECT * FROM members WHERE status=1 ORDER BY sort_order ASC");
$members = $stmt->fetchAll();
$pageTitle = 'Members | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Our Members</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Members</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <?php if ($members): ?>
        <div class="row g-4">
            <?php foreach ($members as $i => $member): ?>
            <div class="col-lg-3 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
                <div class="sw-card member-card p-4 h-100">
                    <?php 
                    $photoSrc = '';
                    $showPhoto = false;
                    if (!empty($member['photo'])) {
                        $isHttp = strpos($member['photo'], 'http') === 0;
                        $photoSrc = $isHttp ? $member['photo'] : '../' . $member['photo'];
                        $showPhoto = $isHttp || file_exists('../' . $member['photo']);
                    }
                    if ($showPhoto): 
                    ?>
                        <img src="<?= e($photoSrc) ?>" class="member-avatar" alt="<?= e($member['name']) ?>">
                    <?php else: ?>
                        <div class="member-avatar-placeholder"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h6 class="member-name"><?= e($member['name']) ?></h6>
                    <div class="member-designation"><?= e($member['designation']) ?></div>
                    <?php if ($member['short_bio']): ?><p class="member-bio"><?= e($member['short_bio']) ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:4rem">👥</div><p class="text-muted">Member profiles coming soon.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
