<?php
// Example config - override via environment variables in production
// Copy this file to config.php and update values, or set env vars DB_HOST, DB_NAME, DB_USER, DB_PASS

if (file_exists(__DIR__ . '/.env')) {
    // optional: load .env if present (very simple parser)
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if ($line[0] === '#') continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2) + [1 => '']);
        if (!getenv($k)) putenv("$k=$v");
    }
}

if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'ecommerce_db');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: 'root');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') ?: '');
