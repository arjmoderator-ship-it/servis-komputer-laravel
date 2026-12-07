<?php
require_once '../config/database.php';
$pageTitle = 'Profil - ServisPro';
require_once 'includes/header.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($nama && $email) {
        $pdo->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?")
            ->execute([$nama, $email, $user['id']]);
        $_SESSION['user_nama'] = $nama;
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Profil berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
        $user['nama'] = $nama;
        $user['email'] = $email;
    }
}

// Stats dummy / real if possible
$totalServis = 0;
$selesai = 0;
$proses = 0;
if ($user) {
    try {
        $st = $pdo->prepare("SELECT COUNT(*) FROM servis WHERE user_id = ? OR teknisi_id = ?");
        $st->execute([$user['id'], $user['id']]);
        $totalServis = (int)$st->fetchColumn();
    } catch (Exception $e) {}
}

$roleBadge = match(strtolower($user['role'] ?? '')) {
    'admin' => 'bg-danger',
    'teknisi' => 'bg-warning text-dark',
    default => 'bg-primary'
};
$roleLabel = ucfirst($user['role'] ?? 'User');
$initials = strtoupper(substr($user['nama'] ?? 'U', 0, 2));

// Metode login & akun terhubung
$loginMethod = $_SESSION['login_method'] ?? null;
if (!$loginMethod) {
    if (!empty($user['google_id'])) $loginMethod = 'google';
    elseif (!empty($user['facebook_id'])) $loginMethod = 'facebook';
    else $loginMethod = 'email';
}
$methodMeta = match($loginMethod) {
    'google' => ['label' => 'Google', 'icon' => 'bi-google', 'color' => '#ea4335', 'bg' => '#fce8e6'],
    'facebook' => ['label' => 'Facebook', 'icon' => 'bi-facebook', 'color' => '#1877f2', 'bg' => '#e7f0ff'],
    default => ['label' => 'Email & Password', 'icon' => 'bi-envelope-fill', 'color' => '#0d6efd', 'bg' => '#e7f1ff'],
};
$fotoUrl = $user['foto'] ?? ($_SESSION['user_foto'] ?? '');
$hasFoto = $fotoUrl && $fotoUrl !== 'default.jpg' && (str_starts_with($fotoUrl, 'http') || str_starts_with($fotoUrl, '//'));
$linked = [];
if (!empty($user['google_id'])) $linked[] = ['Google', 'bi-google', '#ea4335'];
if (!empty($user['facebook_id'])) $linked[] = ['Facebook', 'bi-facebook', '#1877f2'];
if (!empty($user['password'])) $linked[] = ['Email', 'bi-envelope', '#0d6efd'];
?>

<style>
.profile-hero {
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 50%, #d63384 100%);
    border-radius: 24px;
    padding: 2.5rem 2rem;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 2rem;
}
.profile-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.profile-avatar {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    border: 4px solid rgba(255,255,255,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    font-weight: 700;
    backdrop-filter: blur(8px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.25rem;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid rgba(0,0,0,0.04);
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.1);
}
.stat-card .icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.75rem;
    font-size: 1.4rem;
}
.profile-form-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    overflow: hidden;
}
.profile-form-card .card-header {
    background: linear-gradient(90deg, #f8f9fa, #e9ecef);
    border-bottom: none;
    padding: 1.25rem 1.5rem;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.15);
}
.btn-save {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    border: none;
    border-radius: 12px;
    padding: 0.7rem 1.8rem;
    font-weight: 600;
    transition: transform 0.15s, box-shadow 0.15s;
}
.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(13,110,253,0.4);
}
.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 0;
    border-bottom: 1px solid #f0f0f0;
}
.info-item:last-child { border-bottom: none; }
.info-item i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #e7f1ff;
    color: #0d6efd;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<div class="container pb-5">
    <?= $message ?>

    <?php if ($user): ?>
    <!-- Hero Profile -->
    <div class="profile-hero" data-aos="fade-down">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="profile-avatar" style="overflow:hidden;">
                    <?php if ($hasFoto): ?>
                        <img src="<?= htmlspecialchars($fotoUrl) ?>" alt="Foto" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                        <?= $initials ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col">
                <h2 class="fw-bold mb-1"><?= htmlspecialchars($user['nama']) ?></h2>
                <p class="mb-2 opacity-75"><?= htmlspecialchars($user['email']) ?></p>
                <span class="badge <?= $roleBadge ?> px-3 py-2 rounded-pill me-2">
                    <i class="bi bi-shield-check me-1"></i><?= $roleLabel ?>
                </span>
                <span class="badge px-3 py-2 rounded-pill" style="background:<?= $methodMeta['bg'] ?>;color:<?= $methodMeta['color'] ?>;">
                    <i class="bi <?= $methodMeta['icon'] ?> me-1"></i>Login via <?= $methodMeta['label'] ?>
                </span>
            </div>
            <div class="col-auto d-none d-md-block">
                <div class="text-end">
                    <small class="opacity-75">Member sejak</small>
                    <div class="fw-semibold"><?= date('d M Y', strtotime($user['created_at'] ?? 'now')) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4" data-aos="fade-up">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon" style="background:#e7f1ff;color:#0d6efd;"><i class="bi bi-tools"></i></div>
                <div class="fw-bold fs-4"><?= $totalServis ?></div>
                <small class="text-muted">Total Servis</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon" style="background:#d1e7dd;color:#198754;"><i class="bi bi-check2-circle"></i></div>
                <div class="fw-bold fs-4"><?= $selesai ?></div>
                <small class="text-muted">Selesai</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon" style="background:#fff3cd;color:#ffc107;"><i class="bi bi-hourglass-split"></i></div>
                <div class="fw-bold fs-4"><?= $proses ?></div>
                <small class="text-muted">Dalam Proses</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon" style="background:#f8d7da;color:#dc3545;"><i class="bi bi-star-fill"></i></div>
                <div class="fw-bold fs-4">4.9</div>
                <small class="text-muted">Rating</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Edit Form -->
        <div class="col-lg-7" data-aos="fade-up">
            <div class="card profile-form-card">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-pencil-square fs-5 text-primary me-2"></i>
                    <h5 class="mb-0 fw-semibold">Edit Profil</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control border-start-0" value="<?= htmlspecialchars($user['nama']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock"></i></span>
                                <input type="text" class="form-control border-start-0 bg-light" value="<?= htmlspecialchars($user['role']) ?>" disabled>
                            </div>
                            <div class="form-text">Role tidak dapat diubah sendiri.</div>
                        </div>
                        <button type="submit" class="btn btn-save text-white">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info + 3D -->
        <div class="col-lg-5" data-aos="fade-left">
            <div class="card profile-form-card mb-4">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-info-circle fs-5 text-primary me-2"></i>
                    <h5 class="mb-0 fw-semibold">Informasi Akun</h5>
                </div>
                <div class="card-body p-4">
                    <div class="info-item">
                        <i class="bi bi-person-badge"></i>
                        <div>
                            <small class="text-muted d-block">User ID</small>
                            <strong>#<?= $user['id'] ?></strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar-check"></i>
                        <div>
                            <small class="text-muted d-block">Bergabung</small>
                            <strong><?= date('d F Y', strtotime($user['created_at'] ?? 'now')) ?></strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi <?= $methodMeta['icon'] ?>" style="background:<?= $methodMeta['bg'] ?>;color:<?= $methodMeta['color'] ?>;"></i>
                        <div>
                            <small class="text-muted d-block">Login terakhir via</small>
                            <strong><?= $methodMeta['label'] ?></strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-link-45deg"></i>
                        <div>
                            <small class="text-muted d-block">Akun terhubung</small>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <?php if (empty($linked)): ?>
                                    <span class="text-muted small">Belum ada</span>
                                <?php else: ?>
                                    <?php foreach ($linked as $L): ?>
                                        <span class="badge rounded-pill" style="background:<?= $L[2] ?>15;color:<?= $L[2] ?>;border:1px solid <?= $L[2] ?>40;">
                                            <i class="bi <?= $L[1] ?> me-1"></i><?= $L[0] ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <div class="text-center py-5" data-aos="zoom-in">
        <div class="mb-4">
            <i class="bi bi-person-x display-1 text-muted"></i>
        </div>
        <h3 class="fw-bold">Anda belum login</h3>
        <p class="text-muted mb-4">Silakan login untuk melihat dan mengedit profil Anda.</p>
        <a href="login.php" class="btn btn-primary btn-lg px-4 rounded-pill">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
        </a>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
