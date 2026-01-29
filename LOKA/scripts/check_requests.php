<?php
/**
 * Check existing requests in database
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

echo "=== REQUEST WORKFLOW DIAGNOSTICS ===\n\n";

// Check requests table
$count = db()->fetchColumn('SELECT COUNT(*) FROM requests WHERE deleted_at IS NULL');
echo "Total requests: {$count}\n\n";

if ($count > 0) {
    echo "Recent requests:\n";
    $recent = db()->fetchAll('SELECT id, status, purpose, created_at FROM requests WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT 5');
    foreach ($recent as $r) {
        $purpose = substr($r->purpose, 0, 30);
        echo "  #{$r->id}: {$r->status} - {$purpose} ({$r->created_at})\n";
    }
    
    echo "\n\nStatus breakdown:\n";
    $statuses = db()->fetchAll('SELECT status, COUNT(*) as cnt FROM requests WHERE deleted_at IS NULL GROUP BY status');
    foreach ($statuses as $s) {
        echo "  {$s->status}: {$s->cnt}\n";
    }
}

// Check if required tables exist
echo "\n\nRequired tables:\n";
$tables = ['requests', 'approvals', 'approval_workflow', 'request_passengers', 'notifications', 'email_queue'];
foreach ($tables as $table) {
    try {
        $exists = db()->fetchColumn("SHOW TABLES LIKE '{$table}'");
        echo "  {$table}: " . ($exists ? 'EXISTS ✓' : 'MISSING ✗') . "\n";
    } catch (Exception $e) {
        echo "  {$table}: ERROR - " . $e->getMessage() . "\n";
    }
}

echo "\n\nDone.\n";
