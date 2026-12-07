<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1a56db">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ServisPro">
    <link rel="manifest" href="../manifest.json">
    <link rel="icon" type="image/png" href="../assets/img/logo-sekolah.png">
    <link rel="apple-touch-icon" href="../assets/img/icons/apple-touch-icon.png">
    <title><?= $pageTitle ?? 'ServisKomputer Pro' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/frontend-craft.css" rel="stylesheet">
        <link href="../assets/css/theme-overhaul.css?v=3" rel="stylesheet">
</head>
<body class="internal-page">
<div class="scroll-progress" id="scrollProgress"></div>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../index.php">
            <img src="../assets/img/logo-sekolah.png" alt="Logo" height="36" class="me-2 rounded" style="object-fit:contain;">
            <span>ServisKomputer Pro</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= $current=='dashboard.php'?'active':'' ?>" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Servis</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="catat-servis.php">Catat Baru</a></li>
                        <li><a class="dropdown-item" href="daftar-servis.php">Daftar Servis</a></li>
                        <li><a class="dropdown-item" href="update-status.php">Update Status</a></li>
                        <li><a class="dropdown-item" href="tracking.php">Tracking</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="inventory.php">Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="pelanggan.php">Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan-keuangan.php">Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="maps.php">Maps</a></li>
                <li class="nav-item"><a class="nav-link" href="kontak-pengembang.php">Kontak</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav-item"><a class="nav-link" href="profil.php"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_nama'] ?? 'User') ?></a></li>
                <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="../api/logout.php">Logout</a></li>
                <?php else: ?>
                <li class="nav-item"><a class="btn btn-warning btn-sm ms-2" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="py-4" style="padding-top:88px;min-height:70vh">
