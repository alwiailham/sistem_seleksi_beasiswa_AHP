<?php
// Pengaturan koneksi database PDO
$host = 'localhost';
$dbname = 'db_dss_beasiswa';
$username = 'root';
$password = ''; // Kosongkan jika menggunakan XAMPP/Laragon default

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Atur mode error PDO menjadi exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Atur mode fetch default menjadi array asosiatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
