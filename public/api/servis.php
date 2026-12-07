<?php
/**
 * Mobile API - List & Create Servis
 * GET  → list servis
 * POST → create servis
 */
require_once '../config/database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $status = $_GET['status'] ?? null;
    $q = $_GET['q'] ?? null;

    $sql = "SELECT s.*, p.nama AS nama_pelanggan, p.no_hp AS no_hp_pelanggan
            FROM servis s
            LEFT JOIN pelanggan p ON s.pelanggan_id = p.id
            WHERE 1=1";
    $params = [];

    if ($status && $status !== 'all') {
        $sql .= " AND s.status = ?";
        $params[] = $status;
    }
    if ($q) {
        $sql .= " AND (s.kode_servis LIKE ? OR s.merek LIKE ? OR s.model LIKE ? OR p.nama LIKE ? OR s.keluhan LIKE ?)";
        $like = "%$q%";
        $params = array_merge($params, [$like, $like, $like, $like, $like]);
    }

    $sql .= " ORDER BY s.created_at DESC LIMIT 100";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

// POST - create
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$nama_pelanggan = trim($input['nama_pelanggan'] ?? '');
$no_hp = trim($input['no_hp'] ?? '');
$jenis = $input['jenis_perangkat'] ?? 'Laptop';
$merek = trim($input['merek'] ?? '');
$model = trim($input['model'] ?? '');
$keluhan = trim($input['keluhan'] ?? '');
$biaya = floatval($input['biaya'] ?? 0);

if (!$nama_pelanggan || !$keluhan) {
    echo json_encode(['success' => false, 'message' => 'Nama pelanggan dan keluhan wajib diisi']);
    exit;
}

try {
    // Cari / buat pelanggan
    $pelanggan_id = null;
    if ($no_hp) {
        $stmt = $pdo->prepare("SELECT id FROM pelanggan WHERE no_hp = ? LIMIT 1");
        $stmt->execute([$no_hp]);
        $p = $stmt->fetch();
        if ($p) $pelanggan_id = $p['id'];
    }
    if (!$pelanggan_id) {
        $stmt = $pdo->prepare("INSERT INTO pelanggan (nama, no_hp, email) VALUES (?, ?, ?)");
        $stmt->execute([$nama_pelanggan, $no_hp ?: null, $input['email'] ?? null]);
        $pelanggan_id = $pdo->lastInsertId();
    }

    // Kode servis
    $tahun = date('Y');
    $count = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();
    $kode = sprintf('SRV-%s-%03d', $tahun, $count + 1);

    $stmt = $pdo->prepare("INSERT INTO servis (kode_servis, pelanggan_id, jenis_perangkat, merek, model, keluhan, status, biaya, tanggal_masuk)
                           VALUES (?, ?, ?, ?, ?, ?, 'Masuk', ?, CURDATE())");
    $stmt->execute([$kode, $pelanggan_id, $jenis, $merek, $model, $keluhan, $biaya]);
    $id = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Servis berhasil dicatat',
        'data' => ['id' => (int)$id, 'kode_servis' => $kode]
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
