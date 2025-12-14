<?php
// php/login.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

$email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $data['password'] ?? '';

if (!$email || !$password) {
    http_response_code(422);
    echo json_encode(['error' => 'Email and password required']);
    exit;
}

// Fetch user
$stm = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ? LIMIT 1');
$stm->execute([$email]);
$user = $stm->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
    exit;
}

// Create secure session token and store in Redis
$token = bin2hex(random_bytes(32));
$ttl = 24 * 60 * 60; // 24 hours
try {
    if (isset($redis)) {
        $redis->setex("session:{$token}", $ttl, $user['id']);
    }
    echo json_encode(['token' => $token, 'expires_in' => $ttl]);
} catch (Exception $e) {
    http_response_code(500);
    error_log("Redis set error: " . $e->getMessage());
    echo json_encode(['error' => 'Server error storing session']);
}
