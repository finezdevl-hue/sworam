<?php
// admin/includes/auth.php
require_once dirname(dirname(__DIR__)) . '/config/functions.php';

if (session_status() === PHP_SESSION_NONE) session_start();

function requireAdmin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ' . getAdminBase() . 'login.php');
        exit;
    }
}

function getAdminBase() {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $adminPos = strpos($scriptName, '/admin/');

    if ($adminPos !== false) {
        return substr($scriptName, 0, $adminPos + strlen('/admin/'));
    }

    return 'admin/';
}

function adminLogin($username, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        return true;
    }
    return false;
}

function adminLogout() {
    session_destroy();
    header('Location: login.php');
    exit;
}
