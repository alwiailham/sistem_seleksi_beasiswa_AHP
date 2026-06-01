<?php
require_once '../../includes/auth.php';
checkLogin();
require_once '../../config/db.php';

$role = getRole();

// Ambil data kriteria
$stmt = $pdo->query("SELECT * FROM tb_kriteria ORDER BY kode ASC");
$kriteria = $stmt->fetchAll();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Kriteria AHP</h2>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode</th>
                        <th>Nama Kriteria</th>
                        <th width="20%">Tipe Atribut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kriteria as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode']); ?></span></td>
                        <td><?= htmlspecialchars($row['nama_kriteria']); ?></td>
                        <td>
                            <?php if($row['tipe'] == 'Benefit'): ?>
                                <span class="badge bg-success">Benefit</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Cost</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="alert alert-info mt-3">
            <strong>Info Tipe Kriteria:</strong>
            <ul>
                <li><strong>Benefit</strong>: Kriteria yang nilainya semakin besar, semakin baik (Cth: Nilai UN).</li>
                <li><strong>Cost</strong>: Kriteria yang nilainya semakin kecil, semakin baik (Cth: Penghasilan Orang Tua).</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
