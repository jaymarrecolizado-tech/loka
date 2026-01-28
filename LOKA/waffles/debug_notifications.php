<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/classes/Database.php';

$db = Database::getInstance();
$testUserId = 1;

echo "Current notifications for user {$testUserId}:\n\n";

$all = $db->fetchAll(
    "SELECT id, type, title, is_read, is_archived, deleted_at 
     FROM notifications 
     WHERE user_id = ? 
     ORDER BY id DESC LIMIT 10",
    [$testUserId]
);

foreach ($all as $n) {
    echo "ID: {$n->id} | Read: {$n->is_read} | Archived: {$n->is_archived} | Deleted: " . ($n->deleted_at ? 'YES' : 'NO') . "\n";
}
