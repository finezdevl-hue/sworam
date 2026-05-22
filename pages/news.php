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
    <section class="news-detail-header py-5 bg-light" style="border-bottom: 1px solid #eaeaea;">
        <div class="container text-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-3">
                    <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="news.php" class="text-decoration-none text-muted">News</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Article</li>
                </ol>
            </nav>
            <div class="mb-3" data-aos="fade-down">
                <span class="badge rounded-pill px-3 py-2 fw-normal shadow-sm" style="background: linear-gradient(135deg, var(--primary-color), #208b60); font-size: 0.9rem;">
                    <i class="bi bi-calendar3 me-1"></i><?= $article['publish_date'] ? date('F d, Y', strtotime($article['publish_date'])) : '' ?>
                </span>
            </div>
            <h1 class="display-4 fw-bold mb-0" style="font-family:var(--font-display); color: var(--primary-color);" data-aos="fade-up"><?= e($article['title']) ?></h1>
        </div>
    </section>

    <section class="py-5" style="background-color: #fcfcfc;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-body p-4 p-md-5 bg-white">
                            <div class="row">
                                <?php 
                                $imgSrc = '';
                                $showImage = false;
                                $articleDesc = $article['description'];
                                
                                if (!empty($article['featured_image'])) {
                                    $isHttp = strpos($article['featured_image'], 'http') === 0;
                                    $imgSrc = $isHttp ? $article['featured_image'] : '../' . $article['featured_image'];
                                    $showImage = $isHttp || file_exists('../' . $article['featured_image']);
                                }
                                
                                // Fallback: if no featured image, extract first image from description
                                if (!$showImage && preg_match('/<img[^>]+src="([^"]+)"[^>]*>/i', $articleDesc, $matches)) {
                                    $imgSrc = $matches[1];
                                    $showImage = true;
                                    // Remove the extracted image (and its container figure if present) from the description to avoid duplication
                                    $articleDesc = preg_replace('/<figure[^>]*>.*?<img[^>]+src="' . preg_quote($imgSrc, '/') . '"[^>]*>.*?<\/figure>/is', '', $articleDesc, 1);
                                    $articleDesc = preg_replace('/<img[^>]+src="' . preg_quote($imgSrc, '/') . '"[^>]*>/is', '', $articleDesc, 1);
                                }
                                
                                if ($showImage): 
                                ?>
                                <div class="col-md-5 mb-4 mb-md-0">
                                    <img src="<?= e($imgSrc) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="object-fit: cover; max-height: 700px;" alt="<?= e($article['title']) ?>">
                                </div>
                                <div class="col-md-7">
                                <?php else: ?>
                                <div class="col-12">
                                <?php endif; ?>
                                    
                                    <div class="rich-content" style="font-size: 1.15rem; line-height: 1.8; color: #444; font-family: var(--font-body);">
                                        <?= $articleDesc ?>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-5" style="border-color: #eee;">
                            
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                <a href="news.php" class="btn btn-outline-primary rounded-pill px-4 py-2 mb-3 mb-sm-0" style="border-color: var(--primary-color); color: var(--primary-color); transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--primary-color)'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--primary-color)';">
                                    <i class="bi bi-arrow-left me-2"></i>Back to All News
                                </a>
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="text-muted me-2 small fw-semibold text-uppercase tracking-wider">Share</span>
                                    <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="btn btn-light rounded-circle text-info shadow-sm" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#" class="btn btn-light rounded-circle text-success shadow-sm" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';"><i class="bi bi-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <?php 
                        $thumbSrc = '';
                        $showThumb = false;
                        if (!empty($article['featured_image'])) {
                            $isHttp = strpos($article['featured_image'], 'http') === 0;
                            $thumbSrc = $isHttp ? $article['featured_image'] : '../' . $article['featured_image'];
                            $showThumb = $isHttp || file_exists('../' . $article['featured_image']);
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
