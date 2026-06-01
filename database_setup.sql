CREATE DATABASE IF NOT EXISTS db_dss_beasiswa;
USE db_dss_beasiswa;

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('superadmin','admin','user') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tb_user` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Administrator', 'superadmin');
-- password is 'password' from laravel default tinker, let's use a clear hash for 'admin123'
-- wait, let's use a known hash for 'admin123'
UPDATE `tb_user` SET `password` = '$2y$10$O0Nn5qX2.rF7E5/X1X8tU.L7jWd.q7X8g28O.eXjR8zNnFw.y8Ua2' WHERE `username` = 'superadmin';

CREATE TABLE `tb_mahasiswa` (
  `id_mhs` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `angkatan` year(4) NOT NULL,
  `k1_un` float NOT NULL,
  `k2_pekerjaan` int(11) NOT NULL COMMENT '1=Wiraswasta, 2=Wirausaha, 3=PNS',
  `k3_penghasilan` bigint(20) NOT NULL,
  `k4_saudara` int(11) NOT NULL,
  `k5_listrik` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mhs`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tb_mahasiswa` (`nim`, `nama`, `prodi`, `angkatan`, `k1_un`, `k2_pekerjaan`, `k3_penghasilan`, `k4_saudara`, `k5_listrik`) VALUES
('101', 'Andi Saputra', 'Teknik Informatika', 2023, 85.5, 1, 3000000, 3, 900),
('102', 'Budi Santoso', 'Sistem Informasi', 2023, 90.0, 3, 5000000, 1, 1300),
('103', 'Citra Lestari', 'Teknik Informatika', 2023, 78.5, 2, 4000000, 4, 450);

CREATE TABLE `tb_kriteria` (
  `id_kriteria` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(5) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `tipe` enum('Benefit','Cost') NOT NULL,
  PRIMARY KEY (`id_kriteria`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tb_kriteria` (`kode`, `nama_kriteria`, `tipe`) VALUES
('K1', 'Nilai Ujian Nasional', 'Benefit'),
('K2', 'Pekerjaan Orang Tua', 'Cost'),
('K3', 'Penghasilan Orang Tua', 'Cost'),
('K4', 'Jumlah Saudara', 'Cost'),
('K5', 'Daya Listrik', 'Cost');

CREATE TABLE `tb_matriks_ahp` (
  `id_matriks` int(11) NOT NULL AUTO_INCREMENT,
  `id_kriteria_baris` int(11) NOT NULL,
  `id_kriteria_kolom` int(11) NOT NULL,
  `nilai` float NOT NULL,
  PRIMARY KEY (`id_matriks`),
  KEY `fk_baris` (`id_kriteria_baris`),
  KEY `fk_kolom` (`id_kriteria_kolom`),
  CONSTRAINT `fk_baris` FOREIGN KEY (`id_kriteria_baris`) REFERENCES `tb_kriteria` (`id_kriteria`) ON DELETE CASCADE,
  CONSTRAINT `fk_kolom` FOREIGN KEY (`id_kriteria_kolom`) REFERENCES `tb_kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_bobot` (
  `id_bobot` int(11) NOT NULL AUTO_INCREMENT,
  `id_kriteria` int(11) NOT NULL,
  `bobot` float NOT NULL,
  PRIMARY KEY (`id_bobot`),
  KEY `fk_bobot_kriteria` (`id_kriteria`),
  CONSTRAINT `fk_bobot_kriteria` FOREIGN KEY (`id_kriteria`) REFERENCES `tb_kriteria` (`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_konsistensi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lambda_max` float NOT NULL,
  `ci` float NOT NULL,
  `cr` float NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_hasil_seleksi` (
  `id_hasil` int(11) NOT NULL AUTO_INCREMENT,
  `id_mhs` int(11) NOT NULL,
  `r_k1` float NOT NULL,
  `r_k2` float NOT NULL,
  `r_k3` float NOT NULL,
  `r_k4` float NOT NULL,
  `r_k5` float NOT NULL,
  `nilai_akhir` float NOT NULL,
  `ranking` int(11) NOT NULL,
  `rekomendasi` tinyint(1) NOT NULL,
  `tgl_seleksi` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hasil`),
  KEY `fk_hasil_mhs` (`id_mhs`),
  CONSTRAINT `fk_hasil_mhs` FOREIGN KEY (`id_mhs`) REFERENCES `tb_mahasiswa` (`id_mhs`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
