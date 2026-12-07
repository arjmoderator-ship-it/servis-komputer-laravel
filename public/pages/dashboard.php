<?php
require_once '../config/database.php';
$pageTitle = 'Dashboard - ServisKomputer Pro';
require_once 'includes/header.php';

// Stats
$totalServis = (int)$pdo->query("SELECT COUNT(*) FROM servis")->fetchColumn();
$servisProses = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status IN ('Masuk','Diagnosa','Proses')")->fetchColumn();
$servisSelesai = (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status = 'Selesai'")->fetchColumn();
$totalPendapatan = (float)$pdo->query("SELECT COALESCE(SUM(biaya),0) FROM servis WHERE status IN ('Selesai','Diambil')")->fetchColumn();
$stokRendah = (int)$pdo->query("SELECT COUNT(*) FROM sparepart WHERE stok < 10")->fetchColumn();
$totalPelanggan = (int)$pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();

$recent = $pdo->query("SELECT s.*, p.nama as nama_pelanggan FROM servis s LEFT JOIN pelanggan p ON s.pelanggan_id = p.id ORDER BY s.created_at DESC LIMIT 8")->fetchAll();

// Status breakdown for mini bars
$statusCounts = [
    'Masuk' => (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status='Masuk'")->fetchColumn(),
    'Diagnosa' => (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status='Diagnosa'")->fetchColumn(),
    'Proses' => (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status='Proses'")->fetchColumn(),
    'Selesai' => (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status='Selesai'")->fetchColumn(),
    'Diambil' => (int)$pdo->query("SELECT COUNT(*) FROM servis WHERE status='Diambil'")->fetchColumn(),
];
$maxStatus = max(1, max($statusCounts));
?>

<div class="container pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-0">Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang, <?= htmlspecialchars($_SESSION['user_nama'] ?? 'Guest') ?>! Ringkasan toko servis hari ini.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="tracking.php" class="btn btn-outline-primary btn-animated"><i class="bi bi-truck me-1"></i> Tracking</a>
            <a href="catat-servis.php" class="btn btn-primary btn-animated"><i class="bi bi-plus-lg me-1"></i> Catat Servis Baru</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <?php
        $stats = [
            [$totalServis, 'Total Servis', 'linear-gradient(135deg,#1a56db,#0ea5e9)', 'bi-motherboard'],
            [$servisProses, 'Sedang Proses', 'linear-gradient(135deg,#7c3aed,#db2777)', 'bi-hourglass-split'],
            [$servisSelesai, 'Selesai', 'linear-gradient(135deg,#0891b2,#06b6d4)', 'bi-check2-circle'],
            ['Rp ' . number_format($totalPendapatan/1000, 0) . 'k', 'Pendapatan', 'linear-gradient(135deg,#059669,#34d399)', 'bi-cash-coin'],
            [$stokRendah, 'Stok Rendah', 'linear-gradient(135deg,#d97706,#fbbf24)', 'bi-exclamation-triangle'],
            [$totalPelanggan, 'Pelanggan', 'linear-gradient(135deg,#6366f1,#a78bfa)', 'bi-people'],
        ];
        $d = 0;
        foreach ($stats as $s):
            $d += 40;
        ?>
        <div class="col-6 col-md-4 col-lg-2" data-aos-delay="<?= $d ?>">
            <div class="stat-card text-white" style="background:<?= $s[2] ?>;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $s[0] ?></h3>
                        <small class="opacity-90"><?= $s[1] ?></small>
                    </div>
                    <i class="bi <?= $s[3] ?> opacity-50 fs-4"></i>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mb-4">
        <!-- Status breakdown + tips (fills left space) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <span class="fw-bold">Status Antrian</span>
                </div>
                <div class="card-body">
                    <?php
                    $colors = ['Masuk'=>'#1a56db','Diagnosa'=>'#0ea5e9','Proses'=>'#d97706','Selesai'=>'#059669','Diambil'=>'#64748b'];
                    foreach ($statusCounts as $label => $cnt):
                        $pct = round(($cnt / $maxStatus) * 100);
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= $label ?></span>
                            <strong><?= $cnt ?></strong>
                        </div>
                        <div class="progress" style="height:8px;border-radius:4px;background:#f1f5f9;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $colors[$label] ?>;border-radius:4px;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Aksi Cepat -->
        <div class="col-lg-8" data-aos="fade-left">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Aksi Cepat</span>
                    <a href="../index.php#fitur" class="small">Semua fitur</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php
                        $quick = [
                            ['catat-servis.php', 'bi-plus-circle', 'Catat Servis', 'primary'],
                            ['daftar-servis.php', 'bi-list-ul', 'Daftar Servis', 'secondary'],
                            ['inventory.php', 'bi-box-seam', 'Inventory', 'success'],
                            ['pelanggan.php', 'bi-people', 'Pelanggan', 'info'],
                            ['laporan-keuangan.php', 'bi-cash-stack', 'Laporan', 'warning'],
                            ['notifikasi.php', 'bi-bell', 'Notifikasi', 'danger'],
                            ['statistik.php', 'bi-bar-chart', 'Statistik', 'primary'],
                            ['maps.php', 'bi-geo-alt', 'Maps', 'success'],
                            ['settings.php', 'bi-gear', 'Settings', 'secondary'],
                        ];
                        foreach ($quick as $q):
                        ?>
                        <div class="col-6 col-md-4">
                            <a href="<?= $q[0] ?>" class="btn btn-outline-<?= $q[3] ?> w-100 btn-animated py-3 h-100 d-flex flex-column align-items-center justify-content-center gap-1">
                                <i class="bi <?= $q[1] ?> fs-4"></i>
                                <span class="small fw-semibold"><?= $q[2] ?></span>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tips + Recent side by side -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Servis Terbaru</span>
                    <a href="daftar-servis.php" class="small">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Status</th>
                                <th>Biaya</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent as $r):
                                $badge = match($r['status'] ?? '') {
                                    'Masuk' => 'primary', 'Diagnosa' => 'info', 'Proses' => 'warning',
                                    'Selesai' => 'success', 'Diambil' => 'secondary', default => 'dark'
                                };
                            ?>
                            <tr>
                                <td><code><?= htmlspecialchars($r['kode_servis'] ?? '-') ?></code></td>
                                <td><?= htmlspecialchars($r['nama_pelanggan'] ?? '-') ?></td>
                                <td><?= htmlspecialchars(($r['jenis_perangkat'] ?? '').' '.($r['merek'] ?? '')) ?></td>
                                <td><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($r['status'] ?? '-') ?></span></td>
                                <td>Rp <?= number_format((float)($r['biaya'] ?? 0), 0, ',', '.') ?></td>
                                <td><a href="detail-servis.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary btn-animated">Detail</a></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data servis. <a href="catat-servis.php">Catat sekarang</a></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4" data-aos-delay="80">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0 pt-3">
                    <span class="fw-bold"><i class="bi bi-lightbulb text-warning me-1"></i> Tips Toko</span>
                </div>
                <div class="card-body small text-muted">
                    <ul class="mb-0 ps-3">
                        <li class="mb-2">Update status servis rutin supaya pelanggan bisa tracking.</li>
                        <li class="mb-2">Cek menu Inventory jika stok rendah muncul di dashboard.</li>
                        <li class="mb-2">Cetak invoice setelah servis selesai / diambil.</li>
                        <li>Backup data berkala lewat menu Backup.</li>
                    </ul>
                </div>
            </div>
            <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#1a56db,#0ea5e9);color:#fff;">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Mode staff aktif</h6>
                    <p class="small opacity-90 mb-3">Semua fitur full tersedia setelah login. Coba tracking, laporan, atau maps.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="tracking.php" class="btn btn-sm btn-light">Tracking</a>
                        <a href="laporan-keuangan.php" class="btn btn-sm btn-outline-light">Laporan</a>
                        <a href="invoice.php" class="btn btn-sm btn-outline-light">Invoice</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    border-radius: 14px;
    padding: 1.1rem 1rem;
    min-height: 92px;
    box-shadow: 0 8px 24px rgba(15,23,42,0.08);
}
</style>

<?php require_once 'includes/footer.php'; ?>
