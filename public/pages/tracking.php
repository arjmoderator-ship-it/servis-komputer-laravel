<?php
require_once '../config/database.php';
$pageTitle = 'Tracking Servis - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$result = null;
$error = '';
if (!empty($_GET['kode'])) {
    $kode = trim($_GET['kode']);
    $stmt = $pdo->prepare("SELECT s.*, p.nama as nama_pelanggan FROM servis s 
                           LEFT JOIN pelanggan p ON s.pelanggan_id = p.id 
                           WHERE s.kode_servis = ?");
    $stmt->execute([$kode]);
    $result = $stmt->fetch();
    if (!$result) {
        $error = 'Kode servis tidak ditemukan.';
    }
}
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-search me-2"></i>Tracking Servis</h2>

    <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <form method="GET" class="mb-0">
                        <label class="form-label fw-bold">Masukkan Kode Servis</label>
                        <div class="input-group input-group-lg">
                            <input type="text" name="kode" class="form-control" 
                                   placeholder="Contoh: SRV-2026-0001" 
                                   value="<?= htmlspecialchars($_GET['kode'] ?? '') ?>" required>
                            <button type="submit" class="btn btn-primary btn-animated">
                                <i class="bi bi-search me-1"></i> Lacak
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($result): 
                $badge = match($result['status']) {
                    'Masuk' => 'primary', 'Diagnosa' => 'info', 'Proses' => 'warning',
                    'Selesai' => 'success', 'Diambil' => 'secondary', default => 'dark'
                };
            ?>
            <div class="card border-0 shadow-sm" data-aos="zoom-in">
                <div class="card-header bg-white fw-bold">Hasil Tracking</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Kode Servis</strong><br>
                            <code class="fs-5"><?= htmlspecialchars($result['kode_servis']) ?></code>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Status</strong><br>
                            <span class="badge bg-<?= $badge ?> fs-6 badge-status"><?= htmlspecialchars($result['status']) ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Pelanggan</strong><br>
                            <?= htmlspecialchars($result['nama_pelanggan'] ?? '-') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Perangkat</strong><br>
                            <?= htmlspecialchars($result['jenis_perangkat'] . ' ' . $result['merek'] . ' ' . $result['model']) ?>
                        </div>
                        <div class="col-12 mb-3">
                            <strong>Keluhan</strong><br>
                            <?= nl2br(htmlspecialchars($result['keluhan'])) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal Masuk</strong><br>
                            <?= htmlspecialchars($result['tanggal_masuk']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Estimasi Biaya</strong><br>
                            Rp <?= number_format($result['biaya'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
