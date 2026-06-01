<?php
require_once '../../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../../config/db.php';

// Ambil total mahasiswa
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_mahasiswa");
$total_mhs = $stmt->fetch()['total'];

// Ambil bobot dan kriteria
$stmt = $pdo->query("SELECT b.bobot, k.kode, k.nama_kriteria 
                    FROM tb_bobot b 
                    JOIN tb_kriteria k ON b.id_kriteria = k.id_kriteria 
                    ORDER BY k.id_kriteria ASC");
$bobot_data = $stmt->fetchAll();

// Cek Konsistensi Terakhir
$stmt = $pdo->query("SELECT cr FROM tb_konsistensi ORDER BY id DESC LIMIT 1");
$konsistensi = $stmt->fetch();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Proses Seleksi & Perangkingan</h2>
</div>

<?php if (empty($bobot_data)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle"></i> Bobot kriteria belum dihitung. Silakan lakukan <a href="../ahp/matriks.php" class="alert-link">Perhitungan AHP</a> terlebih dahulu.
    </div>
<?php else: ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Informasi Seleksi</h6>
                </div>
                <div class="card-body">
                    <p>Sistem akan memproses dan melakukan perangkingan untuk:</p>
                    <h1 class="display-4 text-center text-primary fw-bold my-4"><?= $total_mhs ?> <span class="fs-4 text-muted">Mahasiswa</span></h1>
                    
                    <?php if ($konsistensi && $konsistensi['cr'] > 0.1): ?>
                        <div class="alert alert-warning mt-3">
                            <strong>Peringatan!</strong> Nilai konsistensi (CR) terakhir adalah <?= number_format($konsistensi['cr'], 4) ?> (Tidak Konsisten). 
                            Seleksi tetap bisa dilanjutkan, namun disarankan untuk merevisi matriks AHP terlebih dahulu.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Bobot Kriteria Aktif</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm text-center">
                        <thead>
                            <tr>
                                <th>Kriteria</th>
                                <th>Bobot</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bobot_data as $b): ?>
                            <tr>
                                <td class="text-start"><?= $b['kode'] ?> - <?= $b['nama_kriteria'] ?></td>
                                <td><?= number_format($b['bobot'], 4) ?></td>
                                <td>
                                    <div class="progress" style="height: 15px;">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: <?= $b['bobot'] * 100 ?>%;">
                                            <?= number_format($b['bobot'] * 100, 1) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-3 mb-5">
        <form action="../../process/seleksi_process.php" method="POST" id="formSeleksi">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            <button type="button" class="btn btn-primary btn-lg px-5 py-3 shadow" id="btnProses">
                <i class="bi bi-play-circle fs-4 me-2"></i> 
                <span class="fs-4">Jalankan Proses Seleksi</span>
            </button>
        </form>
    </div>

<?php endif; ?>

<?php require_once '../../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#btnProses').on('click', function() {
        Swal.fire({
            title: 'Jalankan Seleksi?',
            text: "Proses ini akan menghitung ulang seluruh nilai mahasiswa dan memperbarui hasil seleksi sebelumnya.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Jalankan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    html: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
                $('#formSeleksi').submit();
            }
        });
    });
});
</script>
