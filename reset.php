<?php
require_once 'config/db.php';

// Generate hash baru untuk 'admin123'
$password_baru = password_hash('admin123', PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("UPDATE tb_user SET password = ? WHERE username = 'superadmin'");
    $stmt->execute([$password_baru]);
    echo "Sukses! Password superadmin telah direset menjadi: <b>admin123</b>";
} catch (PDOException $e) {
    echo "Gagal: " . $e->getMessage();
}
?>
