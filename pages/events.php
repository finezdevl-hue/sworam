<?php
// pages/events.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

$tab = $_GET['tab'] ?? 'upcoming';
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

$where = "WHERE 1=1";
$params = [];
if ($tab === 'past') {
    $where .= " AND status='past'";
} else {
    $where .= " AND status='upcoming'";
}
if ($search) {
    $where .= " AND (title LIKE ? OR description LIKE ? OR venue LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}

$totalStmt = $db->prepare("SELECT COUNT(*) FROM events $where");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();

$offset = ($page - 1) * $perPage;
$stmt = $db->prepare("SELECT * FROM events $where ORDER BY event_date " . ($tab === 'past' ? 'DESC' : 'ASC') . " LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$events = $stmt->fetchAll();

$pageTitle = 'Events | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Events</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Events</li>
        </ol></nav>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <!-- Search & Tabs -->
        <div class="row g-3 mb-4 align-items-center">
            <div class="col-md-6">
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="tab" value="<?= e($tab) ?>">
                    <input type="search" name="search" class="search-bar" placeholder="Search events..." value="<?= e($search) ?>">
                    <button type="submit" class="btn-sw-primary" style="white-space:nowrap"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-inline-flex gap-2">
                    <a href="?tab=upcoming" class="filter-tab <?= $tab !== 'past' ? 'active' : '' ?>">Upcoming</a>
                    <a href="?tab=past" class="filter-tab <?= $tab === 'past' ? 'active' : '' ?>">Past Events</a>
                </div>
            </div>
        </div>

        <?php if ($events): ?>
        <div class="row g-4">
            <?php foreach ($events as $i => $event): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="sw-card h-100">
                    <div class="card-img-wrapper" style="position:relative">
                        <?php 
                        $thumbSrc = '';
                        $showThumb = false;
                        if (!empty($event['banner_image'])) {
                            $isHttp = strpos($event['banner_image'], 'http') === 0;
                            $thumbSrc = $isHttp ? $event['banner_image'] : '../' . $event['banner_image'];
                            $showThumb = $isHttp || file_exists('../' . $event['banner_image']);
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
                        <?php if ($event['is_featured']): ?><span class="featured-badge">Featured</span><?php endif; ?>
                    </div>
                    <div class="card-body-sw d-flex flex-column">
                        <span class="card-date-badge">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= $event['event_date'] ? date('M d, Y', strtotime($event['event_date'])) : 'Date TBD' ?>
                        </span>
                        <h5 class="card-title-sw"><?= e($event['title']) ?></h5>
                        <div class="event-meta">
                            <?php if ($event['event_time']): ?><span class="event-meta-item"><i class="bi bi-clock"></i><?= e($event['event_time']) ?></span><?php endif; ?>
                            <?php if ($event['venue']): ?><span class="event-meta-item"><i class="bi bi-geo-alt"></i><?= e($event['venue']) ?></span><?php endif; ?>
                        </div>
                        <p class="card-text-sw flex-grow-1"><?= e(strip_tags($event['description'])) ?></p>
                        <?php if ($event['ticket_enabled'] && $event['ticket_url']): ?>
                        <div class="mt-3">
                            <a href="<?= e($event['ticket_url']) ?>" target="_blank" class="btn-sw-secondary w-100 d-block text-center" style="border-radius:var(--radius-pill);padding:.65rem 1rem;font-size:.9rem">
                                <i class="bi bi-ticket-perforated me-1"></i> Buy Tickets
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5">
            <?= paginate($total, $perPage, $page, 'events.php?tab=' . $tab . ($search ? '&search=' . urlencode($search) : '')) ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <div style="font-size:4rem">📅</div>
            <h4 class="mt-3">No <?= $tab === 'past' ? 'Past' : 'Upcoming' ?> Events Found</h4>
            <p class="text-muted">Check back soon for new events.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
