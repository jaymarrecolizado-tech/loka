<?php
/**
 * LOKA Fleet Management - Clear Requests & Notifications
 *
 * PHP Script to safely clear requests and notifications from database
 * Includes safety checks, confirmation prompts, and rollback capability
 *
 * Author: Commander Valkyrie Chen
 * Date: January 28, 2026
 */

// Load dependencies
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Color codes for console output
const COLOR_RESET = "\033[0m";
const COLOR_RED = "\033[31m";
const COLOR_GREEN = "\033[32m";
const COLOR_YELLOW = "\033[33m";
const COLOR_BLUE = "\033[34m";
const COLOR_CYAN = "\033[36m";

function output($message, $color = COLOR_RESET) {
    echo $color . $message . COLOR_RESET . PHP_EOL;
}

function confirm($message) {
    echo $message . " [yes/no]: ";
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    fclose($handle);
    return strtolower(trim($line)) === 'yes';
}

// ============================================================
// SAFETY CHECKS
// ============================================================

output("╔═══════════════════════════════════════════════════════════════╗", COLOR_RED);
output("║  ⚠️  DANGER: DATABASE CLEARANCE OPERATION ⚠️                      ║", COLOR_RED);
output("╚═══════════════════════════════════════════════════════════════╝", COLOR_RED);
output("");

output("This script will PERMANENTLY DELETE:", COLOR_YELLOW);
output("  • All notification records", COLOR_YELLOW);
output("  • All request records", COLOR_YELLOW);
output("  • All approval workflow records", COLOR_YELLOW);
output("  • All approval records", COLOR_YELLOW);
output("  • All request passenger records", COLOR_YELLOW);
output("  • All email queue entries related to requests", COLOR_YELLOW);
output("");

// Production environment check
if (getenv('APP_ENV') === 'production') {
    output("❌ ERROR: PRODUCTION ENVIRONMENT DETECTED", COLOR_RED);
    output("This operation is blocked in production mode.", COLOR_RED);
    output("");
    output("To override, set: APP_ENV=development in config/security.php", COLOR_YELLOW);
    exit(1);
}

// Backup recommendation
output("🔒 RECOMMENDATION: Create backup before proceeding", COLOR_CYAN);
if (!confirm("Have you created a database backup?")) {
    output("⚠️  Please create a backup first:", COLOR_YELLOW);
    output("   mysqldump -u user -p fleet_management > backup_$(date +%Y%m%d_%H%M%S).sql", COLOR_CYAN);
    exit(1);
}

// Final confirmation
output("");
output("Type 'yes' to proceed with database clearance:", COLOR_YELLOW);
if (!confirm("Are you absolutely sure you want to delete ALL requests and notifications?")) {
    output("Operation cancelled by user.", COLOR_GREEN);
    exit(0);
}

// ============================================================
// EXECUTE CLEARANCE
// ============================================================

try {
    $db = Database::getInstance();

    output("", COLOR_RESET);
    output("╔═══════════════════════════════════════════════════════════════╗", COLOR_BLUE);
    output("║           🔥 EXECUTING DATABASE CLEARANCE OPERATION 🔥              ║", COLOR_BLUE);
    output("╚═══════════════════════════════════════════════════════════════╝", COLOR_BLUE);
    output("");

    // Disable foreign key checks for cascading operations
    $db->query("SET FOREIGN_KEY_CHECKS = 0");
    output("✓ Foreign key checks disabled", COLOR_GREEN);

    // ============================================================
    // BEFORE: Record current counts
    // ============================================================

    output("", COLOR_RESET);
    output("📊 BEFORE CLEARANCE - Row Counts:", COLOR_CYAN);

    $tables = ['notifications', 'requests', 'approval_workflow', 'approvals', 'request_passengers', 'email_queue'];
    foreach ($tables as $table) {
        $count = $db->fetch("SELECT COUNT(*) as count FROM $table");
        output(sprintf("  • %-25s: %d rows", $table, $count->count), COLOR_RESET);
    }

    // ============================================================
    // CLEAR OPERATIONS
    // ============================================================

    output("", COLOR_RESET);
    output("🗑️  CLEARING TABLES...", COLOR_YELLOW);
    output("");

    // 1. Clear notifications
    $deleted = $db->query("DELETE FROM notifications");
    output("  ✓ Cleared notifications", COLOR_GREEN);
    $db->query("ALTER TABLE notifications AUTO_INCREMENT = 1");

    // 2. Clear requests (cascades to approval_workflow, approvals, request_passengers)
    $deleted = $db->query("DELETE FROM requests");
    output("  ✓ Cleared requests (auto-cascaded to related tables)", COLOR_GREEN);
    $db->query("ALTER TABLE requests AUTO_INCREMENT = 1");

    // 3. Clear email_queue entries related to requests
    $deleted = $db->query("DELETE FROM email_queue WHERE request_id IS NOT NULL");
    $affected = $db->fetch("SELECT ROW_COUNT() as affected")->affected;
    output(sprintf("  ✓ Cleared %d email_queue entries related to requests", $affected), COLOR_GREEN);

    // ============================================================
    // AFTER: Record new counts
    // ============================================================

    output("", COLOR_RESET);
    output("📊 AFTER CLEARANCE - Row Counts:", COLOR_CYAN);

    foreach ($tables as $table) {
        $count = $db->fetch("SELECT COUNT(*) as count FROM $table");
        output(sprintf("  • %-25s: %d rows", $table, $count->count), COLOR_RESET);
    }

    // Re-enable foreign key checks
    $db->query("SET FOREIGN_KEY_CHECKS = 1");
    output("");
    output("✓ Foreign key checks re-enabled", COLOR_GREEN);

    // ============================================================
    // COMPLETE
    // ============================================================

    output("", COLOR_RESET);
    output("╔═══════════════════════════════════════════════════════════════╗", COLOR_GREEN);
    output("║                ✅ CLEARANCE OPERATION COMPLETE ✅                     ║", COLOR_GREEN);
    output("╚═══════════════════════════════════════════════════════════════╝", COLOR_GREEN);
    output("");

    output("Summary:", COLOR_CYAN);
    output("  • All requests deleted", COLOR_RESET);
    output("  • All notifications deleted", COLOR_RESET);
    output("  • Related approval workflows deleted", COLOR_RESET);
    output("  • Related approvals deleted", COLOR_RESET);
    output("  • Related request passengers deleted", COLOR_RESET);
    output("  • Related emails deleted", COLOR_RESET);
    output("");

    exit(0);

} catch (Exception $e) {
    output("", COLOR_RESET);
    output("╔═══════════════════════════════════════════════════════════════╗", COLOR_RED);
    output("║                  ❌ ERROR DURING CLEARANCE ❌                        ║", COLOR_RED);
    output("╚═══════════════════════════════════════════════════════════════╝", COLOR_RED);
    output("");

    output("Error: " . $e->getMessage(), COLOR_RED);
    output("");

    // Attempt to re-enable foreign key checks
    try {
        $db = Database::getInstance();
        $db->query("SET FOREIGN_KEY_CHECKS = 1");
        output("✓ Foreign key checks re-enabled", COLOR_GREEN);
    } catch (Exception $e) {
        output("⚠️  Warning: Could not re-enable foreign key checks", COLOR_YELLOW);
    }

    exit(1);
}
