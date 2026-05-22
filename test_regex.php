<?php
require 'config/functions.php';
$db = getDB();
$stmt = $db->query("SELECT description FROM news WHERE id=31");
$desc = $stmt->fetchColumn();

if (preg_match('/<img[^>]+src="([^"]+)"[^>]*>/i', $desc, $matches)) {
    $imgSrc = $matches[1];
    $desc = preg_replace('/<figure[^>]*>.*?<img[^>]+src="' . preg_quote($imgSrc, '/') . '"[^>]*>.*?<\/figure>/is', '', $desc, 1);
    if (strpos($desc, '<img') !== false) {
        echo "IMAGE STILL THERE\n";
    } else {
        echo "IMAGE REMOVED\n";
    }
} else {
    echo "NO IMAGE FOUND\n";
}
