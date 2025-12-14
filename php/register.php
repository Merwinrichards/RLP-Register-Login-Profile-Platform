<?php
// php/register.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON payload']);
    exit;
}

// Trim + basic validation
$email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $data['password'] ?? '';
$name = trim($data['name'] ?? '');
$dob = trim($data['dob'] ?? null);
$age = isset($data['age']) ? (int)$data['age'] : null;
$contact = trim($data['contact'] ?? '');

if (!$email) {
    http_response_code(422);
    echo json_encode(['error' => 'Valid email required']);
    exit;
}
if (strlen($password) < 6) {
    http_response_code(422);
    echo json_encode(['error' => 'Password must be at least 6 characters']);
    exit;
}

// Prevent duplicate registration
$check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$check->execute([$email]);
if ($check->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'Email already registered']);
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $pdo->prepare('INSERT INTO users (email, password_hash, name, dob, age, contact) VALUES (?, ?, ?, ?, ?, ?)');
try {
    $stmt->execute([$email, $hash, $name ?: null, $dob ?: null, $age ?: null, $contact ?: null]);
    echo json_encode(['success' => true, 'message' => 'Registered successfully']);
} catch (Exception $e) {
    http_response_code(500);
    error_log("Register insert error: " . $e->getMessage());
    echo json_encode(['error' => 'Server error. Try again.']);
}
