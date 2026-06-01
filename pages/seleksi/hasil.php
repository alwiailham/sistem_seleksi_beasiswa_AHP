<?php
require_once '../../includes/auth.php';
checkLogin();
require_once '../../config/db.php';

// Ambil hasil seleksi
$stmt = $pdo->query("
    SELECT h.*, m.nim, m.nama, m.prodi 
    FROM tb_hasil_seleksi h
    JOIN tb_mahasiswa m ON h.id_mhs = m.id_mhs
    ORDER BY h.ranking ASC
");
$hasil = $stmt->fetchAll();

$tgl_seleksi = '';
if (count($hasil) > 0) {
    $tgl_seleksi = date('d M Y, H:i', strtotime($hasil[0]['tgl_seleksi']));
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Hasil Rekomendasi Seleksi Beasiswa</h2>
    <div>
        <a href="../laporan/cetak.php" target="_blank" class="btn btn-secondary"><i class="bi bi-printer"></i> Cetak</a>
        <a href="../laporan/export_pdf.php" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>
</div>

<?php if(isset($_SESSION['success_seleksi'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> <?= $_SESSION['success_seleksi']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success_seleksi']); ?>
<?php endif; ?>

<?php if (count($hasil) == 0): ?>
    <div class="alert alert-info">
        Belum ada data hasil seleksi. Silakan lakukan proses seleksi terlebih dahulu.
    </div>
<?php else: ?>
    <p class="text-muted">Proses seleksi terakhir dilakukan pada: <strong><?= $tgl_seleksi ?></strong></p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover datatable align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">Rank</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Prodi</th>
                            <th>R-K1</th>
                            <th>R-K2</th>
                            <th>R-K3</th>
                            <th>R-K4</th>
                            <th>R-K5</th>
                            <th>Nilai Akhir (Vi)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil as $row): 
                            $bg_color = $row['rekomendasi'] == 1 ? 'table-success' : '';
                        ?>
                        <tr class="<?= $bg_color ?>">
                            <td class="text-center fw-bold fs-5"><?= $row['ranking']; ?></td>
                            <td><?= htmlspecialchars($row['nim']); ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['prodi']); ?></td>
                            <td class="text-center"><?= number_format($row['r_k1'], 4); ?></td>
                            <td class="text-center"><?= number_format($row['r_k2'], 4); ?></td>
                            <td class="text-center"><?= number_format($row['r_k3'], 4); ?></td>
                            <td class="text-center"><?= number_format($row['r_k4'], 4); ?></td>
                            <td class="text-center"><?= number_format($row['r_k5'], 4); ?></td>
                            <td class="text-center fw-bold text-primary fs-6"><?= number_format($row['nilai_akhir'], 4); ?></td>
                            <td class="text-center">
                                <?php if($row['rekomendasi'] == 1): ?>
                                    <span class="badge badge-rekomendasi"><i class="bi bi-check-circle"></i> Rekomendasi</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                <p><strong>Keterangan:</strong></p>
                <ul>
                    <li>Standar nilai rekomendasi penerimaan beasiswa adalah Nilai Akhir (Vi) &ge; 0.7000.</li>
                    <li>Baris berwarna hijau menandakan mahasiswa direkomendasikan.</li>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../../includes/footer.php'; ?>
