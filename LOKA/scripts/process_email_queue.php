<?php
/**
 * LOKA - Email Queue Processor Runner
 *
 * Manually run this script to process pending emails
 * Intended for: Testing and manual email queue clearing
 */

// Prevent web access
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('CLI access only');
}

// Change to LOKA directory
chdir(dirname(__DIR__));

echo "=== LOKA Email Queue Processor ===\n\n";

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

// Check configuration
echo "[1] Checking email configuration...\n";
if (empty(MAIL_PASSWORD)) {
    echo "  WARNING: MAIL_PASSWORD is not configured!\n";
    echo "  Emails will NOT be sent until password is set.\n";
    echo "  See docs/EMAIL_CONFIGURATION_GUIDE.md for instructions.\n\n";

    // Still show queue stats
    echo "[2] Current email queue status:\n";
    $db = Database::getInstance();
    $stats = $db->fetchAll("SELECT status, COUNT(*) as count FROM email_queue GROUP BY status");
    foreach ($stats as $stat) {
        echo "  {$stat->status}: {$stat->count}\n";
    }

    echo "\n[3] Recent pending emails (last 5):\n";
    $pending = $db->fetchAll(
        "SELECT id, to_email, subject, created_at, error_message
         FROM email_queue
         WHERE status = 'pending'
         ORDER BY created_at DESC
         LIMIT 5"
    );
    foreach ($pending as $email) {
        echo "  #{$email->id} - {$email->to_email} - {$email->subject}\n";
        if ($email->error_message) {
            echo "    Error: {$email->error_message}\n";
        }
    }

    echo "\nTo configure email, edit config/mail.php and set MAIL_PASSWORD.\n";
    echo "Then run this script again to send pending emails.\n";
    exit(1);
}

echo "  ✓ MAIL_PASSWORD configured\n";
echo "  ✓ MAIL_HOST: " . MAIL_HOST . "\n";
echo "  ✓ MAIL_USERNAME: " . MAIL_USERNAME . "\n";
echo "  ✓ MAIL_FROM: " . MAIL_FROM_ADDRESS . "\n\n";

// Process queue
try {
    $queue = new EmailQueue();
    $statsBefore = $queue->getStats();

    echo "[2] Current queue status:\n";
    echo "  Pending: {$statsBefore['pending']}\n";
    echo "  Processing: {$statsBefore['processing']}\n";
    echo "  Sent: {$statsBefore['sent']}\n";
    echo "  Failed: {$statsBefore['failed']}\n";
    echo "  Recent failures: {$statsBefore['recent_failures']}\n\n";

    if ($statsBefore['pending'] == 0) {
        echo "[3] No pending emails to process.\n";
        exit(0);
    }

    echo "[3] Processing email queue...\n";
    $results = $queue->process(50);

    echo "  Sent: {$results['sent']}\n";
    echo "  Failed: {$results['failed']}\n";
    echo "  Skipped: {$results['skipped']}\n\n";

    $statsAfter = $queue->getStats();

    echo "[4] Queue status after processing:\n";
    echo "  Pending: {$statsAfter['pending']}\n";
    echo "  Sent: {$statsAfter['sent']}\n";
    echo "  Failed: {$statsAfter['failed']}\n\n";

    if ($results['sent'] > 0) {
        echo "[SUCCESS] {$results['sent']} email(s) sent successfully!\n";
    }

    if ($results['failed'] > 0) {
        echo "[WARNING] {$results['failed']} email(s) failed to send.\n";
        echo "Check logs/error_log for details.\n";

        // Show failed emails
        $failed = Database::getInstance()->fetchAll(
            "SELECT id, to_email, subject, error_message, attempts
             FROM email_queue
             WHERE status = 'failed'
             ORDER BY updated_at DESC
             LIMIT 5"
        );

        if (!empty($failed)) {
            echo "\nFailed emails (last 5):\n";
            foreach ($failed as $email) {
                echo "  #{$email->id} - {$email->to_email} - {$email->subject}\n";
                echo "    Attempts: {$email->attempts}\n";
                echo "    Error: {$email->error_message}\n";
            }
        }
    }

} catch (Exception $e) {
    echo "\n[ERROR] " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\n=== Email Processing Complete ===\n";
