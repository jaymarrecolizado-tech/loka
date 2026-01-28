<?php
/**
 * LOKA - Test Email Sending
 *
 * Simple script to test email configuration and send a test email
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

echo "=== Email Configuration Test ===\n\n";

// Check configuration
echo "[1] Checking email configuration...\n";
echo "  MAIL_ENABLED: " . (MAIL_ENABLED ? 'Yes' : 'No') . "\n";
echo "  MAIL_HOST: " . MAIL_HOST . "\n";
echo "  MAIL_PORT: " . MAIL_PORT . "\n";
echo "  MAIL_ENCRYPTION: " . MAIL_ENCRYPTION . "\n";
echo "  MAIL_USERNAME: " . MAIL_USERNAME . "\n";
echo "  MAIL_PASSWORD: " . (empty(MAIL_PASSWORD) ? 'NOT SET (email will not send)' : 'SET') . "\n";
echo "  MAIL_FROM_ADDRESS: " . MAIL_FROM_ADDRESS . "\n";
echo "  MAIL_FROM_NAME: " . MAIL_FROM_NAME . "\n";

if (empty(MAIL_PASSWORD)) {
    echo "\n[ERROR] MAIL_PASSWORD is not configured!\n";
    echo "Please update config/mail.php with your Gmail App Password.\n";
    echo "See docs/EMAIL_CONFIGURATION_GUIDE.md for instructions.\n";
    exit(1);
}

echo "\n[2] Testing email sending...\n";

try {
    $mailer = new Mailer();
    $recipient = 'test@example.com'; // Change to your email for testing

    echo "  Sending test email to: {$recipient}\n";

    $html = '
    <h2>Email Test Successful</h2>
    <p>If you received this email, your LOKA email configuration is working correctly!</p>
    <p><strong>Configuration:</strong></p>
    <ul>
        <li>Host: ' . MAIL_HOST . '</li>
        <li>Port: ' . MAIL_PORT . '</li>
        <li>Username: ' . MAIL_USERNAME . '</li>
    </ul>
    <p>Date: ' . date('Y-m-d H:i:s') . '</p>
    ';

    $subject = 'LOKA Email Test - ' . date('Y-m-d H:i:s');

    $result = $mailer->send($recipient, $subject, $html, 'Test Recipient');

    if ($result) {
        echo "\n[SUCCESS] Test email sent successfully!\n";
        echo "Please check your inbox (and spam folder) at {$recipient}\n";
    } else {
        echo "\n[FAILED] Test email failed to send\n";
        $errors = $mailer->getErrors();
        echo "Errors:\n";
        foreach ($errors as $error) {
            echo "  - {$error}\n";
        }
    }
} catch (Exception $e) {
    echo "\n[ERROR] Exception: " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n=== Test Complete ===\n";
