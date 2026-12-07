<?php
require_once '../config/database.php';
require_once '../config/mail.php';

$error = '';
$success = '';
$step = $_POST['step'] ?? $_GET['step'] ?? 'form'; // form | verify | done

// Pastikan tabel verifikasi ada
$pdo->exec("CREATE TABLE IF NOT EXISTS email_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    nama VARCHAR(100) DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(email)
)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'register';

    // === KIRIM KODE ===
    if ($action === 'send_code') {
        $nama  = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        if (!$nama || !$email || !$password) {
            $error = 'Semua field wajib diisi!';
            $step = 'form';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid!';
            $step = 'form';
        } elseif ($password !== $confirm) {
            $error = 'Password tidak cocok!';
            $step = 'form';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter!';
            $step = 'form';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email sudah terdaftar!';
                $step = 'form';
            } else {
                // Simpan data sementara di session
                $_SESSION['reg_nama'] = $nama;
                $_SESSION['reg_email'] = $email;
                $_SESSION['reg_password'] = $password;

                $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $expires = date('Y-m-d H:i:s', time() + 600);
                $pdo->prepare("INSERT INTO email_verifications (email, code, nama, expires_at) VALUES (?,?,?,?)")
                    ->execute([$email, $code, $nama, $expires]);

                $sent = sendVerificationCodeEmail($email, $code, $nama);
                if (!$sent) {
                    $error = 'Gagal mengirim email. Pastikan SMTP sudah dikonfigurasi di config/mail.php (Gmail App Password).';
                    $step = 'form';
                } else {
                    $step = 'verify';
                    $success = 'Kode verifikasi telah dikirim ke email Anda. Cek inbox / folder Spam.';
                }
            }
        }
    }

    // === VERIFIKASI + DAFTAR ===
    if ($action === 'verify_register') {
        $code = trim($_POST['code'] ?? '');
        $email = $_SESSION['reg_email'] ?? '';
        $nama  = $_SESSION['reg_nama'] ?? '';
        $password = $_SESSION['reg_password'] ?? '';

        if (!$email || !$nama || !$password) {
            $error = 'Sesi pendaftaran habis. Silakan ulangi dari awal.';
            $step = 'form';
        } elseif (!$code) {
            $error = 'Masukkan kode verifikasi!';
            $step = 'verify';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM email_verifications WHERE email = ? AND code = ? AND used = 0 ORDER BY id DESC LIMIT 1");
            $stmt->execute([$email, $code]);
            $row = $stmt->fetch();

            if (!$row) {
                $error = 'Kode salah atau sudah digunakan!';
                $step = 'verify';
            } elseif (strtotime($row['expires_at']) < time()) {
                $error = 'Kode sudah kadaluarsa. Minta kode baru.';
                $step = 'verify';
            } else {
                // Cek email belum terdaftar (race condition)
                $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $chk->execute([$email]);
                if ($chk->fetch()) {
                    $error = 'Email sudah terdaftar!';
                    $step = 'form';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?,'pelanggan')")
                        ->execute([$nama, $email, $hash]);

                    // Tandai kode used
                    $pdo->prepare("UPDATE email_verifications SET used = 1 WHERE id = ?")->execute([$row['id']]);

                    // Email selamat datang
                    sendWelcomeEmail($email, $nama);

                    // Bersihkan session reg
                    unset($_SESSION['reg_nama'], $_SESSION['reg_email'], $_SESSION['reg_password']);

                    $success = 'Registrasi berhasil! Email pemberitahuan telah dikirim. Silakan <a href="login.php">Login</a>.';
                    $step = 'done';
                }
            }
        }
    }

    // === KIRIM ULANG KODE ===
    if ($action === 'resend_code') {
        $email = $_SESSION['reg_email'] ?? '';
        $nama  = $_SESSION['reg_nama'] ?? '';
        if ($email) {
            $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expires = date('Y-m-d H:i:s', time() + 600);
            $pdo->prepare("INSERT INTO email_verifications (email, code, nama, expires_at) VALUES (?,?,?,?)")
                ->execute([$email, $code, $nama, $expires]);
            $sent = sendVerificationCodeEmail($email, $code, $nama);
            $step = 'verify';
            if ($sent) {
                $success = 'Kode baru telah dikirim ke email Anda. Cek inbox / Spam.';
            } else {
                $error = 'Gagal mengirim email. Cek konfigurasi SMTP di config/mail.php';
            }
        } else {
            $error = 'Sesi habis. Ulangi dari awal.';
            $step = 'form';
        }
    }
}

$regEmail = $_SESSION['reg_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-title" content="ServisPro">
    <link rel="manifest" href="../manifest.json">
    <link rel="icon" type="image/png" href="../assets/img/logo-sekolah.png">
    <title>Daftar - ServisPro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/frontend-craft.css" rel="stylesheet">
    <style>
        .otp-input {
            letter-spacing: 12px;
            font-size: 1.6rem;
            font-weight: 700;
            text-align: center;
        }
        .step-badge {
            width: 32px; height: 32px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.85rem;
        }
        .step-active { background: #0d6efd; color: #fff; }
        .step-done { background: #198754; color: #fff; }
        .step-wait { background: #e9ecef; color: #6c757d; }
    </style>
        <link href="../assets/css/theme-overhaul.css?v=3" rel="stylesheet">
</head>
<body class="internal-page">
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="col-md-5" data-aos="zoom-in">
        <div class="card border-0 shadow-lg" style="border-radius:20px;overflow:hidden;">
            <div class="card-header text-center text-white py-4" style="background:linear-gradient(135deg,#198754,#0d6efd);">
                <h3 class="mb-1">Daftar Akun</h3>
                <p class="mb-0 opacity-75 small">ServisPro</p>
            </div>
            <div class="card-body p-4">

                <!-- Progress steps -->
                <?php if ($step !== 'done'): ?>
                <div class="d-flex justify-content-center align-items-center gap-2 mb-4">
                    <span class="step-badge <?= $step === 'form' ? 'step-active' : 'step-done' ?>">1</span>
                    <span class="text-muted small">Data</span>
                    <span class="text-muted">—</span>
                    <span class="step-badge <?= $step === 'verify' ? 'step-active' : ($step === 'form' ? 'step-wait' : 'step-done') ?>">2</span>
                    <span class="text-muted small">Verifikasi Email</span>
                </div>
                <?php endif; ?>

                <?php if($error): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?></div>
                <?php endif; ?>

                <?php if ($step === 'form'): ?>
                <!-- STEP 1: Form data -->
                <form method="POST">
                    <input type="hidden" name="action" value="send_code">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                        <div class="form-text">Kode verifikasi akan dikirim ke email ini.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="confirm" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-envelope-check me-2"></i>Kirim Kode Verifikasi
                    </button>
                </form>

                <?php elseif ($step === 'verify'): ?>
                <!-- STEP 2: Input kode -->
                <div class="text-center mb-3">
                    <i class="bi bi-envelope-open display-4 text-primary"></i>
                    <p class="mt-2 mb-0">Kode 6 digit telah dikirim ke</p>
                    <strong><?= htmlspecialchars($regEmail) ?></strong>
                </div>


                <form method="POST">
                    <input type="hidden" name="action" value="verify_register">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Verifikasi</label>
                        <input type="text" name="code" class="form-control otp-input" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" placeholder="000000" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold mb-2">
                        <i class="bi bi-person-check me-2"></i>Verifikasi & Daftar
                    </button>
                </form>
                <form method="POST" class="d-inline">
                    <input type="hidden" name="action" value="resend_code">
                    <button type="submit" class="btn btn-link btn-sm w-100">Kirim ulang kode</button>
                </form>
                <div class="text-center mt-2">
                    <a href="register.php" class="small text-muted">← Kembali ubah data</a>
                </div>

                <?php elseif ($step === 'done'): ?>
                <div class="text-center py-3">
                    <i class="bi bi-check-circle-fill text-success display-3"></i>
                    <h4 class="mt-3">Akun Berhasil Dibuat!</h4>
                    <p class="text-muted">Email pemberitahuan pendaftaran telah dikirim.</p>
                    <a href="login.php" class="btn btn-primary px-4">Login Sekarang</a>
                </div>
                <?php endif; ?>

                <?php if ($step === 'form'): ?>
                <div class="text-center mt-3">
                    <a href="login.php">Sudah punya akun? Login</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/frontend-craft.js" defer></script>
<script>AOS.init();</script>
<script src="../assets/js/ambient-bg.js?v=3" defer></script>
</body>
</html>
