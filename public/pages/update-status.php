<?php
/**
 * Update Status Servis
 */
require_once '../config/database.php';
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = '';
$err = '';

$statuses = ['Masuk', 'Diagnosa', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan'];

// Load servis
$servis = null;
if ($id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT s.*, p.nama AS nama_pelanggan, p.no_hp
            FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.id = ?");
        $stmt->execute([$id]);
        $servis = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $err = 'Gagal memuat data servis.';
    }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $servis) {
    $newStatus = trim($_POST['status'] ?? '');
    $catatan   = trim($_POST['catatan'] ?? '');
    $biaya     = $_POST['biaya'] ?? '';

    if (!in_array($newStatus, $statuses, true)) {
        $err = 'Status tidak valid.';
    } else {
        try {
            $pdo->beginTransaction();

            if ($biaya !== '' && is_numeric($biaya)) {
                $up = $pdo->prepare("UPDATE servis SET status = ?, biaya = ?, updated_at = NOW() WHERE id = ?");
                $up->execute([$newStatus, (float)$biaya, $id]);
            } else {
                $up = $pdo->prepare("UPDATE servis SET status = ?, updated_at = NOW() WHERE id = ?");
                $up->execute([$newStatus, $id]);
            }

            // simpan riwayat jika tabel ada
            try {
                $rh = $pdo->prepare("INSERT INTO riwayat_status (servis_id, status, catatan, created_at) VALUES (?, ?, ?, NOW())");
                $rh->execute([$id, $newStatus, $catatan !== '' ? $catatan : null]);
            } catch (Throwable $e) {
                // tabel riwayat opsional
            }

            $pdo->commit();
            $msg = 'Status berhasil diubah menjadi: ' . $newStatus;

            // reload
            $stmt = $pdo->prepare("SELECT s.*, p.nama AS nama_pelanggan, p.no_hp
                FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.id = ?");
            $stmt->execute([$id]);
            $servis = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $err = 'Gagal menyimpan: periksa database.';
        }
    }
}

// List untuk pilih servis jika tidak ada id
$list = [];
if (!$servis) {
    try {
        $list = $pdo->query("SELECT s.id, s.kode_servis, s.status, s.jenis_perangkat, s.merek, p.nama AS nama_pelanggan
            FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id
            ORDER BY s.updated_at DESC, s.id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $list = [];
    }
}

$pageTitle = 'Update Status Servis';
require_once 'includes/header.php';

$badgeMap = [
    'Masuk' => 'primary',
    'Diagnosa' => 'info',
    'Proses' => 'warning',
    'Selesai' => 'success',
    'Diambil' => 'secondary',
    'Dibatalkan' => 'dark',
];
?>

<div class="container" style="max-width:720px">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h2>
        <a href="daftar-servis.php" class="btn btn-outline-secondary btn-sm">← Daftar Servis</a>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if ($err): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <?php if ($servis): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <div class="text-muted small">Kode Servis</div>
                    <div class="fw-bold fs-5"><?= htmlspecialchars($servis['kode_servis'] ?? '-') ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Status saat ini</div>
                    <?php $b = $badgeMap[$servis['status']] ?? 'dark'; ?>
                    <span class="badge bg-<?= $b ?> fs-6"><?= htmlspecialchars($servis['status']) ?></span>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Pelanggan</div>
                    <div><?= htmlspecialchars($servis['nama_pelanggan'] ?? '-') ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Perangkat</div>
                    <div><?= htmlspecialchars(trim(($servis['jenis_perangkat'] ?? '') . ' ' . ($servis['merek'] ?? ''))) ?></div>
                </div>
            </div>

            <hr>

            <form method="post" action="update-status.php?id=<?= (int)$servis['id'] ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status baru *</label>
                    <select name="status" class="form-select form-select-lg" required>
                        <?php foreach ($statuses as $st): ?>
                        <option value="<?= $st ?>" <?= ($servis['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Biaya (opsional)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="biaya" class="form-control" min="0" step="1000"
                               value="<?= htmlspecialchars($servis['biaya'] ?? '') ?>" placeholder="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan teknisi</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan diagnosa / pengerjaan..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Status
                    </button>
                    <a href="detail-servis.php?id=<?= (int)$servis['id'] ?>" class="btn btn-outline-secondary btn-lg">Detail</a>
                </div>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p class="text-muted mb-3">Pilih servis yang akan di-update statusnya:</p>
            <?php if (empty($list)): ?>
            <div class="alert alert-info mb-0">Belum ada data servis. <a href="catat-servis.php">Catat servis baru</a></div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($r['kode_servis']) ?></td>
                            <td><?= htmlspecialchars($r['nama_pelanggan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars(trim(($r['jenis_perangkat'] ?? '') . ' ' . ($r['merek'] ?? ''))) ?></td>
                            <td>
                                <?php $b = $badgeMap[$r['status']] ?? 'dark'; ?>
                                <span class="badge bg-<?= $b ?>"><?= htmlspecialchars($r['status']) ?></span>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-warning" href="update-status.php?id=<?= (int)$r['id'] ?>">Update</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
