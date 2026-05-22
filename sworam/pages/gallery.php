<?php
// pages/gallery.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

// Get albums
$albumsStmt = $db->query("SELECT DISTINCT album FROM gallery ORDER BY album ASC");
$albums = $albumsStmt->fetchAll(PDO::FETCH_COLUMN);

$filter = $_GET['album'] ?? 'all';
if ($filter !== 'all' && in_array($filter, $albums)) {
    $stmt = $db->prepare("SELECT * FROM gallery WHERE album=? ORDER BY created_at DESC");
    $stmt->execute([$filter]);
} else {
    $stmt = $db->query("SELECT * FROM gallery ORDER BY created_at DESC");
}
$galleryItems = $stmt->fetchAll();

$pageTitle = 'Gallery | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Photo Gallery</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Gallery</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <!-- Album Filter -->
        <?php if (count($albums) > 1): ?>
        <div class="filter-tabs mb-4">
            <a href="gallery.php?album=all" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>">All</a>
            <?php foreach ($albums as $album): ?>
            <a href="gallery.php?album=<?= urlencode($album) ?>" class="filter-tab <?= $filter === $album ? 'active' : '' ?>"><?= e($album) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($galleryItems): ?>
        <div class="gallery-grid">
            <?php foreach ($galleryItems as $item): ?>
            <a href="../<?= e($item['image']) ?>" class="gallery-item glightbox" data-gallery="sworam" data-title="<?= e($item['title'] ?? '') ?>" data-album="<?= e($item['album']) ?>">
                <img src="../<?= e($item['image']) ?>" alt="<?= e($item['title'] ?? 'Gallery') ?>" loading="lazy">
                <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:4rem">🖼️</div><p class="text-muted">No photos yet. Check back soon!</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
