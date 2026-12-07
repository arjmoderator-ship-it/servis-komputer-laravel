<?php
require_once '../config/database.php';
$pageTitle = 'Kontak Pengembang - Servis Komputer By RPL 1';
require_once 'includes/header.php';

$developers = [
    [
        'id' => 'abdillah',
        'nama' => "Abdillah Imni Ismail Al Amin",
        'role' => 'Full Stack Developer & Project Lead',
        'foto' => 'https://ui-avatars.com/api/?name=Abdillah+Imni&size=200&background=0d6efd&color=fff&bold=true',
        'deskripsi' => 'Spesialis PHP, MySQL, Bootstrap, dan arsitektur full-stack. Bertanggung jawab atas backend, database, dan integrasi API login Google/Facebook.',
        'email' => 'abdillah@serviskomputer.com'
    ],
    [
        'id' => 'zaenal',
        'nama' => "Zaenal I'lmi",
        'role' => 'Frontend & 3D Specialist',
        'foto' => 'https://ui-avatars.com/api/?name=Zaenal+Ilmi&size=200&background=6610f2&color=fff&bold=true',
        'deskripsi' => 'Ahli Three.js, AOS.js, animasi scroll, dan UI/UX modern. Membuat semua interaksi 3D komputer yang bisa diputar dan parallax.',
        'email' => 'zaenal@serviskomputer.com'
    ],
    [
        'id' => 'jesika',
        'nama' => 'Jesika Yuliana',
        'role' => 'Mobile Developer (Flutter)',
        'foto' => 'https://ui-avatars.com/api/?name=Jesika+Yuliana&size=200&background=198754&color=fff&bold=true',
        'deskripsi' => 'Developer Flutter & Dart. Membangun versi mobile Android/iOS yang terintegrasi dengan API backend yang sama.',
        'email' => 'jesika@serviskomputer.com'
    ],
    [
        'id' => 'carrisa',
        'nama' => 'Carrisa Dian Mahri',
        'role' => 'UI/UX Designer & QA',
        'foto' => 'https://ui-avatars.com/api/?name=Carrisa+Dian&size=200&background=dc3545&color=fff&bold=true',
        'deskripsi' => 'Merancang pengalaman pengguna, wireframe, dan melakukan quality assurance seluruh fitur agar berjalan lancar di XAMPP.',
        'email' => 'carrisa@serviskomputer.com'
    ],
    [
        'id' => 'syifa',
        'nama' => 'Syifa Aulia Ramadhani',
        'role' => 'Backend & Database Specialist',
        'foto' => 'https://ui-avatars.com/api/?name=Syifa+Aulia&size=200&background=fd7e14&color=fff&bold=true',
        'deskripsi' => 'Fokus pada optimasi database MySQL, API design, security, dan performa backend aplikasi servis komputer.',
        'email' => 'syifa@serviskomputer.com'
    ]
];
?>

<div class="container">
    <div class="text-center mb-5" data-aos="fade-down">
        <h2 class="display-5 fw-bold">Tim Pengembang</h2>
        <p class="lead text-muted">Kenali orang-orang di balik Aplikasi Pencatatan Servis Komputer</p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($developers as $i => $dev): ?>
        <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
            <div class="feature-card text-center h-100">
                <img src="<?= $dev['foto'] ?>" alt="<?= htmlspecialchars($dev['nama']) ?>" 
                     class="rounded-circle mb-3 shadow" width="120" height="120" style="object-fit:cover;">
                <h5 class="mb-1"><?= htmlspecialchars($dev['nama']) ?></h5>
                <p class="text-primary small mb-2"><?= htmlspecialchars($dev['role']) ?></p>
                <p class="text-muted small"><?= htmlspecialchars($dev['deskripsi']) ?></p>
                <a href="../developer/<?= $dev['id'] ?>.php" class="btn btn-primary btn-sm btn-animated mt-2">
                    <i class="bi bi-person-badge me-1"></i>Lihat Identitas
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row mt-5" data-aos="fade-up">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-3"><i class="bi bi-envelope-heart me-2"></i>Hubungi Kami</h4>
                    <form action="#" method="POST" onsubmit="alert('Pesan terkirim! (demo)'); return false;">
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" class="form-control" placeholder="Nama Anda" required></div>
                            <div class="col-md-6"><input type="email" class="form-control" placeholder="Email" required></div>
                            <div class="col-12"><input type="text" class="form-control" placeholder="Subjek"></div>
                            <div class="col-12"><textarea class="form-control" rows="4" placeholder="Pesan..." required></textarea></div>
                            <div class="col-12"><button type="submit" class="btn btn-primary btn-animated">Kirim Pesan</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
