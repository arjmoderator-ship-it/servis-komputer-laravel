<?php
/**
 * Google Login - Web (session) + Mobile (JSON user)
 */
require_once '../config/database.php';
require_once '../config/mail.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$credential = $input['credential'] ?? '';
$mobileEmail = $input['email'] ?? null;
$mobileNama = $input['name'] ?? null;
$mobileGoogleId = $input['google_id'] ?? $input['id'] ?? null;
$mobileFoto = $input['photo'] ?? $input['picture'] ?? 'default.jpg';

$email = null;
$nama = null;
$google_id = null;
$foto = 'default.jpg';

if ($credential) {
    $parts = explode('.', $credential);
    if (count($parts) !== 3) {
        echo json_encode(['success' => false, 'message' => 'Invalid token']);
        exit;
    }
    $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
    if (!$payload || empty($payload['email'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid payload']);
        exit;
    }
    $email = $payload['email'];
    $nama = $payload['name'] ?? $email;
    $google_id = $payload['sub'] ?? null;
    $foto = $payload['picture'] ?? 'default.jpg';
} elseif ($mobileEmail) {
    $email = $mobileEmail;
    $nama = $mobileNama ?? $email;
    $google_id = $mobileGoogleId;
    $foto = $mobileFoto;
} else {
    echo json_encode(['success' => false, 'message' => 'No credential or email']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR google_id = ?");
$stmt->execute([$email, $google_id]);
$user = $stmt->fetch();

if ($user) {
    if (!$user['google_id'] && $google_id) {
        $pdo->prepare("UPDATE users SET google_id = ?, foto = COALESCE(NULLIF(?, ''), foto) WHERE id = ?")
            ->execute([$google_id, $foto, $user['id']]);
    }
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['user_role'] = $user['role'];
    $nama = $user['nama'];
    $email = $user['email'];
    $role = $user['role'];
    $userId = (int)$user['id'];
    $fotoOut = $user['foto'] ?: $foto;
} else {
    $stmt = $pdo->prepare("INSERT INTO users (nama, email, google_id, foto, role) VALUES (?, ?, ?, ?, 'pelanggan')");
    $stmt->execute([$nama, $email, $google_id, $foto]);
    $userId = (int)$pdo->lastInsertId();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_nama'] = $nama;
    $_SESSION['user_role'] = 'pelanggan';
    $role = 'pelanggan';
    $fotoOut = $foto;
}

$_SESSION['login_method'] = 'google';
$_SESSION['user_foto'] = $fotoOut;

if (function_exists('sendLoginAlertEmail')) {
    $device = function_exists('detectDevice') ? detectDevice() : 'Mobile/App';
    $ip = function_exists('clientIp') ? clientIp() : ($_SERVER['REMOTE_ADDR'] ?? '-');
    $waktu = date('d M Y H:i') . ' WIB';
    @sendLoginAlertEmail($email, $nama, $device . ' (via Google)', $ip, $waktu);
}

echo json_encode([
    'success' => true,
    'user' => [
        'id' => $userId,
        'nama' => $nama,
        'email' => $email,
        'role' => $role,
        'foto' => $fotoOut,
        'login_method' => 'google'
    ]
]);
