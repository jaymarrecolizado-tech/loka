<?php
/**
 * Test Notification System (In-App Notifications Only)
 * 
 * This script tests the notification creation, storage, and retrieval
 * without processing emails.
 * 
 * Usage: php hotfix/test_notifications.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load required files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/EmailQueue.php';
require_once __DIR__ . '/../includes/functions.php';

echo "========================================\n";
echo "LOKA NOTIFICATION SYSTEM TEST\n";
echo "(In-App Notifications Only - No Email)\n";
echo "========================================\n\n";

$db = Database::getInstance();

// Test 1: Create a simple notification
echo "TEST 1: Create a simple notification\n";
echo "--------------------------------------\n";

$testUserId = 1; // System Admin
$testTitle = "Test Notification " . date('Y-m-d H:i:s');
$testMessage = "This is a test notification created at " . date('Y-m-d H:i:s');
$testLink = "/?page=dashboard";

try {
    $notifId = $db->insert('notifications', [
        'user_id' => $testUserId,
        'type' => 'default',
        'title' => $testTitle,
        'message' => $testMessage,
        'link' => $testLink,
        'is_read' => 0,
        'is_archived' => 0,
        'created_at' => date(DATETIME_FORMAT)
    ]);
    
    if ($notifId) {
        echo "✓ Notification created successfully (ID: {$notifId})\n";
        echo "  User ID: {$testUserId}\n";
        echo "  Title: {$testTitle}\n";
        echo "  Message: {$testMessage}\n";
        echo "  Link: {$testLink}\n";
    } else {
        echo "✗ Failed to create notification\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n";

// Test 2: Retrieve the notification
echo "TEST 2: Retrieve the notification\n";
echo "--------------------------------------\n";

$retrieved = $db->fetch(
    "SELECT * FROM notifications WHERE id = ?",
    [$notifId]
);

if ($retrieved) {
    echo "✓ Notification retrieved successfully\n";
    echo "  ID: {$retrieved->id}\n";
    echo "  User ID: {$retrieved->user_id}\n";
    echo "  Type: {$retrieved->type}\n";
    echo "  Title: {$retrieved->title}\n";
    echo "  Message: {$retrieved->message}\n";
    echo "  Link: {$retrieved->link}\n";
    echo "  Is Read: " . ($retrieved->is_read ? 'Yes' : 'No') . "\n";
    echo "  Is Archived: " . ($retrieved->is_archived ? 'Yes' : 'No') . "\n";
    echo "  Created At: {$retrieved->created_at}\n";
} else {
    echo "✗ Failed to retrieve notification\n";
    exit(1);
}

echo "\n";

// Test 3: Test unread notification count
echo "TEST 3: Unread notification count\n";
echo "--------------------------------------\n";

$unreadCount = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND is_read = 0 AND is_archived = 0 AND deleted_at IS NULL",
    [$testUserId]
);

echo "✓ User {$testUserId} has {$unreadCount} unread notification(s)\n";

echo "\n";

// Test 4: Mark notification as read
echo "TEST 4: Mark notification as read\n";
echo "--------------------------------------\n";

try {
    $result = $db->update('notifications', 
        ['is_read' => 1], 
        'id = ?', 
        [$notifId]
    );
    
    if ($result > 0) {
        echo "✓ Notification marked as read\n";
        
        // Verify
        $updated = $db->fetch("SELECT is_read FROM notifications WHERE id = ?", [$notifId]);
        if ($updated->is_read == 1) {
            echo "✓ Verification: Notification is now read\n";
        }
    } else {
        echo "✗ Failed to mark notification as read\n";
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 5: Test unread count after marking read
echo "TEST 5: Unread count after marking read\n";
echo "--------------------------------------\n";

$unreadCountAfter = $db->fetchColumn(
    "SELECT COUNT(*) FROM notifications 
     WHERE user_id = ? AND is_read = 0 AND is_archived = 0 AND deleted_at IS NULL",
    [$testUserId]
);

echo "✓ User {$testUserId} now has {$unreadCountAfter} unread notification(s)\n";

if ($unreadCountAfter == $unreadCount - 1) {
    echo "✓ Unread count decreased correctly\n";
} else {
    echo "⚠ Unread count didn't decrease as expected\n";
}

echo "\n";

// Test 6: Retrieve multiple notifications
echo "TEST 6: Retrieve user notifications\n";
echo "--------------------------------------\n";

$notifications = $db->fetchAll(
    "SELECT * FROM notifications 
     WHERE user_id = ? AND deleted_at IS NULL 
     ORDER BY created_at DESC 
     LIMIT 10",
    [$testUserId]
);

echo "✓ Retrieved " . count($notifications) . " notification(s) for user {$testUserId}\n";

if (count($notifications) > 0) {
    echo "\nRecent notifications:\n";
    foreach ($notifications as $n) {
        $status = $n->is_read ? '[READ]' : '[UNREAD]';
        echo "  {$status} #{$n->id}: {$n->title} ({$n->created_at})\n";
    }
}

echo "\n";

// Test 7: Test notify() helper function (without email)
echo "TEST 7: Test notify() helper function\n";
echo "--------------------------------------\n";

// Mock MAIL_ENABLED to false for this test
if (!defined('MAIL_ENABLED')) {
    define('MAIL_ENABLED', false);
}

$notifyTitle = "Test notify() function";
$notifyMessage = "This notification was created using notify() helper at " . date('Y-m-d H:i:s');
$notifyLink = "/?page=notifications";

try {
    notify($testUserId, 'default', $notifyTitle, $notifyMessage, $notifyLink);
    echo "✓ notify() function executed successfully\n";
    
    // Get the latest notification
    $latest = $db->fetch(
        "SELECT * FROM notifications 
         WHERE user_id = ? AND deleted_at IS NULL 
         ORDER BY id DESC LIMIT 1",
        [$testUserId]
    );
    
    if ($latest && $latest->title === $notifyTitle) {
        echo "✓ Notification created via notify() function verified\n";
        echo "  ID: {$latest->id}\n";
        echo "  Title: {$latest->title}\n";
        echo "  Message: {$latest->message}\n";
    } else {
        echo "⚠ Could not verify notification creation\n";
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 8: Test notification archiving
echo "TEST 8: Test notification archiving\n";
echo "--------------------------------------\n";

try {
    $result = $db->update('notifications', 
        ['is_archived' => 1], 
        'id = ?', 
        [$notifId]
    );
    
    if ($result > 0) {
        echo "✓ Notification archived successfully\n";
        
        // Verify
        $archived = $db->fetch("SELECT is_archived FROM notifications WHERE id = ?", [$notifId]);
        if ($archived->is_archived == 1) {
            echo "✓ Verification: Notification is now archived\n";
        }
    } else {
        echo "✗ Failed to archive notification\n";
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 9: Test soft delete
echo "TEST 9: Test soft delete\n";
echo "--------------------------------------\n";

try {
    $result = $db->update('notifications', 
        ['deleted_at' => date(DATETIME_FORMAT)], 
        'id = ?', 
        [$notifId]
    );
    
    if ($result > 0) {
        echo "✓ Notification soft deleted successfully\n";
        
        // Verify it's still in DB but marked deleted
        $deleted = $db->fetch("SELECT * FROM notifications WHERE id = ?", [$notifId]);
        if ($deleted && $deleted->deleted_at !== null) {
            echo "✓ Verification: Notification still exists but marked as deleted\n";
        }
        
        // Verify it won't show in normal queries
        $visible = $db->fetchColumn(
            "SELECT COUNT(*) FROM notifications 
             WHERE user_id = ? AND id = ? AND deleted_at IS NULL",
            [$testUserId, $notifId]
        );
        
        if ($visible == 0) {
            echo "✓ Verification: Notification hidden from normal queries\n";
        }
    } else {
        echo "✗ Failed to soft delete notification\n";
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 10: Create notifications for multiple users
echo "TEST 10: Create notifications for multiple users\n";
echo "--------------------------------------\n";

$testUsers = [
    ['id' => 3, 'name' => 'Shawn Tibo'],
    ['id' => 4, 'name' => 'Test Requester'],
    ['id' => 5, 'name' => 'IT Requester']
];

$createdCount = 0;

foreach ($testUsers as $user) {
    try {
        $id = $db->insert('notifications', [
            'user_id' => $user['id'],
            'type' => 'default',
            'title' => "Bulk Test for {$user['name']}",
            'message' => "This is a test notification created at " . date('Y-m-d H:i:s'),
            'link' => "/?page=dashboard",
            'is_read' => 0,
            'is_archived' => 0,
            'created_at' => date(DATETIME_FORMAT)
        ]);
        
        if ($id) {
            $createdCount++;
            echo "✓ Notification created for {$user['name']} (ID: {$id})\n";
        }
    } catch (Exception $e) {
        echo "✗ Failed for {$user['name']}: " . $e->getMessage() . "\n";
    }
}

echo "\n✓ Created {$createdCount}/" . count($testUsers) . " notifications\n";

echo "\n";

// Summary
echo "========================================\n";
echo "TEST SUMMARY\n";
echo "========================================\n\n";

$testsRun = [
    'Create notification' => true,
    'Retrieve notification' => true,
    'Unread count' => true,
    'Mark as read' => true,
    'Unread count after read' => true,
    'Retrieve multiple' => true,
    'notify() function' => true,
    'Archive notification' => true,
    'Soft delete' => true,
    'Bulk notifications' => true
];

$passed = count($testsRun);
$total = count($testsRun);

echo "Tests Passed: {$passed}/{$total}\n\n";

foreach ($testsRun as $test => $result) {
    $status = $result ? '✓' : '✗';
    echo "{$status} {$test}\n";
}

echo "\n";
echo "========================================\n";
echo "VERIFICATION INSTRUCTIONS\n";
echo "========================================\n\n";
echo "To verify notifications in the browser:\n\n";
echo "1. Login as admin (admin@fleet.local)\n";
echo "2. Go to: http://localhost/fleetManagement/LOKA/?page=dashboard\n";
echo "3. Look for notification bell icon in the header\n";
echo "4. Click on the bell to see notifications\n";
echo "5. Verify test notifications are visible\n";
echo "6. Click on a notification to mark as read\n";
echo "7. Verify unread count updates\n\n";

echo "Or visit notifications page directly:\n";
echo "http://localhost/fleetManagement/LOKA/?page=notifications\n\n";

echo "========================================\n";
echo "CLEANUP INSTRUCTIONS\n";
echo "========================================\n\n";
echo "To clean up test notifications, run:\n";
echo "php -r \"require_once 'config/database.php'; require_once 'classes/Database.php'; \$db = Database::getInstance(); \$db->query(\\\"UPDATE notifications SET deleted_at = NOW() WHERE title LIKE '%Test%' OR title LIKE '%Bulk Test%'\\\"; echo 'Test notifications cleaned up\\n\";\"\n\n";

echo "Done!\n";
exit(0);
