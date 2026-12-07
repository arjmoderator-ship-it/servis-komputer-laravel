<?php
require_once '../config/database.php';
$pageTitle = 'Laporan Keuangan - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$total = $pdo->query("SELECT COALESCE(SUM(biaya),0) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();
$bulan = $pdo->query("SELECT COALESCE(SUM(biaya),0) FROM servis WHERE status IN ('Selesai','Diambil') AND MONTH(tanggal_masuk)=MONTH(CURDATE())")->fetchColumn();
$list = $pdo->query("SELECT s.kode_servis, s.biaya, s.status, s.tanggal_masuk, p.nama as nama_pelanggan 
                     FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id 
                     WHERE s.status IN ('Selesai','Diambil') ORDER BY s.tanggal_masuk DESC LIMIT 20")->fetchAll();
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-cash-stack me-2"></i>Laporan Keuangan</h2>

    <div class="row g-3 mb-4" data-aos="fade-up">
        <div class="col-md-6">
            <div class="stat-card" style="background:linear-gradient(135deg,#43e97b,#38f9d7)">
                <h3>Rp <?= number_format($total, 0, ',', '.') ?></h3>
                <small>Total Pendapatan</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
                <h3>Rp <?= number_format($bulan, 0, ',', '.') ?></h3>
                <small>Bulan Ini</small>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
        <div class="card-header bg-white fw-bold">Transaksi Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-custom">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($list)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi selesai</td></tr>
                <?php else: ?>
                    <?php foreach ($list as $r): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($r['kode_servis']) ?></code></td>
                        <td><?= htmlspecialchars($r['nama_pelanggan'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['tanggal_masuk']) ?></td>
                        <td><span class="badge bg-success"><?= htmlspecialchars($r['status']) ?></span></td>
                        <td>Rp <?= number_format($r['biaya'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
