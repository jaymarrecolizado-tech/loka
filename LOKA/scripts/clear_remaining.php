<?php
/**
 * Clear remaining request-related tables manually
 * Foreign key cascade didn't work as expected
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';

echo "Clearing remaining request-related tables...\n\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Disable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    echo "✓ Foreign key checks disabled\n\n";

    // Clear remaining tables
    $tables = [
        'approval_workflow',
        'approvals',
        'request_passengers'
    ];

    foreach ($tables as $table) {
        // Get count before
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $beforeCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Delete
        $deleted = $pdo->exec("DELETE FROM `$table`");

        // Reset auto-increment
        $pdo->exec("ALTER TABLE `$table` AUTO_INCREMENT = 1");

        echo "✓ Cleared $table: $deleted rows\n";
    }

    echo "\n";

    // Re-enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "✓ Foreign key checks re-enabled\n\n";

    echo "✅ All request-related tables cleared successfully!\n";

    // Verify
    echo "\n📊 Verification:\n";
    $allTables = [
        'notifications',
        'requests',
        'approval_workflow',
        'approvals',
        'request_passengers'
    ];

    foreach ($allTables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        $status = $count === 0 ? '✅' : '⚠️';
        echo sprintf("  %s %-25s: %d rows\n", $status, $table, $count);
    }

    echo "\n";
    exit(0);

} catch (Exception $e) {
    echo "\nERROR: " . $e->getMessage() . "\n";
    exit(1);
}
