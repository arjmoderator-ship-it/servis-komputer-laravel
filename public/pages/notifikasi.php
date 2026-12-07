<?php
require_once '../config/database.php';
$pageTitle = 'Notifikasi - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$notifs = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM notifikasi WHERE user_id = ? OR user_id IS NULL ORDER BY created_at DESC LIMIT 20");
    $stmt->execute([$_SESSION['user_id']]);
    $notifs = $stmt->fetchAll();
}

// Dummy notifikasi jika kosong
if (empty($notifs)) {
    $notifs = [
        ['judul' => 'Servis Baru Masuk', 'pesan' => 'Ada servis baru yang perlu ditangani.', 'dibaca' => 0, 'created_at' => date('Y-m-d H:i')],
        ['judul' => 'Stok Sparepart Rendah', 'pesan' => 'Beberapa sparepart stoknya di bawah 10.', 'dibaca' => 0, 'created_at' => date('Y-m-d H:i')],
        ['judul' => 'Servis Selesai', 'pesan' => 'Servis SRV-2026-001 telah selesai.', 'dibaca' => 1, 'created_at' => date('Y-m-d H:i')],
    ];
}
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-bell me-2"></i>Notifikasi</h2>

    <div class="card border-0 shadow-sm" data-aos="fade-up">
        <div class="list-group list-group-flush">
            <?php foreach ($notifs as $n): ?>
            <div class="list-group-item <?= empty($n['dibaca']) ? 'list-group-item-primary' : '' ?>">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1"><?= htmlspecialchars($n['judul']) ?></h6>
                    <small><?= htmlspecialchars($n['created_at']) ?></small>
                </div>
                <p class="mb-1 small"><?= htmlspecialchars($n['pesan']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
