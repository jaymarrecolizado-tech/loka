<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/classes/Database.php';

$db = Database::getInstance();

echo "================================================================================\n";
echo "NOTIFICATIONS TABLE STRUCTURE\n";
echo "================================================================================\n\n";

$columns = $db->fetchAll('SHOW COLUMNS FROM notifications');

echo "Columns:\n";
foreach ($columns as $c) {
    echo "  - {$c->Field} ({$c->Type}) NULL: {$c->Null} Default: {$c->Default}\n";
}

echo "\n================================================================================\n";
echo "CURRENT DATA SAMPLE\n";
echo "================================================================================\n\n";

$sample = $db->fetchAll('SELECT * FROM notifications ORDER BY id DESC LIMIT 5');

if (empty($sample)) {
    echo "No notifications found.\n";
} else {
    foreach ($sample as $row) {
        echo "ID: {$row->id} | User: {$row->user_id} | Type: {$row->type} | Read: {$row->is_read}";
        if (isset($row->is_archived)) echo " | Archived: {$row->is_archived}";
        if (isset($row->deleted_at)) echo " | Deleted: {$row->deleted_at}";
        echo "\n";
    }
}

echo "\n================================================================================\n";
echo "UNREAD COUNT FOR ALL USERS\n";
echo "================================================================================\n\n";

$users = $db->fetchAll('SELECT id, name FROM users WHERE status = "active" LIMIT 10');

foreach ($users as $user) {
    // Check basic query without is_archived
    $count1 = $db->fetchColumn(
        "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0",
        [$user->id]
    );
    
    // Check query with deleted_at
    $count2 = $db->fetchColumn(
        "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0 AND deleted_at IS NULL",
        [$user->id]
    );
    
    echo "User {$user->id} ({$user->name}):\n";
    echo "  - Basic count: {$count1}\n";
    echo "  - With deleted_at: {$count2}\n";
    
    // Check if is_archived column exists
    try {
        $count3 = $db->fetchColumn(
            "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0 AND deleted_at IS NULL AND is_archived = 0",
            [$user->id]
        );
        echo "  - With is_archived: {$count3}\n";
    } catch (Exception $e) {
        echo "  - With is_archived: COLUMN NOT FOUND\n";
    }
    echo "\n";
}
