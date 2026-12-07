<?php
require_once '../config/database.php';
$pageTitle = 'Print Invoice - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$s = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT s.*, p.nama as nama_pelanggan, p.no_hp, p.alamat FROM servis s 
                           LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.id = ?");
    $stmt->execute([$id]);
    $s = $stmt->fetch();
}
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-printer me-2"></i>Invoice</h2>

    <?php if (!$s): ?>
        <div class="alert alert-info">
            Pilih servis dari <a href="daftar-servis.php">Daftar Servis</a> lalu klik Print Invoice, 
            atau masukkan ID di URL: <code>invoice.php?id=1</code>
        </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm" data-aos="fade-up" id="invoiceArea">
        <div class="card-body p-5">
            <div class="d-flex justify-content-between mb-4">
                <div>
                    <h3 class="mb-0">INVOICE</h3>
                    <p class="text-muted mb-0">ServisKomputer Pro</p>
                </div>
                <div class="text-end">
                    <strong><?= htmlspecialchars($s['kode_servis']) ?></strong><br>
                    <small><?= date('d/m/Y') ?></small>
                </div>
            </div>
            <hr>
            <div class="row mb-4">
                <div class="col-6">
                    <strong>Pelanggan:</strong><br>
                    <?= htmlspecialchars($s['nama_pelanggan'] ?? '-') ?><br>
                    <?= htmlspecialchars($s['no_hp'] ?? '') ?><br>
                    <?= htmlspecialchars($s['alamat'] ?? '') ?>
                </div>
                <div class="col-6 text-end">
                    <strong>Perangkat:</strong><br>
                    <?= htmlspecialchars($s['jenis_perangkat'] . ' ' . $s['merek'] . ' ' . $s['model']) ?>
                </div>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th class="text-end">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($s['keluhan']) ?></td>
                        <td class="text-end">Rp <?= number_format($s['biaya'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th class="text-end">Rp <?= number_format($s['biaya'], 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn btn-primary btn-animated">
                    <i class="bi bi-printer me-1"></i> Cetak Invoice
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
