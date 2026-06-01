<?php
require_once '../../includes/auth.php';
checkRole(['superadmin']);
require_once '../../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tb_user WHERE id_user = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: index.php");
    exit();
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Data Pengguna</h2>
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="../../process/user_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" readonly title="Username tidak bisa diubah">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6">
                </div>
                <div class="col-md-6">
                    <label for="role" class="form-label">Role Akses</label>
                    <select class="form-select" id="role" name="role" required <?= ($user['id_user'] == $_SESSION['id_user']) ? 'disabled' : '' ?>>
                        <option value="superadmin" <?= ($user['role'] == 'superadmin') ? 'selected' : '' ?>>Superadmin</option>
                        <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="user" <?= ($user['role'] == 'user') ? 'selected' : '' ?>>User (Read-only)</option>
                    </select>
                    <?php if ($user['id_user'] == $_SESSION['id_user']): ?>
                        <input type="hidden" name="role" value="<?= $user['role'] ?>">
                        <small class="text-danger">Anda tidak dapat mengubah role Anda sendiri.</small>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Pengguna</button>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
