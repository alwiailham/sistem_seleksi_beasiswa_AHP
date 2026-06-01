<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0 text-white">DSS Beasiswa</h5>
    </div>

    <ul class="list-unstyled components">
        <li class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        </li>
        <li class="<?= ($current_dir == 'mahasiswa') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/mahasiswa/index.php"><i class="bi bi-people"></i> Data Mahasiswa</a>
        </li>
        <li class="<?= ($current_dir == 'kriteria') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/kriteria/index.php"><i class="bi bi-list-check"></i> Kriteria & Bobot</a>
        </li>
        <li class="<?= ($current_dir == 'ahp') ? 'active' : ''; ?>">
            <a href="#ahpSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-calculator"></i> Perhitungan AHP
            </a>
            <ul class="collapse list-unstyled <?= ($current_dir == 'ahp') ? 'show' : ''; ?>" id="ahpSubmenu">
                <li class="<?= ($current_page == 'matriks.php') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL ?>/pages/ahp/matriks.php" class="ps-5">Matriks Kriteria</a>
                </li>
                <li class="<?= ($current_page == 'normalisasi.php') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL ?>/pages/ahp/normalisasi.php" class="ps-5">Normalisasi & Bobot</a>
                </li>
                <li class="<?= ($current_page == 'konsistensi.php') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL ?>/pages/ahp/konsistensi.php" class="ps-5">Uji Konsistensi</a>
                </li>
            </ul>
        </li>
        <li class="<?= ($current_page == 'proses.php' && $current_dir == 'seleksi') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/seleksi/proses.php"><i class="bi bi-play-circle"></i> Proses Seleksi</a>
        </li>
        <li class="<?= ($current_page == 'hasil.php' && $current_dir == 'seleksi') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/seleksi/hasil.php"><i class="bi bi-trophy"></i> Hasil Rekomendasi</a>
        </li>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'superadmin'): ?>
        <li class="<?= ($current_dir == 'user') ? 'active' : ''; ?>">
            <a href="<?= BASE_URL ?>/pages/user/index.php"><i class="bi bi-person-gear"></i> Kelola Pengguna</a>
        </li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Page Content  -->
<div id="content">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="btn btn-primary d-md-none" style="background-color: var(--primary-color);">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 fw-bold"><?= isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Guest'; ?> (<?= isset($_SESSION['role']) ? ucfirst(htmlspecialchars($_SESSION['role'])) : '-'; ?>)</span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>
    <div class="main-content">
