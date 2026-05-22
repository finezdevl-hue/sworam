<?php
// pages/shop.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$basePath = '../';
$db = getDB();
$stmt = $db->query("SELECT * FROM products WHERE status=1 ORDER BY created_at DESC");
$products = $stmt->fetchAll();
$pageTitle = 'Shop | ' . ($settings['site_name'] ?? 'SWORAM');
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container text-center">
        <h1 class="page-hero-title">Community Shop</h1>
        <nav class="page-hero-breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active">Shop</li>
        </ol></nav>
    </div>
</section>
<section class="py-section">
    <div class="container">
        <?php if ($products): ?>
        <div class="row g-4">
            <?php foreach ($products as $i => $product): ?>
            <div class="col-lg-3 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
                <div class="sw-card h-100">
                    <div class="card-img-wrapper">
                        <?php if (!empty($product['image']) && file_exists('../' . $product['image'])): ?>
                            <img src="../<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder" style="background:linear-gradient(135deg,#f5e6d8,#fdf8f3);"><i class="bi bi-bag" style="color:var(--sw-secondary)"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body-sw d-flex flex-column">
                        <h6 class="card-title-sw"><?= e($product['name']) ?></h6>
                        <p class="card-text-sw flex-grow-1"><?= e(strip_tags($product['description'])) ?></p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <?php if ($product['price']): ?>
                            <span class="product-price">$<?= number_format($product['price'], 2) ?></span>
                            <?php endif; ?>
                            <?php if ($product['buy_url']): ?>
                            <a href="<?= e($product['buy_url']) ?>" target="_blank" class="btn-sw-secondary" style="font-size:.83rem;padding:.45rem 1rem">
                                <i class="bi bi-cart me-1"></i>Buy Now
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><div style="font-size:4rem">🛍️</div><p class="text-muted">Shop coming soon! Check back for community merchandise.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
