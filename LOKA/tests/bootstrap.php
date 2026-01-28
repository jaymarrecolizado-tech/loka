<?php
// tests/bootstrap.php

ob_start(); // Start output buffering

// 1. Load Composer's Autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Set up a dummy environment for testing
// In a real application, you'd use a .env.testing file
$_SERVER['HTTP_HOST'] = 'localhost';

// 3. Load Legacy Classes & Functions
// These must be loaded before config files that may depend on them.
// PSR-4 autoloading should handle this, but we require them explicitly
// to ensure compatibility with the legacy codebase.
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Security.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Mailer.php';
require_once __DIR__ . '/../classes/EmailQueue.php';
require_once __DIR__ . '/../includes/functions.php';

// 4. Load Application Configuration
// We need to load these so constants like DB_HOST are defined.
// NOTE: This will attempt a real DB connection if not mocked.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../config/session.php';

echo "Test bootstrap loaded successfully.\n";

