<?php
require_once '../../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tb_mahasiswa WHERE id_mhs = :id");
$stmt->execute(['id' => $id]);
$mhs = $stmt->fetch();

if (!$mhs) {
    header("Location: index.php");
    exit();
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Data Mahasiswa</h2>
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="../../process/mahasiswa_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_mhs" value="<?= $mhs['id_mhs'] ?>">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($mhs['nim']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="prodi" class="form-label">Program Studi</label>
                    <input type="text" class="form-control" id="prodi" name="prodi" value="<?= htmlspecialchars($mhs['prodi']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="angkatan" class="form-label">Angkatan (Tahun)</label>
                    <input type="number" class="form-control" id="angkatan" name="angkatan" min="2000" max="2099" value="<?= htmlspecialchars($mhs['angkatan']) ?>" required>
                </div>
            </div>

            <hr class="my-4">
            <h5 class="mb-3">Nilai Kriteria</h5>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="k1_un" class="form-label">K1 - Nilai Ujian Nasional</label>
                    <input type="number" step="0.01" class="form-control" id="k1_un" name="k1_un" value="<?= htmlspecialchars($mhs['k1_un']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="k2_pekerjaan" class="form-label">K2 - Pekerjaan Orang Tua</label>
                    <select class="form-select" id="k2_pekerjaan" name="k2_pekerjaan" required>
                        <option value="">-- Pilih --</option>
                        <option value="1" <?= $mhs['k2_pekerjaan'] == 1 ? 'selected' : '' ?>>Wiraswasta</option>
                        <option value="2" <?= $mhs['k2_pekerjaan'] == 2 ? 'selected' : '' ?>>Wirausaha</option>
                        <option value="3" <?= $mhs['k2_pekerjaan'] == 3 ? 'selected' : '' ?>>PNS</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="k3_penghasilan" class="form-label">K3 - Penghasilan Orang Tua (Rp)</label>
                    <input type="number" class="form-control" id="k3_penghasilan" name="k3_penghasilan" value="<?= htmlspecialchars($mhs['k3_penghasilan']) ?>" required>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="k4_saudara" class="form-label">K4 - Jumlah Saudara</label>
                    <input type="number" class="form-control" id="k4_saudara" name="k4_saudara" value="<?= htmlspecialchars($mhs['k4_saudara']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="k5_listrik" class="form-label">K5 - Daya Listrik (VA)</label>
                    <input type="number" class="form-control" id="k5_listrik" name="k5_listrik" value="<?= htmlspecialchars($mhs['k5_listrik']) ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Data</button>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
