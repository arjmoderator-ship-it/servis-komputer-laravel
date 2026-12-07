<?php
require_once '../config/database.php';
$pageTitle = 'Catat Servis Baru';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $jenis = $_POST['jenis_perangkat'] ?? 'Laptop';
    $merek = trim($_POST['merek'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $keluhan = trim($_POST['keluhan'] ?? '');
    $biaya = (float)($_POST['biaya'] ?? 0);

    if ($nama && $keluhan) {
        // Cek/insert pelanggan
        $stmt = $pdo->prepare("SELECT id FROM pelanggan WHERE no_hp = ? OR email = ? LIMIT 1");
        $stmt->execute([$hp, $email]);
        $pel = $stmt->fetch();
        if ($pel) {
            $pelanggan_id = $pel['id'];
        } else {
            $pdo->prepare("INSERT INTO pelanggan (nama, no_hp, alamat, email) VALUES (?,?,?,?)")->execute([$nama, $hp, $alamat, $email]);
            $pelanggan_id = $pdo->lastInsertId();
        }

        $kode = 'SRV-' . date('Y') . '-' . str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT);
        $pdo->prepare("INSERT INTO servis (kode_servis, pelanggan_id, jenis_perangkat, merek, model, keluhan, biaya, tanggal_masuk, status) VALUES (?,?,?,?,?,?,?,CURDATE(),'Masuk')")
            ->execute([$kode, $pelanggan_id, $jenis, $merek, $model, $keluhan, $biaya]);
        
        $message = '<div class="alert alert-success">Servis berhasil dicatat! Kode: <strong>'.$kode.'</strong></div>';
    } else {
        $message = '<div class="alert alert-danger">Nama pelanggan dan keluhan wajib diisi!</div>';
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <h2 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2"></i>Catat Servis Baru</h2>
    <?= $message ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" class="needs-validation" novalidate>
                        <h5 class="mb-3 text-primary">Data Pelanggan</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Pelanggan *</label>
                                <input type="text" name="nama_pelanggan" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alamat</label>
                                <input type="text" name="alamat" class="form-control">
                            </div>
                        </div>

                        <h5 class="mb-3 text-primary">Data Perangkat</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Jenis Perangkat</label>
                                <select name="jenis_perangkat" class="form-select">
                                    <option>Laptop</option>
                                    <option>PC Desktop</option>
                                    <option>Printer</option>
                                    <option>Monitor</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Merek</label>
                                <input type="text" name="merek" class="form-control" placeholder="ASUS, Lenovo, dll">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Model</label>
                                <input type="text" name="model" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Keluhan *</label>
                                <textarea name="keluhan" class="form-control" rows="3" required placeholder="Jelaskan masalah perangkat..."></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estimasi Biaya (Rp)</label>
                                <input type="number" name="biaya" class="form-control" value="0" min="0">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-animated px-5">
                            <i class="bi bi-save me-2"></i>Simpan Servis
                        </button>
                        <a href="daftar-servis.php" class="btn btn-outline-secondary btn-lg ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h5><i class="bi bi-info-circle me-2"></i>Tips</h5>
                    <ul class="small mb-0">
                        <li>Isi data pelanggan selengkap mungkin</li>
                        <li>Kode servis otomatis dibuat</li>
                        <li>Status awal = "Masuk"</li>
                        <li>Pelanggan bisa tracking dengan kode servis</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
