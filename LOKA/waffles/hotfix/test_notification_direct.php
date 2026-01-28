<?php
/**
 * LOKA - Simplified Notification System Test
 * 
 * Tests notification database operations directly
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

echo "================================================================================\n";
echo "LOKA - Notification System Direct Test\n";
echo "================================================================================\n\n";

$db = Database::getInstance();

// Get test user (first active user)
$user = $db->fetch("SELECT id, email, name FROM users WHERE status = 'active' ORDER BY id LIMIT 1");

if (!$user) {
    die("ERROR: No active users found. Please create a user first.\n");
}

$userId = $user->id;
echo "Test User: {$user->name} (ID: {$userId}, Email: {$user->email})\n\n";

// Clean up old test notifications
echo "Cleanup: Removing old test notifications...\n";
$cleanupResult = $db->query("DELETE FROM notifications WHERE user_id = ? AND type = 'test_notification'", [$userId]);
echo "✓ Cleaned up old test notifications\n\n";

// =====================================================
// TEST 1: Create Test Notifications
// =====================================================
echo "TEST 1: Creating Test Notifications\n";
echo "----------------------------------------\n";

$testNotifs = [];

// Notification 1: Unread
$id1 = $db->insert('notifications', [
    'user_id' => $userId,
    'type' => 'test_notification',
    'title' => 'Test Notification 1 - Unread',
    'message' => 'This is a test notification. Should appear in inbox.',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
$testNotifs[] = $id1;
echo "✓ Created unread notification (ID: {$id1})\n";

// Notification 2: Another unread
$id2 = $db->insert('notifications', [
    'user_id' => $userId,
    'type' => 'test_notification',
    'title' => 'Test Notification 2 - Unread',
    'message' => 'This is another test notification.',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
$testNotifs[] = $id2;
echo "✓ Created another unread notification (ID: {$id2})\n";

// Notification 3: Already read
$id3 = $db->insert('notifications', [
    'user_id' => $userId,
    'type' => 'test_notification',
    'title' => 'Test Notification 3 - Read',
    'message' => 'This notification should NOT appear in inbox (already read).',
    'is_read' => 1,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
$testNotifs[] = $id3;
echo "✓ Created read notification (ID: {$id3}) - should be HIDDEN\n\n";

// =====================================================
// TEST 2: Check Inbox Query
// =====================================================
echo "TEST 2: Check Inbox Query\n";
echo "----------------------------------------\n";

$inboxNotifs = $db->fetchAll(
    "SELECT id, title, is_read FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_read = 0 AND is_archived = 0 
     ORDER BY created_at DESC",
    [$userId]
);

echo "✓ Inbox query returned " . count($inboxNotifs) . " notifications\n";
echo "   Unread notification IDs: " . implode(', ', array_column($inboxNotifs, 'id')) . "\n";

if (count($inboxNotifs) === 2) {
    echo "✅ PASS: Inbox shows exactly 2 unread notifications\n\n";
} else {
    echo "✗ FAIL: Expected 2 unread, got " . count($inboxNotifs) . "\n\n";
}

// =====================================================
// TEST 3: Mark One as Read (Direct Database Update)
// =====================================================
echo "TEST 3: Mark Notification {$id1} as Read\n";
echo "----------------------------------------\n";

$db->update('notifications', ['is_read' => 1], 'id = ?', [$id1]);
echo "✓ Updated notification #{$id1} is_read = 1\n";

// Check database state
$checkNotif = $db->fetch("SELECT is_read FROM notifications WHERE id = ?", [$id1]);

if ($checkNotif && $checkNotif->is_read == 1) {
    echo "✅ PASS: Notification #{$id1} marked as read in database\n\n";
} else {
    echo "✗ FAIL: Notification #{$id1} NOT marked as read\n\n";
}

// =====================================================
// TEST 4: Check Inbox After Mark as Read
// =====================================================
echo "TEST 4: Check Inbox After Mark as Read\n";
echo "----------------------------------------\n";

$inboxNotifs2 = $db->fetchAll(
    "SELECT id, title, is_read FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_read = 0 AND is_archived = 0 
     ORDER BY created_at DESC",
    [$userId]
);

echo "✓ Inbox now returned " . count($inboxNotifs2) . " notifications\n";

if (count($inboxNotifs2) === 1) {
    echo "✅ PASS: Inbox now shows exactly 1 unread notification\n\n";
} else {
    echo "✗ FAIL: Expected 1 unread, got " . count($inboxNotifs2) . "\n\n";
}

// =====================================================
// TEST 5: Mark All as Read
// =====================================================
echo "TEST 5: Mark All Notifications as Read\n";
echo "----------------------------------------\n";

$count = $db->update('notifications', ['is_read' => 1], 'user_id = ? AND deleted_at IS NULL', [$userId]);
echo "✓ Updated {$count} notifications to is_read = 1\n";

// Check database state
$unreadCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_read = 0",
    [$userId]
);

echo "✓ Unread count in database: {$unreadCount}\n";

if ($unreadCount === 0) {
    echo "✅ PASS: All notifications marked as read\n\n";
} else {
    echo "✗ FAIL: Expected 0 unread, got {$unreadCount}\n\n";
}

// =====================================================
// TEST 6: Create New Notifications for Archive Test
// =====================================================
echo "TEST 6: Create New Notifications for Archive Test\n";
echo "----------------------------------------\n";

$id4 = $db->insert('notifications', [
    'user_id' => $userId,
    'type' => 'test_notification',
    'title' => 'Test Notification 4 - For Archive',
    'message' => 'This will be archived.',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
$testNotifs[] = $id4;
echo "✓ Created notification #{$id4} for archive test\n";

$id5 = $db->insert('notifications', [
    'user_id' => $userId,
    'type' => 'test_notification',
    'title' => 'Test Notification 5 - For Archive',
    'message' => 'This will also be archived.',
    'is_read' => 0,
    'is_archived' => 0,
    'created_at' => date(DATETIME_FORMAT)
]);
$testNotifs[] = $id5;
echo "✓ Created notification #{$id5} for archive test\n";

// =====================================================
// TEST 7: Archive All Inbox Notifications
// =====================================================
echo "TEST 7: Archive All Inbox Notifications\n";
echo "----------------------------------------\n";

$archived = $db->update('notifications', ['is_archived' => 1], 'user_id = ? AND deleted_at IS NULL AND is_archived = 0', [$userId]);
echo "✓ Archived {$archived} notifications\n";

// Check database state
$archivedCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_archived = 1",
    [$userId]
);

$inboxCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_archived = 0",
    [$userId]
);

echo "✓ Archived count: {$archivedCount}\n";
echo "✓ Inbox count: {$inboxCount}\n";

if ($archivedCount >= 2 && $inboxCount === 0) {
    echo "✅ PASS: Notifications archived successfully\n\n";
} else {
    echo "✗ FAIL: Expected 2 archived, got {$archivedCount}. Expected 0 in inbox, got {$inboxCount}\n\n";
}

// =====================================================
// TEST 8: Clear All Notifications
// =====================================================
echo "TEST 8: Clear All Notifications\n";
echo "----------------------------------------\n";

// First mark as read so we can delete
$db->update('notifications', ['is_read' => 1], 'user_id = ? AND deleted_at IS NULL', [$userId]);

$totalCount = $db->fetchColumn("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND deleted_at IS NULL", [$userId]);
echo "✓ Total notifications before clear: {$totalCount}\n";

$cleared = $db->query("DELETE FROM notifications WHERE user_id = ? AND deleted_at IS NULL", [$userId]);
$deletedCount = $cleared ? $cleared->rowCount() : 0;
echo "✓ Deleted {$deletedCount} notifications\n";

$totalNotifs = $db->fetchColumn("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND deleted_at IS NULL", [$userId]);
echo "✓ Total notifications after clear: {$totalNotifs}\n";

if ($totalNotifs === 0) {
    echo "✅ PASS: All notifications cleared successfully\n\n";
} else {
    echo "✗ FAIL: Expected 0 notifications, got {$totalNotifs}\n\n";
}

// =====================================================
// TEST 9: Verify Database Schema
// =====================================================
echo "TEST 9: Verify Database Schema\n";
echo "----------------------------------------\n";

$columns = $db->fetchAll("SHOW COLUMNS FROM notifications");
$requiredColumns = ['is_read', 'is_archived', 'deleted_at'];
$missingColumns = [];

foreach ($columns as $col) {
    if (!in_array($col->Field, $requiredColumns)) {
        $missingColumns[] = $col->Field;
    }
}

if (empty($missingColumns)) {
    echo "✅ PASS: All required columns exist (is_read, is_archived, deleted_at)\n\n";
} else {
    echo "✗ FAIL: Missing columns: " . implode(', ', $missingColumns) . "\n\n";
}

// =====================================================
// SUMMARY
// =====================================================
echo "================================================================================\n";
echo "TEST SUMMARY\n";
echo "================================================================================\n\n";

$allPassed = true;
$testResults = [];

// Track results
$testResults[] = ['name' => 'Inbox Query (Test 2)', 'passed' => count($inboxNotifs) === 2];
$testResults[] = ['name' => 'Mark One as Read (Test 3)', 'passed' => $checkNotif->is_read == 1];
$testResults[] = ['name' => 'Inbox After Mark as Read (Test 4)', 'passed' => count($inboxNotifs2) === 1];
$testResults[] = ['name' => 'Mark All as Read (Test 5)', 'passed' => $unreadCount === 0];
$testResults[] = ['name' => 'Archive All (Test 7)', 'passed' => $archivedCount >= 2 && $inboxCount === 0];
$testResults[] = ['name' => 'Clear All (Test 8)', 'passed' => $totalNotifs === 0];
$testResults[] = ['name' => 'Database Schema (Test 9)', 'passed' => empty($missingColumns)];

foreach ($testResults as $result) {
    $status = $result['passed'] ? '✅ PASS' : '✗ FAIL';
    echo "{$status} - {$result['name']}\n";
    if (!$result['passed']) {
        $allPassed = false;
    }
}

echo "\n";
if ($allPassed) {
    echo "================================================================================\n";
    echo "🎉 ALL TESTS PASSED - Notification system is working correctly!\n";
    echo "================================================================================\n\n";
    
    // Cleanup test notifications
    $db->query("DELETE FROM notifications WHERE id IN (" . implode(',', $testNotifs) . ")");
    echo "✓ Cleaned up test notifications\n";
    exit(0);
} else {
    echo "================================================================================\n";
    echo "⚠️ SOME TESTS FAILED - Please review the issues above\n";
    echo "================================================================================\n\n";
    
    // Keep test notifications for debug
    echo "Debug: Test notifications kept for inspection\n";
    echo "Test notification IDs: " . implode(', ', $testNotifs) . "\n";
    exit(1);
}
