<?php
// pages/news.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();

// Single news article
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $db->prepare("SELECT * FROM news WHERE id=? AND status='published'");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) { header('Location: news.php'); exit; }

    $pageTitle = e($article['title']) . ' | ' . ($settings['site_name'] ?? 'SWORAM');
    include dirname(__DIR__) . '/includes/header.php';
    ?>
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">News</h1>
            <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="news.php">News</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol></nav>
        </div>
    </section>
    <section class="py-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php if (!empty($article['featured_image']) && file_exists('../' . $article['featured_image'])): ?>
                        <img src="../<?= e($article['featured_image']) ?>" class="news-detail-img" alt="<?= e($article['title']) ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <span class="card-date-badge"><i class="bi bi-calendar3 me-1"></i><?= $article['publish_date'] ? date('F d, Y', strtotime($article['publish_date'])) : '' ?></span>
                    </div>
                    <h1 style="font-family:var(--font-display);font-size:2rem;margin-bottom:1.5rem"><?= e($article['title']) ?></h1>
                    <div class="rich-content"><?= $article['description'] ?></div>
                    <div class="mt-5"><a href="news.php" class="btn-sw-outline"><i class="bi bi-arrow-left me-1"></i>Back to News</a></div>
                </div>
            </div>
        </div>
    </section>
    <?php
    include dirname(__DIR__) . '/includes/footer.php';
    exit;
}

// News listing
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$where = "WHERE status='published'";
$params = [];
if ($search) {
    $where .= " AND (title LIKE ? OR description LIKE ?)";
    $params = ["%$search%", "%$search%"];
}
$totalStmt = $db->prepare("SELECT COUNT(*) FROM news $where");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$offset = ($page - 1) * $perPage;
$stmt = $db->prepare("SELECT * FROM news $where ORDER BY publish_date DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$newsItems = $stmt->fetchAll();

$pageTitle = 'News | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Latest News</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">News</li>
        </ol></nav>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-5">
                <form method="GET" class="d-flex gap-2">
                    <input type="search" name="search" class="search-bar" placeholder="Search news..." value="<?= e($search) ?>">
                    <button type="submit" class="btn-sw-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>
        <?php if ($newsItems): ?>
        <div class="row g-4">
            <?php foreach ($newsItems as $i => $article): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="sw-card h-100">
                    <div class="card-img-wrapper">
                        <?php if (!empty($article['featured_image']) && file_exists('../' . $article['featured_image'])): ?>
                            <img src="../<?= e($article['featured_image']) ?>" alt="<?= e($article['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder news"><i class="bi bi-newspaper"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw d-flex flex-column">
                        <span class="card-date-badge"><i class="bi bi-calendar3 me-1"></i><?= $article['publish_date'] ? date('M d, Y', strtotime($article['publish_date'])) : '' ?></span>
                        <h5 class="card-title-sw"><?= e($article['title']) ?></h5>
                        <p class="card-text-sw flex-grow-1"><?= e(strip_tags($article['description'])) ?></p>
                        <a href="news.php?id=<?= $article['id'] ?>" class="btn-sw-primary mt-3" style="font-size:.85rem">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5"><?= paginate($total, $perPage, $page, 'news.php' . ($search ? '?search=' . urlencode($search) : '')) ?></div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:4rem">📰</div><h4>No News Found</h4></div>
        <?php endif; ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
