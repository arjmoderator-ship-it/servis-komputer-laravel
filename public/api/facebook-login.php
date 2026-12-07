<?php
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

if (empty($input['id']) || empty($input['email'])) {
    echo json_encode(['success' => false, 'message' => 'Data Facebook tidak lengkap']);
    exit;
}

$fb_id = $input['id'];
$nama = $input['name'] ?? 'Facebook User';
$email = $input['email'];
$foto = 'default.jpg';
if (isset($input['picture'])) {
    if (is_array($input['picture'])) {
        $foto = $input['picture']['data']['url'] ?? $input['picture']['url'] ?? 'default.jpg';
    } else {
        $foto = $input['picture'];
    }
}
if (!empty($input['photo'])) $foto = $input['photo'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR facebook_id = ?");
$stmt->execute([$email, $fb_id]);
$user = $stmt->fetch();

if ($user) {
    if (!$user['facebook_id']) {
        $pdo->prepare("UPDATE users SET facebook_id = ?, foto = COALESCE(NULLIF(?, ''), foto) WHERE id = ?")
            ->execute([$fb_id, $foto, $user['id']]);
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
    $stmt = $pdo->prepare("INSERT INTO users (nama, email, facebook_id, foto, role) VALUES (?, ?, ?, ?, 'pelanggan')");
    $stmt->execute([$nama, $email, $fb_id, $foto]);
    $userId = (int)$pdo->lastInsertId();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_nama'] = $nama;
    $_SESSION['user_role'] = 'pelanggan';
    $role = 'pelanggan';
    $fotoOut = $foto;
}

$_SESSION['login_method'] = 'facebook';
$_SESSION['user_foto'] = $fotoOut;

if (function_exists('sendLoginAlertEmail')) {
    $device = function_exists('detectDevice') ? detectDevice() : 'Mobile/App';
    $ip = function_exists('clientIp') ? clientIp() : ($_SERVER['REMOTE_ADDR'] ?? '-');
    $waktu = date('d M Y H:i') . ' WIB';
    @sendLoginAlertEmail($email, $nama, $device . ' (via Facebook)', $ip, $waktu);
}

echo json_encode([
    'success' => true,
    'user' => [
        'id' => $userId,
        'nama' => $nama,
        'email' => $email,
        'role' => $role,
        'foto' => $fotoOut,
        'login_method' => 'facebook'
    ]
]);
