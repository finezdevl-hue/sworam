<?php
// admin/members.php
$adminPageTitle = 'Manage Members';
require_once 'includes/header.php';
$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $short_bio = trim($_POST['short_bio'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    $photo = '';
    if (!empty($_FILES['photo']['name'])) {
        $upload = uploadImage($_FILES['photo'], 'members');
        if (isset($upload['error'])) { setFlash('error', $upload['error']); header('Location: members.php'); exit; }
        $photo = $upload['filename'];
    }
    if ($_POST['form_action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO members (name,designation,photo,short_bio,sort_order,status) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name,$designation,$photo,$short_bio,$sort_order,$status]);
        setFlash('success', 'Member added!');
    } else {
        $editId = (int)$_POST['edit_id'];
        if ($photo) {
            $old = $db->prepare("SELECT photo FROM members WHERE id=?"); $old->execute([$editId]);
            $oldImg = $old->fetchColumn(); if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("UPDATE members SET name=?,designation=?,photo=?,short_bio=?,sort_order=?,status=? WHERE id=?");
            $stmt->execute([$name,$designation,$photo,$short_bio,$sort_order,$status,$editId]);
        } else {
            $stmt = $db->prepare("UPDATE members SET name=?,designation=?,short_bio=?,sort_order=?,status=? WHERE id=?");
            $stmt->execute([$name,$designation,$short_bio,$sort_order,$status,$editId]);
        }
        setFlash('success', 'Member updated!');
    }
    header('Location: members.php'); exit;
}
if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT photo FROM members WHERE id=?"); $old->execute([$id]);
    $img = $old->fetchColumn(); if ($img) deleteImage($img);
    $db->prepare("DELETE FROM members WHERE id=?")->execute([$id]);
    setFlash('success', 'Member deleted.'); header('Location: members.php'); exit;
}
$editItem = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM members WHERE id=?"); $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}
$items = $db->query("SELECT * FROM members ORDER BY sort_order ASC")->fetchAll();
?>

<?php if ($action === 'add' || ($action === 'edit' && $editItem)): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-person me-2"></i><?= $action === 'add' ? 'Add Member' : 'Edit Member' ?></h5>
        <a href="members.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?= $action ?>">
            <?php if ($editItem): ?><input type="hidden" name="edit_id" value="<?= $editItem['id'] ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label-admin">Full Name *</label>
                    <input type="text" name="name" class="form-control-admin" value="<?= e($editItem['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-admin">Designation / Role</label>
                    <input type="text" name="designation" class="form-control-admin" value="<?= e($editItem['designation'] ?? '') ?>" placeholder="e.g. President, Secretary">
                </div>
                <div class="col-md-8">
                    <label class="form-label-admin">Short Bio</label>
                    <textarea name="short_bio" class="form-control-admin" rows="3"><?= e($editItem['short_bio'] ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Photo</label>
                    <?php if (!empty($editItem['photo'])): ?><img src="../<?= e($editItem['photo']) ?>" id="imgPreview" class="img-preview" style="border-radius:50%"><?php else: ?><img id="imgPreview" class="img-preview" style="display:none;border-radius:50%"><?php endif; ?>
                    <input type="file" name="photo" class="form-control-admin" accept="image/*" data-preview="imgPreview">
                </div>
                <div class="col-md-3">
                    <label class="form-label-admin">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control-admin" value="<?= e($editItem['sort_order'] ?? 0) ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end pb-1">
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                        <input type="checkbox" name="status" class="form-check-input" <?= ($editItem['status'] ?? 1) ? 'checked' : '' ?>>
                        <span class="form-label-admin mb-0">Active</span>
                    </label>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Save</button>
                    <a href="members.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-people me-2"></i>All Members (<?= count($items) ?>)</h5>
        <a href="members.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-plus-circle"></i> Add Member</a>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Photo</th><th>Name</th><th>Designation</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($items): foreach ($items as $m): ?>
            <tr>
                <td><?php if (!empty($m['photo'])): ?><img src="../<?= e($m['photo']) ?>" alt="" style="border-radius:50%"><?php else: ?><div style="width:50px;height:50px;background:#f4ebff;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#6c3483"><i class="bi bi-person"></i></div><?php endif; ?></td>
                <td><strong><?= e($m['name']) ?></strong></td>
                <td><?= e($m['designation'] ?: '—') ?></td>
                <td><?= $m['sort_order'] ?></td>
                <td><?= $m['status'] ? '<span class="badge-admin badge-success">Active</span>' : '<span class="badge-admin badge-muted">Hidden</span>' ?></td>
                <td><div class="d-flex gap-1">
                    <a href="members.php?action=edit&id=<?= $m['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-pencil"></i></a>
                    <a href="members.php?action=delete&id=<?= $m['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No members yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
