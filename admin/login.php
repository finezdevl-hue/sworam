<?php
// admin/login.php
require_once dirname(__DIR__) . '/config/functions.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admins WHERE username=?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SWORAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0d2318 0%, #1a6b4a 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 20px; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .login-logo { text-align: center; margin-bottom: 2rem; }
        .login-logo .logo-icon { width: 64px; height: 64px; background: linear-gradient(135deg, #1a6b4a, #2d9168); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; color: #fff; margin-bottom: 1rem; }
        .login-logo h4 { font-weight: 700; margin: 0; color: #0d2318; }
        .login-logo p { color: #718096; font-size: .9rem; margin: .25rem 0 0; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <div class="logo-icon"><i class="bi bi-shield-lock"></i></div>
        <h4>SWORAM Admin</h4>
        <p>Sign in to your admin panel</p>
    </div>
    <?php if ($error): ?>
    <div class="alert alert-danger rounded-3 mb-3">
        <i class="bi bi-exclamation-circle me-1"></i> <?= e($error) ?>
    </div>
    <?php endif; ?>
    <form method="POST" novalidate>
        <div class="mb-3">
            <label class="form-label-admin">Username</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px;border:2px solid #e2e8f0;border-right:0;background:#f0f4f8"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control form-control-admin" style="border-radius:0 10px 10px 0;border-left:0" placeholder="Enter username" value="<?= isset($_POST['username']) ? e($_POST['username']) : '' ?>" required autofocus>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label-admin">Password</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px;border:2px solid #e2e8f0;border-right:0;background:#f0f4f8"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control form-control-admin" style="border-radius:0 10px 10px 0;border-left:0" placeholder="Enter password" required>
            </div>
        </div>
        <button type="submit" class="btn-admin btn-admin-primary w-100 justify-content-center py-2 fs-6">
            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
        </button>
    </form>
    <div class="text-center mt-3">
        <a href="../index.php" class="text-muted" style="font-size:.85rem"><i class="bi bi-arrow-left me-1"></i>Back to Website</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
