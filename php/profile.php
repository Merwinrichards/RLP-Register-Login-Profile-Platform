<?php
// php/profile.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

// Get Authorization header (Bearer token)
$headers = function_exists('getallheaders') ? getallheaders() : [];
$authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
$token = '';

if (preg_match('/Bearer\s+(.+)$/i', $authHeader, $m)) {
    $token = $m[1];
}

if (!$token) {
    http_response_code(401);
    echo json_encode(['error' => 'Missing token']);
    exit;
}

// Validate token in Redis
$user_id = null;
try {
    if (isset($redis)) {
        $user_id = $redis->get("session:{$token}");
    }
} catch (Exception $e) {
    error_log("Redis get error: " . $e->getMessage());
}

if (!$user_id) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid or expired session']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Return user profile
    $stm = $pdo->prepare('SELECT email, name, dob, age, contact FROM users WHERE id = ? LIMIT 1');
    $stm->execute([$user_id]);
    $user = $stm->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['user' => $user]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid payload']);
        exit;
    }
    $name = trim($data['name'] ?? '');
    $dob = trim($data['dob'] ?? null);
    $age = isset($data['age']) ? (int)$data['age'] : null;
    $contact = trim($data['contact'] ?? null);

    $stm = $pdo->prepare('UPDATE users SET name = ?, dob = ?, age = ?, contact = ? WHERE id = ?');
    try {
        $stm->execute([$name ?: null, $dob ?: null, $age ?: null, $contact ?: null, $user_id]);
        echo json_encode(['success' => true, 'message' => 'Profile updated']);
    } catch (Exception $e) {
        http_response_code(500);
        error_log("Profile update error: " . $e->getMessage());
        echo json_encode(['error' => 'Could not update profile']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
