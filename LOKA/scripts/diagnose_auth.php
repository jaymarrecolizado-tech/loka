<?php
/**
 * LOKA - Authentication Test Script
 *
 * Tests authentication with detailed debugging
 */

// Load configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Security.php';

echo "=== Authentication Diagnostic Tool ===\n\n";

// Test 1: Check Database Connection
echo "[TEST 1] Database Connection\n";
try {
    $db = Database::getInstance();
    echo "✓ Database connected successfully\n";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: Check User Status
echo "\n[TEST 2] User Status Check\n";
$user = $db->fetch("SELECT id, email, status, failed_login_attempts, locked_until, last_failed_login FROM users WHERE email = ?", ['admin@fleet.local']);
if ($user) {
    echo "✓ User found\n";
    echo "  - Email: " . $user->email . "\n";
    echo "  - Status: " . $user->status . "\n";
    echo "  - Failed attempts: " . $user->failed_login_attempts . "\n";
    echo "  - Locked until: " . ($user->locked_until ?? 'NULL') . "\n";
    echo "  - Last failed login: " . ($user->last_failed_login ?? 'NULL') . "\n";
} else {
    echo "✗ User not found\n";
}

// Test 3: Check Rate Limits
echo "\n[TEST 3] Rate Limits Check\n";
$rateLimits = $db->fetchAll("SELECT * FROM rate_limits WHERE identifier = ? OR action = 'login_ip' ORDER BY created_at DESC LIMIT 5", ['admin@fleet.local']);
echo "Rate limit entries: " . count($rateLimits) . "\n";
foreach ($rateLimits as $limit) {
    echo "  - {$limit->action}: {$limit->identifier} at {$limit->created_at}\n";
}

// Test 4: Test Login with Wrong Password
echo "\n[TEST 4] Test Login with Wrong Password\n";
$auth = new Auth();
$result = $auth->attempt('admin@fleet.local', 'wrongpassword');
echo "Result: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "\n";
if (!$result['success']) {
    echo "  Error: " . $result['error'] . "\n";
    echo "  Locked: " . ($result['locked'] ?? 'false') . "\n";
}

// Check updated user status
$userAfter = $db->fetch("SELECT id, email, status, failed_login_attempts, locked_until FROM users WHERE email = ?", ['admin@fleet.local']);
echo "  Updated failed attempts: " . $userAfter->failed_login_attempts . "\n";
echo "  Updated locked until: " . ($userAfter->locked_until ?? 'NULL') . "\n";

// Test 5: Check for Default Admin Password
echo "\n[TEST 5] Check Default Password\n";
$defaultPasswords = ['admin', 'password', 'admin123', 'loka2025', 'Admin@123'];
echo "Testing common default passwords:\n";
foreach ($defaultPasswords as $pwd) {
    $testUser = $db->fetch("SELECT * FROM users WHERE email = ?", ['admin@fleet.local']);
    if ($testUser && password_verify($pwd, $testUser->password)) {
        echo "  ✓ Password match found: '$pwd'\n";
    } else {
        echo "  - '$pwd': No match\n";
    }
}

// Test 6: Check Session Configuration
echo "\n[TEST 6] Session Configuration\n";
echo "  Session save path: " . session_save_path() . "\n";
echo "  Session name: " . session_name() . "\n";
echo "  Cookie path: " . COOKIE_PATH . "\n";
echo "  Cookie secure: " . (COOKIE_SECURE ? 'true' : 'false') . "\n";
echo "  Cookie httponly: " . (COOKIE_HTTPONLY ? 'true' : 'false') . "\n";
echo "  Session timeout: " . SESSION_TIMEOUT . " seconds\n";

// Test 7: Check Security Constants
echo "\n[TEST 7] Security Constants\n";
echo "  RATE_LIMIT_LOGIN_ATTEMPTS: " . RATE_LIMIT_LOGIN_ATTEMPTS . "\n";
echo "  RATE_LIMIT_LOGIN_WINDOW: " . RATE_LIMIT_LOGIN_WINDOW . " seconds\n";
echo "  RATE_LIMIT_LOGIN_LOCKOUT: " . RATE_LIMIT_LOGIN_LOCKOUT . " seconds\n";
echo "  USER_ACTIVE: " . USER_ACTIVE . "\n";

// Summary
echo "\n=== Diagnostic Summary ===\n";
echo "If the above tests show no issues, the problem may be:\n";
echo "1. Incorrect password (reset with UPDATE users SET password = ? WHERE email = 'admin@fleet.local')\n";
echo "2. Browser caching/Cookie issues (clear browser data)\n";
echo "3. Session configuration issues (check php.ini)\n";
echo "4. CSRF token issues (check browser console for errors)\n";

echo "\nTo reset admin password, run:\n";
echo "UPDATE users SET password = '\$2y\$12\$YourNewHashedPasswordHere' WHERE email = 'admin@fleet.local';\n";
