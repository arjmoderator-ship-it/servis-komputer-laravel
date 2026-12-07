<?php
/**
 * Mobile API - Inventory Sparepart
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
    $q = $_GET['q'] ?? null;
    $sql = "SELECT * FROM sparepart WHERE 1=1";
    $params = [];
    if ($q) {
        $sql .= " AND (nama LIKE ? OR kategori LIKE ? OR supplier LIKE ?)";
        $like = "%$q%";
        $params = [$like, $like, $like];
    }
    $sql .= " ORDER BY nama ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// POST - tambah / update stok sederhana
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? 'add';

try {
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO sparepart (nama, kategori, stok, harga, supplier) VALUES (?,?,?,?,?)");
        $stmt->execute([
            $input['nama'] ?? '',
            $input['kategori'] ?? '',
            intval($input['stok'] ?? 0),
            floatval($input['harga'] ?? 0),
            $input['supplier'] ?? ''
        ]);
        echo json_encode(['success' => true, 'message' => 'Sparepart ditambahkan', 'id' => (int)$pdo->lastInsertId()]);
    } elseif ($action === 'update_stok') {
        $stmt = $pdo->prepare("UPDATE sparepart SET stok = ? WHERE id = ?");
        $stmt->execute([intval($input['stok']), $input['id']]);
        echo json_encode(['success' => true, 'message' => 'Stok diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Action tidak dikenal']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
