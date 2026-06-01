<?php
require_once '../../includes/auth.php';
checkRole(['superadmin']); // Hanya superadmin
require_once '../../config/db.php';

$stmt = $pdo->query("SELECT * FROM tb_user ORDER BY id_user DESC");
$users = $stmt->fetchAll();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Pengguna Sistem</h2>
    <a href="tambah.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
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
            <table class="table table-bordered table-hover datatable align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Tgl Terdaftar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $index => $row): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td class="text-center">
                            <?php if($row['role'] == 'superadmin'): ?>
                                <span class="badge bg-danger">Superadmin</span>
                            <?php elseif($row['role'] == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($row['created_at'])); ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id_user']; ?>" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="<?= $row['id_user']; ?>" title="Hapus"><i class="bi bi-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteForm" action="../../process/user_process.php" method="POST" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
    <input type="hidden" name="action" value="hapus">
    <input type="hidden" name="id_user" id="delete_id">
</form>

<?php require_once '../../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('.btn-delete').on('click', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus pengguna ini?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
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
