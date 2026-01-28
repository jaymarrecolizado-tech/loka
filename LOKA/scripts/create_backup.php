<?php
/**
 * Create Database Backup for LOKA Fleet Management
 * Pure PHP implementation (no mysqldump required)
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';

$backupDir = __DIR__ . '/../backups';
$timestamp = date('Y_m_d_H_i_s');
$backupFile = $backupDir . '/fleet_management_backup_' . $timestamp . '.sql';

// Create backups directory if not exists
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

echo "Creating database backup using PHP...\n";
echo "Backup file: $backupFile\n";
echo "Database: " . DB_NAME . "\n";
echo "Host: " . DB_HOST . "\n\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Get database name
    $database = DB_NAME;

    echo "Step 1: Getting table list...\n";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "✓ Found " . count($tables) . " tables\n\n";

    // Open backup file for writing
    $fp = fopen($backupFile, 'w');
    if (!$fp) {
        die("ERROR: Could not create backup file!\n");
    }

    // Write header
    $header = "-- LOKA Fleet Management Database Backup\n";
    $header .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $header .= "-- Database: $database\n";
    $header .= "-- Tables: " . count($tables) . "\n";
    $header .= "--\n";
    $header .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $header .= "START TRANSACTION;\n";
    $header .= "SET time_zone = \"+00:00\";\n\n";

    fwrite($fp, $header);
    echo "✓ Written header\n";

    // Backup each table
    $tableCount = 0;
    $rowCount = 0;

    foreach ($tables as $table) {
        $tableCount++;
        echo "Processing table $tableCount/" . count($tables) . ": $table... ";

        // Get CREATE TABLE statement
        $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
        $createSQL = $createTable['Create Table'];

        // Remove AUTO_INCREMENT value
        $createSQL = preg_replace('/AUTO_INCREMENT=\d+/', '', $createSQL);

        fwrite($fp, "--\n");
        fwrite($fp, "-- Table structure for table `$table`\n");
        fwrite($fp, "--\n\n");
        fwrite($fp, "DROP TABLE IF EXISTS `$table`;\n");
        fwrite($fp, $createSQL . ";\n\n");

        // Get row count
        $result = $pdo->query("SELECT COUNT(*) FROM `$table`");
        $count = $result->fetchColumn();

        if ($count > 0) {
            // Get all data
            $stmt = $pdo->query("SELECT * FROM `$table`");
            $columnCount = $stmt->columnCount();

            fwrite($fp, "--\n");
            fwrite($fp, "-- Dumping data for table `$table`\n");
            fwrite($fp, "--\n\n");

            // Build INSERT statement
            $insertHeader = "INSERT INTO `$table` (";
            $columns = [];
            for ($i = 0; $i < $columnCount; $i++) {
                $meta = $stmt->getColumnMeta($i);
                $columns[] = "`{$meta['name']}`";
            }
            $insertHeader .= implode(', ', $columns) . ") VALUES\n";
            fwrite($fp, $insertHeader);

            $rowNum = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $rowNum++;
                $rowCount++;

                if ($rowNum > 1) {
                    fwrite($fp, ",\n");
                }

                $values = [];
                foreach ($row as $value) {
                    if ($value === null) {
                        $values[] = 'NULL';
                    } elseif (is_numeric($value) && !str_starts_with($value, '0')) {
                        $values[] = $value;
                    } else {
                        $value = addslashes($value);
                        $value = str_replace("\r\n", "\\r\\n", $value);
                        $value = str_replace("\n", "\\n", $value);
                        $values[] = "'" . $value . "'";
                    }
                }

                fwrite($fp, "(" . implode(', ', $values) . ")");
            }

            fwrite($fp, ";\n\n");
        }

        echo "✓ (" . number_format($count) . " rows)\n";
    }

    // Write footer
    $footer = "\nCOMMIT;\n";
    $footer .= "-- End of backup\n";

    fwrite($fp, $footer);
    fclose($fp);

    echo "\n✓ Backup completed successfully!\n";
    echo "✓ Backup file: $backupFile\n";

    $fileSize = filesize($backupFile);
    echo "✓ File size: " . number_format($fileSize) . " bytes (";
    echo number_format($fileSize / 1024, 2) . " KB)\n";
    echo "✓ Total tables: $tableCount\n";
    echo "✓ Total rows: " . number_format($rowCount) . "\n";

    // Create compressed version using gzencode
    echo "\nCreating compressed backup...\n";
    $compressedContent = gzencode(file_get_contents($backupFile), 9);
    $compressedFile = $backupFile . '.gz';

    if (file_put_contents($compressedFile, $compressedContent)) {
        $compressedSize = filesize($compressedFile);
        $compressionRatio = round((1 - ($compressedSize / $fileSize)) * 100, 2);

        echo "✓ Compressed file: $compressedFile\n";
        echo "✓ Compressed size: " . number_format($compressedSize) . " bytes (";
        echo number_format($compressedSize / 1024, 2) . " KB)\n";
        echo "✓ Compression ratio: " . $compressionRatio . "%\n";
    } else {
        echo "⚠️  Compression failed (gzencode not available)\n";
    }

    echo "\nBackup ready! You can now proceed with database clearance.\n";
    exit(0);

} catch (Exception $e) {
    echo "\nERROR: Backup failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
