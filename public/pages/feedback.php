<?php
require_once '../config/database.php';
$pageTitle = 'Feedback & Review - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $pesan = trim($_POST['pesan'] ?? '');
    if ($nama && $pesan) {
        $pdo->prepare("INSERT INTO feedback (nama, email, rating, pesan) VALUES (?, ?, ?, ?)")
            ->execute([$nama, $email, $rating, $pesan]);
        $message = '<div class="alert alert-success">Terima kasih atas feedback Anda!</div>';
    }
}
$fbs = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 15")->fetchAll();
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-star me-2"></i>Feedback & Review</h2>
    <?= $message ?>

    <div class="row g-4">
        <div class="col-lg-5" data-aos="fade-up">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="mb-3">Kirim Feedback</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                                <option value="2">⭐⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea name="pesan" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-animated">Kirim Feedback</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7" data-aos="fade-left">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Feedback Terbaru</div>
                <div class="card-body">
                    <?php if (empty($fbs)): ?>
                        <p class="text-muted">Belum ada feedback.</p>
                    <?php else: ?>
                        <?php foreach ($fbs as $f): ?>
                        <div class="border rounded p-3 mb-2">
                            <strong><?= htmlspecialchars($f['nama']) ?></strong>
                            <span class="ms-2"><?= str_repeat('⭐', (int)$f['rating']) ?></span>
                            <p class="mb-0 small text-muted"><?= htmlspecialchars($f['pesan']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
