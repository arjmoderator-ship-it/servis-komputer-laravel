<?php
require_once '../config/database.php';
$pageTitle = 'Backup & Restore - ServisKomputer Pro';
require_once 'includes/header.php';
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-cloud-arrow-up me-2"></i>Backup & Restore</h2>

    <div class="row g-4">
        <div class="col-md-6" data-aos="fade-up">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-5">
                    <i class="bi bi-download display-3 text-primary mb-3"></i>
                    <h5>Backup Database</h5>
                    <p class="text-muted">Download file SQL database saat ini.</p>
                    <a href="../database/schema.sql" class="btn btn-primary btn-animated" download>
                        <i class="bi bi-download me-1"></i> Download Backup
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-5">
                    <i class="bi bi-upload display-3 text-success mb-3"></i>
                    <h5>Restore Database</h5>
                    <p class="text-muted">Import file SQL melalui phpMyAdmin untuk restore.</p>
                    <a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-success btn-animated">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka phpMyAdmin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
