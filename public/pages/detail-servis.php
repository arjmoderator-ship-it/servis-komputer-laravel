<?php
require_once '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT s.*, p.nama as nama_pelanggan, p.no_hp, p.alamat, p.email FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id WHERE s.id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch();
if (!$s) { header('Location: daftar-servis.php'); exit; }
$pageTitle = 'Detail Servis '.$s['kode_servis'];
require_once 'includes/header.php';
$badge = match($s['status']){'Masuk'=>'primary','Diagnosa'=>'info','Proses'=>'warning','Selesai'=>'success','Diambil'=>'secondary',default=>'dark'};
?>
<div class="container">
    <div class="d-flex justify-content-between mb-4" data-aos="fade-down">
        <h2 class="fw-bold"><i class="bi bi-eye me-2"></i>Detail Servis</h2>
        <div>
            <a href="update-status.php?id=<?= $id ?>" class="btn btn-warning btn-animated">Update Status</a>
            <a href="invoice.php?id=<?= $id ?>" class="btn btn-success btn-animated">Print Invoice</a>
            <a href="daftar-servis.php" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-right">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">Informasi Servis</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3"><strong>Kode Servis</strong><br><code class="fs-5"><?= $s['kode_servis'] ?></code></div>
                        <div class="col-md-6 mb-3"><strong>Status</strong><br><span class="badge bg-<?= $badge ?> fs-6 badge-status"><?= $s['status'] ?></span></div>
                        <div class="col-md-6 mb-3"><strong>Jenis</strong><br><?= $s['jenis_perangkat'] ?></div>
                        <div class="col-md-6 mb-3"><strong>Merek / Model</strong><br><?= $s['merek'].' '.$s['model'] ?></div>
                        <div class="col-12 mb-3"><strong>Keluhan</strong><br><?= nl2br(htmlspecialchars($s['keluhan'])) ?></div>
                        <div class="col-md-6"><strong>Biaya</strong><br>Rp <?= number_format($s['biaya'],0,',','.') ?></div>
                        <div class="col-md-6"><strong>Tanggal Masuk</strong><br><?= $s['tanggal_masuk'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Data Pelanggan</div>
                <div class="card-body">
                    <p class="mb-1"><i class="bi bi-person me-2"></i><?= htmlspecialchars($s['nama_pelanggan']??'-') ?></p>
                    <p class="mb-1"><i class="bi bi-phone me-2"></i><?= htmlspecialchars($s['no_hp']??'-') ?></p>
                    <p class="mb-1"><i class="bi bi-envelope me-2"></i><?= htmlspecialchars($s['email']??'-') ?></p>
                    <p class="mb-0"><i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($s['alamat']??'-') ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
