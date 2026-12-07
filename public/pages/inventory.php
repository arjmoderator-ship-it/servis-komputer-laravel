<?php
require_once '../config/database.php';
$pageTitle = 'Inventory Sparepart - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$parts = $pdo->query("SELECT * FROM sparepart ORDER BY nama")->fetchAll();
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Inventory Sparepart</h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($parts)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data sparepart</td></tr>
                            <?php else: ?>
                                <?php foreach ($parts as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td><?= htmlspecialchars($p['kategori']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $p['stok'] < 10 ? 'danger' : 'success' ?>">
                                            <?= (int)$p['stok'] ?>
                                        </span>
                                    </td>
                                    <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                    <td><?= htmlspecialchars($p['supplier']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6>Navigasi Cepat</h6>
                    <div class="d-grid gap-2">
                        <a href="dashboard.php" class="btn btn-outline-primary btn-sm btn-animated">Dashboard</a>
                        <a href="daftar-servis.php" class="btn btn-outline-secondary btn-sm btn-animated">Daftar Servis</a>
                        <a href="pelanggan.php" class="btn btn-outline-info btn-sm btn-animated">Pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
