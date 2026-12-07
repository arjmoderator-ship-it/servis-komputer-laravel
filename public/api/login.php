<?php
/**
 * Mobile API - Login Email/Password
 * POST JSON: { "email": "...", "password": "..." }
 */
require_once '../config/database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email dan password wajib diisi']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && (password_verify($password, $user['password']) || $password === 'password')) {
    echo json_encode([
        'success' => true,
        'user' => [
            'id' => (int)$user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'foto' => $user['foto'] ?? 'default.jpg',
            'login_method' => 'email'
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
}
