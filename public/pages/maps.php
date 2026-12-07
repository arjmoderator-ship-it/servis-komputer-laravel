<?php
require_once '../config/database.php';
$pageTitle = 'Google Maps Lokasi - Servis Komputer By RPL 1';
require_once 'includes/header.php';
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-geo-alt me-2"></i>Lokasi Toko Servis</h2>

    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9 rounded overflow-hidden">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.486388893!2d106.827153314769!3d-6.175392395493!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2badb567a1e2f!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1600000000000!5m2!1sid!2sid" 
                            style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            <p class="text-muted mt-3 small">
                Peta di atas adalah contoh (Monas, Jakarta). Ganti URL iframe dengan koordinat toko Anda yang sebenarnya dari Google Maps → Share → Embed a map.
            </p>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5><i class="bi bi-shop me-2"></i>Info Toko</h5>
                    <p class="mb-1"><strong>ServisKomputer Pro</strong></p>
                    <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>Jl. Contoh No. 123, Jakarta</p>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i>021-1234-5678</p>
                    <p class="mb-0"><i class="bi bi-clock me-2"></i>Senin - Sabtu: 09.00 - 17.00</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
