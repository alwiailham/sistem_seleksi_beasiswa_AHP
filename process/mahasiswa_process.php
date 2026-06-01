<?php
require_once '../includes/auth.php';
checkRole(['superadmin', 'admin']);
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
        $nim = htmlspecialchars(trim($_POST['nim']));
        $nama = htmlspecialchars(trim($_POST['nama']));
        $prodi = htmlspecialchars(trim($_POST['prodi']));
        $angkatan = filter_var($_POST['angkatan'], FILTER_SANITIZE_NUMBER_INT);
        $k1_un = filter_var($_POST['k1_un'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $k2_pekerjaan = filter_var($_POST['k2_pekerjaan'], FILTER_SANITIZE_NUMBER_INT);
        $k3_penghasilan = filter_var($_POST['k3_penghasilan'], FILTER_SANITIZE_NUMBER_INT);
        $k4_saudara = filter_var($_POST['k4_saudara'], FILTER_SANITIZE_NUMBER_INT);
        $k5_listrik = filter_var($_POST['k5_listrik'], FILTER_SANITIZE_NUMBER_INT);

        try {
            // Cek NIM duplikat
            $stmt = $pdo->prepare("SELECT id_mhs FROM tb_mahasiswa WHERE nim = ?");
            $stmt->execute([$nim]);
            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = "NIM sudah terdaftar!";
                header("Location: ../pages/mahasiswa/tambah.php");
                exit();
            }

            $sql = "INSERT INTO tb_mahasiswa (nim, nama, prodi, angkatan, k1_un, k2_pekerjaan, k3_penghasilan, k4_saudara, k5_listrik) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nim, $nama, $prodi, $angkatan, $k1_un, $k2_pekerjaan, $k3_penghasilan, $k4_saudara, $k5_listrik]);
            
            $_SESSION['success'] = "Data mahasiswa berhasil ditambahkan.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/mahasiswa/index.php");
        exit();

    } elseif ($action == 'edit') {
        $id_mhs = $_POST['id_mhs'];
        $nim = htmlspecialchars(trim($_POST['nim']));
        $nama = htmlspecialchars(trim($_POST['nama']));
        $prodi = htmlspecialchars(trim($_POST['prodi']));
        $angkatan = filter_var($_POST['angkatan'], FILTER_SANITIZE_NUMBER_INT);
        $k1_un = filter_var($_POST['k1_un'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $k2_pekerjaan = filter_var($_POST['k2_pekerjaan'], FILTER_SANITIZE_NUMBER_INT);
        $k3_penghasilan = filter_var($_POST['k3_penghasilan'], FILTER_SANITIZE_NUMBER_INT);
        $k4_saudara = filter_var($_POST['k4_saudara'], FILTER_SANITIZE_NUMBER_INT);
        $k5_listrik = filter_var($_POST['k5_listrik'], FILTER_SANITIZE_NUMBER_INT);

        try {
            // Cek NIM duplikat untuk user lain
            $stmt = $pdo->prepare("SELECT id_mhs FROM tb_mahasiswa WHERE nim = ? AND id_mhs != ?");
            $stmt->execute([$nim, $id_mhs]);
            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = "NIM sudah dipakai mahasiswa lain!";
                header("Location: ../pages/mahasiswa/edit.php?id=" . $id_mhs);
                exit();
            }

            $sql = "UPDATE tb_mahasiswa SET 
                    nim = ?, nama = ?, prodi = ?, angkatan = ?, 
                    k1_un = ?, k2_pekerjaan = ?, k3_penghasilan = ?, 
                    k4_saudara = ?, k5_listrik = ? 
                    WHERE id_mhs = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nim, $nama, $prodi, $angkatan, $k1_un, $k2_pekerjaan, $k3_penghasilan, $k4_saudara, $k5_listrik, $id_mhs]);
            
            $_SESSION['success'] = "Data mahasiswa berhasil diupdate.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/mahasiswa/index.php");
        exit();

    } elseif ($action == 'hapus') {
        $id_mhs = $_POST['id_mhs'];
        try {
            $stmt = $pdo->prepare("DELETE FROM tb_mahasiswa WHERE id_mhs = ?");
            $stmt->execute([$id_mhs]);
            $_SESSION['success'] = "Data mahasiswa berhasil dihapus.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        header("Location: ../pages/mahasiswa/index.php");
        exit();
    }
} else {
    header("Location: ../pages/mahasiswa/index.php");
    exit();
}
?>
