<?php
require_once '../config/database.php';
$pageTitle = 'Manajemen Pelanggan - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$pels = $pdo->query("SELECT * FROM pelanggan ORDER BY nama")->fetchAll();
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Manajemen Pelanggan</h2>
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
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($pels)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data pelanggan</td></tr>
                            <?php else: ?>
                                <?php foreach ($pels as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td><?= htmlspecialchars($p['no_hp'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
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
                        <a href="inventory.php" class="btn btn-outline-success btn-sm btn-animated">Inventory</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
