<?php
require_once '../../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../../config/db.php';

// Ambil Kriteria
$stmt = $pdo->query("SELECT * FROM tb_kriteria ORDER BY id_kriteria ASC");
$kriteria = $stmt->fetchAll();
$n = count($kriteria);

// Ambil matriks asli dan hitung jumlah per kolom
$stmt = $pdo->query("SELECT * FROM tb_matriks_ahp");
$matriks = [];
$jumlah_kolom = [];
foreach ($kriteria as $k) {
    $jumlah_kolom[$k['id_kriteria']] = 0;
}

while ($row = $stmt->fetch()) {
    $matriks[$row['id_kriteria_baris']][$row['id_kriteria_kolom']] = $row['nilai'];
    $jumlah_kolom[$row['id_kriteria_kolom']] += $row['nilai'];
}

// Cek apakah data matriks ada
if (empty($matriks)) {
    $_SESSION['error'] = "Data matriks belum diisi. Silakan isi terlebih dahulu.";
    header("Location: matriks.php");
    exit();
}

// Hitung normalisasi matriks dan bobot prioritas
$matriks_normal = [];
$bobot_prioritas = [];

foreach ($kriteria as $baris) {
    $jumlah_baris = 0;
    foreach ($kriteria as $kolom) {
        $nilai = $matriks[$baris['id_kriteria']][$kolom['id_kriteria']];
        $normal = $nilai / $jumlah_kolom[$kolom['id_kriteria']];
        $matriks_normal[$baris['id_kriteria']][$kolom['id_kriteria']] = $normal;
        $jumlah_baris += $normal;
    }
    $bobot_prioritas[$baris['id_kriteria']] = $jumlah_baris / $n;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Hasil Normalisasi & Bobot Prioritas</h2>
    <a href="konsistensi.php" class="btn btn-info text-white">Lihat Uji Konsistensi <i class="bi bi-arrow-right"></i></a>
</div>

<?php if(isset($_SESSION['success_ahp'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['success_ahp']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success_ahp']); ?>
<?php endif; ?>

<div class="row">
    <!-- Tabel Matriks Normalisasi -->
    <div class="col-12 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Matriks Ternormalisasi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kriteria</th>
                                <?php foreach ($kriteria as $k): ?>
                                    <th><?= htmlspecialchars($k['kode']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kriteria as $baris): ?>
                                <tr>
                                    <th class="table-light text-start"><?= htmlspecialchars($baris['kode']) ?></th>
                                    <?php foreach ($kriteria as $kolom): ?>
                                        <td><?= number_format($matriks_normal[$baris['id_kriteria']][$kolom['id_kriteria']], 4) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Bobot Prioritas -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold" style="color: var(--primary-color);">Bobot Prioritas (Priority Vector)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="10%">Kode</th>
                                <th width="30%">Nama Kriteria</th>
                                <th width="20%">Bobot</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kriteria as $k): 
                                $bobot = $bobot_prioritas[$k['id_kriteria']];
                                $persen = $bobot * 100;
                            ?>
                                <tr>
                                    <td class="text-center"><?= htmlspecialchars($k['kode']) ?></td>
                                    <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                                    <td class="text-center fw-bold"><?= number_format($bobot, 4) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $persen ?>%;" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span style="min-width: 50px;"><?= number_format($persen, 2) ?>%</span>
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
</div>

<?php require_once '../../includes/footer.php'; ?>
