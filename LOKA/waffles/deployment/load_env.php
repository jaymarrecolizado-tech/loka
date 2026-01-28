<?php
/**
 * Simple .env file loader for LOKA Fleet Management
 * Parses .env file and sets environment variables
 */

// Prevent multiple loads
if (defined('ENV_LOADED')) {
    return;
}

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    return;
}

// Read .env file
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    // Skip comments
    if (strpos(trim($line), '#') === 0) {
        continue;
    }

    // Parse KEY=VALUE pairs
    if (strpos($line, '=') !== false) {
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Remove quotes from values
        $value = trim($value, '"\'');

        // Set environment variable
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

define('ENV_LOADED', true);
