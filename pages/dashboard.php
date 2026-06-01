<?php
require_once '../includes/auth.php';
checkLogin();
require_once '../config/db.php';

// Ambil statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_mahasiswa");
$total_mhs = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_hasil_seleksi");
$total_seleksi = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_hasil_seleksi WHERE rekomendasi = 1");
$total_rekomendasi = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT cr FROM tb_konsistensi ORDER BY id DESC LIMIT 1");
$konsistensi = $stmt->fetch();
$cr_value = $konsistensi ? $konsistensi['cr'] : null;

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">
    <!-- Card Total Mahasiswa -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #4e73df;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1" style="color:#4e73df; font-weight:bold;">
                            Total Mahasiswa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 fs-3"><?= $total_mhs; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fs-1 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Sudah Diseleksi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #1cc88a;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1" style="color:#1cc88a; font-weight:bold;">
                            Sudah Diseleksi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 fs-3"><?= $total_seleksi; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-clipboard-check fs-1 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Direkomendasikan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2" style="border-left: 4px solid #36b9cc;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1" style="color:#36b9cc; font-weight:bold;">
                            Direkomendasikan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 fs-3"><?= $total_rekomendasi; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-star-fill fs-1 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Konsistensi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #f6c23e;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1" style="color:#f6c23e; font-weight:bold;">
                            Nilai CR (AHP)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 fs-4">
                            <?php if ($cr_value !== null): ?>
                                <?= number_format($cr_value, 4); ?>
                                <small class="<?= $cr_value <= 0.1 ? 'text-success' : 'text-danger' ?>">
                                    (<?= $cr_value <= 0.1 ? 'Konsisten' : 'Tidak Konsisten' ?>)
                                </small>
                            <?php else: ?>
                                Belum dihitung
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-calculator fs-1 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Selamat Datang di Sistem Pendukung Keputusan AHP</h6>
            </div>
            <div class="card-body">
                <p>Sistem ini dirancang untuk membantu dalam proses pengambilan keputusan penerima beasiswa menggunakan metode <strong>Analytical Hierarchy Process (AHP)</strong>.</p>
                <p>Silakan gunakan menu navigasi di sebelah kiri untuk mengelola data mahasiswa, melakukan perhitungan AHP, dan melihat hasil seleksi.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
