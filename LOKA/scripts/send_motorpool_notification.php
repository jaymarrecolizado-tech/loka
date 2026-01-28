<?php
/**
 * LOKA - Send Motorpool Head Notification for Request #1
 *
 * Manually sends notification to motorpool head for request created before fix
 */

// Load configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/mail.php';

// Load classes
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Security.php';
require_once __DIR__ . '/../classes/Mailer.php';
require_once __DIR__ . '/../classes/EmailQueue.php';

echo "=== Sending Motorpool Head Notification for Request #1 ===\n\n";

// Get request details
$db = Database::getInstance();
$request = $db->fetch(
    "SELECT r.*, u.name as requester_name, mh.name as motorpool_head_name, mh.email as motorpool_head_email, mh.id as motorpool_head_id
     FROM requests r
     LEFT JOIN users u ON r.user_id = u.id
     LEFT JOIN users mh ON r.motorpool_head_id = mh.id
     WHERE r.id = 1"
);

if (!$request) {
    echo "ERROR: Request #1 not found\n";
    exit(1);
}

echo "[1] Request Details:\n";
echo "  Requester: {$request->requester_name}\n";
echo "  Destination: {$request->destination}\n";
echo "  Start: {$request->start_datetime}\n";
echo "  Motorpool Head: {$request->motorpool_head_name} ({$request->motorpool_head_email})\n\n";

// Check if motorpool head has already received notification for this request
$existingNotif = $db->fetch(
    "SELECT id FROM notifications
     WHERE user_id = ? AND type = 'request_submitted_motorpool'
     AND link LIKE '%id=1%'
     LIMIT 1",
    [$request->motorpool_head_id]
);

if ($existingNotif) {
    echo "[2] Motorpool head already received notification for this request.\n";
    echo "  Skipping duplicate notification.\n";
    exit(0);
}

echo "[2] Motorpool head has NOT been notified yet.\n";
echo "  Sending notification now...\n\n";

// Send notification
$startDatetime = strtotime($request->start_datetime);
$message = "{$request->requester_name} submitted a vehicle request for {$request->destination} on " . date('M j, Y', $startDatetime) . ". This request is now pending department approval.";
$link = '/?page=approvals&action=view&id=1';
$title = 'New Vehicle Request Submitted';

try {
    // System notification
    $notifId = $db->insert('notifications', [
        'user_id' => $request->motorpool_head_id,
        'type' => 'request_submitted_motorpool',
        'title' => $title,
        'message' => $message,
        'link' => $link,
        'is_read' => 0,
        'created_at' => date(DATETIME_FORMAT)
    ]);

    echo "  ✓ System notification created (#{$notifId})\n";

    // Email notification
    $queue = new EmailQueue();
    $emailId = $queue->queueTemplate(
        $request->motorpool_head_email,
        'request_submitted_motorpool',
        [
            'message' => $message,
            'link' => $link,
            'link_text' => 'View Details'
        ],
        $request->motorpool_head_name,
        5,
        1
    );

    echo "  ✓ Email notification queued (#{$emailId})\n\n";

    echo "[SUCCESS] Motorpool head notification sent!\n";
    echo "  System notification: #{$notifId}\n";
    echo "  Email queue: #{$emailId}\n";
    echo "  Recipient: {$request->motorpool_head_name} ({$request->motorpool_head_email})\n";

} catch (Exception $e) {
    echo "[ERROR] Failed to send notification: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n=== Complete ===\n";
