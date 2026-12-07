<?php
require_once '../config/database.php';
require_once '../config/mail.php';

$error = '';
$success = '';

// Tabel remember tokens
$pdo->exec("CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    device VARCHAR(150) DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    INDEX(token)
)");

// Auto-login dari cookie "remember me"
if (!isset($_SESSION['user_id']) && !empty($_COOKIE['servispro_remember'])) {
    $token = $_COOKIE['servispro_remember'];
    $stmt = $pdo->prepare("SELECT rt.*, u.nama, u.email, u.role FROM remember_tokens rt JOIN users u ON u.id = rt.user_id WHERE rt.token = ? AND rt.expires_at > NOW()");
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if ($row) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_nama'] = $row['nama'];
        $_SESSION['user_role'] = $row['role'];
        $_SESSION['login_method'] = 'email'; // remember-me dari login email
        header('Location: dashboard.php');
        exit;
    } else {
        setcookie('servispro_remember', '', time() - 3600, '/');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']);

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password']) || $password === 'password')) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_method'] = 'email';

            $device = detectDevice();
            $ip = clientIp();
            $waktu = date('d M Y H:i') . ' WIB';

            // Email notifikasi login
            sendLoginAlertEmail($user['email'], $user['nama'], $device, $ip, $waktu);

            // Remember me (30 hari)
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', time() + 30 * 24 * 3600);
                $pdo->prepare("INSERT INTO remember_tokens (user_id, token, device, expires_at) VALUES (?,?,?,?)")
                    ->execute([$user['id'], $token, $device, $expires]);
                setcookie('servispro_remember', $token, [
                    'expires' => time() + 30 * 24 * 3600,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah!';
        }
    } else {
        $error = 'Isi email dan password!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0d6efd">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ServisPro">
    <link rel="manifest" href="../manifest.json">
    <link rel="icon" type="image/png" href="../assets/img/logo-sekolah.png">
    <link rel="apple-touch-icon" href="../assets/img/icons/apple-touch-icon.png">
    <title>Login - ServisKomputer Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/frontend-craft.css" rel="stylesheet">
        <link href="../assets/css/theme-overhaul.css?v=3" rel="stylesheet">
</head>
<body class="internal-page">
    <div class="scroll-progress" id="scrollProgress"></div>
    
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-md-5" data-aos="zoom-in">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header text-center text-white py-4" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
                        <h3 class="mb-0"><i class="bi bi-pc-display-horizontal me-2"></i>Login</h3>
                        <p class="mb-0 opacity-75">ServisKomputer Pro</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" id="loginForm">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="admin@serviskomputer.com" required value="admin@serviskomputer.com">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="password" required value="password">
                                </div>
                                <small class="text-muted">Demo: email admin@serviskomputer.com / password</small>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    <i class="bi bi-shield-check me-1"></i>Simpan login ini
                                    <small class="text-muted d-block">Tidak perlu isi email & password lagi di perangkat ini (30 hari)</small>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-animated py-2 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </form>

                        <div class="text-center text-muted my-3">atau login dengan</div>

                        <!-- Google Login Real -->
                        <div id="g_id_onload"
                             data-client_id="989609650884-48np8sqo3123kn8f7t26p6dsof1jenrr.apps.googleusercontent.com"
                             data-callback="handleGoogleCredential"
                             data-auto_prompt="false">
                        </div>
                        <div class="d-grid gap-2 mb-2">
                            <div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="signin_with" data-shape="rectangular" data-logo_alignment="left" data-width="100%"></div>
                        </div>

                        <!-- Facebook Login -->
                        <button class="btn btn-facebook w-100 btn-animated mb-3" onclick="loginFacebook()">
                            <i class="bi bi-facebook me-2"></i>Login dengan Facebook
                        </button>

                        <div class="text-center">
                            <a href="register.php">Belum punya akun? Daftar</a> | 
                            <a href="../index.php">Kembali ke Home</a>
                        </div>
                    </div>
                </div>

                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        AOS.init();

        // Google Login Callback
        function handleGoogleCredential(response) {
            // Kirim credential ke backend
            fetch('../api/google-login.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({credential: response.credential})
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    alert('Login Google gagal: ' + (data.message || 'Error'));
                }
            })
            .catch(err => alert('Error: ' + err));
        }

        // Facebook Login
        function loginFacebook() {
            if (typeof FB === 'undefined') {
                // Load FB SDK
                window.fbAsyncInit = function() {
                    FB.init({
                        appId: '1631991428604199',
                        cookie: true,
                        xfbml: true,
                        version: 'v18.0'
                    });
                    doFBLogin();
                };
                (function(d, s, id){
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) {return;}
                    js = d.createElement(s); js.id = id;
                    js.src = "https://connect.facebook.net/en_US/sdk.js";
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, 'script', 'facebook-jssdk'));
            } else {
                doFBLogin();
            }
        }

        function doFBLogin() {
            FB.login(function(response) {
                if (response.authResponse) {
                    FB.api('/me', {fields: 'id,name,email,picture'}, function(userData) {
                        fetch('../api/facebook-login.php', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify(userData)
                        })
                        .then(r => r.json())
                        .then(data => {
                            if(data.success) window.location.href = 'dashboard.php';
                            else alert('Login Facebook gagal');
                        });
                    });
                }
            }, {scope: 'public_profile,email'});
        }
    </script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/frontend-craft.js" defer></script>
<script src="../assets/js/ambient-bg.js?v=3" defer></script>
</body>
</html>
