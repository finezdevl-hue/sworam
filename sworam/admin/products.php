<?php
// admin/products.php
$adminPageTitle = 'Manage Shop Products';
require_once 'includes/header.php';
$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $buy_url = trim($_POST['buy_url'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image'], 'products');
        if (isset($upload['error'])) { setFlash('error', $upload['error']); header('Location: products.php'); exit; }
        $image = $upload['filename'];
    }
    if ($_POST['form_action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO products (name,description,price,image,buy_url,status) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name,$description,$price,$image,$buy_url,$status]);
        setFlash('success', 'Product added!');
    } else {
        $editId = (int)$_POST['edit_id'];
        if ($image) {
            $old = $db->prepare("SELECT image FROM products WHERE id=?"); $old->execute([$editId]);
            $oldImg = $old->fetchColumn(); if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("UPDATE products SET name=?,description=?,price=?,image=?,buy_url=?,status=? WHERE id=?");
            $stmt->execute([$name,$description,$price,$image,$buy_url,$status,$editId]);
        } else {
            $stmt = $db->prepare("UPDATE products SET name=?,description=?,price=?,buy_url=?,status=? WHERE id=?");
            $stmt->execute([$name,$description,$price,$buy_url,$status,$editId]);
        }
        setFlash('success', 'Product updated!');
    }
    header('Location: products.php'); exit;
}
if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT image FROM products WHERE id=?"); $old->execute([$id]);
    $img = $old->fetchColumn(); if ($img) deleteImage($img);
    $db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
    setFlash('success', 'Product deleted.'); header('Location: products.php'); exit;
}
$editItem = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?"); $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}
$items = $db->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>

<?php if ($action === 'add' || ($action === 'edit' && $editItem)): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-bag me-2"></i><?= $action === 'add' ? 'Add Product' : 'Edit Product' ?></h5>
        <a href="products.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?= $action ?>">
            <?php if ($editItem): ?><input type="hidden" name="edit_id" value="<?= $editItem['id'] ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-admin">Product Name *</label>
                    <input type="text" name="name" class="form-control-admin" value="<?= e($editItem['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Price (USD)</label>
                    <input type="number" name="price" class="form-control-admin" step="0.01" min="0" value="<?= e($editItem['price'] ?? '') ?>" placeholder="0.00">
                </div>
                <div class="col-md-8">
                    <label class="form-label-admin">Buy / External URL</label>
                    <input type="url" name="buy_url" class="form-control-admin" value="<?= e($editItem['buy_url'] ?? '') ?>" placeholder="https://...">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Product Image</label>
                    <?php if (!empty($editItem['image'])): ?><img src="../<?= e($editItem['image']) ?>" id="imgPreview" class="img-preview"><?php else: ?><img id="imgPreview" class="img-preview" style="display:none"><?php endif; ?>
                    <input type="file" name="image" class="form-control-admin" accept="image/*" data-preview="imgPreview">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Description</label>
                    <textarea name="description" class="form-control-admin" rows="4"><?= e($editItem['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12 d-flex align-items-center gap-3">
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                        <input type="checkbox" name="status" class="form-check-input" <?= ($editItem['status'] ?? 1) ? 'checked' : '' ?>>
                        <span class="form-label-admin mb-0">Active / Visible</span>
                    </label>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Save Product</button>
                    <a href="products.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-bag me-2"></i>All Products (<?= count($items) ?>)</h5>
        <a href="products.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-plus-circle"></i> Add Product</a>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Buy URL</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($items): foreach ($items as $p): ?>
            <tr>
                <td><?php if (!empty($p['image'])): ?><img src="../<?= e($p['image']) ?>" alt=""><?php else: ?><div style="width:50px;height:50px;background:#fff3e8;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#c8702d"><i class="bi bi-bag"></i></div><?php endif; ?></td>
                <td><strong><?= e($p['name']) ?></strong></td>
                <td><?= $p['price'] ? '$' . number_format($p['price'],2) : '—' ?></td>
                <td><?= $p['buy_url'] ? '<a href="'.e($p['buy_url']).'" target="_blank" style="font-size:.8rem">Link <i class="bi bi-box-arrow-up-right"></i></a>' : '—' ?></td>
                <td><?= $p['status'] ? '<span class="badge-admin badge-success">Active</span>' : '<span class="badge-admin badge-muted">Hidden</span>' ?></td>
                <td><div class="d-flex gap-1">
                    <a href="products.php?action=edit&id=<?= $p['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-pencil"></i></a>
                    <a href="products.php?action=delete&id=<?= $p['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No products yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
