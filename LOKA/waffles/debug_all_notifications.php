<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/classes/Database.php';

$db = Database::getInstance();
$testUserId = 1;

echo "All non-deleted notifications for user {$testUserId}:\n\n";

$all = $db->fetchAll(
    "SELECT id, type, title, is_read, is_archived 
     FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL",
    [$testUserId]
);

echo "Total: " . count($all) . "\n\n";

foreach ($all as $n) {
    echo "ID: {$n->id} | Type: {$n->type} | Read: {$n->is_read} | Archived: {$n->is_archived}\n";
}
