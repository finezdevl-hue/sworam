<?php
/**
 * SWORAM Setup Script
 * Run this ONCE after uploading to server.
 * DELETE this file after running!
 * URL: http://yourdomain.com/setup.php
 */

// Prevent running on production if already set up
$lockFile = __DIR__ . '/config/.setup_done';
if (file_exists($lockFile)) {
    die('<h2>Setup already completed.</h2><p>Delete <code>setup.php</code> from your server.</p>');
}

require_once 'config/database.php';

$errors = [];
$success = [];

try {
    $db = getDB();

    // Run schema
    $sql = file_get_contents(__DIR__ . '/config/schema.sql');
    // Split into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $stmt) {
        if ($stmt) {
            try {
                $db->exec($stmt);
            } catch (PDOException $e) {
                // Ignore duplicate key errors from ON DUPLICATE KEY UPDATE
                if ($e->getCode() !== '23000') {
                    $errors[] = "SQL Error: " . $e->getMessage();
                }
            }
        }
    }
    $success[] = "✅ Database tables created successfully.";

    // Set correct admin password
    $defaultPassword = 'Admin@123';
    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE admins SET password=? WHERE username='admin'");
    $stmt->execute([$hashedPassword]);
    if ($stmt->rowCount() === 0) {
        // Insert if not exists
        $stmt2 = $db->prepare("INSERT INTO admins (username, password, email) VALUES ('admin', ?, 'admin@sworam.org')");
        $stmt2->execute([$hashedPassword]);
    }
    $success[] = "✅ Admin account configured. Username: <strong>admin</strong>, Password: <strong>Admin@123</strong>";

    // Create upload directories
    $dirs = [
        'uploads/', 'uploads/events/', 'uploads/news/', 'uploads/activities/',
        'uploads/members/', 'uploads/gallery/', 'uploads/products/', 'uploads/logo/'
    ];
    foreach ($dirs as $dir) {
        $fullPath = __DIR__ . '/' . $dir;
        if (!is_dir($fullPath)) {
            if (mkdir($fullPath, 0755, true)) {
                $success[] = "✅ Created directory: <code>$dir</code>";
            } else {
                $errors[] = "❌ Failed to create directory: <code>$dir</code> (check permissions)";
            }
        } else {
            $success[] = "✅ Directory exists: <code>$dir</code>";
        }
    }

    // Create .htaccess for uploads directory (security)
    $uploadHtaccess = __DIR__ . '/uploads/.htaccess';
    if (!file_exists($uploadHtaccess)) {
        file_put_contents($uploadHtaccess, "Options -ExecCGI\nRemoveHandler .php .phtml .php3\nAddType text/plain .php .phtml\n");
        $success[] = "✅ Security .htaccess created in uploads/";
    }

    // Create lock file
    file_put_contents($lockFile, date('Y-m-d H:i:s'));
    $success[] = "✅ Setup completed and locked.";

} catch (Exception $e) {
    $errors[] = "❌ Critical error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SWORAM Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; font-family: 'DM Sans', sans-serif; padding: 2rem; }
        .setup-card { background: #fff; border-radius: 16px; padding: 2rem; max-width: 700px; margin: 0 auto; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .setup-header { background: linear-gradient(135deg, #1a6b4a, #2d9168); color: #fff; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; }
        code { background: #f0f4f8; padding: 2px 6px; border-radius: 4px; font-size: .85em; }
    </style>
</head>
<body>
<div class="setup-card">
    <div class="setup-header">
        <h3 class="mb-1">🌴 SWORAM Website Setup</h3>
        <p class="mb-0 opacity-75">One-time installation wizard</p>
    </div>

    <?php if ($errors): ?>
    <div class="alert alert-danger">
        <h6>Errors:</h6>
        <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <?php foreach ($success as $s): ?><div><?= $s ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($errors)): ?>
    <div class="alert alert-warning">
        <h6>⚠️ Important — Do these now:</h6>
        <ol class="mb-0">
            <li><strong>Delete <code>setup.php</code></strong> from your server immediately!</li>
            <li>Go to <a href="admin/login.php">Admin Panel</a> and login with <code>admin</code> / <code>Admin@123</code></li>
            <li>Change your password under <strong>Admin → Profile</strong></li>
            <li>Update your site settings under <strong>Admin → Site Settings</strong></li>
        </ol>
    </div>
    <div class="d-flex gap-3 mt-3">
        <a href="admin/login.php" class="btn btn-success">Go to Admin Panel</a>
        <a href="index.php" class="btn btn-outline-secondary">View Website</a>
    </div>
    <?php else: ?>
    <p>Please fix the errors above and <a href="setup.php">run setup again</a>.</p>
    <?php endif; ?>
</div>
</body>
</html>
