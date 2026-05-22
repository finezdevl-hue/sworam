<?php
// admin/events.php
$adminPageTitle = 'Manage Events';
require_once 'includes/header.php';
$db = getDB();

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date  = $_POST['event_date'] ?? '';
    $event_time  = trim($_POST['event_time'] ?? '');
    $venue       = trim($_POST['venue'] ?? '');
    $ticket_url  = trim($_POST['ticket_url'] ?? '');
    $ticket_enabled = isset($_POST['ticket_enabled']) ? 1 : 0;
    $is_featured    = isset($_POST['is_featured']) ? 1 : 0;
    $status      = $_POST['status'] ?? 'upcoming';

    $banner_image = '';
    if (!empty($_FILES['banner_image']['name'])) {
        $upload = uploadImage($_FILES['banner_image'], 'events');
        if (isset($upload['error'])) { setFlash('error', $upload['error']); header('Location: events.php'); exit; }
        $banner_image = $upload['filename'];
    }

    if ($_POST['form_action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO events (title,description,event_date,event_time,venue,banner_image,ticket_url,ticket_enabled,is_featured,status) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title,$description,$event_date,$event_time,$venue,$banner_image,$ticket_url,$ticket_enabled,$is_featured,$status]);
        setFlash('success', 'Event added successfully!');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['edit_id'];
        if ($banner_image) {
            // Delete old image
            $old = $db->prepare("SELECT banner_image FROM events WHERE id=?");
            $old->execute([$editId]);
            $oldImg = $old->fetchColumn();
            if ($oldImg) deleteImage($oldImg);
            $stmt = $db->prepare("UPDATE events SET title=?,description=?,event_date=?,event_time=?,venue=?,banner_image=?,ticket_url=?,ticket_enabled=?,is_featured=?,status=? WHERE id=?");
            $stmt->execute([$title,$description,$event_date,$event_time,$venue,$banner_image,$ticket_url,$ticket_enabled,$is_featured,$status,$editId]);
        } else {
            $stmt = $db->prepare("UPDATE events SET title=?,description=?,event_date=?,event_time=?,venue=?,ticket_url=?,ticket_enabled=?,is_featured=?,status=? WHERE id=?");
            $stmt->execute([$title,$description,$event_date,$event_time,$venue,$ticket_url,$ticket_enabled,$is_featured,$status,$editId]);
        }
        setFlash('success', 'Event updated successfully!');
    }
    header('Location: events.php'); exit;
}

// Delete
if ($action === 'delete' && $id) {
    $old = $db->prepare("SELECT banner_image FROM events WHERE id=?");
    $old->execute([$id]);
    $oldImg = $old->fetchColumn();
    if ($oldImg) deleteImage($oldImg);
    $db->prepare("DELETE FROM events WHERE id=?")->execute([$id]);
    setFlash('success', 'Event deleted.');
    header('Location: events.php'); exit;
}

// Edit - fetch record
$editEvent = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$id]);
    $editEvent = $stmt->fetch();
}

// List with pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$total = $db->query("SELECT COUNT(*) FROM events")->fetchColumn();
$offset = ($page - 1) * $perPage;
$events = $db->query("SELECT * FROM events ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
?>

<!-- Add / Edit Form -->
<?php if ($action === 'add' || ($action === 'edit' && $editEvent)): ?>
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-<?= $action === 'add' ? 'plus-circle' : 'pencil' ?> me-2"></i><?= $action === 'add' ? 'Add New Event' : 'Edit Event' ?></h5>
        <a href="events.php" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?= $action ?>">
            <?php if ($editEvent): ?><input type="hidden" name="edit_id" value="<?= $editEvent['id'] ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-admin">Event Title *</label>
                    <input type="text" name="title" class="form-control-admin" value="<?= e($editEvent['title'] ?? '') ?>" required placeholder="Enter event title">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Status</label>
                    <select name="status" class="form-select-admin">
                        <option value="upcoming" <?= ($editEvent['status'] ?? '') === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                        <option value="past" <?= ($editEvent['status'] ?? '') === 'past' ? 'selected' : '' ?>>Past</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Event Date</label>
                    <input type="date" name="event_date" class="form-control-admin" value="<?= e($editEvent['event_date'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Event Time</label>
                    <input type="text" name="event_time" class="form-control-admin" placeholder="e.g. 6:00 PM" value="<?= e($editEvent['event_time'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Venue</label>
                    <input type="text" name="venue" class="form-control-admin" placeholder="Location/Venue name" value="<?= e($editEvent['venue'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Description</label>
                    <textarea name="description" class="form-control-admin" rows="5" placeholder="Event description..."><?= e($editEvent['description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-8">
                    <label class="form-label-admin">Ticket Purchase URL</label>
                    <input type="url" name="ticket_url" class="form-control-admin" placeholder="https://..." value="<?= e($editEvent['ticket_url'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Banner Image</label>
                    <?php if (!empty($editEvent['banner_image'])): ?>
                        <img src="../<?= e($editEvent['banner_image']) ?>" id="imgPreview" class="img-preview">
                    <?php else: ?>
                        <img id="imgPreview" class="img-preview" style="display:none">
                    <?php endif; ?>
                    <input type="file" name="banner_image" class="form-control-admin" accept="image/*" data-preview="imgPreview">
                </div>
                <div class="col-12">
                    <div class="d-flex gap-4 flex-wrap">
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                            <input type="checkbox" name="ticket_enabled" class="form-check-input" <?= !empty($editEvent['ticket_enabled']) ? 'checked' : '' ?>>
                            <span class="form-label-admin mb-0">Enable Ticket Button</span>
                        </label>
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                            <input type="checkbox" name="is_featured" class="form-check-input" <?= !empty($editEvent['is_featured']) ? 'checked' : '' ?>>
                            <span class="form-label-admin mb-0">Featured Event</span>
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-admin btn-admin-primary">
                        <i class="bi bi-save"></i> <?= $action === 'add' ? 'Add Event' : 'Save Changes' ?>
                    </button>
                    <a href="events.php" class="btn-admin btn-admin-edit ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Events List -->
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-calendar-event me-2"></i>All Events (<?= $total ?>)</h5>
        <a href="events.php?action=add" class="btn-admin btn-admin-primary btn-admin-sm"><i class="bi bi-plus-circle"></i> Add Event</a>
    </div>
    <div class="admin-card-body p-0" style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Tickets</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($events): foreach ($events as $ev): ?>
            <tr>
                <td>
                    <?php if (!empty($ev['banner_image'])): ?>
                        <img src="../<?= e($ev['banner_image']) ?>" alt="">
                    <?php else: ?>
                        <div style="width:50px;height:50px;background:#e8f5ee;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#1a6b4a"><i class="bi bi-calendar-event"></i></div>
                    <?php endif; ?>
                </td>
                <td><strong><?= e($ev['title']) ?></strong></td>
                <td><?= $ev['event_date'] ? date('M d, Y', strtotime($ev['event_date'])) : '<span class="text-muted">TBD</span>' ?></td>
                <td><?= e($ev['venue'] ?: '—') ?></td>
                <td><?= $ev['status'] === 'upcoming' ? '<span class="badge-admin badge-success">Upcoming</span>' : '<span class="badge-admin badge-muted">Past</span>' ?></td>
                <td><?= $ev['is_featured'] ? '<span class="badge-admin badge-warning">Yes</span>' : '—' ?></td>
                <td><?= $ev['ticket_enabled'] ? '<span class="badge-admin badge-success">Enabled</span>' : '<span class="badge-admin badge-muted">Off</span>' ?></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="events.php?action=edit&id=<?= $ev['id'] ?>" class="btn-admin btn-admin-sm btn-admin-edit"><i class="bi bi-pencil"></i></a>
                        <a href="events.php?action=delete&id=<?= $ev['id'] ?>" class="btn-admin btn-admin-sm btn-admin-danger confirm-delete"><i class="bi bi-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="8" class="text-center text-muted py-4">No events found. <a href="events.php?action=add">Add the first event</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($total > $perPage): ?>
    <div class="admin-card-body pt-0"><?= paginate($total, $perPage, $page, 'events.php') ?></div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
