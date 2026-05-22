<?php
// pages/gallery.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

$albumParam = $_GET['album'] ?? '';

// Get distinct albums
$albumsStmt = $db->query("SELECT DISTINCT album FROM gallery WHERE album IS NOT NULL AND album != '' ORDER BY album ASC");
$allAlbums = $albumsStmt->fetchAll(PDO::FETCH_COLUMN);

if ($albumParam && in_array($albumParam, $allAlbums)) {
    $viewMode = 'photos';
    $stmt = $db->prepare("SELECT * FROM gallery WHERE album=? ORDER BY created_at DESC");
    $stmt->execute([$albumParam]);
    $galleryItems = $stmt->fetchAll();
    $pageTitle = e($albumParam) . ' | Gallery | ' . ($settings['site_name'] ?? 'SWORAM');
} else {
    $viewMode = 'albums';
    $albumData = [];
    foreach ($allAlbums as $al) {
        $stmt = $db->prepare("SELECT image FROM gallery WHERE album=? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$al]);
        $cover = $stmt->fetchColumn();
        
        $stmt2 = $db->prepare("SELECT COUNT(*) FROM gallery WHERE album=?");
        $stmt2->execute([$al]);
        $count = $stmt2->fetchColumn();
        
        $albumData[] = [
            'name' => $al,
            'cover' => $cover,
            'count' => $count
        ];
    }
    $pageTitle = 'Gallery Albums | ' . ($settings['site_name'] ?? 'SWORAM');
}

include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title"><?= $viewMode === 'photos' ? e($albumParam) : 'Photo Gallery' ?></h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <?php if ($viewMode === 'photos'): ?>
            <li class="breadcrumb-item"><a href="gallery.php">Albums</a></li>
            <li class="breadcrumb-item active"><?= e($albumParam) ?></li>
            <?php else: ?>
            <li class="breadcrumb-item active">Albums</li>
            <?php endif; ?>
        </ol></nav>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <?php if ($viewMode === 'albums'): ?>
            <?php if ($albumData): ?>
            <div class="row g-4">
                <?php foreach ($albumData as $al): 
                    $isHttp = strpos($al['cover'], 'http') === 0;
                    $imgSrc = $isHttp ? $al['cover'] : '../' . $al['cover'];
                ?>
                <div class="col-lg-4 col-md-6">
                    <a href="gallery.php?album=<?= urlencode($al['name']) ?>" class="sw-card d-block text-decoration-none text-dark h-100" style="overflow:hidden">
                        <div class="card-img-wrapper" style="aspect-ratio:4/3;overflow:hidden;border-radius:12px 12px 0 0;margin:0">
                            <img src="<?= e($imgSrc) ?>" alt="<?= e($al['name']) ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                        <div class="card-body-sw p-3 text-center">
                            <h5 class="mb-1" style="color:var(--text-color)"><?= e($al['name']) ?></h5>
                            <span class="text-muted" style="font-size:0.85rem"><?= $al['count'] ?> Photo<?= $al['count'] !== 1 ? 's' : '' ?></span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5"><i class="bi bi-images text-muted" style="font-size:4rem;opacity:0.5"></i><p class="text-muted mt-3">No albums available yet. Check back soon!</p></div>
            <?php endif; ?>

        <?php else: ?>
            <div class="mb-4">
                <a href="gallery.php" class="btn-sw-outline"><i class="bi bi-arrow-left"></i> Back to Albums</a>
            </div>
            <?php if ($galleryItems): ?>
            <div class="gallery-grid">
                <?php foreach ($galleryItems as $item): 
                    $isHttp = strpos($item['image'], 'http') === 0;
                    $imgSrc = $isHttp ? $item['image'] : '../' . $item['image'];
                ?>
                <a href="<?= e($imgSrc) ?>" class="gallery-item glightbox" data-gallery="<?= e($albumParam) ?>" data-title="<?= e($item['title'] ?? '') ?>">
                    <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title'] ?? 'Gallery') ?>" loading="lazy">
                    <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5"><i class="bi bi-images text-muted" style="font-size:4rem;opacity:0.5"></i><p class="text-muted mt-3">No photos in this album.</p></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
