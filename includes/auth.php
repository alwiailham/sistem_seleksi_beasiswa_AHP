<?php
// Konfigurasi Session Security
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}

session_start();

// Generate CSRF Token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Tentukan Base URL secara otomatis
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Deteksi base directory secara akurat
$project_path = str_replace('\\', '/', dirname(__DIR__));
$server_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$base_dir = str_replace($server_root, '', $project_path);
$base_url = $protocol . "://" . $host . rtrim($base_dir, '/');

define('BASE_URL', $base_url);

// Fungsi untuk mengecek apakah user sudah login
function checkLogin() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: " . BASE_URL . "/login.php");
        exit();
    }
}

// Fungsi untuk mengecek role (untuk otorisasi halaman tertentu)
function checkRole($allowed_roles) {
    checkLogin();
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: " . BASE_URL . "/pages/dashboard.php");
        exit();
    }
}

// Fungsi untuk mendapatkan role saat ini
function getRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}
?>
