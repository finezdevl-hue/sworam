<?php
// admin/gallery.php
$adminPageTitle = 'Manage Gallery';
require_once 'includes/header.php';
$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

// Handle multiple upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $album = trim($_POST['album'] ?? 'General');
    $title = trim($_POST['title'] ?? '');

    if (!empty($_FILES['images']['name'][0])) {
        $uploaded = 0;
        foreach ($_FILES['images']['tmp_name'] as $k => $tmp) {
            if ($_FILES['images']['error'][$k] === 0) {
                $file = [
                    'name' => $_FILES['images']['name'][$k],
                    'tmp_name' => $tmp,
                    'size' => $_FILES['images']['size'][$k],
                    'error' => $_FILES['images']['error'][$k],
                ];
                $upload = uploadImage($file, 'gallery');
                if (!isset($upload['error'])) {
                    $stmt = $db->prepare("INSERT INTO gallery (title,image,album) VALUES (?,?,?)");
                    $stmt->execute([$title, $upload['filename'], $album]);
                    $uploaded++;
                }
            }
        }
        setFlash('success', "$uploaded photo(s) uploaded successfully!");
    } else {
        setFlash('error', 'No images selected.');
    }
    header('Location: gallery.php'); exit;
}

if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT image FROM gallery WHERE id=?"); $old->execute([$id]);
    $img = $old->fetchColumn(); if ($img) deleteImage($img);
    $db->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
    setFlash('success', 'Photo deleted.'); header('Location: gallery.php'); exit;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 24;
$total = $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$offset = ($page - 1) * $perPage;
$items = $db->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
$albums = $db->query("SELECT DISTINCT album FROM gallery ORDER BY album")->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- Upload Form -->
<?php if ($action === 'add'): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-upload me-2"></i>Upload Photos</h5>
        <a href="gallery.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label-admin">Album / Category</label>
                    <input type="text" name="album" class="form-control-admin" value="General" list="albumList" placeholder="e.g. Onam 2024, Sports Day">
                    <datalist id="albumList">
                        <?php foreach ($albums as $al): ?><option value="<?= e($al) ?>"><?php endforeach; ?>
                    </datalist>
                </div>
                <div class="col-md-5">
                    <label class="form-label-admin">Caption (optional)</label>
                    <input type="text" name="title" class="form-control-admin" placeholder="Photo caption">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Select Photos (multiple allowed)</label>
                    <input type="file" name="images[]" class="form-control-admin" accept="image/*" multiple>
                    <small class="text-muted">Max 5MB per image. JPG, PNG, GIF, WEBP accepted.</small>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-upload"></i> Upload Photos</button>
                    <a href="gallery.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Gallery Grid -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-images me-2"></i>All Photos (<?= $total ?>)</h5>
        <a href="gallery.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-upload"></i> Upload Photos</a>
    </div>
    <div class="admin-card-body">
        <?php if ($items): ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:1rem">
            <?php foreach ($items as $item): ?>
            <div style="position:relative;border-radius:12px;overflow:hidden;aspect-ratio:1;border:1px solid #e2e8f0">
                <img src="../<?= e($item['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);opacity:0;transition:opacity .2s;display:flex;align-items:center;justify-content:center" class="gallery-hover-overlay">
                    <a href="gallery.php?action=delete&id=<?= $item['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete" style="padding:.3rem .6rem"><i class="bi bi-trash"></i></a>
                </div>
                <div style="position:absolute;bottom:0;left:0;right:0;padding:.35rem .5rem;background:rgba(0,0,0,0.5);color:#fff;font-size:.7rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($item['album']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <style>.gallery-hover-overlay:hover{opacity:1!important}</style>
        <div style="cursor:pointer" onmouseover="this.querySelectorAll('.gallery-hover-overlay').forEach(el=>el.style.opacity=1)"></div>
        <script>
        document.querySelectorAll('[style*="aspect-ratio"]').forEach(card => {
            card.addEventListener('mouseenter', () => card.querySelector('.gallery-hover-overlay').style.opacity = 1);
            card.addEventListener('mouseleave', () => card.querySelector('.gallery-hover-overlay').style.opacity = 0);
        });
        </script>
        <div class="mt-4"><?= paginate($total, $perPage, $page, 'gallery.php') ?></div>
        <?php else: ?>
        <div class="text-center py-5 text-muted"><i class="bi bi-images" style="font-size:3rem;opacity:.3"></i><p class="mt-2">No photos uploaded yet.</p></div>
        <?php endif; ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
