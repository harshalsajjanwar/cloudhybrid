<?php
/**
 * Database connection configuration
 * Connects the PHP application (running on-prem Ubuntu or on EC2)
 * to Amazon RDS (MySQL).
 *
 * Best practice: Do NOT hardcode credentials. Load them from
 * environment variables (set via .env / Apache vhost / systemd unit)
 * so the same code works on-prem and in the cloud.
 */

function loadEnv($path) {
    if (!file_exists($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = array_pad(explode('=', $line, 2), 2, '');
        putenv(trim($parts[0]) . '=' . trim($parts[1]));
    }
}
loadEnv(__DIR__ . '/../.env');

// RDS endpoint looks like: studentdb.xxxxxxxxxxxx.us-east-1.rds.amazonaws.com
define('DB_HOST', getenv('DB_HOST') ?: 'studentdb.xxxxxxxxxxxx.us-east-1.rds.amazonaws.com');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'student_management');
define('DB_USER', getenv('DB_USER') ?: 'admin');
define('DB_PASS', getenv('DB_PASS') ?: 'CHANGE_ME');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log("DB Connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
