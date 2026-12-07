<?php
require_once '../config/database.php';
$pageTitle = 'Statistik & Grafik - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$masuk = $pdo->query("SELECT COUNT(*) FROM servis WHERE status='Masuk'")->fetchColumn();
$diagnosa = $pdo->query("SELECT COUNT(*) FROM servis WHERE status='Diagnosa'")->fetchColumn();
$proses = $pdo->query("SELECT COUNT(*) FROM servis WHERE status='Proses'")->fetchColumn();
$selesai = $pdo->query("SELECT COUNT(*) FROM servis WHERE status='Selesai'")->fetchColumn();
$diambil = $pdo->query("SELECT COUNT(*) FROM servis WHERE status='Diambil'")->fetchColumn();
?>
<div class="container">
    <h2 class="fw-bold mb-4" data-aos="fade-right"><i class="bi bi-bar-chart me-2"></i>Statistik & Grafik</h2>

    <div class="card border-0 shadow-sm" data-aos="fade-up">
        <div class="card-body">
            <canvas id="chartServis" height="120"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new window.Chart(document.getElementById('chartServis'), {
        type: 'bar',
        data: {
            labels: ['Masuk', 'Diagnosa', 'Proses', 'Selesai', 'Diambil'],
            datasets: [{
                label: 'Jumlah Servis',
                data: [<?= (int)$masuk ?>, <?= (int)$diagnosa ?>, <?= (int)$proses ?>, <?= (int)$selesai ?>, <?= (int)$diambil ?>],
                backgroundColor: ['#0d6efd', '#0dcaf0', '#ffc107', '#198754', '#6c757d']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
});
</script>
<?php require_once 'includes/footer.php'; ?>
