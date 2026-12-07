<?php
/**
 * Mobile API - Detail Servis + Update Status
 * GET  ?id=  or ?kode=
 * POST → update status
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
    $id = $_GET['id'] ?? null;
    $kode = $_GET['kode'] ?? null;

    if (!$id && !$kode) {
        echo json_encode(['success' => false, 'message' => 'id atau kode wajib']);
        exit;
    }

    if ($id) {
        $stmt = $pdo->prepare("SELECT s.*, p.nama AS nama_pelanggan, p.no_hp AS no_hp_pelanggan, p.alamat
                               FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("SELECT s.*, p.nama AS nama_pelanggan, p.no_hp AS no_hp_pelanggan, p.alamat
                               FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.kode_servis = ?");
        $stmt->execute([$kode]);
    }
    $row = $stmt->fetch();

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Servis tidak ditemukan']);
        exit;
    }

    // Riwayat status
    $riwayat = [];
    try {
        $st = $pdo->prepare("SELECT * FROM riwayat_status WHERE servis_id = ? ORDER BY created_at DESC");
        $st->execute([$row['id']]);
        $riwayat = $st->fetchAll();
    } catch (Exception $e) {}

    echo json_encode(['success' => true, 'data' => $row, 'riwayat' => $riwayat]);
    exit;
}

// POST update status
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;
$status = $input['status'] ?? null;
$catatan = $input['catatan'] ?? null;
$biaya = isset($input['biaya']) ? floatval($input['biaya']) : null;

if (!$id || !$status) {
    echo json_encode(['success' => false, 'message' => 'id dan status wajib']);
    exit;
}

$allowed = ['Masuk','Diagnosa','Proses','Selesai','Diambil','Dibatalkan'];
if (!in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
    exit;
}

try {
    $old = $pdo->prepare("SELECT status FROM servis WHERE id = ?");
    $old->execute([$id]);
    $prev = $old->fetchColumn();

    $sql = "UPDATE servis SET status = ?";
    $params = [$status];
    if ($catatan !== null) { $sql .= ", catatan = ?"; $params[] = $catatan; }
    if ($biaya !== null) { $sql .= ", biaya = ?"; $params[] = $biaya; }
    if ($status === 'Selesai') { $sql .= ", tanggal_selesai = CURDATE()"; }
    $sql .= " WHERE id = ?";
    $params[] = $id;

    $pdo->prepare($sql)->execute($params);

    // Simpan riwayat
    try {
        $pdo->prepare("INSERT INTO riwayat_status (servis_id, status_lama, status_baru, keterangan) VALUES (?,?,?,?)")
            ->execute([$id, $prev, $status, $catatan]);
    } catch (Exception $e) {}

    echo json_encode(['success' => true, 'message' => 'Status berhasil diupdate']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
