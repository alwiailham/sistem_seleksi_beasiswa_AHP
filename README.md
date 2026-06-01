# DSS Seleksi Beasiswa AHP

Sistem Pendukung Keputusan (Decision Support System / DSS) untuk pemilihan penerima beasiswa menggunakan metode **Analytical Hierarchy Process (AHP)**. Dibangun menggunakan PHP Native (PDO), MySQL, dan Bootstrap 5.

## Fitur Utama

- **Otentikasi & Manajemen Pengguna**: Login aman dengan enkripsi password (Bcrypt) dan pembatasan peran (Superadmin, Admin, User).
- **Keamanan Siber Berstandar**: Dilengkapi dengan pencegahan SQL Injection (PDO Prepared Statements) dan sistem perlindungan CSRF (*Cross-Site Request Forgery*) otomatis.
- **Manajemen Data Mahasiswa**: Operasi CRUD (Create, Read, Update, Delete) yang lengkap untuk data calon penerima beasiswa beserta atribut nilainya (Benefit & Cost).
- **Mesin AHP Otomatis (AHP Engine)**: 
  - Matriks Perbandingan Berpasangan (Pairwise Comparison) menggunakan skala Saaty.
  - Perhitungan otomatis nilai Bobot Prioritas (Eigenvector).
  - Pengecekan otomatis *Consistency Ratio* (CR) untuk validasi matriks.
- **Proses Perangkingan Otomatis**: Normalisasi nilai Benefit dan Cost dikalikan dengan bobot kriteria AHP untuk menghasilkan nilai akhir dan rekomendasi.
- **Ekspor Laporan**: Fitur cetak langsung (Print) dan unduh dokumen dalam format PDF (menggunakan Dompdf).

## Prasyarat (Requirements)

Untuk menjalankan proyek ini, Anda memerlukan:
- PHP versi 8.0 atau lebih baru.
- MySQL atau MariaDB.
- [Composer](https://getcomposer.org/) (digunakan untuk mengunduh library PDF).
- Web Server lokal seperti XAMPP, Laragon, atau MAMP.

## Instalasi (Cara Menjalankan)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di mesin lokal Anda:

### 1. Clone Repository
Clone repository ini ke dalam folder web server Anda (misalnya `htdocs` untuk XAMPP atau `www` untuk Laragon).
```bash
git clone https://github.com/USERNAME/dss-beasiswa-ahp.git
cd dss-beasiswa-ahp
```

### 2. Install Dependensi
Karena aplikasi ini menggunakan `dompdf` untuk mengekspor PDF, Anda harus menginstal dependensinya menggunakan Composer:
```bash
composer install
```

### 3. Konfigurasi Database
1. Buka aplikasi database Anda (phpMyAdmin atau HeidiSQL).
2. Buat database baru bernama `db_dss_beasiswa`.
3. Import file **`database_setup.sql`** yang ada di folder root proyek ini ke dalam database tersebut.
4. Buka file **`config/db.php`** dan sesuaikan konfigurasi koneksinya jika Anda menggunakan *username* atau *password* MySQL yang berbeda dari bawaan (`root` tanpa password).

### 4. Jalankan Aplikasi
Akses aplikasi melalui browser:
```text
http://localhost/dss-beasiswa-ahp
```
Atau jika Anda menggunakan terminal, jalankan server bawaan PHP:
```bash
php -S localhost:8000
```
Dan akses `http://localhost:8000` di browser.

### 5. Akun Default (Login)
Gunakan kredensial berikut untuk masuk sebagai Superadmin:
- **Username:** `superadmin`
- **Password:** `admin123`

*(Sangat disarankan untuk mengubah password ini atau membuat akun baru setelah Anda berhasil login).*

## Struktur Direktori

```
dss-beasiswa/
├── assets/          # File CSS (style.css), JS, & Gambar
├── config/          # Konfigurasi Database & Keamanan (.htaccess)
├── includes/        # Middleware Auth, Header, Sidebar, Footer (Global Templates)
├── pages/           # Tampilan UI untuk masing-masing modul
├── process/         # Skrip logika pemrosesan data (backend)
├── vendor/          # Dependensi Composer (Dompdf)
├── login.php        # Halaman Otentikasi
└── index.php        # Router Utama
```

## Teknologi yang Digunakan
- **Backend:** PHP 8.x (Native / Non-Framework)
- **Database:** MySQL (Koneksi PDO)
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Library Tambahan:** 
  - DataTables (Tabel dinamis)
  - SweetAlert2 (Notifikasi pop-up)
  - DOMPDF (Ekspor dokumen PDF)

## Lisensi
Distributed under the MIT License. See `LICENSE` for more information.
