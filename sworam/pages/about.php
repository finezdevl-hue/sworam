<?php
// pages/about.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

$about = getPage('about');
$mission = getPage('mission');
$history = getPage('history');

// Committee members
$membersStmt = $db->query("SELECT * FROM members WHERE status=1 ORDER BY sort_order ASC");
$members = $membersStmt->fetchAll();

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
                <div style="background:linear-gradient(135deg,#e8f5ee,#e8f0fb);border-radius:var(--radius);height:350px;display:flex;align-items:center;justify-content:center;font-size:6rem;">🌴</div>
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
                    <div style="font-size:2.5rem;margin-bottom:1rem">🎯</div>
                    <div class="rich-content">
                        <?= $mission['content'] ?? '<h3>Mission</h3><p>To foster unity and cultural preservation.</p>' ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="sw-card p-4 h-100">
                    <div style="font-size:2.5rem;margin-bottom:1rem">🌟</div>
                    <div class="rich-content">
                        <?= $history['content'] ?? '<h3>Our History</h3><p>Founded by passionate Malayali families.</p>' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Committee -->
        <?php if ($members): ?>
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Leadership</div>
            <h2 class="section-title">Our Committee</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($members as $i => $member): ?>
            <div class="col-lg-3 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
                <div class="sw-card member-card p-4 h-100">
                    <?php if (!empty($member['photo']) && file_exists('../' . $member['photo'])): ?>
                        <img src="../<?= e($member['photo']) ?>" class="member-avatar" alt="<?= e($member['name']) ?>">
                    <?php else: ?>
                        <div class="member-avatar-placeholder"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h6 class="member-name"><?= e($member['name']) ?></h6>
                    <div class="member-designation"><?= e($member['designation']) ?></div>
                    <?php if ($member['short_bio']): ?>
                        <p class="member-bio"><?= e($member['short_bio']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
