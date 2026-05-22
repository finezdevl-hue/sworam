<?php
// includes/header.php
require_once dirname(__DIR__) . '/config/functions.php';
$settings = getSettings();
$siteName = $settings['site_name'] ?? 'SWORAM';
$siteTagline = $settings['site_tagline'] ?? 'Southwest Washington and Oregon Association of Malayalies';
$seoTitle = $settings['seo_title'] ?? $siteName;
$seoDesc = $settings['seo_description'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? $seoTitle) ?></title>
    <meta name="description" content="<?= e($seoDesc) ?>">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- GLightbox -->
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= $basePath ?? '' ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php if ($flash): ?>
<div class="flash-message alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show m-0 rounded-0" role="alert">
    <div class="container"><?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<!-- NAVBAR -->
<header class="site-header sticky-top" id="siteHeader">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= $basePath ?? '' ?>index.php">
                <?php if (!empty($settings['logo'])): ?>
                    <img src="<?= $basePath ?? '' ?><?= e($settings['logo']) ?>" alt="<?= e($siteName) ?>" height="55">
                <?php else: ?>
                    <div class="brand-text">
                        <span class="brand-name"><?= e($siteName) ?></span>
                        <span class="brand-tagline"><?= e($siteTagline) ?></span>
                    </div>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'events' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/events.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'news' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/news.php">News</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'activities' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/activities.php">Activities</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'members' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/members.php">Members</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'gallery' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'shop' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/shop.php">Shop</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary-sw ms-lg-2 px-3 py-1 <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
