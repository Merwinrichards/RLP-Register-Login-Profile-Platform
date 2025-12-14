<?php
// php/db.php
// Central DB + Redis connection used by other endpoints.
// Do NOT output or send headers here (endpoints will do that).

// MySQL (change credentials to your local XAMPP values if needed)
$DB_HOST = '127.0.0.1';
$DB_NAME = 'guvi_task';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP root has no password

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    // Fail fast - endpoints will catch and return JSON error
    error_log("DB connect error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Redis connection
$redis = new Redis();
try {
    $redis->connect('127.0.0.1', 6379);
} catch (Exception $e) {
    error_log("Redis connect error: " . $e->getMessage());
    // endpoints may still work without Redis, but session features require Redis
}
