<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#050914" />
  <title>ServisKomputer Pro</title>
  <link rel="manifest" href="manifest.json" />
  <link rel="apple-touch-icon" href="assets/img/icons/apple-touch-icon.png" />
  <link rel="icon" type="image/png" href="assets/img/logo-sekolah.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="assets/vendor/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/vendor/bootstrap-icons.css" rel="stylesheet" />
  <link href="assets/css/theme-overhaul.css?v=3" rel="stylesheet" />
  <style>
    :root {
      --bg-dark: #050914;
      --amber: #f59e0b;
      --amber-light: #fbbf24;
      --cyan: #22d3ee;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --glass-bg: rgba(13, 22, 42, 0.72);
      --glass-border: rgba(148, 163, 184, 0.16);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg-dark);
      color: var(--text-main);
      overflow-x: hidden;
    }

    .scroll-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      width: 0%;
      background: linear-gradient(90deg, #22d3ee, #3b82f6, #f59e0b);
      z-index: 9999;
      pointer-events: none;
    }

    /* Fixed Fullscreen Unified 3D Canvas */
    #stage-canvas {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      z-index: 2;
      pointer-events: none;
      transition: opacity 0.35s ease;
    }

    /* Navbar */
    .navbar-landing {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 76px;
      padding: 0 6%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      z-index: 30;
      background: linear-gradient(to bottom, rgba(5, 9, 20, 0.92), rgba(5, 9, 20, 0.45));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(148, 163, 184, 0.08);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
      font-size: 1.25rem;
      color: #fff;
      text-decoration: none;
    }

    .brand img {
      height: 34px;
      width: 34px;
      border-radius: 9px;
      object-fit: contain;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .nav-links a {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 600;
      transition: color 0.2s;
    }

    .nav-links a:hover {
      color: #fff;
    }

    .btn-outline-nav {
      padding: 8px 18px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 8px;
      color: #fff !important;
    }

    .btn-outline-nav:hover {
      border-color: var(--cyan);
      background: rgba(34, 211, 238, 0.1);
    }

    .btn-primary-nav {
      padding: 8px 20px;
      background: var(--amber);
      color: #060a13 !important;
      border-radius: 8px;
      font-weight: 700 !important;
      box-shadow: 0 4px 16px rgba(245, 158, 11, 0.35);
    }

    /* Scroll Container (300vh for 3 smooth stages) */
    .scroll-track {
      position: relative;
      z-index: 10;
    }

    .stage-section {
      min-height: 100vh;
      padding: 110px 6% 90px;
      display: flex;
      align-items: center;
    }

    /* Left-aligned editorial column so it NEVER overlaps the 3D right stage */
    .content-box {
      max-width: 460px;
      padding: 28px;
      border-radius: 20px;
      background: rgba(9, 16, 33, 0.72);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 20px 45px rgba(2, 6, 23, 0.55);
      transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .stage-section:first-child .content-box {
      background: rgba(5, 9, 20, 0.38);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(148, 163, 184, 0.12);
    }

    .badge-amber {
      display: inline-block;
      background: var(--amber);
      color: #060a13;
      font-weight: 800;
      font-size: 0.78rem;
      padding: 5px 12px;
      border-radius: 6px;
      margin-bottom: 18px;
      letter-spacing: 0.3px;
    }

    .badge-cyan {
      background: rgba(34, 211, 238, 0.15);
      color: var(--cyan);
      border: 1px solid rgba(34, 211, 238, 0.35);
    }

    .content-box h1 {
      font-size: clamp(2.3rem, 4.4vw, 3.5rem);
      font-weight: 800;
      line-height: 1.12;
      margin-bottom: 18px;
      letter-spacing: -0.02em;
      color: #fff;
    }

    .content-box h2 {
      font-size: clamp(1.75rem, 3vw, 2.35rem);
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 14px;
      color: #fff;
    }

    .content-box p {
      color: var(--text-muted);
      font-size: 1.03rem;
      line-height: 1.65;
      margin-bottom: 20px;
    }

    .scroll-hint {
      font-size: 0.88rem;
      color: var(--cyan);
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .feature-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 12px;
    }

    .pill {
      font-size: 0.85rem;
      padding: 7px 14px;
      border-radius: 999px;
      background: rgba(30, 41, 59, 0.85);
      border: 1px solid rgba(56, 189, 248, 0.22);
      color: #e2e8f0;
    }

    /* Bottom HUD Controls */
    .stage-toggle {
      position: fixed;
      bottom: 22px;
      left: 24px;
      z-index: 40;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 14px;
      border-radius: 999px;
      background: var(--glass-bg);
      border: 1px solid rgba(56, 189, 248, 0.28);
      backdrop-filter: blur(12px);
      color: #e2e8f0;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45);
    }

    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #10b981;
      box-shadow: 0 0 8px #10b981;
    }

    .stage-toggle.off .status-dot {
      background: #64748b;
      box-shadow: none;
    }

    .hud-center {
      position: fixed;
      bottom: 22px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 40;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      transition: opacity 0.3s ease;
    }

    .dots {
      display: flex;
      gap: 8px;
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.25);
      cursor: pointer;
      transition: all 0.25s;
    }

    .dot.active {
      width: 22px;
      border-radius: 999px;
      background: var(--cyan);
      box-shadow: 0 0 10px var(--cyan);
    }

    .progress-bar-hud {
      width: 140px;
      height: 3px;
      background: rgba(255, 255, 255, 0.14);
      border-radius: 999px;
      overflow: hidden;
    }

    .progress-fill-hud {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--cyan), var(--amber));
    }

    /* ===== DENAH SCROLL CRAFT (Aurora Glass Edition) ===== */
    .denah-craft {
      position: relative;
      z-index: 15;
      background: linear-gradient(180deg, rgba(5, 9, 20, 0.85) 0%, rgba(9, 19, 41, 0.96) 15%, rgba(5, 9, 20, 0.98) 100%);
      border-top: 1px solid rgba(56, 189, 248, 0.16);
    }

.denah-sticky {
      position: sticky;
      top: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      overflow: hidden;
      padding: 88px 16px 28px;
    }

    .denah-spacer {
      height: 150vh;
      pointer-events: none;
    }
    .denah-head {
      text-align: center;
      color: #fff;
      margin-bottom: 14px;
      flex-shrink: 0;
    }

    .denah-head .badge {
      background: linear-gradient(135deg, #0ea5e9, #2563eb) !important;
      border: none;
      font-weight: 700;
      letter-spacing: 0.04em;
      padding: 0.4rem 0.85rem;
    }

    .denah-head h2 {
      font-weight: 800;
      font-size: clamp(1.4rem, 3.2vw, 2rem);
      margin: 10px 0 6px;
      letter-spacing: -0.02em;
    }

    .denah-head p {
      color: #94a3b8;
      margin: 0;
      font-size: 0.92rem;
    }

    .denah-floor {
      width: min(1000px, 96vw);
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      grid-auto-rows: 1fr;
      gap: 10px;
      padding: 14px;
      background: rgba(13, 22, 42, 0.85);
      backdrop-filter: blur(16px);
      border: 1.5px solid rgba(56, 189, 248, 0.22);
      border-radius: 18px;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.06);
      position: relative;
      transform-origin: center;
      will-change: transform;
    }

    .denah-floor::before {
      content: 'DENAH TOKO SERVIS';
      position: absolute;
      top: -11px;
      left: 18px;
      background: #070e1f;
      color: #22d3ee;
      font-size: 0.68rem;
      font-weight: 800;
      letter-spacing: 0.14em;
      padding: 0 10px;
      border-radius: 4px;
    }

    .room-cell {
      background: rgba(17, 29, 54, 0.78);
      border: 1px solid rgba(148, 163, 184, 0.16);
      border-radius: 12px;
      padding: 10px 11px 12px;
      display: flex;
      flex-direction: column;
      text-decoration: none;
      color: #e2e8f0;
      position: relative;
      overflow: hidden;
      transition: border-color 0.35s, box-shadow 0.35s, transform 0.35s, background 0.35s;
      min-height: 0;
    }

    .room-cell .rc-label {
      font-size: 0.58rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #64748b;
      margin-bottom: 3px;
    }

    .room-cell .rc-title {
      font-size: 0.88rem;
      font-weight: 800;
      margin: 0 0 8px;
      color: #f8fafc;
      display: flex;
      align-items: center;
      gap: 7px;
      line-height: 1.2;
    }

    .room-cell .rc-ico {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(34, 211, 238, 0.12);
      color: #22d3ee;
      font-size: 0.95rem;
      transition: background 0.35s, color 0.35s, transform 0.35s;
    }

    .room-cell .rc-tools {
      display: flex;
      flex-wrap: wrap;
      gap: 4px;
      margin-top: auto;
    }

    .room-cell .tool {
      font-size: 0.6rem;
      padding: 3px 7px;
      border-radius: 5px;
      background: rgba(5, 9, 20, 0.65);
      border: 1px solid rgba(148, 163, 184, 0.14);
      color: #94a3b8;
    }

    .room-cell.wide { grid-column: span 2; }
    .room-cell.tall { grid-row: span 2; }
    .room-cell.hall {
      background: rgba(9, 16, 33, 0.45);
      border-style: dashed;
      border-color: rgba(148, 163, 184, 0.22);
      align-items: center;
      justify-content: center;
      pointer-events: none;
    }
    .room-cell.hall span {
      font-size: 0.62rem;
      color: #64748b;
      font-weight: 700;
      letter-spacing: 0.12em;
    }

    .room-cell.is-on {
      border-color: #22d3ee;
      background: linear-gradient(160deg, rgba(14, 116, 144, 0.35), rgba(17, 29, 54, 0.92));
      box-shadow: 0 0 0 1px rgba(34, 211, 238, 0.5), 0 14px 40px rgba(34, 211, 238, 0.22);
      transform: scale(1.045);
      z-index: 3;
    }

    .room-cell.is-on .rc-ico {
      background: #22d3ee;
      color: #050914;
      transform: scale(1.08);
    }

    .room-cell.is-on .tool {
      border-color: rgba(56, 189, 248, 0.35);
      color: #f8fafc;
      background: rgba(5, 9, 20, 0.8);
    }

    .room-cell.is-dim {
      opacity: 0.42;
      filter: saturate(0.5);
    }

    .room-cell:hover:not(.is-dim) {
      border-color: #7dd3fc;
    }

    .denah-caption {
      margin-top: 12px;
      text-align: center;
      color: #94a3b8;
      font-size: 0.86rem;
      min-height: 1.5em;
      padding: 0 12px;
    }

    .denah-caption strong {
      color: #22d3ee;
      font-weight: 700;
    }

    .denah-bar {
      width: min(300px, 65vw);
      height: 4px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 4px;
      margin-top: 10px;
      overflow: hidden;
    }

    .denah-bar i {
      display: block;
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, #22d3ee, #f59e0b);
      border-radius: 4px;
    }

    .denah-cta {
      padding: 3rem 1rem;
      text-align: center;
    }

    .after-craft {
      position: relative;
      z-index: 15;
      background: rgba(5, 9, 20, 0.92);
      border-top: 1px solid rgba(148, 163, 184, 0.12);
    }

    @media (max-width: 900px) {
      .stage-section {
        align-items: flex-end;
        padding-bottom: 100px;
      }
      .content-box {
        max-width: 100%;
        background: rgba(5, 9, 20, 0.86) !important;
        backdrop-filter: blur(14px) !important;
        border: 1px solid var(--glass-border) !important;
        padding: 22px !important;
      }
      .nav-links a:not(.btn-outline-nav):not(.btn-primary-nav) {
        display: none;
      }
      .denah-floor {
        grid-template-columns: repeat(2, 1fr);
        max-height: 72vh;
        gap: 8px;
      }
      .room-cell.wide { grid-column: span 2; }
      .room-cell.tall { grid-row: span 1; }
    }

    @media (max-width: 520px) {
      .denah-floor { grid-template-columns: 1fr 1fr; gap: 6px; padding: 8px; }
      .room-cell .tool { display: none; }
      .room-cell.wide { grid-column: span 2; }
      .room-cell .rc-title { font-size: 0.78rem; }
    }
  </style>
</head>
<body>
  <div class="scroll-progress" id="scrollProgress"></div>

  <!-- Unified 3D Canvas -->
  <canvas id="stage-canvas"></canvas>

  <!-- Navbar -->
  <header class="navbar-landing">
    <a href="#stage-1" class="brand">
      <img src="assets/img/logo-sekolah.png" alt="Logo SMK Cibitung 1" />
      <span>ServisPro</span>
    </a>
    <nav class="nav-links">
      <a href="#fitur">Fitur</a>
      <a href="#download">Download</a>
      <a href="pages/kontak-pengembang.php">Kontak</a>
      <?php if($isLoggedIn): ?>
        <a href="pages/dashboard.php" class="btn-outline-nav">Dashboard</a>
        <a href="api/logout.php" class="btn-primary-nav">Logout</a>
      <?php else: ?>
<a href="pages/tracking.php" class="btn-primary-nav"><i class="bi bi-search me-1"></i> Lacak Servis</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- 3 Scroll Stages -->
  <main class="scroll-track" id="scroll-track">
    <!-- Stage 1: Luar Toko -->
    <section class="stage-section" id="stage-1">
      <div class="content-box">
        <span class="badge-amber">RPL 1 · SMK Cibitung 1</span>
        <h1>Toko Servis<br>Komputer<br>Digital</h1>
        <p>Scroll ke bawah — masuk lewat pintu, menuju meja kasir, dan coba semua fitur manajemen servis secara langsung.</p>
        <div class="scroll-hint">↓ Scroll untuk masuk ke dalam toko</div>
      </div>
    </section>

    <!-- Stage 2: Masuk Pintu & Meja Kasir -->
    <section class="stage-section" id="stage-2">
      <div class="content-box">
        <span class="badge-amber badge-cyan">01 · Area Resepsionis & Kasir</span>
        <h2>Pencatatan Servis & Antrean Real-Time</h2>
        <p>Laptop diagnostik terhubung langsung dengan meja kasir. Catat keluhan perangkat pelanggan, estimasi biaya, dan cetak struk digital dalam hitungan detik.</p>
        <div class="feature-pills">
          <span class="pill">Tiket Servis Otomatis</span>
          <span class="pill">Cek Status Perbaikan</span>
          <span class="pill">Invoice Digital</span>
        </div>
      </div>
    </section>

    <!-- Stage 3: Ruang Teknisi & Sparepart -->
    <section class="stage-section" id="stage-3">
      <div class="content-box">
        <span class="badge-amber">02 · Meja Teknisi & Inventori</span>
        <h2>Pantau Sparepart & Diagnosa Hardware</h2>
        <p>Kelola stok komponen, riwayat penggantian part, serta laporan pendapatan bengkel komputer dalam satu dashboard terpadu.</p>
        <div class="feature-pills">
          <span class="pill">Stok Sparepart</span>
          <span class="pill">Log Diagnosa Teknisi</span>
          <span class="pill">Laporan Keuangan</span>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== DENAH SCROLL CRAFT ===== -->
  <div class="denah-craft" id="fitur">
    <div class="denah-sticky">
      <div class="denah-head">
        <span class="badge bg-primary mb-2">Denah Toko Servis</span>
        <h2>Jelajahi Ruangan &amp; Alat</h2>
        <p>Scroll untuk menyorot ruangan satu per satu · Klik ruangan = buka fitur &amp; alatnya</p>
      </div>
      <div class="denah-floor" id="denahFloor">
        <a class="room-cell" href="pages/dashboard.php">
          <div class="rc-label">Ruang 01</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-speedometer2"></i></span> Dashboard</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-bar-chart"></i> Grafik</span>
            <span class="tool"><i class="bi bi-clipboard-data"></i> Ringkasan</span>
            <span class="tool"><i class="bi bi-lightning"></i> Aksi cepat</span>
          </div>
        </a>
        <a class="room-cell wide" href="pages/catat-servis.php">
          <div class="rc-label">Ruang 02 · Resepsionis</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-plus-circle"></i></span> Catat Servis</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-person-badge"></i> Form pelanggan</span>
            <span class="tool"><i class="bi bi-laptop"></i> Data perangkat</span>
            <span class="tool"><i class="bi bi-chat-left-text"></i> Keluhan</span>
            <span class="tool"><i class="bi bi-camera"></i> Foto</span>
            <span class="tool"><i class="bi bi-tag"></i> Kode servis</span>
          </div>
        </a>
        <a class="room-cell" href="pages/pelanggan.php">
          <div class="rc-label">Ruang 03</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-people"></i></span> Pelanggan</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-card-list"></i> Data customer</span>
            <span class="tool"><i class="bi bi-telephone"></i> Kontak</span>
            <span class="tool"><i class="bi bi-search"></i> Cari</span>
          </div>
        </a>
        <a class="room-cell tall" href="pages/inventory.php">
          <div class="rc-label">Ruang 04 · Gudang</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-box-seam"></i></span> Inventory</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-hdd"></i> SSD / HDD</span>
            <span class="tool"><i class="bi bi-cpu"></i> RAM / CPU</span>
            <span class="tool"><i class="bi bi-plugin"></i> Kabel</span>
            <span class="tool"><i class="bi bi-battery-charging"></i> Adaptor</span>
            <span class="tool"><i class="bi bi-exclamation-triangle"></i> Stok rendah</span>
          </div>
        </a>
        <div class="room-cell hall"><span>LORONG UTAMA</span></div>
        <a class="room-cell" href="pages/daftar-servis.php">
          <div class="rc-label">Ruang 05</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-list-ul"></i></span> Daftar Servis</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-table"></i> Tabel antrian</span>
            <span class="tool"><i class="bi bi-funnel"></i> Filter status</span>
            <span class="tool"><i class="bi bi-eye"></i> Detail</span>
          </div>
        </a>
        <a class="room-cell" href="pages/detail-servis.php">
          <div class="rc-label">Ruang 06</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-file-earmark-text"></i></span> Detail Servis</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-info-circle"></i> Info lengkap</span>
            <span class="tool"><i class="bi bi-clock-history"></i> Timeline</span>
            <span class="tool"><i class="bi bi-pencil"></i> Edit data</span>
          </div>
        </a>
        <a class="room-cell" href="pages/tracking.php">
          <div class="rc-label">Ruang 07</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-truck"></i></span> Tracking</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-geo"></i> Status live</span>
            <span class="tool"><i class="bi bi-clock-history"></i> Riwayat</span>
            <span class="tool"><i class="bi bi-qr-code"></i> Kode lacak</span>
          </div>
        </a>
        <a class="room-cell" href="pages/riwayat.php">
          <div class="rc-label">Ruang 08</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-journal-text"></i></span> Riwayat</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-archive"></i> Arsip servis</span>
            <span class="tool"><i class="bi bi-search"></i> Cari riwayat</span>
            <span class="tool"><i class="bi bi-calendar3"></i> Filter tanggal</span>
          </div>
        </a>
        <a class="room-cell" href="pages/laporan-keuangan.php">
          <div class="rc-label">Ruang 09 · Kasir</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-cash-stack"></i></span> Laporan Keuangan</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-wallet2"></i> Pendapatan</span>
            <span class="tool"><i class="bi bi-receipt"></i> Biaya</span>
            <span class="tool"><i class="bi bi-calendar3"></i> Periode</span>
          </div>
        </a>
        <a class="room-cell" href="pages/invoice.php">
          <div class="rc-label">Ruang 10</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-receipt"></i></span> Invoice</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-printer"></i> Cetak</span>
            <span class="tool"><i class="bi bi-download"></i> Unduh</span>
            <span class="tool"><i class="bi bi-file-earmark-text"></i> Nota</span>
          </div>
        </a>
        <a class="room-cell" href="pages/notifikasi.php">
          <div class="rc-label">Ruang 11</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-bell"></i></span> Notifikasi</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-envelope"></i> Email</span>
            <span class="tool"><i class="bi bi-phone"></i> Alert</span>
            <span class="tool"><i class="bi bi-bell-fill"></i> Status</span>
          </div>
        </a>
        <a class="room-cell" href="pages/statistik.php">
          <div class="rc-label">Ruang 12</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-bar-chart"></i></span> Statistik</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-graph-up"></i> Chart</span>
            <span class="tool"><i class="bi bi-pie-chart"></i> Pie</span>
            <span class="tool"><i class="bi bi-calendar-range"></i> Tren</span>
          </div>
        </a>
        <a class="room-cell" href="pages/maps.php">
          <div class="rc-label">Ruang 13</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-geo-alt"></i></span> Maps</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-pin-map"></i> Lokasi</span>
            <span class="tool"><i class="bi bi-compass"></i> Navigasi</span>
          </div>
        </a>
        <a class="room-cell" href="pages/feedback.php">
          <div class="rc-label">Ruang 14</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-chat-heart"></i></span> Feedback</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-star"></i> Rating</span>
            <span class="tool"><i class="bi bi-chat-dots"></i> Komentar</span>
            <span class="tool"><i class="bi bi-emoji-smile"></i> Kepuasan</span>
          </div>
        </a>
        <a class="room-cell" href="pages/backup.php">
          <div class="rc-label">Ruang 15 · Server</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-cloud-arrow-up"></i></span> Backup</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-database"></i> Database</span>
            <span class="tool"><i class="bi bi-download"></i> Export</span>
            <span class="tool"><i class="bi bi-shield-check"></i> Amankan data</span>
          </div>
        </a>
        <a class="room-cell" href="pages/profil.php">
          <div class="rc-label">Ruang 16</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-person-circle"></i></span> Profil</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-person"></i> Data diri</span>
            <span class="tool"><i class="bi bi-image"></i> Foto profil</span>
            <span class="tool"><i class="bi bi-pencil-square"></i> Edit</span>
          </div>
        </a>
<a class="room-cell" href="pages/settings.php">
          <div class="rc-label">Ruang 17 · Kantor</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-gear"></i></span> Settings</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-person-gear"></i> Akun</span>
            <span class="tool"><i class="bi bi-sliders"></i> Preferensi</span>
            <span class="tool"><i class="bi bi-shield-lock"></i> Keamanan</span>
          </div>
        </a>
        <a class="room-cell wide" href="pages/kontak-pengembang.php">
          <div class="rc-label">Ruang 18 · Informasi</div>
          <div class="rc-title"><span class="rc-ico"><i class="bi bi-people-fill"></i></span> Kontak Pengembang</div>
          <div class="rc-tools">
            <span class="tool"><i class="bi bi-person-badge"></i> Tim RPL 1</span>
            <span class="tool"><i class="bi bi-github"></i> Project</span>
            <span class="tool"><i class="bi bi-envelope"></i> Hubungi</span>
          </div>
        </a>
      </div>
      <div class="denah-caption" id="denahCap">Scroll untuk menyorot ruangan…</div>
      <div class="denah-bar"><i id="denahBar"></i></div>
    </div>
    <div class="denah-spacer"></div>
  </div>

  <div class="after-craft">
    <section class="py-5" id="download">
      <div class="container text-center">
        <h2 class="fw-bold mb-2 text-white">Download &amp; Platform</h2>
        <p class="text-muted mb-4">Web (XAMPP) · Flutter (Android / Windows / macOS)</p>
        <div class="row g-4 justify-content-center">
          <div class="col-md-4">
            <div class="card p-4 h-100">
              <i class="bi bi-phone fs-1 text-info"></i>
              <h5 class="mt-2 fw-bold">Flutter Mobile &amp; Desktop</h5>
              <p class="text-muted small">Source tersedia di folder <code>flutter-app/</code></p>
              <a href="flutter-app/README.md" class="btn btn-info btn-sm text-dark fw-bold mt-auto">Lihat README</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card p-4 h-100">
              <i class="bi bi-laptop fs-1 text-warning"></i>
              <h5 class="mt-2 fw-bold">Web + PHP Full Stack</h5>
              <p class="text-muted small">Jalankan langsung di server XAMPP</p>
              <a href="pages/login.php" class="btn btn-warning btn-sm text-dark fw-bold mt-auto">Mulai Aplikasi</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="py-4 text-center footer-custom">
      <small>&copy; 2026 ServisKomputer Pro · RPL 1 SMK Cibitung 1</small><br>
      <a href="pages/kontak-pengembang.php" class="link-info small text-decoration-none">Tim Pengembang</a>
    </footer>
  </div>

  <!-- Bottom Left 3D Toggle -->
  <button class="stage-toggle" id="toggle-3d" type="button">
    <span class="status-dot"></span>
    <span id="toggle-label">3D Stage: ON</span>
  </button>

  <!-- Bottom Center Dots & Scroll Progress -->
  <div class="hud-center" id="hud-center">
    <div class="dots">
      <div class="dot active" data-target="stage-1"></div>
      <div class="dot" data-target="stage-2"></div>
      <div class="dot" data-target="stage-3"></div>
    </div>
    <div class="progress-bar-hud">
      <div class="progress-fill-hud" id="progress-fill"></div>
    </div>
  </div>

  <script src="assets/vendor/jquery-3.7.1.min.js"></script>
  <script src="assets/vendor/bootstrap.bundle.min.js"></script>
  <script src="assets/js/scroll-craft.js" defer></script>
  <script src="assets/js/ambient-bg.js?v=3" defer></script>

  <!-- Three.js CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script>
    (function () {
      const canvas = document.getElementById('stage-canvas');
      if (!canvas || typeof THREE === 'undefined') return;

      const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
      renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
      renderer.setSize(window.innerWidth, window.innerHeight);
      renderer.shadowMap.enabled = true;
      renderer.shadowMap.type = THREE.PCFSoftShadowMap;

      const scene = new THREE.Scene();
      scene.fog = new THREE.FogExp2(0x050914, 0.028);

      const camera = new THREE.PerspectiveCamera(42, window.innerWidth / window.innerHeight, 0.1, 100);
      camera.position.set(0, 1.3, 8.2);

      // --- UNIFIED LIGHTING (Menyatukan Toko & Laptop) ---
      const ambientLight = new THREE.AmbientLight(0x94a3b8, 0.72);
      scene.add(ambientLight);

      const keyLight = new THREE.DirectionalLight(0xffffff, 1.15);
      keyLight.position.set(6, 10, 8);
      keyLight.castShadow = true;
      scene.add(keyLight);

      // Warm Amber Light from Shop Sign
      const shopSignLight = new THREE.PointLight(0xf59e0b, 1.9, 13);
      shopSignLight.position.set(2.4, 2.6, 1.2);
      scene.add(shopSignLight);

      // Cyan Hologram Glow around Floating Laptop
      const laptopGlowLight = new THREE.PointLight(0x22d3ee, 1.7, 9);
      scene.add(laptopGlowLight);

      // --- AMBIENT ENERGY RING & FLOATING PARTICLES (Tanpa grid kotak-kotak hitam) ---
      const starGeo = new THREE.BufferGeometry();
      const starCount = 260;
      const starPos = new Float32Array(starCount * 3);
      for (let i = 0; i < starCount * 3; i += 3) {
        starPos[i] = (Math.random() - 0.5) * 34;
        starPos[i + 1] = Math.random() * 14 - 2;
        starPos[i + 2] = (Math.random() - 0.5) * 28 - 4;
      }
      starGeo.setAttribute('position', new THREE.BufferAttribute(starPos, 3));
      const starMat = new THREE.PointsMaterial({ color: 0x38bdf8, size: 0.075, transparent: true, opacity: 0.65 });
      scene.add(new THREE.Points(starGeo, starMat));

      // Glowing Circular Platform Ring di bawah toko (pengganti kotak-kotak grid)
      const stageDisc = new THREE.Mesh(
        new THREE.RingGeometry(2.6, 4.4, 64),
        new THREE.MeshBasicMaterial({
          color: 0x22d3ee,
          side: THREE.DoubleSide,
          transparent: true,
          opacity: 0.14
        })
      );
      stageDisc.rotation.x = -Math.PI / 2;
      stageDisc.position.set(2.4, -1.58, -2.2);
      scene.add(stageDisc);

      // =========================================================
      // 1. UNIFIED 3D SHOP GROUP (Diposisikan di Kanan-Belakang)
      // =========================================================
      const shopGroup = new THREE.Group();
      shopGroup.position.set(2.6, -1.6, -2.5);
      shopGroup.rotation.y = -0.28;
      scene.add(shopGroup);

      const wallMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55, metalness: 0.25 });
      const darkTrimMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.45 });

      // Lantai Toko
      const shopFloor = new THREE.Mesh(
        new THREE.BoxGeometry(5.6, 0.2, 5.2),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.35 })
      );
      shopFloor.position.set(0, 0.1, -1.2);
      shopGroup.add(shopFloor);

      // Dinding Belakang & Samping Kiri/Kanan
      const backWall = new THREE.Mesh(new THREE.BoxGeometry(5.6, 3.8, 0.25), wallMat);
      backWall.position.set(0, 2.0, -3.7);
      shopGroup.add(backWall);

      const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.25, 3.8, 5.2), wallMat);
      leftWall.position.set(-2.7, 2.0, -1.2);
      shopGroup.add(leftWall);

      const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.25, 3.8, 5.2), wallMat);
      rightWall.position.set(2.7, 2.0, -1.2);
      shopGroup.add(rightWall);

      // Atap Toko
      const roof = new THREE.Mesh(new THREE.BoxGeometry(5.9, 0.3, 5.5), darkTrimMat);
      roof.position.set(0, 3.95, -1.2);
      shopGroup.add(roof);

      // Dinding Depan Bagian Kiri (Area Jendela)
      const frontLeftWall = new THREE.Mesh(new THREE.BoxGeometry(2.8, 3.8, 0.25), wallMat);
      frontLeftWall.position.set(-1.3, 2.0, 1.3);
      shopGroup.add(frontLeftWall);

      // Dinding Depan Bagian Atas Pintu (Header Pintu)
      const doorHeader = new THREE.Mesh(new THREE.BoxGeometry(2.6, 1.1, 0.25), wallMat);
      doorHeader.position.set(1.4, 3.35, 1.3);
      shopGroup.add(doorHeader);

      // Jendela Kaca Depan (Glowing Cyan Window)
      const windowGlass = new THREE.Mesh(
        new THREE.BoxGeometry(1.9, 1.4, 0.3),
        new THREE.MeshStandardMaterial({
          color: 0x0ea5e9,
          emissive: 0x0284c7,
          emissiveIntensity: 0.75,
          roughness: 0.15
        })
      );
      windowGlass.position.set(-1.3, 2.1, 1.3);
      shopGroup.add(windowGlass);

      // Papan Nama "SERVIS KOMPUTER"
      const signCanvas = document.createElement('canvas');
      signCanvas.width = 1024;
      signCanvas.height = 220;
      const sCtx = signCanvas.getContext('2d');
      sCtx.fillStyle = '#f59e0b';
      sCtx.fillRect(0, 0, 1024, 220);
      sCtx.fillStyle = '#090d16';
      sCtx.font = '800 78px Plus Jakarta Sans, sans-serif';
      sCtx.textAlign = 'center';
      sCtx.textBaseline = 'middle';
      sCtx.fillText('SERVIS KOMPUTER', 512, 114);

      const signTex = new THREE.CanvasTexture(signCanvas);
      const signBoard = new THREE.Mesh(
        new THREE.BoxGeometry(4.8, 0.85, 0.35),
        new THREE.MeshStandardMaterial({ map: signTex, emissive: 0xf59e0b, emissiveMap: signTex, emissiveIntensity: 0.38 })
      );
      signBoard.position.set(0, 4.35, 1.25);
      shopGroup.add(signBoard);

      // Kanopi Strip Merah-Putih (3D Awning)
      const awningGroup = new THREE.Group();
      awningGroup.position.set(0, 3.65, 1.65);
      awningGroup.rotation.x = 0.25;
      const stripeCount = 12;
      const stripeWidth = 5.2 / stripeCount;
      for (let i = 0; i < stripeCount; i++) {
        const stripe = new THREE.Mesh(
          new THREE.BoxGeometry(stripeWidth, 0.16, 0.75),
          new THREE.MeshStandardMaterial({
            color: i % 2 === 0 ? 0xef4444 : 0xf8fafc,
            roughness: 0.4
          })
        );
        stripe.position.x = -2.6 + stripeWidth * (i + 0.5);
        awningGroup.add(stripe);
      }
      shopGroup.add(awningGroup);

      // Pintu Kaca yang Bisa Terbuka (Pivot di Engsel Kanan)
      const doorPivot = new THREE.Group();
      doorPivot.position.set(2.35, 0.2, 1.3);
      const doorMesh = new THREE.Mesh(
        new THREE.BoxGeometry(1.85, 2.55, 0.12),
        new THREE.MeshStandardMaterial({
          color: 0x38bdf8,
          emissive: 0x0369a1,
          emissiveIntensity: 0.38,
          transparent: true,
          opacity: 0.65,
          roughness: 0.1
        })
      );
      doorMesh.position.set(-0.925, 1.275, 0);

      const doorHandle = new THREE.Mesh(
        new THREE.SphereGeometry(0.08, 16, 16),
        new THREE.MeshStandardMaterial({ color: 0xfbbf24, emissive: 0xf59e0b, emissiveIntensity: 0.55 })
      );
      doorHandle.position.set(-1.6, 1.25, 0.1);
      doorMesh.add(doorHandle);
      doorPivot.add(doorMesh);
      shopGroup.add(doorPivot);

      // --- INTERIOR TOKO: MEJA KASIR & LAMPU DALAM ---
      const interiorLight = new THREE.PointLight(0x38bdf8, 1.5, 7);
      interiorLight.position.set(0, 2.8, -1.5);
      shopGroup.add(interiorLight);

      const cashierDesk = new THREE.Mesh(
        new THREE.BoxGeometry(2.4, 1.05, 0.9),
        new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.4 })
      );
      cashierDesk.position.set(-0.4, 0.72, -1.6);
      shopGroup.add(cashierDesk);

      const deskTop = new THREE.Mesh(
        new THREE.BoxGeometry(2.5, 0.08, 1.0),
        new THREE.MeshStandardMaterial({ color: 0xf59e0b, emissive: 0xd97706, emissiveIntensity: 0.28 })
      );
      deskTop.position.set(-0.4, 1.28, -1.6);
      shopGroup.add(deskTop);

      // =========================================================
      // 2. FLOATING LAPTOP & HOLOGRAM RINGS (Terhubung ke Toko)
      // =========================================================
      const laptopGroup = new THREE.Group();
      scene.add(laptopGroup);

      const baseMesh = new THREE.Mesh(
        new THREE.BoxGeometry(1.75, 0.09, 1.18),
        new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.6, roughness: 0.25 })
      );
      laptopGroup.add(baseMesh);

      const deckGlow = new THREE.Mesh(
        new THREE.PlaneGeometry(1.5, 0.85),
        new THREE.MeshStandardMaterial({ color: 0x22d3ee, emissive: 0x06b6d4, emissiveIntensity: 0.75 })
      );
      deckGlow.rotation.x = -Math.PI / 2;
      deckGlow.position.y = 0.05;
      laptopGroup.add(deckGlow);

      const lidGroup = new THREE.Group();
      lidGroup.position.set(0, 0.04, -0.56);
      lidGroup.rotation.x = -0.25;

      const lidBack = new THREE.Mesh(
        new THREE.BoxGeometry(1.75, 1.12, 0.07),
        new THREE.MeshStandardMaterial({ color: 0x1e293b, metalness: 0.5, roughness: 0.3 })
      );
      lidBack.position.y = 0.56;
      lidGroup.add(lidBack);

      const scrCanvas = document.createElement('canvas');
      scrCanvas.width = 512;
      scrCanvas.height = 320;
      const cCtx = scrCanvas.getContext('2d');
      cCtx.fillStyle = '#0f172a';
      cCtx.fillRect(0, 0, 512, 320);
      cCtx.fillStyle = '#fbbf24';
      cCtx.fillRect(36, 48, 210, 22);
      cCtx.fillStyle = '#22d3ee';
      cCtx.fillRect(36, 92, 340, 18);
      cCtx.fillStyle = '#334155';
      cCtx.fillRect(36, 136, 440, 130);
      cCtx.fillStyle = '#38bdf8';
      cCtx.font = 'bold 24px sans-serif';
      cCtx.fillText('DIAGNOSA AKTIF · SERVISPRO', 56, 208);

      const scrTex = new THREE.CanvasTexture(scrCanvas);
      const screenFront = new THREE.Mesh(
        new THREE.PlaneGeometry(1.62, 0.98),
        new THREE.MeshStandardMaterial({ map: scrTex, emissive: 0xffffff, emissiveMap: scrTex, emissiveIntensity: 0.45 })
      );
      screenFront.position.set(0, 0.56, 0.04);
      lidGroup.add(screenFront);
      laptopGroup.add(lidGroup);

      const cyanRing = new THREE.Mesh(
        new THREE.TorusGeometry(1.38, 0.022, 16, 100),
        new THREE.MeshStandardMaterial({ color: 0x22d3ee, emissive: 0x22d3ee, emissiveIntensity: 1.2 })
      );
      cyanRing.rotation.x = Math.PI / 2.2;
      laptopGroup.add(cyanRing);

      const amberRing = new THREE.Mesh(
        new THREE.TorusGeometry(1.65, 0.02, 16, 100),
        new THREE.MeshStandardMaterial({ color: 0xfbbf24, emissive: 0xf59e0b, emissiveIntensity: 1.1 })
      );
      amberRing.rotation.x = Math.PI / 2.6;
      amberRing.rotation.y = 0.35;
      laptopGroup.add(amberRing);

      // =========================================================
      // 3. SCROLL CHOREOGRAPHY (Luar Toko -> Pintu -> Meja Kasir)
      // =========================================================
      let targetScroll = 0;
      let smoothScroll = 0;
      let mouseX = 0;
      let mouseY = 0;
      let is3DEnabled = localStorage.getItem('servispro_3d_stage') !== 'false';

      const dots = document.querySelectorAll('.dot');
      const progressFill = document.getElementById('progress-fill');
      const scrollTrack = document.getElementById('scroll-track');
      const hudCenter = document.getElementById('hud-center');

      function updateScrollProgress() {
        const trackHeight = scrollTrack ? Math.max(1, scrollTrack.offsetHeight - window.innerHeight) : (document.documentElement.scrollHeight - window.innerHeight);
        const rawProgress = trackHeight > 0 ? window.scrollY / trackHeight : 0;
        targetScroll = Math.min(Math.max(rawProgress, 0), 1);

        if (progressFill) progressFill.style.width = `${targetScroll * 100}%`;

        const activeIdx = targetScroll < 0.35 ? 0 : targetScroll < 0.72 ? 1 : 2;
        dots.forEach((d, idx) => d.classList.toggle('active', idx === activeIdx));

        // Redupkan canvas 3D toko saat user sudah scroll jauh masuk ke bagian Denah Fitur di bawah
        const pastTrack = window.scrollY > (scrollTrack ? scrollTrack.offsetHeight - window.innerHeight * 0.2 : 99999);
        if (hudCenter) hudCenter.style.opacity = pastTrack ? '0' : '1';
        if (is3DEnabled) {
          canvas.style.opacity = pastTrack ? '0.12' : '1';
        }
      }

      window.addEventListener('scroll', updateScrollProgress, { passive: true });
      window.addEventListener('resize', updateScrollProgress, { passive: true });
      updateScrollProgress();

      window.addEventListener('pointermove', (e) => {
        mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
      }, { passive: true });

      dots.forEach((dot) => {
        dot.addEventListener('click', () => {
          const targetEl = document.getElementById(dot.dataset.target);
          if (targetEl) targetEl.scrollIntoView({ behavior: 'smooth' });
        });
      });

      const toggleBtn = document.getElementById('toggle-3d');
      const toggleLabel = document.getElementById('toggle-label');

      function syncToggleUI() {
        toggleBtn.classList.toggle('off', !is3DEnabled);
        toggleLabel.textContent = is3DEnabled ? '3D Stage: ON' : '3D Stage: OFF';
        canvas.style.opacity = is3DEnabled ? '1' : '0.12';
      }
      syncToggleUI();

      toggleBtn.addEventListener('click', () => {
        is3DEnabled = !is3DEnabled;
        localStorage.setItem('servispro_3d_stage', String(is3DEnabled));
        syncToggleUI();
      });

      function lerp(a, b, t) {
        return a + (b - a) * t;
      }

      const clock = new THREE.Clock();

      function animate() {
        requestAnimationFrame(animate);
        const elapsed = clock.getElapsedTime();

        if (is3DEnabled) {
          smoothScroll = lerp(smoothScroll, targetScroll, 0.075);

          const phase1 = Math.min(smoothScroll / 0.5, 1);
          const phase2 = Math.max((smoothScroll - 0.5) / 0.5, 0);

          // 1. Pintu toko terbuka mulus saat mendekati pintu
          doorPivot.rotation.y = lerp(0, -Math.PI * 0.58, phase1);

          // 2. Laptop melayang dari depan-kiri toko -> masuk pintu -> mendarat di meja kasir
          const lx1 = lerp(0.55, 3.15, phase1);
          const lx2 = lerp(lx1, 1.85, phase2);

          const ly1 = lerp(-0.35, -0.1, phase1);
          const ly2 = lerp(ly1, -0.05, phase2) + Math.sin(elapsed * 2.2) * 0.08;

          const lz1 = lerp(2.4, -0.4, phase1);
          const lz2 = lerp(lz1, -3.7, phase2);

          laptopGroup.position.set(lx2, ly2, lz2);
          laptopGroup.scale.setScalar(lerp(0.95, 0.55, smoothScroll));
          laptopGroup.rotation.y = lerp(-0.35, -0.15, smoothScroll) + Math.sin(elapsed * 0.8) * 0.08;
          laptopGroup.rotation.z = Math.sin(elapsed * 1.4) * 0.03;

          laptopGlowLight.position.copy(laptopGroup.position);

          cyanRing.rotation.z = elapsed * 0.9;
          amberRing.rotation.z = -elapsed * 0.65;
          stageDisc.rotation.z = elapsed * 0.15;

          // 3. Kamera ikut maju menembus pintu masuk ke interior kasir
          const camX = lerp(0, 1.35, smoothScroll) + mouseX * 0.25;
          const camY = lerp(1.15, 0.85, smoothScroll) - mouseY * 0.18;
          const camZ = lerp(8.2, 0.4, smoothScroll);

          camera.position.set(camX, camY, camZ);
          camera.lookAt(lerp(1.4, 2.0, smoothScroll), 0.3, lerp(-1.5, -4.0, smoothScroll));
        }

        renderer.render(scene, camera);
      }

      animate();

      window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
      });
    })();
  </script>
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function () {
        navigator.serviceWorker.register('./sw.js').catch(function () {});
      });
    }
  </script>
</body>
</html>
