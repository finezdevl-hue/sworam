<?php
// admin/includes/header.php
require_once dirname(__DIR__) . '/includes/auth.php';
requireAdmin();
$flash = getFlash();
$adminUser = $_SESSION['admin_username'] ?? 'Admin';
$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $adminPageTitle ?? 'Admin Panel' ?> | SWORAM Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="bi bi-buildings-fill"></i>
            <span>SWORAM</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <a href="dashboard.php" class="nav-link <?= $currentAdminPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <div class="nav-section-title">Content</div>
            <a href="events.php" class="nav-link <?= $currentAdminPage === 'events' ? 'active' : '' ?>">
                <i class="bi bi-calendar-event"></i> Events
            </a>
            <a href="news.php" class="nav-link <?= $currentAdminPage === 'news' ? 'active' : '' ?>">
                <i class="bi bi-newspaper"></i> News
            </a>
            <a href="activities.php" class="nav-link <?= $currentAdminPage === 'activities' ? 'active' : '' ?>">
                <i class="bi bi-stars"></i> Activities
            </a>
            <a href="members.php" class="nav-link <?= $currentAdminPage === 'members' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Members
            </a>
            <a href="gallery.php" class="nav-link <?= $currentAdminPage === 'gallery' ? 'active' : '' ?>">
                <i class="bi bi-images"></i> Gallery
            </a>
            <a href="products.php" class="nav-link <?= $currentAdminPage === 'products' ? 'active' : '' ?>">
                <i class="bi bi-bag"></i> Shop Products
            </a>
            <div class="nav-section-title">Pages</div>
            <a href="pages.php" class="nav-link <?= $currentAdminPage === 'pages' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text"></i> Pages
            </a>
            <a href="messages.php" class="nav-link <?= $currentAdminPage === 'messages' ? 'active' : '' ?>">
                <i class="bi bi-envelope"></i> Messages
                <?php
                $db = getDB();
                $unread = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();
                if ($unread > 0): ?>
                <span class="nav-badge"><?= $unread ?></span>
                <?php endif; ?>
            </a>
            <div class="nav-section-title">Settings</div>
            <a href="settings.php" class="nav-link <?= $currentAdminPage === 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Site Settings
            </a>
            <a href="profile.php" class="nav-link <?= $currentAdminPage === 'profile' ? 'active' : '' ?>">
                <i class="bi bi-person-circle"></i> Profile
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="../index.php" target="_blank" class="nav-link">
                <i class="bi bi-box-arrow-up-right"></i> View Site
            </a>
            <a href="logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <div class="topbar-title"><?= $adminPageTitle ?? 'Dashboard' ?></div>
            <div class="topbar-right">
                <span class="admin-user"><i class="bi bi-person-circle me-1"></i><?= e($adminUser) ?></span>
            </div>
        </header>

        <div class="admin-content">
            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
