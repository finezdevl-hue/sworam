<?php
// admin/pages.php
$adminPageTitle = 'Manage Pages';
require_once 'includes/header.php';
$db = getDB();

$pageKey = $_GET['page_key'] ?? '';

// Save page content
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = $_POST['page_key'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    if ($key) {
        $stmt = $db->prepare("UPDATE pages SET title=?, content=? WHERE page_key=?");
        $stmt->execute([$title, $content, $key]);
        setFlash('success', 'Page content saved!');
        header('Location: pages.php?page_key=' . urlencode($key)); exit;
    }
}

$editPage = null;
if ($pageKey) {
    $stmt = $db->prepare("SELECT * FROM pages WHERE page_key=?");
    $stmt->execute([$pageKey]);
    $editPage = $stmt->fetch();
}

$allPages = $db->query("SELECT * FROM pages ORDER BY id ASC")->fetchAll();

$pageLabels = [
    'about'   => ['icon' => 'building', 'label' => 'About SWORAM'],
    'mission' => ['icon' => 'bullseye', 'label' => 'Mission & Vision'],
    'history' => ['icon' => 'clock-history', 'label' => 'Our History'],
    'privacy' => ['icon' => 'shield-lock', 'label' => 'Privacy Statement'],
    'terms'   => ['icon' => 'file-text', 'label' => 'Terms of Use'],
];
?>

<?php if ($editPage): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-pencil me-2"></i>Edit: <?= e($editPage['title']) ?></h5>
        <a href="pages.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST">
            <input type="hidden" name="page_key" value="<?= e($editPage['page_key']) ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label-admin">Page Title</label>
                    <input type="text" name="title" class="form-control-admin" value="<?= e($editPage['title']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Content <small class="text-muted">(HTML supported)</small></label>
                    <textarea name="content" class="form-control-admin" rows="20" style="font-family:monospace;font-size:.85rem"><?= e($editPage['content']) ?></textarea>
                    <small class="text-muted">You can use HTML tags: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;a&gt;, etc.</small>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Save Changes</button>
                    <a href="pages.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Pages List -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-file-earmark-text me-2"></i>Website Pages</h5>
    </div>
    <div class="admin-card-body">
        <div class="row g-3">
            <?php foreach ($allPages as $pg): 
                $label = $pageLabels[$pg['page_key']] ?? ['icon' => 'file-text', 'label' => $pg['title']];
            ?>
            <div class="col-md-4">
                <div class="d-flex align-items-center p-3 gap-3" style="border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc">
                    <div style="width:44px;height:44px;background:#e8f5ee;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1a6b4a;flex-shrink:0">
                        <i class="bi bi-<?= $label['icon'] ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-600" style="font-size:.95rem"><?= e($label['label']) ?></div>
                        <div class="text-muted" style="font-size:.78rem">Key: <code><?= e($pg['page_key']) ?></code></div>
                    </div>
                    <a href="pages.php?page_key=<?= urlencode($pg['page_key']) ?>" class="btn-admin btn-admin-sm btn-admin-edit">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
