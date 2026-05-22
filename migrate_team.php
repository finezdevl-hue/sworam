<?php
require 'config/functions.php';
$db = getDB();

// Fetch the 2026 team meta
$stmt = $db->query("SELECT meta_value FROM wp_postmeta WHERE post_id = 129 AND meta_key = '_tmm_head'");
$meta = $stmt->fetchColumn();

if ($meta) {
    $members = unserialize($meta);
    if (is_array($members)) {
        $insertStmt = $db->prepare("INSERT INTO members (name, designation, short_bio, photo, sort_order, status) VALUES (?, ?, ?, ?, ?, 1)");
        foreach ($members as $index => $member) {
            $name = trim($member['_tmm_firstname'] . ' ' . $member['_tmm_lastname']);
            $designation = $member['_tmm_job'] ?? '';
            $bio = $member['_tmm_desc'] ?? '';
            $photo = $member['_tmm_photo'] ?? '';
            
            $insertStmt->execute([$name, $designation, $bio, $photo, $index]);
            echo "Inserted $name\n";
        }
    }
}
// Delete the dummy member from members table if it exists
$db->query("DELETE FROM members WHERE name = 'John Doe'");
echo "Done.";
