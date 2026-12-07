<?php
require_once '../config/database.php';
$pageTitle = 'Daftar Servis';
$status = $_GET['status'] ?? '';
$q = $_GET['q'] ?? '';

$sql = "SELECT s.*, p.nama as nama_pelanggan FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE 1=1";
$params = [];
if ($status) { $sql .= " AND s.status = ?"; $params[] = $status; }
if ($q) { $sql .= " AND (s.kode_servis LIKE ? OR p.nama LIKE ? OR s.merek LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
$sql .= " ORDER BY s.created_at DESC";
$data = [];
$dbError = '';
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Gagal memuat data. Periksa koneksi database.';
}

require_once 'includes/header.php';
?>
<?php if ($dbError): ?>
<div class="container"><div class="alert alert-warning"><?= htmlspecialchars($dbError) ?></div></div>
<?php endif; ?>
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>Daftar Servis</h2>
        <a href="catat-servis.php" class="btn btn-primary btn-animated"><i class="bi bi-plus-lg"></i> Baru</a>
    </div>
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-2">
                <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Cari kode/nama/merek..." value="<?= htmlspecialchars($q) ?>"></div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <?php foreach(['Masuk','Diagnosa','Proses','Selesai','Diambil','Dibatalkan'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status==$s?'selected':'' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary w-100 btn-animated">Filter</button></div>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-custom">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Perangkat</th><th>Keluhan</th><th>Status</th><th>Biaya</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach($data as $r): 
                    $badge = match($r['status']){'Masuk'=>'primary','Diagnosa'=>'info','Proses'=>'warning','Selesai'=>'success','Diambil'=>'secondary',default=>'dark'};
                ?>
                <tr>
                    <td><code><?= $r['kode_servis'] ?></code></td>
                    <td><?= htmlspecialchars($r['nama_pelanggan']??'-') ?></td>
                    <td><?= $r['jenis_perangkat'].' '.$r['merek'] ?></td>
                    <td class="text-truncate" style="max-width:180px"><?= htmlspecialchars($r['keluhan']) ?></td>
                    <td><span class="badge bg-<?= $badge ?> badge-status"><?= $r['status'] ?></span></td>
                    <td>Rp <?= number_format($r['biaya'],0,',','.') ?></td>
                    <td>
                        <a href="detail-servis.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary btn-animated">Detail</a>
                        <a href="update-status.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-warning btn-animated">Status</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(!$data): ?><tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
