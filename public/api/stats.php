<?php
/**
 * Mobile API - Dashboard Stats
 */
require_once '../config/database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $total = (int)$pdo->query("SELECT COUNT(*) FROM servis")->fetchColumn();
    $selesai = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();
    $proses = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status IN ('Masuk','Diagnosa','Proses')")->fetchColumn();
    $pending = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status = 'Masuk'")->fetchColumn();
    $pendapatan = (float)$pdo->query("SELECT COALESCE(SUM(biaya),0) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();
    $stokRendah = (int)$pdo->query("SELECT COUNT(*) FROM sparepart WHERE stok < 10")->fetchColumn();
    $pelanggan = (int)$pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();

    echo json_encode([
        'success' => true,
        'data' => [
            'total' => $total,
            'selesai' => $selesai,
            'proses' => $proses,
            'pending' => $pending,
            'pendapatan' => $pendapatan,
            'stok_rendah' => $stokRendah,
            'pelanggan' => $pelanggan
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
