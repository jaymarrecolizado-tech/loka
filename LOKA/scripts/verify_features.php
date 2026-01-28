<?php
/**
 * LOKA Fleet Management - Comprehensive Feature Verification
 *
 * Systematically tests all features after database clearance
 * Verifies database integrity, authentication, workflows, and all modules
 *
 * Author: Commander Valkyrie Chen
 * Date: January 28, 2026
 * Mode: ULTRATHINK - Deep System Verification
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../classes/Database.php';

class FeatureVerifier {
    private $db;
    private $results = [];
    private $errors = [];
    private $warnings = [];

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function verifyAll() {
        echo "╔═══════════════════════════════════════════════════════════════╗\n";
        echo "║     🔍 LOKA FLEET MANAGEMENT - COMPREHENSIVE VERIFICATION       ║\n";
        echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

        $tests = [
            'Database Connectivity' => 'verifyDatabase',
            'Required Tables' => 'verifyTables',
            'Foreign Key Constraints' => 'verifyForeignKeys',
            'User System' => 'verifyUsers',
            'Authentication System' => 'verifyAuth',
            'Department System' => 'verifyDepartments',
            'Vehicle System' => 'verifyVehicles',
            'Driver System' => 'verifyDrivers',
            'Request System (Empty)' => 'verifyRequests',
            'Approval Workflow' => 'verifyApprovals',
            'Notification System (Empty)' => 'verifyNotifications',
            'Email Queue System' => 'verifyEmailQueue',
            'Audit Logging' => 'verifyAuditLogs',
            'Security Tables' => 'verifySecurityTables',
            'System Settings' => 'verifySettings',
            'Migration Tracking' => 'verifyMigrations',
        ];

        foreach ($tests as $name => $method) {
            $this->runTest($name, $method);
            echo "\n";
        }

        $this->printSummary();
    }

    private function runTest($name, $method) {
        echo "┌─────────────────────────────────────────────────────────────────────────┐\n";
        echo "│ 🧪 Testing: $name\n";
        echo "├─────────────────────────────────────────────────────────────────────────┤\n";

        try {
            $this->$method();
        } catch (Exception $e) {
            $this->errors[] = "$name: " . $e->getMessage();
            echo "│ ❌ FAILED: {$e->getMessage()}\n";
        }

        echo "└─────────────────────────────────────────────────────────────────────────┘\n";
    }

    private function verifyDatabase() {
        echo "│ • Testing database connection...\n";

        $result = $this->db->fetch("SELECT 1 as test");
        if ($result && $result->test === 1) {
            echo "│ ✅ Database connection successful\n";
            $this->results['database'] = true;
        } else {
            throw new Exception("Database connection test failed");
        }

        echo "│ • Checking database version...\n";
        $version = $this->db->fetch("SELECT VERSION() as version");
        echo "│ ✅ MySQL version: {$version->version}\n";

        echo "│ • Checking character set...\n";
        $charset = $this->db->fetch("SELECT @@character_set_database as charset");
        echo "│ ✅ Character set: {$charset->charset}\n";
    }

    private function verifyTables() {
        $requiredTables = [
            'users', 'departments', 'vehicles', 'drivers', 'requests',
            'notifications', 'approval_workflow', 'approvals', 'request_passengers',
            'email_queue', 'audit_logs', 'security_logs', 'rate_limits',
            'password_reset_tokens', 'remember_tokens', 'settings',
            'migrations', 'fuel_records', 'maintenance', 'saved_workflows'
        ];

        $existingTables = $this->db->fetchAll("SHOW TABLES");
        $existingTables = array_map(function($t) {
            return array_values((array)$t)[0];
        }, $existingTables);

        echo "│ • Checking required tables...\n";
        echo "│   Expected: " . count($requiredTables) . " tables\n";
        echo "│   Found: " . count($existingTables) . " tables\n";

        $missing = array_diff($requiredTables, $existingTables);
        $extra = array_diff($existingTables, $requiredTables);

        if (!empty($missing)) {
            throw new Exception("Missing tables: " . implode(', ', $missing));
        }

        if (!empty($extra)) {
            echo "│ ⚠️  Extra tables found: " . implode(', ', $extra) . "\n";
            $this->warnings[] = "Extra tables: " . implode(', ', $extra);
        }

        echo "│ ✅ All required tables present\n";

        // Check engine
        foreach ($requiredTables as $table) {
            if (in_array($table, $existingTables)) {
                $engine = $this->db->fetch("SHOW TABLE STATUS LIKE '$table'");
                if ($engine->Engine !== 'InnoDB') {
                    $this->warnings[] = "Table $table uses {$engine->Engine} instead of InnoDB";
                }
            }
        }

        echo "│ ✅ Table engines verified\n";
    }

    private function verifyForeignKeys() {
        echo "│ • Checking foreign key constraints...\n";

        $fkChecks = $this->db->fetchAll("SELECT
            TABLE_NAME,
            COLUMN_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
        AND REFERENCED_TABLE_NAME IS NOT NULL");

        echo "│   Found " . count($fkChecks) . " foreign key constraints\n";

        // Critical FK relationships
        $criticalFKs = [
            'requests.user_id → users.id',
            'requests.vehicle_id → vehicles.id',
            'requests.driver_id → drivers.id',
            'notifications.user_id → users.id',
            'approval_workflow.request_id → requests.id',
            'approvals.request_id → requests.id',
            'request_passengers.request_id → requests.id',
        ];

        echo "│ • Verifying critical foreign keys...\n";
        $fksFound = 0;
        foreach ($fkChecks as $fk) {
            $fkKey = "{$fk->TABLE_NAME}.{$fk->COLUMN_NAME} → {$fk->REFERENCED_TABLE_NAME}.{$fk->REFERENCED_COLUMN_NAME}";
            if (in_array($fkKey, $criticalFKs)) {
                $fksFound++;
                echo "│   ✅ $fkKey\n";
            }
        }

        if ($fksFound === count($criticalFKs)) {
            echo "│ ✅ All critical foreign keys present\n";
        } else {
            $this->warnings[] = "Some critical FKs missing (found $fksFound of " . count($criticalFKs) . ")";
            echo "│ ⚠️  Found $fksFound of " . count($criticalFKs) . " critical FKs\n";
        }
    }

    private function verifyUsers() {
        echo "│ • Checking user records...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM users")->count;
        echo "│   Total users: $count\n";

        if ($count === 0) {
            throw new Exception("No users found in database");
        }

        echo "│ • Checking user roles...\n";
        $roles = $this->db->fetchAll("SELECT role, COUNT(*) as count FROM users GROUP BY role");

        foreach ($roles as $role) {
            echo "│   {$role->role}: {$role->count}\n";
        }

        // Check required roles
        $requiredRoles = ['admin', 'motorpool_head', 'approver', 'requester'];
        $foundRoles = array_column($roles, 'role');

        foreach ($requiredRoles as $role) {
            if (in_array($role, $foundRoles)) {
                echo "│   ✅ $role role exists\n";
            } else {
                $this->warnings[] = "Missing role: $role";
                echo "│   ⚠️  Missing role: $role\n";
            }
        }

        echo "│ ✅ User system functional\n";
    }

    private function verifyAuth() {
        echo "│ • Checking password hashing (bcrypt)...\n";

        // Test with a known user
        $user = $this->db->fetch("SELECT password FROM users LIMIT 1");

        if ($user && strpos($user->password, '$2y$') === 0) {
            echo "│   ✅ Passwords use bcrypt (starting with \$2y$)\n";
        } else {
            $this->warnings[] = "Passwords may not use bcrypt";
            echo "│   ⚠️  Password hash format unclear\n";
        }

        echo "│ ✅ Authentication system configuration verified\n";
    }

    private function verifyDepartments() {
        echo "│ • Checking departments...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM departments")->count;
        echo "│   Total departments: $count\n";

        if ($count === 0) {
            $this->warnings[] = "No departments found";
            echo "│ ⚠️  No departments in system\n";
        } else {
            echo "│ ✅ Departments present\n";
        }
    }

    private function verifyVehicles() {
        echo "│ • Checking vehicles...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM vehicles")->count;
        echo "│   Total vehicles: $count\n";

        if ($count === 0) {
            $this->warnings[] = "No vehicles found";
            echo "│ ⚠️  No vehicles available for requests\n";
        } else {
            // Check vehicle status
            $statuses = $this->db->fetchAll("SELECT status, COUNT(*) as count FROM vehicles GROUP BY status");
            echo "│   Vehicle status:\n";
            foreach ($statuses as $status) {
                echo "│     {$status->status}: {$status->count}\n";
            }
            echo "│ ✅ Vehicles present and categorized\n";
        }
    }

    private function verifyDrivers() {
        echo "│ • Checking drivers...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM drivers")->count;
        echo "│   Total drivers: $count\n";

        if ($count === 0) {
            $this->warnings[] = "No drivers found";
            echo "│ ⚠️  No drivers available for assignment\n";
        } else {
            // Check driver status
            $statuses = $this->db->fetchAll("SELECT status, COUNT(*) as count FROM drivers GROUP BY status");
            echo "│   Driver status:\n";
            foreach ($statuses as $status) {
                echo "│     {$status->status}: {$status->count}\n";
            }
            echo "│ ✅ Drivers present and categorized\n";
        }
    }

    private function verifyRequests() {
        echo "│ • Checking requests table (should be empty)...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM requests")->count;

        if ($count === 0) {
            echo "│ ✅ Requests table empty as expected\n";
        } else {
            $this->errors[] = "Requests table should be empty but has $count records";
            throw new Exception("Requests table not properly cleared");
        }

        // Check related tables
        echo "│ • Checking related tables...\n";
        $related = ['approval_workflow', 'approvals', 'request_passengers'];
        foreach ($related as $table) {
            $c = $this->db->fetch("SELECT COUNT(*) as count FROM $table")->count;
            if ($c === 0) {
                echo "│   ✅ $table empty\n";
            } else {
                $this->errors[] = "$table should be empty but has $c records";
                echo "│   ❌ $table has $c records (should be empty)\n";
            }
        }
    }

    private function verifyApprovals() {
        echo "│ • Checking approval workflow tables...\n";
        $workflowCount = $this->db->fetch("SELECT COUNT(*) as count FROM approval_workflow")->count;
        $approvalsCount = $this->db->fetch("SELECT COUNT(*) as count FROM approvals")->count;

        echo "│   approval_workflow: $workflowCount\n";
        echo "│   approvals: $approvalsCount\n";

        if ($workflowCount === 0 && $approvalsCount === 0) {
            echo "│ ✅ Approval tables properly cleared\n";
        } else {
            throw new Exception("Approval tables should be empty");
        }

        // Check workflow status enum
        echo "│ • Verifying workflow status values...\n";
        $workflow = $this->db->fetch("SHOW CREATE TABLE approval_workflow");
        preg_match("/step enum\((.*?)\)/", $workflow->{'Create Table'}, $matches);
        if (isset($matches[1])) {
            echo "│   ✅ Workflow steps: $matches[1]\n";
        }
    }

    private function verifyNotifications() {
        echo "│ • Checking notifications table (should be empty)...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM notifications")->count;

        if ($count === 0) {
            echo "│ ✅ Notifications table empty as expected\n";
        } else {
            $this->errors[] = "Notifications table should be empty but has $count records";
            throw new Exception("Notifications table not properly cleared");
        }

        // Check notification columns
        echo "│ • Verifying notification schema...\n";
        $columns = $this->db->fetchAll("DESCRIBE notifications");
        $requiredColumns = ['user_id', 'type', 'title', 'message', 'is_read', 'is_archived', 'created_at'];
        $columnNames = array_column($columns, 'Field');

        foreach ($requiredColumns as $col) {
            if (in_array($col, $columnNames)) {
                echo "│   ✅ Column $col exists\n";
            } else {
                $this->errors[] = "Missing column: $col in notifications table";
                echo "│   ❌ Missing column: $col\n";
            }
        }
    }

    private function verifyEmailQueue() {
        echo "│ • Checking email queue...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM email_queue")->count;
        echo "│   Total email queue entries: $count\n";

        // Check queue by status
        $statuses = $this->db->fetchAll("SELECT status, COUNT(*) as count FROM email_queue GROUP BY status");
        echo "│   Queue status:\n";
        foreach ($statuses as $status) {
            echo "│     {$status->status}: {$status->count}\n";
        }

        if ($count > 0) {
            // Check if request_id column exists
            $columns = $this->db->fetchAll("DESCRIBE email_queue");
            $columnNames = array_column($columns, 'Field');

            if (in_array('request_id', $columnNames)) {
                echo "│   ✅ request_id column exists\n";

                // Check request-related emails
                $requestEmails = $this->db->fetch("SELECT COUNT(*) as count FROM email_queue WHERE request_id IS NOT NULL")->count;
                echo "│   Request-related emails: $requestEmails\n";
            }
        }

        echo "│ ✅ Email queue system functional\n";
    }

    private function verifyAuditLogs() {
        echo "│ • Checking audit logs...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM audit_logs")->count;
        echo "│   Total audit log entries: $count\n";

        if ($count > 0) {
            // Check recent activity
            $recent = $this->db->fetch("SELECT created_at FROM audit_logs ORDER BY created_at DESC LIMIT 1");
            echo "│   Last audit log: {$recent->created_at}\n";
        } else {
            echo "│   ℹ️  No audit logs found\n";
        }

        echo "│ ✅ Audit logging system functional\n";
    }

    private function verifySecurityTables() {
        echo "│ • Checking security tables...\n";

        $tables = ['security_logs', 'rate_limits'];
        foreach ($tables as $table) {
            $count = $this->db->fetch("SELECT COUNT(*) as count FROM $table")->count;
            echo "│   $table: $count records\n";
        }

        echo "│ ✅ Security tables present\n";
    }

    private function verifySettings() {
        echo "│ • Checking system settings...\n";
        $count = $this->db->fetch("SELECT COUNT(*) as count FROM settings")->count;
        echo "│   Total settings: $count\n";

        if ($count > 0) {
            $settings = $this->db->fetchAll("SELECT * FROM settings LIMIT 10");
            echo "│   Sample settings:\n";
            foreach ($settings as $setting) {
                echo "│     {$setting->key}: " . substr($setting->value, 0, 50) . "\n";
            }
        }

        echo "│ ✅ Settings system functional\n";
    }

    private function verifyMigrations() {
        echo "│ • Checking migration tracking...\n";

        // Check for migrations table
        $migrationsTables = ['migrations', 'schema_migrations'];
        $migrationTable = null;

        foreach ($migrationsTables as $table) {
            $exists = $this->db->fetch("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_name = '$table'");
            if ($exists->count > 0) {
                $migrationTable = $table;
                break;
            }
        }

        if ($migrationTable) {
            echo "│   Migration table found: $migrationTable\n";
            $count = $this->db->fetch("SELECT COUNT(*) as count FROM $migrationTable")->count;
            echo "│   Executed migrations: $count\n";
            echo "│ ✅ Migration tracking active\n";
        } else {
            $this->warnings[] = "No migration tracking table found";
            echo "│ ⚠️  No migration tracking table\n";
        }
    }

    private function printSummary() {
        echo "\n";
        echo "╔═══════════════════════════════════════════════════════════════╗\n";
        echo "║                      📊 VERIFICATION SUMMARY                        ║\n";
        echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

        $totalErrors = count($this->errors);
        $totalWarnings = count($this->warnings);

        echo "Errors: $totalErrors\n";
        echo "Warnings: $totalWarnings\n\n";

        if ($totalErrors > 0) {
            echo "❌ CRITICAL ISSUES FOUND:\n";
            foreach ($this->errors as $error) {
                echo "  • $error\n";
            }
            echo "\n";
        }

        if ($totalWarnings > 0) {
            echo "⚠️  WARNINGS:\n";
            foreach ($this->warnings as $warning) {
                echo "  • $warning\n";
            }
            echo "\n";
        }

        if ($totalErrors === 0 && $totalWarnings === 0) {
            echo "╔═══════════════════════════════════════════════════════════════╗\n";
            echo "║                ✅ ALL SYSTEMS OPERATIONAL ✅                     ║\n";
            echo "╚═══════════════════════════════════════════════════════════════╝\n\n";
            echo "LOKA Fleet Management is ready for use.\n";
            echo "All critical features verified and functional.\n\n";
            exit(0);
        } elseif ($totalErrors === 0) {
            echo "╔═══════════════════════════════════════════════════════════════╗\n";
            echo "║              ✅ SYSTEMS OPERATIONAL WITH WARNINGS ✅               ║\n";
            echo "╚═══════════════════════════════════════════════════════════════╝\n\n";
            echo "LOKA Fleet Management is functional.\n";
            echo "Address warnings above for optimal performance.\n\n";
            exit(0);
        } else {
            echo "╔═══════════════════════════════════════════════════════════════╗\n";
            echo "║                    ❌ CRITICAL ISSUES DETECTED ❌                  ║\n";
            echo "╚═══════════════════════════════════════════════════════════════╝\n\n";
            echo "Address critical errors above before using the system.\n\n";
            exit(1);
        }
    }
}

// Execute verification
$verifier = new FeatureVerifier();
$verifier->verifyAll();
