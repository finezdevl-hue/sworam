<?php
// admin/messages.php
$adminPageTitle = 'Contact Messages';
require_once 'includes/header.php';
$db = getDB();

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

// Mark as read
if ($action === 'read' && $id) {
    $db->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$id]);
    header('Location: messages.php?action=view&id=' . $id); exit;
}

// Delete
if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM contact_messages WHERE id=?")->execute([$id]);
    setFlash('success', 'Message deleted.'); header('Location: messages.php'); exit;
}

// View single
if ($action === 'view' && $id) {
    $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id=?");
    $stmt->execute([$id]);
    $msg = $stmt->fetch();
    if ($msg && !$msg['is_read']) {
        $db->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$id]);
    }
    ?>
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5><i class="bi bi-envelope-open me-2"></i>Message from <?= e($msg['name'] ?? 'Unknown') ?></h5>
            <a href="messages.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
        </div>
        <?php if ($msg): ?>
        <div class="admin-card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-3"><strong>Name</strong><div class="text-muted"><?= e($msg['name']) ?></div></div>
                <div class="col-md-3"><strong>Email</strong><div class="text-muted"><a href="mailto:<?= e($msg['email']) ?>"><?= e($msg['email']) ?></a></div></div>
                <div class="col-md-3"><strong>Phone</strong><div class="text-muted"><?= e($msg['phone'] ?: '—') ?></div></div>
                <div class="col-md-3"><strong>Date</strong><div class="text-muted"><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></div></div>
            </div>
            <?php if ($msg['subject']): ?>
            <div class="mb-3"><strong>Subject:</strong> <?= e($msg['subject']) ?></div>
            <?php endif; ?>
            <div style="background:#f8fafc;border-radius:12px;padding:1.5rem;line-height:1.7">
                <?= nl2br(e($msg['message'])) ?>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="mailto:<?= e($msg['email']) ?>" class="btn-admin btn-admin-primary"><i class="bi bi-reply"></i> Reply via Email</a>
                <a href="messages.php?action=delete&id=<?= $msg['id'] ?>" class="btn-admin btn-admin-danger confirm-delete"><i class="bi bi-trash"></i> Delete</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php
    require_once 'includes/footer.php';
    exit;
}

// List
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$total = $db->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$offset = ($page - 1) * $perPage;
$messages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

$unread = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-envelope me-2"></i>All Messages (<?= $total ?>) <?php if ($unread): ?><span class="badge-admin badge-success ms-2"><?= $unread ?> New</span><?php endif; ?></h5>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($messages): foreach ($messages as $m): ?>
            <tr style="<?= !$m['is_read'] ? 'background:#f0fdf4;font-weight:500' : '' ?>">
                <td><?= e($m['name']) ?></td>
                <td><?= e($m['email']) ?></td>
                <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($m['subject'] ?: 'No subject') ?></td>
                <td><small><?= date('M d, Y H:i', strtotime($m['created_at'])) ?></small></td>
                <td><?= !$m['is_read'] ? '<span class="badge-admin badge-success">New</span>' : '<span class="badge-admin badge-muted">Read</span>' ?></td>
                <td><div class="d-flex gap-1">
                    <a href="messages.php?action=view&id=<?= $m['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-eye"></i> View</a>
                    <a href="messages.php?action=delete&id=<?= $m['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No messages yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($total > $perPage): ?><div class="admin-card-body pt-0"><?= paginate($total, $perPage, $page, 'messages.php') ?></div><?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
