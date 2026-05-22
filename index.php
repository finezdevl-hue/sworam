<?php
// index.php - Home Page
require_once 'config/functions.php';
$settings = getSettings();
$db = getDB();

// Upcoming Events (latest 3)
$eventsStmt = $db->query("SELECT * FROM events WHERE status='upcoming' ORDER BY event_date ASC LIMIT 3");
$upcomingEvents = $eventsStmt->fetchAll();

// Latest News (3)
$newsStmt = $db->query("SELECT * FROM news WHERE status='published' ORDER BY publish_date DESC LIMIT 3");
$latestNews = $newsStmt->fetchAll();

// Activities (3)
$activitiesStmt = $db->query("SELECT * FROM activities WHERE status=1 ORDER BY sort_order ASC LIMIT 3");
$activities = $activitiesStmt->fetchAll();

// Gallery preview (6)
$galleryStmt = $db->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 6");
$galleryItems = $galleryStmt->fetchAll();

// Members (committee - 6)
$membersStmt = $db->query("SELECT * FROM members WHERE status=1 ORDER BY sort_order ASC LIMIT 6");
$members = $membersStmt->fetchAll();

$pageTitle = $settings['seo_title'] ?? 'SWORAM';
include 'includes/header.php';
?>

<!-- ===================== HERO ===================== -->
<?php 
$heroStyle = '';
if (!empty($settings['hero_image'])) {
    $heroStyle = ' style="background-image: linear-gradient(rgba(10,30,20,0.5), rgba(10,30,20,0.6)), url(\'' . e($settings['hero_image']) . '\'); background-size: cover; background-position: center;"';
}
?>
<section class="hero-section"<?= $heroStyle ?>>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 hero-content fade-in-up">
                <div class="hero-badge">&#127803; Kerala Cultural Community</div>
                <h1 class="hero-title">
                    <?= e($settings['hero_title'] ?? 'Celebrating Our') ?>
                    <span><?= e($settings['hero_title'] ? '' : 'Kerala Heritage') ?></span>
                </h1>
                <p class="hero-subtitle"><?= e($settings['hero_subtitle'] ?? 'Uniting the Malayali Community of Southwest Washington & Oregon') ?></p>
                <div class="hero-buttons">
                    <a href="pages/events.php" class="btn-hero-primary">
                        <i class="bi bi-calendar-event"></i>
                        <?= e($settings['hero_btn_text'] ?? 'Explore Events') ?>
                    </a>
                    <a href="pages/about.php" class="btn-hero-outline">Learn About Us</a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num count-up" data-target="500">500</div>
                        <div class="hero-stat-label">Members</div>
                    </div>
                    <div>
                        <div class="hero-stat-num count-up" data-target="15">15</div>
                        <div class="hero-stat-label">Years Active</div>
                    </div>
                    <div>
                        <div class="hero-stat-num count-up" data-target="50">50</div>
                        <div class="hero-stat-label">Events / Year</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 hero-visual d-none d-lg-block fade-in-up delay-2">
                <div class="hero-card-float">
                    <h4 class="text-white" style="font-family:var(--font-display)">Namaskaram!</h4>
                    <p style="color:rgba(255,255,255,.7);font-size:.9rem;margin:0">Welcome to SWORAM — where Malayali hearts meet in the Pacific Northwest.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== ABOUT PREVIEW ===================== -->
<section class="py-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-image-stack">
                    <?php if (!empty($settings['about_image'])): ?>
                    <div style="background:url('<?= e($settings['about_image']) ?>') center/cover;border-radius:var(--radius);height:380px;"></div>
                    <?php else: ?>
                    <div style="background:linear-gradient(135deg,#e8f5ee,#e8f0fb);border-radius:var(--radius);height:380px;display:flex;align-items:center;justify-content:center;font-size:5rem;">🌴</div>
                    <?php endif; ?>
                    <div class="about-accent-card">
                        <div class="about-accent-num">15+</div>
                        <div class="about-accent-text">Years of Community</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="section-label">Who We Are</div>
                <h2 class="section-title">The Heart of Kerala in the Pacific Northwest</h2>
                <div class="section-divider left"></div>
                <p class="text-muted mb-3">SWORAM brings together Malayali families across Southwest Washington and Oregon — preserving our culture, strengthening bonds, and creating a vibrant community away from home.</p>
                <ul class="check-list mb-4">
                    <li><i class="bi bi-check-circle-fill"></i> Cultural celebrations and festivals</li>
                    <li><i class="bi bi-check-circle-fill"></i> Community support and networking</li>
                    <li><i class="bi bi-check-circle-fill"></i> Youth programs and sports events</li>
                    <li><i class="bi bi-check-circle-fill"></i> Charitable initiatives and social service</li>
                </ul>
                <a href="pages/about.php" class="btn-sw-primary">
                    Read Our Story <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===================== UPCOMING EVENTS ===================== -->
<section class="py-section bg-light-sw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">What's Coming</div>
            <h2 class="section-title">Upcoming Events</h2>
            <div class="section-divider"></div>
            <p class="section-desc">Join us in celebrating our culture and community through exciting upcoming events.</p>
        </div>
        <?php if ($upcomingEvents): ?>
        <div class="row g-4">
            <?php foreach ($upcomingEvents as $i => $event): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="sw-card">
                    <div class="card-img-wrapper" style="position:relative">
                        <?php 
                        $thumbSrc = '';
                        $showThumb = false;
                        if (!empty($event['banner_image'])) {
                            $isHttp = strpos($event['banner_image'], 'http') === 0;
                            $thumbSrc = $event['banner_image'];
                            $showThumb = $isHttp || file_exists($event['banner_image']);
                        }
                        if (!$showThumb && preg_match('/<img[^>]+src="([^"]+)"[^>]*>/i', $event['description'], $matches)) {
                            $thumbSrc = $matches[1];
                            $showThumb = true;
                        }
                        if ($showThumb): 
                        ?>
                            <img src="<?= e($thumbSrc) ?>" alt="<?= e($event['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder events"><i class="bi bi-calendar-event"></i></div>
                        <?php endif; ?>
                        <?php if ($event['is_featured']): ?>
                            <span class="featured-badge">Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw">
                        <span class="card-date-badge"><i class="bi bi-calendar3 me-1"></i><?= $event['event_date'] ? date('M d, Y', strtotime($event['event_date'])) : 'Date TBD' ?></span>
                        <h5 class="card-title-sw"><?= e($event['title']) ?></h5>
                        <div class="event-meta">
                            <?php if ($event['event_time']): ?><span class="event-meta-item"><i class="bi bi-clock"></i><?= e($event['event_time']) ?></span><?php endif; ?>
                            <?php if ($event['venue']): ?><span class="event-meta-item"><i class="bi bi-geo-alt"></i><?= e($event['venue']) ?></span><?php endif; ?>
                        </div>
                        <p class="card-text-sw"><?= e($event['description']) ?></p>
                        <div class="mt-3 d-flex gap-2 flex-wrap">
                            <a href="pages/events.php" class="btn-sw-outline" style="font-size:.85rem;padding:.5rem 1rem">Details</a>
                            <?php if ($event['ticket_enabled'] && $event['ticket_url']): ?>
                            <a href="<?= e($event['ticket_url']) ?>" target="_blank" class="btn-sw-secondary" style="font-size:.85rem;padding:.5rem 1rem">
                                <i class="bi bi-ticket-perforated me-1"></i>Buy Tickets
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <div style="font-size:3rem;margin-bottom:1rem">📅</div>
            <p class="text-muted">No upcoming events yet. Check back soon!</p>
        </div>
        <?php endif; ?>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="pages/events.php" class="btn-sw-primary">View All Events <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===================== LATEST NEWS ===================== -->
<section class="py-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Stay Updated</div>
            <h2 class="section-title">Latest News</h2>
            <div class="section-divider"></div>
        </div>
        <?php if ($latestNews): ?>
        <div class="row g-4">
            <?php foreach ($latestNews as $i => $article): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="sw-card">
                    <div class="card-img-wrapper">
                        <?php 
                        $thumbSrc = '';
                        $showThumb = false;
                        if (!empty($article['featured_image'])) {
                            $isHttp = strpos($article['featured_image'], 'http') === 0;
                            $thumbSrc = $article['featured_image'];
                            $showThumb = $isHttp || file_exists($article['featured_image']);
                        }
                        if (!$showThumb && preg_match('/<img[^>]+src="([^"]+)"[^>]*>/i', $article['description'], $matches)) {
                            $thumbSrc = $matches[1];
                            $showThumb = true;
                        }
                        if ($showThumb): 
                        ?>
                            <img src="<?= e($thumbSrc) ?>" alt="<?= e($article['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder news"><i class="bi bi-newspaper"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw">
                        <span class="card-date-badge"><i class="bi bi-calendar3 me-1"></i><?= $article['publish_date'] ? date('M d, Y', strtotime($article['publish_date'])) : '' ?></span>
                        <h5 class="card-title-sw"><?= e($article['title']) ?></h5>
                        <p class="card-text-sw"><?= e(strip_tags($article['description'])) ?></p>
                        <a href="pages/news.php?id=<?= $article['id'] ?>" class="btn-sw-primary mt-3" style="font-size:.85rem;padding:.5rem 1.2rem">
                            Read More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:3rem">📰</div><p class="text-muted">No news published yet.</p></div>
        <?php endif; ?>
        <div class="text-center mt-5"><a href="pages/news.php" class="btn-sw-primary">All News <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>

<!-- ===================== ACTIVITIES PREVIEW ===================== -->
<?php if ($activities): ?>
<section class="py-section bg-cream">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">What We Do</div>
            <h2 class="section-title">Our Activities</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($activities as $i => $activity): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="sw-card">
                    <div class="card-img-wrapper">
                        <?php if (!empty($activity['image']) && file_exists($activity['image'])): ?>
                            <img src="<?= e($activity['image']) ?>" alt="<?= e($activity['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder activities"><i class="bi bi-stars"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw">
                        <h5 class="card-title-sw"><?= e($activity['title']) ?></h5>
                        <p class="card-text-sw"><?= e(strip_tags($activity['description'])) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5"><a href="pages/activities.php" class="btn-sw-primary">All Activities <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>
<?php endif; ?>

<!-- ===================== GALLERY PREVIEW ===================== -->
<?php if ($galleryItems): ?>
<section class="py-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Memories</div>
            <h2 class="section-title">Gallery Highlights</h2>
            <div class="section-divider"></div>
        </div>
        <div class="gallery-grid" style="grid-template-columns:repeat(3,1fr)" data-aos="fade-up">
            <?php foreach ($galleryItems as $item): ?>
            <a href="<?= e($item['image']) ?>" class="gallery-item glightbox" data-gallery="home" data-title="<?= e($item['title'] ?? '') ?>">
                <img src="<?= e($item['image']) ?>" alt="<?= e($item['title'] ?? 'Gallery') ?>" loading="lazy">
                <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5"><a href="pages/gallery.php" class="btn-sw-primary">View Full Gallery <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>
<?php endif; ?>

<!-- ===================== COMMITTEE PREVIEW ===================== -->
<?php if ($members): ?>
<section class="py-section bg-light-sw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Leadership</div>
            <h2 class="section-title">Our Committee</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($members as $i => $member): ?>
            <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="sw-card member-card py-3 px-2">
                    <?php 
                    $photoSrc = '';
                    $showPhoto = false;
                    if (!empty($member['photo'])) {
                        $isHttp = strpos($member['photo'], 'http') === 0;
                        $photoSrc = $member['photo'];
                        $showPhoto = $isHttp || file_exists($member['photo']);
                    }
                    if ($showPhoto): 
                    ?>
                        <img src="<?= e($photoSrc) ?>" class="member-avatar" alt="<?= e($member['name']) ?>">
                    <?php else: ?>
                        <div class="member-avatar-placeholder"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h6 class="member-name"><?= e($member['name']) ?></h6>
                    <div class="member-designation" style="font-size:.75rem"><?= e($member['designation']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5"><a href="pages/members.php" class="btn-sw-primary">View All Members <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>
<?php endif; ?>

<!-- ===================== CTA ===================== -->
<section class="cta-section py-section">
    <div class="container cta-content text-center" data-aos="fade-up">
        <h2 style="color:#fff;font-size:2.2rem;margin-bottom:1rem">Join the SWORAM Family</h2>
        <p style="color:rgba(255,255,255,.8);font-size:1.1rem;max-width:560px;margin:0 auto 2rem">Be part of a thriving Malayali community in the Pacific Northwest. Connect, celebrate, and belong.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="pages/contact.php" class="btn-hero-primary"><i class="bi bi-person-plus"></i> Get Involved</a>
            <a href="pages/events.php" class="btn-hero-outline">View Upcoming Events</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
