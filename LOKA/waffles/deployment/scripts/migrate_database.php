<?php
/**
 * LOKA - Database Migration Runner
 * Run this script to apply all database migrations
 * 
 * Usage: php migrate_database.php
 */

// Load environment variables
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            putenv(sprintf('%s=%s', trim($parts[0]), trim($parts[1])));
        }
    }
}

// Load configuration
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/security.php';

// Get database credentials from environment
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: die('ERROR: DB_NAME not defined in .env');
$dbUser = getenv('DB_USER') ?: die('ERROR: DB_USER not defined in .env');
$dbPass = getenv('DB_PASS') ?: die('ERROR: DB_PASS not defined in .env');

echo "================================================================================\n";
echo "LOKA Database Migration\n";
echo "================================================================================\n\n";

echo "Database: $dbName\n";
echo "Host: $dbHost\n\n";

// Test connection
try {
    $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Database connection successful\n\n";
} catch (PDOException $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Check if database exists
try {
    $pdo->exec("USE `$dbName`");
    echo "✓ Database '$dbName' exists\n\n";
} catch (PDOException $e) {
    echo "Creating database '$dbName'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbName`");
    echo "✓ Database created\n\n";
}

// Run migrations
$migrationsDir = __DIR__ . '/migrations';
$migrationFiles = glob($migrationsDir . '/*.sql');

if (empty($migrationFiles)) {
    echo "No migration files found in $migrationsDir\n";
    exit(0);
}

// Sort migration files numerically
natsort($migrationFiles);

echo "Found " . count($migrationFiles) . " migration file(s)\n\n";

// Create migrations table if not exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `migrations` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `migration` VARCHAR(255) NOT NULL UNIQUE,
        `executed_at` DATETIME NOT NULL,
        INDEX `idx_migration` (`migration`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Get executed migrations
$executedMigrations = $pdo->query("SELECT migration FROM migrations")->fetchAll(PDO::FETCH_COLUMN);

// Run pending migrations
$executedCount = 0;
$skippedCount = 0;

foreach ($migrationFiles as $migrationFile) {
    $migrationName = basename($migrationFile);
    
    if (in_array($migrationName, $executedMigrations)) {
        echo "⊘ Skipping: $migrationName (already executed)\n";
        $skippedCount++;
        continue;
    }
    
    echo "Running: $migrationName\n";
    
    $sql = file_get_contents($migrationFile);
    
    try {
        $pdo->exec($sql);
        
        // Record migration
        $stmt = $pdo->prepare("INSERT INTO migrations (migration, executed_at) VALUES (?, NOW())");
        $stmt->execute([$migrationName]);
        
        echo "✓ Completed: $migrationName\n\n";
        $executedCount++;
    } catch (PDOException $e) {
        echo "✗ Failed: $migrationName\n";
        echo "  Error: " . $e->getMessage() . "\n\n";
        
        // Ask to continue or stop
        $continue = readline("Continue with remaining migrations? (y/n): ");
        if (strtolower($continue) !== 'y') {
            echo "\nMigration aborted.\n";
            exit(1);
        }
    }
}

echo "================================================================================\n";
echo "Migration Complete\n";
echo "================================================================================\n";
echo "Executed: $executedCount\n";
echo "Skipped: $skippedCount\n";
echo "Total: " . count($migrationFiles) . "\n\n";

echo "Next steps:\n";
echo "  1. Access application: " . getenv('SITE_URL') . "\n";
echo "  2. Login with admin account\n";
echo "  3. Create test request\n";
echo "  4. Configure cron job for email queue\n\n";
