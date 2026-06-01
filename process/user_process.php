<?php
require_once '../includes/auth.php';
checkRole(['superadmin']); // Hanya superadmin yang boleh akses proses ini
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Invalid CSRF Token!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    $action = $_POST['action'] ?? '';

    if ($action == 'tambah') {
        $nama_lengkap = htmlspecialchars(trim($_POST['nama_lengkap']));
        $username = htmlspecialchars(trim($_POST['username']));
        $password = trim($_POST['password']);
        $konfirmasi = trim($_POST['konfirmasi_password']);
        $role = $_POST['role'];

        if ($password !== $konfirmasi) {
            $_SESSION['error'] = "Password dan Konfirmasi Password tidak cocok!";
            header("Location: ../pages/user/tambah.php");
            exit();
        }

        try {
            // Cek Username duplikat
            $stmt = $pdo->prepare("SELECT id_user FROM tb_user WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = "Username sudah terdaftar!";
                header("Location: ../pages/user/tambah.php");
                exit();
            }

            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $sql = "INSERT INTO tb_user (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $hashed_password, $nama_lengkap, $role]);
            
            $_SESSION['success'] = "Pengguna baru berhasil ditambahkan.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/user/index.php");
        exit();

    } elseif ($action == 'edit') {
        $id_user = $_POST['id_user'];
        $nama_lengkap = htmlspecialchars(trim($_POST['nama_lengkap']));
        $role = $_POST['role'];
        $password = trim($_POST['password']); // bisa kosong

        try {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $sql = "UPDATE tb_user SET nama_lengkap = ?, role = ?, password = ? WHERE id_user = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_lengkap, $role, $hashed_password, $id_user]);
            } else {
                $sql = "UPDATE tb_user SET nama_lengkap = ?, role = ? WHERE id_user = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_lengkap, $role, $id_user]);
            }
            
            $_SESSION['success'] = "Data pengguna berhasil diupdate.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/user/index.php");
        exit();

    } elseif ($action == 'hapus') {
        $id_user = $_POST['id_user'];
        
        // Cek jangan sampai hapus diri sendiri
        if ($id_user == $_SESSION['id_user']) {
            $_SESSION['error'] = "Anda tidak dapat menghapus akun Anda sendiri!";
            header("Location: ../pages/user/index.php");
            exit();
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM tb_user WHERE id_user = ?");
            $stmt->execute([$id_user]);
            $_SESSION['success'] = "Pengguna berhasil dihapus.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/user/index.php");
        exit();
    }
} else {
    header("Location: ../pages/user/index.php");
    exit();
}
?>
