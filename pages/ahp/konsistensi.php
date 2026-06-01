<?php
require_once '../../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../../config/db.php';

$stmt = $pdo->query("SELECT * FROM tb_konsistensi ORDER BY id DESC LIMIT 1");
$konsistensi = $stmt->fetch();

if (!$konsistensi) {
    $_SESSION['error'] = "Data perhitungan belum ada. Silakan isi matriks terlebih dahulu.";
    header("Location: matriks.php");
    exit();
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Uji Konsistensi AHP</h2>
    <a href="matriks.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Matriks</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Hasil Perhitungan Consistency Ratio (CR)</h6>
                <?php if($konsistensi['status'] == 'KONSISTEN'): ?>
                    <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> KONSISTEN</span>
                <?php else: ?>
                    <span class="badge bg-danger fs-6"><i class="bi bi-exclamation-triangle"></i> TIDAK KONSISTEN</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush fs-5">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Nilai Eigen Maksimum (λMax)
                        <span class="fw-bold"><?= number_format($konsistensi['lambda_max'], 4) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Consistency Index (CI)
                        <span class="fw-bold"><?= number_format($konsistensi['ci'], 4) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Random Index (RI) <small class="text-muted">(n=5)</small>
                        <span class="fw-bold">1.12</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        <strong>Consistency Ratio (CR)</strong>
                        <strong class="fs-4 <?= $konsistensi['cr'] <= 0.1 ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($konsistensi['cr'], 4) ?>
                        </strong>
                    </li>
                </ul>
                
                <div class="mt-4">
                    <?php if($konsistensi['status'] == 'KONSISTEN'): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-info-circle-fill"></i> Nilai CR adalah <strong><?= number_format($konsistensi['cr'], 4) ?></strong> (lebih kecil atau sama dengan 0.1). <br>
                            Penilaian yang Anda masukkan <strong>Konsisten</strong> dan bobot dapat digunakan untuk proses seleksi.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i> Nilai CR adalah <strong><?= number_format($konsistensi['cr'], 4) ?></strong> (lebih besar dari 0.1). <br>
                            Penilaian yang Anda masukkan <strong>Tidak Konsisten</strong>. Disarankan untuk <a href="matriks.php" class="alert-link">merevisi input matriks perbandingan</a> kembali agar hasil lebih valid.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
