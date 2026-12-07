<?php
require_once '../config/database.php';
$pageTitle = 'Settings Aplikasi - Servis Komputer By RPL 1';
require_once 'includes/header.php';
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-gear me-2"></i>Settings Aplikasi</h2>

    <div class="card border-0 shadow-sm" data-aos="fade-up">
        <div class="card-body p-4">
            <form onsubmit="alert('Settings disimpan (demo)'); return false;">
                <div class="mb-3">
                    <label class="form-label">Nama Toko</label>
                    <input type="text" class="form-control" value="ServisKomputer Pro">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Toko</label>
                    <textarea class="form-control" rows="2">Jl. Contoh No. 123, Jakarta</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" value="021-1234-5678">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Notifikasi</label>
                    <input type="email" class="form-control" value="admin@serviskomputer.com">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="notifEmail" checked>
                    <label class="form-check-label" for="notifEmail">Aktifkan notifikasi email</label>
                </div>
                <button type="submit" class="btn btn-primary btn-animated">Simpan Settings</button>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
