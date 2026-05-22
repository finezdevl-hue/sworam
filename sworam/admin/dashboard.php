<?php
// admin/dashboard.php
$adminPageTitle = 'Dashboard';
require_once 'includes/header.php';
$db = getDB();

$stats = [
    'events'   => $db->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    'news'     => $db->query("SELECT COUNT(*) FROM news")->fetchColumn(),
    'members'  => $db->query("SELECT COUNT(*) FROM members")->fetchColumn(),
    'gallery'  => $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn(),
    'products' => $db->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'messages' => $db->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
    'unread'   => $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn(),
    'upcoming' => $db->query("SELECT COUNT(*) FROM events WHERE status='upcoming'")->fetchColumn(),
];

$recentMessages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentEvents   = $db->query("SELECT * FROM events ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-calendar-event"></i></div>
            <div><div class="stat-num"><?= $stats['events'] ?></div><div class="stat-label">Total Events</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-newspaper"></i></div>
            <div><div class="stat-num"><?= $stats['news'] ?></div><div class="stat-label">News Articles</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-people"></i></div>
            <div><div class="stat-num"><?= $stats['members'] ?></div><div class="stat-label">Members</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-images"></i></div>
            <div><div class="stat-num"><?= $stats['gallery'] ?></div><div class="stat-label">Gallery Photos</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-bag"></i></div>
            <div><div class="stat-num"><?= $stats['products'] ?></div><div class="stat-label">Shop Products</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-envelope"></i></div>
            <div><div class="stat-num"><?= $stats['unread'] ?></div><div class="stat-label">Unread Messages</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-calendar-check"></i></div>
            <div><div class="stat-num"><?= $stats['upcoming'] ?></div><div class="stat-label">Upcoming Events</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-chat-dots"></i></div>
            <div><div class="stat-num"><?= $stats['messages'] ?></div><div class="stat-label">Total Messages</div></div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-card mb-4">
    <div class="admin-card-header"><h5><i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Actions</h5></div>
    <div class="admin-card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="events.php?action=add" class="btn-admin btn-admin-primary"><i class="bi bi-plus-circle"></i> Add Event</a>
            <a href="news.php?action=add" class="btn-admin btn-admin-primary"><i class="bi bi-plus-circle"></i> Add News</a>
            <a href="members.php?action=add" class="btn-admin btn-admin-primary"><i class="bi bi-plus-circle"></i> Add Member</a>
            <a href="gallery.php?action=add" class="btn-admin btn-admin-primary"><i class="bi bi-upload"></i> Upload Photos</a>
            <a href="products.php?action=add" class="btn-admin btn-admin-primary"><i class="bi bi-plus-circle"></i> Add Product</a>
            <a href="settings.php" class="btn-admin btn-admin-outline"><i class="bi bi-gear"></i> Site Settings</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Messages -->
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5><i class="bi bi-envelope me-2"></i>Recent Messages</h5>
                <a href="messages.php" class="btn-admin btn-admin-sm btn-admin-edit">View All</a>
            </div>
            <div class="admin-card-body p-0">
                <?php if ($recentMessages): ?>
                <table class="admin-table">
                    <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                    <tr>
                        <td><strong><?= e($msg['name']) ?></strong><br><small class="text-muted"><?= e($msg['email']) ?></small></td>
                        <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($msg['subject'] ?: 'No subject') ?></td>
                        <td><small><?= date('M d', strtotime($msg['created_at'])) ?></small></td>
                        <td><?= $msg['is_read'] ? '<span class="badge-admin badge-muted">Read</span>' : '<span class="badge-admin badge-success">New</span>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="p-4 text-center text-muted">No messages yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Events -->
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5><i class="bi bi-calendar-event me-2"></i>Recent Events</h5>
                <a href="events.php" class="btn-admin btn-admin-sm btn-admin-edit">View All</a>
            </div>
            <div class="admin-card-body p-0">
                <?php if ($recentEvents): ?>
                <table class="admin-table">
                    <thead><tr><th>Title</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentEvents as $ev): ?>
                    <tr>
                        <td><?= e($ev['title']) ?></td>
                        <td><small><?= $ev['event_date'] ? date('M d, Y', strtotime($ev['event_date'])) : 'TBD' ?></small></td>
                        <td>
                            <?php if ($ev['status'] === 'upcoming'): ?>
                            <span class="badge-admin badge-success">Upcoming</span>
                            <?php else: ?>
                            <span class="badge-admin badge-muted">Past</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="p-4 text-center text-muted">No events yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
