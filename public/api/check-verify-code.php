<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email = trim($input['email'] ?? '');
$code  = trim($input['code'] ?? '');

if (!$email || !$code) {
    echo json_encode(['success' => false, 'message' => 'Email dan kode wajib diisi']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM email_verifications WHERE email = ? AND code = ? AND used = 0 ORDER BY id DESC LIMIT 1");
$stmt->execute([$email, $code]);
$row = $stmt->fetch();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Kode salah atau sudah digunakan']);
    exit;
}

if (strtotime($row['expires_at']) < time()) {
    echo json_encode(['success' => false, 'message' => 'Kode sudah kadaluarsa. Minta kode baru.']);
    exit;
}

// Tandai terverifikasi (belum used sampai register sukses — simpan di session)
$_SESSION['email_verified'] = $email;
$_SESSION['email_verified_at'] = time();

echo json_encode(['success' => true, 'message' => 'Email berhasil diverifikasi']);
