<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/classes/Database.php';

$db = Database::getInstance();
$testUserId = 1;

echo "================================================================================\n";
echo "NOTIFICATION FIX VERIFICATION\n";
echo "================================================================================\n\n";

echo "Checking existing notifications for user {$testUserId}...\n";

$existingUnread = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND is_read = 0 AND is_archived = 0 AND deleted_at IS NULL",
    [$testUserId]
);
echo "✓ Existing unread notifications: {$existingUnread}\n\n";

echo "Creating test notifications...\n";

$unreadNotifId = $db->insert('notifications', [
    'user_id' => $testUserId,
    'type' => 'test_fix',
    'title' => 'Unread Notification Test',
    'message' => 'This should appear in inbox and dropdown',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
echo "✓ Created unread notification #{$unreadNotifId}\n";

$readNotifId = $db->insert('notifications', [
    'user_id' => $testUserId,
    'type' => 'test_fix',
    'title' => 'Read Notification Test',
    'message' => 'This should NOT appear in inbox/dropdown',
    'is_read' => 1,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
echo "✓ Created read notification #{$readNotifId}\n";

$archivedNotifId = $db->insert('notifications', [
    'user_id' => $testUserId,
    'type' => 'test_fix',
    'title' => 'Archived Notification Test',
    'message' => 'This should appear in Archive only',
    'is_read' => 0,
    'is_archived' => 1,
    'created_at' => date(DATETIME_FORMAT)
]);
echo "✓ Created archived notification #{$archivedNotifId}\n";

$deletedNotifId = $db->insert('notifications', [
    'user_id' => $testUserId,
    'type' => 'test_fix',
    'title' => 'Deleted Notification Test',
    'message' => 'This should appear NOWHERE',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT),
    'deleted_at' => date(DATETIME_FORMAT)
]);
echo "✓ Created soft-deleted notification #{$deletedNotifId}\n";

echo "\n================================================================================\n";
echo "TESTING QUERIES\n";
echo "================================================================================\n\n";

$expectedUnread = $existingUnread + 1;

echo "1. Header Dropdown Query (should return {$expectedUnread} - unread only):\n";
$dropdownCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND is_read = 0 AND is_archived = 0 AND deleted_at IS NULL 
     LIMIT 5",
    [$testUserId]
);
echo "   Result: {$dropdownCount} notification(s)\n";
echo "   " . ($dropdownCount === $expectedUnread ? "✅ PASS" : "❌ FAIL - Expected {$expectedUnread}") . "\n\n";

echo "2. Unread Count Query (should return {$expectedUnread}):\n";
$unreadCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND is_read = 0 AND is_archived = 0 AND deleted_at IS NULL",
    [$testUserId]
);
echo "   Result: {$unreadCount} notification(s)\n";
echo "   " . ($unreadCount === $expectedUnread ? "✅ PASS" : "❌ FAIL - Expected {$expectedUnread}") . "\n\n";

echo "3. Inbox Query (should return {$expectedUnread} - unread, not archived):\n";
$inboxCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_read = 0 AND is_archived = 0",
    [$testUserId]
);
echo "   Result: {$inboxCount} notification(s)\n";
echo "   " . ($inboxCount === $expectedUnread ? "✅ PASS" : "❌ FAIL - Expected {$expectedUnread}") . "\n\n";

echo "4. Archive Query (should return 1):\n";
$archiveCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_archived = 1",
    [$testUserId]
);
echo "   Result: {$archiveCount} notification(s)\n";
echo "   " . ($archiveCount === 1 ? "✅ PASS" : "❌ FAIL") . "\n\n";

$expectedAll = $existingUnread + 3;

echo "5. All Query (should return {$expectedAll} - unread, read, archived, excluding deleted):\n";
$allCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL",
    [$testUserId]
);
echo "   Result: {$allCount} notification(s)\n";
echo "   " . ($allCount === $expectedAll ? "✅ PASS" : "❌ FAIL - Expected {$expectedAll}") . "\n\n";

echo "================================================================================\n";
echo "CLEANUP\n";
echo "================================================================================\n\n";

$stmt = $db->query(
    "DELETE FROM notifications WHERE type = 'test_fix' AND user_id = ?",
    [$testUserId]
);
$deletedCount = $stmt->rowCount();
echo "✓ Cleaned up {$deletedCount} test notifications\n";

echo "\n================================================================================\n";
echo "VERIFICATION COMPLETE\n";
echo "================================================================================\n";
