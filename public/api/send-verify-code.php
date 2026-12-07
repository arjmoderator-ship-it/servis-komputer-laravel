<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/mail.php';

// Pastikan tabel ada
$pdo->exec("CREATE TABLE IF NOT EXISTS email_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    nama VARCHAR(100) DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(email)
)");

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email = trim($input['email'] ?? '');
$nama  = trim($input['nama'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email tidak valid']);
    exit;
}

// Cek sudah terdaftar?
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar']);
    exit;
}

// Rate limit sederhana: max 1 kode / 60 detik
$stmt = $pdo->prepare("SELECT created_at FROM email_verifications WHERE email = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$email]);
$last = $stmt->fetch();
if ($last && (time() - strtotime($last['created_at'])) < 60) {
    echo json_encode(['success' => false, 'message' => 'Tunggu 60 detik sebelum meminta kode lagi']);
    exit;
}

$code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expires = date('Y-m-d H:i:s', time() + 600); // 10 menit

$pdo->prepare("INSERT INTO email_verifications (email, code, nama, expires_at) VALUES (?,?,?,?)")
    ->execute([$email, $code, $nama, $expires]);

$sent = sendVerificationCodeEmail($email, $code, $nama);

if (!$sent) {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengirim email. Konfigurasi SMTP di config/mail.php (Gmail App Password).'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Kode verifikasi telah dikirim ke email Anda. Cek inbox / folder Spam.',
    'expires_in' => 600
]);
