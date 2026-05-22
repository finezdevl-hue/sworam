<?php
// admin/profile.php
$adminPageTitle = 'My Profile';
require_once 'includes/header.php';
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPass = $_POST['current_password'] ?? '';
    $newPass     = $_POST['new_password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM admins WHERE id=?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    if (!password_verify($currentPass, $admin['password'])) {
        setFlash('error', 'Current password is incorrect.');
    } elseif (strlen($newPass) < 6) {
        setFlash('error', 'New password must be at least 6 characters.');
    } elseif ($newPass !== $confirmPass) {
        setFlash('error', 'New passwords do not match.');
    } else {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $db->prepare("UPDATE admins SET password=? WHERE id=?")->execute([$hashed, $_SESSION['admin_id']]);
        setFlash('success', 'Password updated successfully!');
    }
    header('Location: profile.php'); exit;
}

$stmt = $db->prepare("SELECT * FROM admins WHERE id=?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();
?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-person-circle me-2"></i>Account Info</h5></div>
            <div class="admin-card-body">
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#1a6b4a,#2d9168);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin:0 auto 1rem">
                        <i class="bi bi-person"></i>
                    </div>
                    <h5 class="mb-0"><?= e($admin['username']) ?></h5>
                    <div class="text-muted"><?= e($admin['email'] ?? 'Admin') ?></div>
                </div>
                <div class="p-3" style="background:#f8fafc;border-radius:10px">
                    <div class="mb-2"><strong>Username:</strong> <span class="text-muted"><?= e($admin['username']) ?></span></div>
                    <div><strong>Member since:</strong> <span class="text-muted"><?= date('M d, Y', strtotime($admin['created_at'])) ?></span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-lock me-2"></i>Change Password</h5></div>
            <div class="admin-card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label-admin">Current Password</label>
                        <input type="password" name="current_password" class="form-control-admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">New Password</label>
                        <input type="password" name="new_password" class="form-control-admin" required minlength="6">
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-admin">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control-admin" required>
                    </div>
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-shield-check me-1"></i> Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
