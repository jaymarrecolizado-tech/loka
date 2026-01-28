<?php
/**
 * LOKA - Database Configuration
 * 
 * SECURITY: Environment variables are REQUIRED in production mode
 * Local development can use default values
 */

$isProduction = (getenv('APP_ENV') === 'production');

define('DB_HOST', getenv('DB_HOST') ?: ($isProduction ? die('ERROR: DB_HOST environment variable required in production') : 'localhost'));
define('DB_NAME', getenv('DB_NAME') ?: ($isProduction ? die('ERROR: DB_NAME environment variable required in production') : 'fleet_management'));
define('DB_USER', getenv('DB_USER') ?: ($isProduction ? die('ERROR: DB_USER environment variable required in production') : 'root'));
define('DB_PASS', getenv('DB_PASS') ?: ($isProduction ? die('ERROR: DB_PASS environment variable required in production') : ''));
define('DB_CHARSET', 'utf8mb4');

define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
]);
