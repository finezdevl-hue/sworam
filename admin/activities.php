<?php
// admin/activities.php
$adminPageTitle = 'Manage Activities';
require_once 'includes/header.php';
$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image'], 'activities');
        if (isset($upload['error'])) { setFlash('error', $upload['error']); header('Location: activities.php'); exit; }
        $image = $upload['filename'];
    }
    if ($_POST['form_action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO activities (title,description,image,sort_order,status) VALUES (?,?,?,?,?)");
        $stmt->execute([$title,$description,$image,$sort_order,$status]);
        setFlash('success', 'Activity added!');
    } else {
        $editId = (int)$_POST['edit_id'];
        if ($image) {
            $old = $db->prepare("SELECT image FROM activities WHERE id=?"); $old->execute([$editId]);
            $oldImg = $old->fetchColumn(); if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("UPDATE activities SET title=?,description=?,image=?,sort_order=?,status=? WHERE id=?");
            $stmt->execute([$title,$description,$image,$sort_order,$status,$editId]);
        } else {
            $stmt = $db->prepare("UPDATE activities SET title=?,description=?,sort_order=?,status=? WHERE id=?");
            $stmt->execute([$title,$description,$sort_order,$status,$editId]);
        }
        setFlash('success', 'Activity updated!');
    }
    header('Location: activities.php'); exit;
}
if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT image FROM activities WHERE id=?"); $old->execute([$id]);
    $img = $old->fetchColumn(); if ($img) deleteImage($img);
    $db->prepare("DELETE FROM activities WHERE id=?")->execute([$id]);
    setFlash('success', 'Activity deleted.'); header('Location: activities.php'); exit;
}
$editItem = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM activities WHERE id=?"); $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}
$items = $db->query("SELECT * FROM activities ORDER BY sort_order ASC")->fetchAll();
?>

<?php if ($action === 'add' || ($action === 'edit' && $editItem)): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-stars me-2"></i><?= $action === 'add' ? 'Add Activity' : 'Edit Activity' ?></h5>
        <a href="activities.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?= $action ?>">
            <?php if ($editItem): ?><input type="hidden" name="edit_id" value="<?= $editItem['id'] ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-admin">Title *</label>
                    <input type="text" name="title" class="form-control-admin" value="<?= e($editItem['title'] ?? '') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label-admin">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control-admin" value="<?= e($editItem['sort_order'] ?? 0) ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end pb-1">
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                        <input type="checkbox" name="status" class="form-check-input" <?= ($editItem['status'] ?? 1) ? 'checked' : '' ?>>
                        <span class="form-label-admin mb-0">Active</span>
                    </label>
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Description</label>
                    <textarea name="description" class="form-control-admin" rows="6"><?= e($editItem['description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Image</label>
                    <?php if (!empty($editItem['image'])): ?><img src="../<?= e($editItem['image']) ?>" id="imgPreview" class="img-preview"><?php else: ?><img id="imgPreview" class="img-preview" style="display:none"><?php endif; ?>
                    <input type="file" name="image" class="form-control-admin" accept="image/*" data-preview="imgPreview">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Save</button>
                    <a href="activities.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-stars me-2"></i>All Activities (<?= count($items) ?>)</h5>
        <a href="activities.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-plus-circle"></i> Add Activity</a>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Title</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($items): foreach ($items as $item): ?>
            <tr>
                <td><?php if (!empty($item['image'])): ?><img src="../<?= e($item['image']) ?>" alt=""><?php else: ?><div style="width:50px;height:50px;background:#fff3e8;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#c8702d"><i class="bi bi-stars"></i></div><?php endif; ?></td>
                <td><strong><?= e($item['title']) ?></strong></td>
                <td><?= $item['sort_order'] ?></td>
                <td><?= $item['status'] ? '<span class="badge-admin badge-success">Active</span>' : '<span class="badge-admin badge-muted">Hidden</span>' ?></td>
                <td><div class="d-flex gap-1">
                    <a href="activities.php?action=edit&id=<?= $item['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-pencil"></i></a>
                    <a href="activities.php?action=delete&id=<?= $item['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No activities yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
