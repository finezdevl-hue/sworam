<?php
require 'config/functions.php';
$db = getDB();

// Fetch attachments that are images
$stmt = $db->query("SELECT post_title, guid, post_date FROM wp_posts WHERE post_type = 'attachment' AND post_mime_type LIKE 'image/%'");
$attachments = $stmt->fetchAll();

$insertStmt = $db->prepare("INSERT INTO gallery (title, image, created_at, album) VALUES (?, ?, ?, 'General')");

$count = 0;
foreach ($attachments as $att) {
    $url = $att['guid'];
    $title = $att['post_title'];
    
    // Skip logos, icons, and small UI elements
    if (stripos($url, 'logo') !== false || stripos($title, 'logo') !== false) continue;
    if (stripos($url, 'icon') !== false || stripos($title, 'icon') !== false) continue;
    if (stripos($url, 'banner') !== false) continue;
    if (stripos($url, 'cropped-') !== false) continue;
    
    // Skip if already inserted
    $checkStmt = $db->prepare("SELECT COUNT(*) FROM gallery WHERE image = ?");
    $checkStmt->execute([$url]);
    if ($checkStmt->fetchColumn() > 0) continue;
    
    $insertStmt->execute([$title, $url, $att['post_date']]);
    $count++;
}

echo "Inserted $count images into the gallery.";
