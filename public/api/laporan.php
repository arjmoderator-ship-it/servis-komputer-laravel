<?php
/**
 * Mobile API - Laporan sederhana
 */
require_once '../config/database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $pendapatan = (float)$pdo->query("SELECT COALESCE(SUM(biaya),0) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();
    $totalServis = (int)$pdo->query("SELECT COUNT(*) FROM servis")->fetchColumn();
    $selesai = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();

    // Per status
    $byStatus = $pdo->query("SELECT status, COUNT(*) as jumlah FROM servis GROUP BY status")->fetchAll();

    // 7 hari terakhir
    $harian = $pdo->query("SELECT DATE(created_at) as tgl, COUNT(*) as jumlah, COALESCE(SUM(biaya),0) as total
                           FROM servis
                           WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                           GROUP BY DATE(created_at) ORDER BY tgl ASC")->fetchAll();

    // Top merek
    $merek = $pdo->query("SELECT merek, COUNT(*) as jumlah FROM servis WHERE merek IS NOT NULL AND merek != '' GROUP BY merek ORDER BY jumlah DESC LIMIT 5")->fetchAll();

    echo json_encode([
        'success' => true,
        'data' => [
            'pendapatan' => $pendapatan,
            'total_servis' => $totalServis,
            'selesai' => $selesai,
            'by_status' => $byStatus,
            'harian' => $harian,
            'top_merek' => $merek
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
