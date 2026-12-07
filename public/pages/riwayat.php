<?php
require_once '../config/database.php';
$pageTitle = 'Riwayat Servis - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$data = $pdo->query("SELECT s.*, p.nama as nama_pelanggan FROM servis s 
                     LEFT JOIN pelanggan p ON s.pelanggan_id = p.id 
                     ORDER BY s.created_at DESC LIMIT 50")->fetchAll();
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-clock-history me-2"></i>Riwayat Servis</h2>

    <div class="card border-0 shadow-sm" data-aos="fade-up">
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-custom">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($data as $r): 
                    $badge = match($r['status']) {
                        'Masuk'=>'primary','Diagnosa'=>'info','Proses'=>'warning',
                        'Selesai'=>'success','Diambil'=>'secondary', default=>'dark'
                    };
                ?>
                <tr>
                    <td><code><?= htmlspecialchars($r['kode_servis']) ?></code></td>
                    <td><?= htmlspecialchars($r['nama_pelanggan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['jenis_perangkat'] . ' ' . $r['merek']) ?></td>
                    <td><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                    <td><?= htmlspecialchars($r['tanggal_masuk']) ?></td>
                    <td>Rp <?= number_format($r['biaya'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($data)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
