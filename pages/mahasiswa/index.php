<?php
require_once '../../includes/auth.php';
checkLogin();
require_once '../../config/db.php';

$role = getRole();

// Ambil data mahasiswa
$stmt = $pdo->query("SELECT * FROM tb_mahasiswa ORDER BY id_mhs DESC");
$mahasiswa = $stmt->fetchAll();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Mahasiswa</h2>
    <?php if ($role != 'user'): ?>
    <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Mahasiswa</a>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $_SESSION['error']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>K1 UN</th>
                        <th>K2 Pekerjaan</th>
                        <th>K3 Penghasilan</th>
                        <th>K4 Saudara</th>
                        <th>K5 Listrik</th>
                        <?php if ($role != 'user'): ?>
                        <th width="15%">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($row['nim']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['prodi']); ?></td>
                        <td><?= htmlspecialchars($row['angkatan']); ?></td>
                        <td><?= htmlspecialchars($row['k1_un']); ?></td>
                        <td>
                            <?php 
                                if($row['k2_pekerjaan'] == 1) echo "Wiraswasta";
                                elseif($row['k2_pekerjaan'] == 2) echo "Wirausaha";
                                elseif($row['k2_pekerjaan'] == 3) echo "PNS";
                                else echo "-";
                            ?>
                        </td>
                        <td>Rp <?= number_format($row['k3_penghasilan'], 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($row['k4_saudara']); ?></td>
                        <td><?= htmlspecialchars($row['k5_listrik']); ?> VA</td>
                        
                        <?php if ($role != 'user'): ?>
                        <td>
                            <a href="edit.php?id=<?= $row['id_mhs']; ?>" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="<?= $row['id_mhs']; ?>" title="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk delete -->
<form id="deleteForm" action="../../process/mahasiswa_process.php" method="POST" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
    <input type="hidden" name="action" value="hapus">
    <input type="hidden" name="id_mhs" id="delete_id">
</form>

<?php require_once '../../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('.btn-delete').on('click', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data mahasiswa ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete_id').val(id);
                $('#deleteForm').submit();
            }
        })
    });
});
</script>
