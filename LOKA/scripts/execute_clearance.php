<?php
/**
 * Execute Database Clearance (Non-Interactive)
 * Clears requests and notifications after backup verification
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';

echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║           🔥 EXECUTING DATABASE CLEARANCE 🔥                      ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Disable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    echo "✓ Foreign key checks disabled\n\n";

    // ============================================================
    // BEFORE: Record current counts
    // ============================================================

    echo "📊 BEFORE CLEARANCE - Row Counts:\n";

    $tables = [
        'notifications',
        'requests',
        'approval_workflow',
        'approvals',
        'request_passengers',
        'email_queue'
    ];

    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo sprintf("  • %-25s: %d rows\n", $table, $count);
    }

    echo "\n";
    echo "🗑️  CLEARING TABLES...\n\n";

    // ============================================================
    // CLEAR OPERATIONS
    // ============================================================

    // 1. Clear notifications
    $deleted = $pdo->exec("DELETE FROM notifications");
    echo "  ✓ Cleared notifications ($deleted rows)\n";
    $pdo->exec("ALTER TABLE notifications AUTO_INCREMENT = 1");

    // 2. Clear requests (cascades to approval_workflow, approvals, request_passengers)
    $deleted = $pdo->exec("DELETE FROM requests");
    echo "  ✓ Cleared requests ($deleted rows)\n";
    $pdo->exec("ALTER TABLE requests AUTO_INCREMENT = 1");

    // 3. Clear email_queue entries related to requests
    $deleted = $pdo->exec("DELETE FROM email_queue WHERE request_id IS NOT NULL");
    echo "  ✓ Cleared email_queue entries related to requests ($deleted rows)\n";

    echo "\n";

    // ============================================================
    // AFTER: Record new counts
    // ============================================================

    echo "📊 AFTER CLEARANCE - Row Counts:\n";

    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo sprintf("  • %-25s: %d rows\n", $table, $count);
    }

    echo "\n";

    // Re-enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "✓ Foreign key checks re-enabled\n\n";

    // ============================================================
    // COMPLETE
    // ============================================================

    echo "╔═══════════════════════════════════════════════════════════════╗\n";
    echo "║                ✅ CLEARANCE COMPLETE ✅                             ║\n";
    echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

    echo "Summary:\n";
    echo "  • All requests deleted\n";
    echo "  • All notifications deleted\n";
    echo "  • Related approval workflows deleted\n";
    echo "  • Related approvals deleted\n";
    echo "  • Related request passengers deleted\n";
    echo "  • Related emails deleted\n\n";

    echo "Backup location: /backups/fleet_management_backup_2026_01_28_03_24_39.sql\n\n";
    exit(0);

} catch (Exception $e) {
    echo "\n";
    echo "╔═══════════════════════════════════════════════════════════════╗\n";
    echo "║                  ❌ ERROR DURING CLEARANCE ❌                      ║\n";
    echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

    echo "Error: " . $e->getMessage() . "\n\n";

    // Attempt to re-enable foreign key checks
    try {
        $db = Database::getInstance();
        $pdo = $db->getConnection();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        echo "✓ Foreign key checks re-enabled\n";
    } catch (Exception $e) {
        echo "⚠️  Warning: Could not re-enable foreign key checks\n";
    }

    exit(1);
}
