<?php
/**
 * LOKA - Notification System Test Suite
 * 
 * Tests notification functionality after AJAX fix
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

echo "================================================================================\n";
echo "LOKA - Notification System Test Suite\n";
echo "================================================================================\n\n";

$db = Database::getInstance();

// Get test user (first active user)
$user = $db->fetch("SELECT id, email, name FROM users WHERE status = 'active' ORDER BY id LIMIT 1");

if (!$user) {
    die("ERROR: No active users found. Please create a user first.\n");
}

$userId = $user->id;

// Clean up old test notifications from previous runs
echo "Cleanup: Removing old test notifications...\n";
$cleanupResult = $db->query("DELETE FROM notifications WHERE user_id = ? AND type = 'test_notification'", [$userId]);
echo "✓ Cleaned up old test notifications\n\n";

echo "Test User: {$user->name} (ID: {$userId}, Email: {$user->email})\n\n";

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
// TEST 2: Check Inbox Query (should return 2 unread)
// =====================================================
echo "TEST 2: Check Inbox Query\n";
echo "----------------------------------------\n";

$inboxNotifs = $db->fetchAll(
    "SELECT id, title, is_read FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL AND is_read = 0 AND is_archived = 0 
     ORDER BY created_at DESC",
    [$userId]
);

echo "✓ Inbox returned " . count($inboxNotifs) . " notifications\n";

if (count($inboxNotifs) === 2) {
    echo "✅ PASS: Inbox shows exactly 2 unread notifications\n\n";
} else {
    echo "✗ FAIL: Expected 2 unread, got " . count($inboxNotifs) . "\n\n";
}

// =====================================================
// TEST 3: Simulate AJAX Mark as Read
// =====================================================
echo "TEST 3: Simulate AJAX Mark as Read\n";
echo "----------------------------------------\n";

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
$_SERVER['QUERY_STRING'] = "action=read&id={$id1}";
$_GET['action'] = 'read';
$_GET['id'] = $id1;

// Simulate request to read.php
chdir(__DIR__ . '/../pages/notifications');
ob_start();
require_once __DIR__ . '/../pages/notifications/read.php';
ob_end_flush();

echo "✓ Executed read.php for notification #{$id1}\n";

// Check database state
$checkNotif = $db->fetch("SELECT is_read FROM notifications WHERE id = ?", [$id1]);

if ($checkNotif && $checkNotif->is_read == 1) {
    echo "✅ PASS: Notification #{$id1} marked as read in database\n\n";
} else {
    echo "✗ FAIL: Notification #{$id1} NOT marked as read\n\n";
}

// =====================================================
// TEST 4: Check Inbox Again (should return 1 unread)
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
// TEST 5: Simulate AJAX Mark All Read
// =====================================================
echo "TEST 5: Simulate AJAX Mark All Read\n";
echo "----------------------------------------\n";

$_SERVER['QUERY_STRING'] = "action=read-all-ajax";
$_GET['action'] = 'read-all-ajax';

// Simulate POST data
$_POST['csrf_token'] = 'test_token_' . time();
$_POST['view'] = 'inbox';

ob_start();
require_once __DIR__ . '/../pages/notifications/read-all-ajax.php';
$output = ob_get_clean();
ob_end_flush();

echo "✓ Executed read-all-ajax.php\n";
echo "  Output: {$output}\n";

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
// TEST 6: Simulate AJAX Archive All
// =====================================================
echo "TEST 6: Create New Notifications for Archive Test\n";
echo "----------------------------------------\n";

// Create new notifications to archive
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

$_SERVER['QUERY_STRING'] = "action=archive-all-ajax&view=inbox";
$_GET['action'] = 'archive-all-ajax';
$_GET['view'] = 'inbox';

ob_start();
require_once __DIR__ . '/../pages/notifications/archive-all-ajax.php';
$output = ob_get_clean();
ob_end_flush();

echo "✓ Executed archive-all-ajax.php\n";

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
// TEST 7: Simulate AJAX Clear All
// =====================================================
echo "TEST 7: Simulate AJAX Clear All\n";
echo "----------------------------------------\n";

// Mark as read first so we can clear
$db->update('notifications', ['is_read' => 1], 'user_id = ? AND deleted_at IS NULL', [$userId]);

$_SERVER['QUERY_STRING'] = "action=delete-all-ajax&view=inbox";
$_GET['action'] = 'delete-all-ajax';
$_GET['view'] = 'inbox';

ob_start();
require_once __DIR__ . '/../pages/notifications/delete-all-ajax.php';
$output = ob_get_clean();
ob_end_flush();

echo "✓ Executed delete-all-ajax.php\n";

// Check database state
$totalNotifs = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND deleted_at IS NULL",
    [$userId]
);

echo "✓ Total notifications in inbox: {$totalNotifs}\n";

if ($totalNotifs === 0) {
    echo "✅ PASS: All notifications cleared successfully\n\n";
} else {
    echo "✗ FAIL: Expected 0 notifications, got {$totalNotifs}\n\n";
}

// =====================================================
// TEST 8: Check Unread Notification Count Function
// =====================================================
echo "TEST 8: Test unreadNotificationCount() Function\n";
echo "----------------------------------------\n";

require_once __DIR__ . '/../includes/functions.php';

$unread = unreadNotificationCount();
echo "✓ unreadNotificationCount() returned: {$unread}\n";

$expected = 0; // Should be 0 after we cleared all

if ($unread === $expected) {
    echo "✅ PASS: Unread count is correct ({$unread})\n\n";
} else {
    echo "✗ FAIL: Expected unread count {$expected}, got {$unread}\n\n";
}

// =====================================================
// TEST 9: Verify Database Constraints
// =====================================================
echo "TEST 9: Verify Database Schema\n";
echo "----------------------------------------\n";

$columns = $db->fetchAll("SHOW COLUMNS FROM notifications");
echo "✓ Notifications table columns:\n";
foreach ($columns as $col) {
    echo "  - {$col->Field} ({$col->Type})\n";
}

// Check if is_read column exists
$hasIsRead = false;
foreach ($columns as $col) {
    if ($col->Field === 'is_read') {
        $hasIsRead = true;
        break;
    }
}

if ($hasIsRead) {
    echo "✅ PASS: is_read column exists\n\n";
} else {
    echo "✗ FAIL: is_read column NOT FOUND\n\n";
}

// Check if is_archived column exists
$hasIsArchived = false;
foreach ($columns as $col) {
    if ($col->Field === 'is_archived') {
        $hasIsArchived = true;
        break;
    }
}

if ($hasIsArchived) {
    echo "✅ PASS: is_archived column exists\n\n";
} else {
    echo "✗ FAIL: is_archived column NOT FOUND\n\n";
}

// Check if deleted_at column exists
$hasDeletedAt = false;
foreach ($columns as $col) {
    if ($col->Field === 'deleted_at') {
        $hasDeletedAt = true;
        break;
    }
}

if ($hasDeletedAt) {
    echo "✅ PASS: deleted_at column exists\n\n";
} else {
    echo "✗ FAIL: deleted_at column NOT FOUND\n\n";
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
$testResults[] = ['name' => 'Mark as Read (Test 3)', 'passed' => $checkNotif->is_read == 1];
$testResults[] = ['name' => 'Inbox After Mark Read (Test 4)', 'passed' => count($inboxNotifs2) === 1];
$testResults[] = ['name' => 'Mark All Read (Test 5)', 'passed' => $unreadCount === 0];
$testResults[] = ['name' => 'Archive All (Test 6)', 'passed' => $archivedCount >= 2 && $inboxCount === 0];
$testResults[] = ['name' => 'Clear All (Test 7)', 'passed' => $totalNotifs === 0];
$testResults[] = ['name' => 'Database Schema (Test 9)', 'passed' => $hasIsRead && $hasIsArchived && $hasDeletedAt];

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
    
    // Cleanup test notifications
    $db->query("DELETE FROM notifications WHERE id IN (" . implode(',', $testNotifs) . ")");
    echo "✓ Cleaned up test notifications (keeping for debug)\n";
    exit(1);
}
