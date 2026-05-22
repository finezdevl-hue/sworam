<?php
// admin/news.php
$adminPageTitle = 'Manage News';
require_once 'includes/header.php';
$db = getDB();

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $publish_date = $_POST['publish_date'] ?? date('Y-m-d');
    $status       = $_POST['status'] ?? 'published';
    $slug         = slugify($title);

    $featured_image = '';
    if (!empty($_FILES['featured_image']['name'])) {
        $upload = uploadImage($_FILES['featured_image'], 'news');
        if (isset($upload['error'])) { setFlash('error', $upload['error']); header('Location: news.php'); exit; }
        $featured_image = $upload['filename'];
    }

    if ($_POST['form_action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO news (title,slug,description,featured_image,publish_date,status) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$title,$slug,$description,$featured_image,$publish_date,$status]);
        setFlash('success', 'News article added!');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['edit_id'];
        if ($featured_image) {
            $old = $db->prepare("SELECT featured_image FROM news WHERE id=?");
            $old->execute([$editId]);
            $oldImg = $old->fetchColumn();
            if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("UPDATE news SET title=?,slug=?,description=?,featured_image=?,publish_date=?,status=? WHERE id=?");
            $stmt->execute([$title,$slug,$description,$featured_image,$publish_date,$status,$editId]);
        } else {
            $stmt = $db->prepare("UPDATE news SET title=?,slug=?,description=?,publish_date=?,status=? WHERE id=?");
            $stmt->execute([$title,$slug,$description,$publish_date,$status,$editId]);
        }
        setFlash('success', 'News article updated!');
    }
    header('Location: news.php'); exit;
}

if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT featured_image FROM news WHERE id=?");
    $old->execute([$id]);
    $oldImg = $old->fetchColumn();
    if ($oldImg) deleteImage($oldImg);
    $db->prepare("DELETE FROM news WHERE id=?")->execute([$id]);
    setFlash('success', 'Article deleted.');
    header('Location: news.php'); exit;
}

$editNews = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM news WHERE id=?");
    $stmt->execute([$id]);
    $editNews = $stmt->fetch();
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$total = $db->query("SELECT COUNT(*) FROM news")->fetchColumn();
$offset = ($page - 1) * $perPage;
$newsItems = $db->query("SELECT * FROM news ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
?>

<?php if ($action === 'add' || ($action === 'edit' && $editNews)): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-<?= $action === 'add' ? 'plus-circle' : 'pencil' ?> me-2"></i><?= $action === 'add' ? 'Add News Article' : 'Edit News Article' ?></h5>
        <a href="news.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?= $action ?>">
            <?php if ($editNews): ?><input type="hidden" name="edit_id" value="<?= $editNews['id'] ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-9">
                    <label class="form-label-admin">Title *</label>
                    <input type="text" name="title" class="form-control-admin" value="<?= e($editNews['title'] ?? '') ?>" required placeholder="Article title">
                </div>
                <div class="col-md-3">
                    <label class="form-label-admin">Status</label>
                    <select name="status" class="form-select-admin">
                        <option value="published" <?= ($editNews['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= ($editNews['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Publish Date</label>
                    <input type="date" name="publish_date" class="form-control-admin" value="<?= e($editNews['publish_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Featured Image</label>
                    <?php if (!empty($editNews['featured_image'])): ?>
                        <img src="../<?= e($editNews['featured_image']) ?>" id="imgPreview" class="img-preview">
                    <?php else: ?>
                        <img id="imgPreview" class="img-preview" style="display:none">
                    <?php endif; ?>
                    <input type="file" name="featured_image" class="form-control-admin" accept="image/*" data-preview="imgPreview">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Content *</label>
                    <textarea name="description" class="form-control-admin" rows="10" placeholder="Write the full article content here..."><?= e($editNews['description'] ?? '') ?></textarea>
                    <small class="text-muted">You can use basic HTML tags for formatting.</small>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> <?= $action === 'add' ? 'Publish Article' : 'Save Changes' ?></button>
                    <a href="news.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-newspaper me-2"></i>All News (<?= $total ?>)</h5>
        <a href="news.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-plus-circle"></i> Add Article</a>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($newsItems): foreach ($newsItems as $n): ?>
            <tr>
                <td><?php if (!empty($n['featured_image'])): ?><img src="../<?= e($n['featured_image']) ?>" alt=""><?php else: ?><div style="width:50px;height:50px;background:#ebf4ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#1e5fa3"><i class="bi bi-newspaper"></i></div><?php endif; ?></td>
                <td><strong><?= e($n['title']) ?></strong></td>
                <td><?= $n['publish_date'] ? date('M d, Y', strtotime($n['publish_date'])) : '—' ?></td>
                <td><?= $n['status'] === 'published' ? '<span class="badge-admin badge-success">Published</span>' : '<span class="badge-admin badge-muted">Draft</span>' ?></td>
                <td><div class="d-flex gap-1">
                    <a href="news.php?action=edit&id=<?= $n['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-pencil"></i></a>
                    <a href="news.php?action=delete&id=<?= $n['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No news articles yet. <a href="news.php?action=add">Write the first article</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($total > $perPage): ?><div class="admin-card-body pt-0"><?= paginate($total, $perPage, $page, 'news.php') ?></div><?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
