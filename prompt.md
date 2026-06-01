# Prompt Guide: Membangun Sistem DSS Penerima Beasiswa (AHP) dengan PHP, HTML, CSS & MySQL

> Gunakan prompt-prompt di bawah ini secara **berurutan** ke AI coding assistant (Claude, ChatGPT, Copilot, dsb).
> Setiap prompt dirancang untuk satu modul. Selesaikan dan uji setiap modul sebelum lanjut ke prompt berikutnya.

---

## PROMPT 0 — Konteks Sistem (Kirim Ini Pertama Kali)

```
Saya akan membangun sebuah Sistem Pendukung Keputusan (DSS) untuk menentukan 
calon penerima beasiswa menggunakan metode Analytical Hierarchy Process (AHP).

Stack teknologi yang digunakan:
- Backend  : PHP 8.x (native, tanpa framework)
- Database : MySQL 8.x (koneksi via PDO dengan prepared statement)
- Frontend : HTML5, CSS3, Bootstrap 5
- Library  : DataTables.js, SweetAlert2, DOMPDF (untuk export PDF)

Struktur direktori proyek:
dss-beasiswa/
├── index.php
├── login.php
├── logout.php
├── config/
│   └── db.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   └── auth.php
├── pages/
│   ├── dashboard.php
│   ├── mahasiswa/
│   ├── kriteria/
│   ├── ahp/
│   ├── seleksi/
│   ├── laporan/
│   └── user/
└── process/
    ├── login_process.php
    ├── mahasiswa_process.php
    ├── ahp_process.php
    └── seleksi_process.php

Kriteria penilaian beasiswa (5 kriteria):
- K1: Nilai Ujian Nasional      → tipe BENEFIT (semakin tinggi semakin baik)
- K2: Pekerjaan Orang Tua       → tipe COST    (1=Wiraswasta, 2=Wirausaha, 3=PNS)
- K3: Penghasilan Orang Tua     → tipe COST    (nilai Rupiah)
- K4: Jumlah Saudara            → tipe COST    (jumlah orang)
- K5: Daya Listrik              → tipe COST    (nilai VA)

Tiga role pengguna:
- superadmin : akses penuh (CRUD semua modul + kelola user)
- admin      : CRUD mahasiswa, input AHP, proses seleksi
- user       : read-only (lihat data, lihat hasil seleksi)

Harap simpan konteks ini. Saya akan mengirim prompt per modul secara bertahap.
```

---

## PROMPT 1 — Database & Konfigurasi Koneksi

```
Berdasarkan konteks sistem DSS Beasiswa yang sudah saya jelaskan, buatkan:

1. Script SQL lengkap untuk membuat database bernama `db_dss_beasiswa` beserta 
   semua tabelnya:
   - tb_user         (id_user, username, password, nama_lengkap, role, created_at)
   - tb_mahasiswa    (id_mhs, nim, nama, prodi, angkatan, k1_un, k2_pekerjaan, 
                      k3_penghasilan, k4_saudara, k5_listrik, created_at)
   - tb_kriteria     (id_kriteria, kode, nama_kriteria, tipe)
   - tb_matriks_ahp  (id_matriks, id_kriteria_baris, id_kriteria_kolom, nilai)
   - tb_bobot        (id_bobot, id_kriteria, bobot)
   - tb_konsistensi  (id, lambda_max, ci, cr, status)
   - tb_hasil_seleksi(id_hasil, id_mhs, r_k1, r_k2, r_k3, r_k4, r_k5, 
                      nilai_akhir, ranking, rekomendasi, tgl_seleksi)

2. Sertakan INSERT data awal (seeder) untuk:
   - tb_user: 1 akun superadmin (password: 'admin123' di-hash dengan password_hash)
   - tb_kriteria: isi K1 sampai K5 sesuai konteks
   - tb_mahasiswa: 3 data contoh mahasiswa

3. File `config/db.php` menggunakan PDO dengan:
   - Error mode: ERRMODE_EXCEPTION
   - Charset: UTF-8
   - Variabel koneksi bernama $pdo

Gunakan tipe data yang efisien dan sertakan foreign key constraint antar tabel.
```

---

## PROMPT 2 — Autentikasi: Login & Logout

```
Buatkan modul autentikasi untuk sistem DSS Beasiswa:

1. `login.php`
   - Form login dengan field: username dan password
   - Desain menggunakan Bootstrap 5, tampilan kartu di tengah halaman
   - Tampilkan nama/logo sistem di atas form
   - Validasi: jangan kosong, tampilkan pesan error jika gagal login

2. `process/login_process.php`
   - Terima POST dari login.php
   - Query ke tb_user dengan prepared statement PDO
   - Verifikasi password dengan password_verify()
   - Jika berhasil: simpan $_SESSION['id_user'], ['nama'], ['role']
   - Gunakan session_regenerate_id(true) setelah login berhasil
   - Redirect ke pages/dashboard.php jika sukses, kembali ke login.php jika gagal

3. `logout.php`
   - Hancurkan session dengan session_destroy()
   - Redirect ke login.php

4. `includes/auth.php`
   - Fungsi checkLogin(): cek apakah session aktif, redirect ke login jika tidak
   - Fungsi checkRole($allowed_roles): cek role, redirect ke dashboard jika tidak punya akses
   - Fungsi getRole(): return role user yang sedang login

Semua halaman selain login.php wajib memanggil checkLogin() di baris pertama.
```

---

## PROMPT 3 — Layout Utama (Header, Sidebar, Footer)

```
Buatkan template layout utama sistem DSS Beasiswa:

1. `includes/header.php`
   - Load Bootstrap 5 CDN, DataTables CSS, SweetAlert2 CDN
   - Load assets/css/style.css
   - Tag <html>, <head>, dan pembuka <body>
   - Navbar atas: tampilkan nama sistem, nama user yang login, tombol logout

2. `includes/sidebar.php`
   - Menu navigasi vertikal menggunakan Bootstrap
   - Menu items:
     * Dashboard
     * Data Mahasiswa
     * Kriteria & Bobot AHP
     * Perhitungan AHP
     * Proses Seleksi
     * Hasil & Rekomendasi
     * Laporan
     * Kelola Pengguna (hanya tampil jika role = superadmin)
   - Tandai menu aktif berdasarkan halaman saat ini
   - Gunakan ikon Bootstrap Icons untuk tiap menu

3. `includes/footer.php`
   - Tutup tag <body> dan <html>
   - Load Bootstrap JS CDN, DataTables JS, SweetAlert2 JS
   - Load assets/js/main.js
   - Copyright footer

4. `assets/css/style.css`
   - Warna tema utama: biru tua (#1a3c5e) untuk sidebar
   - Sidebar lebar 250px, konten utama mengisi sisa lebar
   - Responsif untuk layar kecil (sidebar collapse)
   - Style untuk badge rekomendasi (hijau) dan tidak rekomendasi (merah)

5. `pages/dashboard.php`
   - Panggil checkLogin(), header.php, sidebar.php, footer.php
   - Tampilkan 4 kartu statistik: total mahasiswa, total sudah diseleksi, 
     total rekomendasi, nilai CR (konsistensi AHP)
   - Query masing-masing kartu dari database
```

---

## PROMPT 4 — Modul Data Mahasiswa (CRUD)

```
Buatkan modul CRUD Data Mahasiswa untuk sistem DSS Beasiswa:

1. `pages/mahasiswa/index.php`
   - Panggil checkLogin()
   - Tampilkan tabel semua mahasiswa menggunakan DataTables
   - Kolom: No, NIM, Nama, Prodi, Angkatan, K1 UN, K2 Pekerjaan, 
     K3 Penghasilan, K4 Saudara, K5 Listrik, Aksi
   - Kolom Aksi: tombol Edit dan Hapus
   - Tombol Edit & Hapus hanya tampil jika role != 'user'
   - Tombol "Tambah Mahasiswa" di atas tabel (hanya untuk admin & superadmin)
   - Konfirmasi hapus menggunakan SweetAlert2

2. `pages/mahasiswa/tambah.php`
   - Form input data mahasiswa lengkap
   - K2 Pekerjaan menggunakan dropdown: Wiraswasta (1), Wirausaha (2), PNS (3)
   - Validasi HTML5 (required, min, max) dan validasi PHP di process
   - Tombol Simpan dan Batal

3. `pages/mahasiswa/edit.php`
   - Terima parameter id_mhs via GET
   - Ambil data mahasiswa dari database, isi ke form
   - Form sama dengan tambah.php

4. `process/mahasiswa_process.php`
   - Tangani action: tambah, edit, hapus (via POST parameter 'action')
   - Gunakan prepared statement PDO untuk semua query
   - Sanitasi input dengan htmlspecialchars() dan filter_var()
   - Validasi NIM tidak duplikat saat tambah
   - Setelah proses, redirect ke index.php dengan pesan sukses/gagal via session flash
```

---

## PROMPT 5 — Modul Kriteria & Matriks AHP

```
Buatkan modul Kriteria dan Matriks Perbandingan AHP:

1. `pages/kriteria/index.php`
   - Tampilkan daftar 5 kriteria (K1-K5) dalam tabel
   - Kolom: Kode, Nama Kriteria, Tipe (Benefit/Cost)
   - Tombol edit untuk ubah nama/tipe (hanya superadmin)

2. `pages/ahp/matriks.php`
   - Tampilkan form matriks perbandingan berpasangan 5×5
   - Diagonal selalu bernilai 1 (disabled/readonly)
   - Input hanya untuk segitiga atas (10 input saja)
   - Segitiga bawah otomatis terisi = 1/nilai_atas (tampil via JavaScript)
   - Nilai input menggunakan dropdown pilihan skala Saaty: 
     1, 2, 3, 4, 5, 6, 7, 8, 9, 1/2, 1/3, 1/4, 1/5, 1/6, 1/7, 1/8, 1/9
   - Jika matriks sudah pernah diisi, tampilkan nilai sebelumnya
   - Tombol "Simpan & Hitung AHP"

3. `process/ahp_process.php`
   - Terima POST nilai matriks
   - Simpan ke tb_matriks_ahp (hapus data lama dulu, INSERT baru)
   - Hitung normalisasi matriks:
     * Jumlahkan tiap kolom
     * Bagi tiap nilai dengan jumlah kolomnya
   - Hitung bobot prioritas (priority vector):
     * Rata-rata tiap baris dari matriks ternormalisasi
   - Simpan bobot ke tb_bobot
   - Hitung konsistensi:
     * Kalikan matriks asli dengan vektor bobot → hasilkan weighted sum vector
     * λMax = rata-rata (weighted_sum[i] / bobot[i])
     * CI = (λMax - n) / (n - 1), dimana n = 5
     * RI untuk n=5 adalah 1.12
     * CR = CI / RI
     * Status: 'KONSISTEN' jika CR <= 0.1, 'TIDAK KONSISTEN' jika CR > 0.1
   - Simpan ke tb_konsistensi
   - Redirect ke pages/ahp/normalisasi.php

4. `pages/ahp/normalisasi.php`
   - Tampilkan tabel matriks ternormalisasi (5×5)
   - Tampilkan tabel bobot prioritas tiap kriteria (dengan persentase)
   - Visualisasi bobot menggunakan progress bar Bootstrap

5. `pages/ahp/konsistensi.php`
   - Tampilkan nilai λMax, CI, RI, CR
   - Tampilkan status konsistensi dengan badge warna:
     * Hijau: KONSISTEN (CR ≤ 0.1)
     * Merah: TIDAK KONSISTEN (CR > 0.1)
   - Jika tidak konsisten, tampilkan pesan saran untuk merevisi matriks
```

---

## PROMPT 6 — Modul Proses Seleksi & Perangkingan

```
Buatkan modul Proses Seleksi dan Perangkingan untuk sistem DSS Beasiswa:

1. `pages/seleksi/proses.php`
   - Tampilkan ringkasan: jumlah mahasiswa yang akan diseleksi
   - Tampilkan bobot kriteria yang aktif (dari tb_bobot)
   - Tombol besar "Jalankan Proses Seleksi" dengan konfirmasi SweetAlert2
   - Peringatan jika CR > 0.1 (bobot tidak konsisten, seleksi tetap bisa jalan 
     tapi ada disclaimer)
   - Hanya admin dan superadmin yang bisa menjalankan proses

2. `process/seleksi_process.php`
   - Ambil semua data mahasiswa dari tb_mahasiswa
   - Ambil bobot dari tb_bobot
   - Hitung nilai normalisasi tiap kriteria per mahasiswa:
     * K1 (Benefit): R_k1 = k1_un / MAX(k1_un dari semua mahasiswa)
     * K2 (Cost)   : R_k2 = MIN(k2_pekerjaan) / k2_pekerjaan
     * K3 (Cost)   : R_k3 = MIN(k3_penghasilan) / k3_penghasilan
     * K4 (Cost)   : R_k4 = MIN(k4_saudara) / k4_saudara
     * K5 (Cost)   : R_k5 = MIN(k5_listrik) / k5_listrik
   - Hitung nilai akhir:
     Vi = (bobot_k1 × R_k1) + (bobot_k2 × R_k2) + (bobot_k3 × R_k3) 
        + (bobot_k4 × R_k4) + (bobot_k5 × R_k5)
   - Urutkan semua mahasiswa berdasarkan nilai_akhir DESC
   - Tentukan ranking (1, 2, 3, ...)
   - Tentukan rekomendasi: nilai_akhir >= 0.7 → rekomendasi = 1, sisanya = 0
     (nilai standar 0.7 bisa dikonfigurasi)
   - Hapus data seleksi lama di tb_hasil_seleksi, INSERT hasil baru
   - Redirect ke pages/seleksi/hasil.php

3. `pages/seleksi/hasil.php`
   - Tampilkan tabel hasil seleksi lengkap menggunakan DataTables
   - Kolom: Ranking, NIM, Nama, Prodi, R-K1, R-K2, R-K3, R-K4, R-K5, 
     Nilai Akhir, Status Rekomendasi
   - Baris dengan rekomendasi diberi highlight warna hijau muda
   - Badge "✓ Rekomendasi" berwarna hijau / "—" berwarna abu untuk tidak
   - Tampilkan tanggal & waktu proses seleksi dilakukan
   - Tombol "Cetak Laporan" dan "Export PDF"
   - Filter: tampilkan semua / hanya yang direkomendasikan saja
```

---

## PROMPT 7 — Modul Laporan & Export PDF

```
Buatkan modul Laporan untuk sistem DSS Beasiswa:

1. `pages/laporan/cetak.php`
   - Halaman preview laporan hasil seleksi (tampilan print-friendly)
   - Header laporan: nama universitas, judul laporan, tanggal cetak
   - Tabel hasil seleksi lengkap (semua kolom)
   - Footer: tempat tanda tangan pejabat
   - Tombol "Print" yang trigger window.print()
   - CSS khusus @media print: sembunyikan sidebar, navbar, tombol

2. Export PDF menggunakan DOMPDF:
   - `pages/laporan/export_pdf.php`
   - Install/load DOMPDF via require
   - Generate HTML laporan yang sama dengan cetak.php
   - Output sebagai file PDF yang langsung terdownload
   - Nama file: "laporan_seleksi_beasiswa_[tanggal].pdf"

Pastikan laporan menampilkan:
- Nama, NIM, prodi mahasiswa
- Nilai normalisasi tiap kriteria (4 desimal)
- Nilai akhir (4 desimal)
- Ranking dan status rekomendasi
- Nilai CR (konsistensi AHP) sebagai catatan metodologi
```

---

## PROMPT 8 — Modul Kelola Pengguna (Superadmin Only)

```
Buatkan modul Kelola Pengguna untuk sistem DSS Beasiswa (hanya superadmin):

1. `pages/user/index.php`
   - Panggil checkRole(['superadmin']) — redirect jika bukan superadmin
   - Tampilkan tabel semua user (DataTables)
   - Kolom: No, Nama Lengkap, Username, Role, Tanggal Dibuat, Aksi
   - Aksi: Edit, Hapus (tidak bisa hapus akun sendiri yang sedang login)
   - Tombol "Tambah User"

2. `pages/user/tambah.php`
   - Form: nama_lengkap, username, password, konfirmasi_password, role (dropdown)
   - Validasi: username unik, password minimal 6 karakter, konfirmasi cocok
   - Simpan password dengan password_hash(PASSWORD_BCRYPT)

3. `pages/user/edit.php`
   - Form edit: nama_lengkap, role
   - Field password opsional: kosongkan = password tidak berubah
   - Username tidak bisa diubah

4. Handler di `process/mahasiswa_process.php` atau buat `process/user_process.php`:
   - Action: tambah, edit, hapus
   - Semua query pakai prepared statement PDO
   - Validasi role harus salah satu dari: superadmin, admin, user
```

---

## PROMPT 9 — Keamanan & Finalisasi

```
Lakukan hardening keamanan dan finalisasi sistem DSS Beasiswa:

1. Keamanan PHP:
   - Pastikan SEMUA halaman (kecuali login.php) memanggil checkLogin() di baris pertama
   - Pastikan semua query menggunakan PDO prepared statement (tidak ada query string langsung)
   - Sanitasi semua output ke HTML dengan htmlspecialchars()
   - Validasi tipe data input (filter_var, is_numeric, dll)
   - Cek CSRF: tambahkan token CSRF pada semua form POST
     * Generate token: $_SESSION['csrf_token'] = bin2hex(random_bytes(32))
     * Validasi token di setiap process handler sebelum memproses data

2. Session security di `config/db.php` atau `includes/auth.php`:
   - session_start() dengan konfigurasi:
     * session.cookie_httponly = true
     * session.cookie_secure = true (jika HTTPS)
     * session.use_strict_mode = true
   - session_regenerate_id(true) setelah login

3. File `index.php` (root):
   - Redirect otomatis ke login.php jika belum login
   - Redirect ke dashboard.php jika sudah login

4. Tambahkan `.htaccess` di folder `process/` dan `config/`:
   - Deny akses langsung dari browser ke folder tersebut

5. Validasi akhir — pastikan semua fitur berjalan:
   - [ ] Login dengan 3 role berbeda
   - [ ] CRUD mahasiswa (tambah, edit, hapus, list)
   - [ ] Input matriks AHP & simpan
   - [ ] Perhitungan normalisasi, bobot, CI, CR tampil benar
   - [ ] Proses seleksi menghasilkan ranking yang benar
   - [ ] Export PDF berjalan
   - [ ] Role restriction berfungsi (user tidak bisa akses CRUD)
```

---

## PROMPT 10 — Debugging & Perbaikan (Gunakan Jika Ada Error)

```
Saya mendapatkan error berikut pada sistem DSS Beasiswa saya:

[TEMPEL ERROR DI SINI]

Konteks:
- File yang bermasalah: [nama file]
- Langkah yang dilakukan: [apa yang dilakukan user]
- Stack: PHP 8.x, MySQL 8.x, PDO

Tolong:
1. Jelaskan penyebab error ini
2. Berikan solusi/perbaikan kodenya
3. Jelaskan cara mencegah error serupa
```

---

## Catatan Penggunaan

| Urutan | Prompt | Estimasi Waktu |
|--------|--------|----------------|
| 0 | Konteks sistem | 1 menit |
| 1 | Database & koneksi | 15–20 menit |
| 2 | Login & logout | 20–30 menit |
| 3 | Layout & dashboard | 30–45 menit |
| 4 | CRUD Mahasiswa | 30–45 menit |
| 5 | Kriteria & AHP | 45–60 menit |
| 6 | Seleksi & ranking | 45–60 menit |
| 7 | Laporan & PDF | 20–30 menit |
| 8 | Kelola pengguna | 20–30 menit |
| 9 | Keamanan & finalisasi | 30–45 menit |

**Tips:**
- Kirim Prompt 0 sekali di awal sesi, lalu lanjut ke prompt berikutnya tanpa mengulang konteks
- Jika berganti sesi/chat baru, kirim Prompt 0 lagi sebelum melanjutkan
- Uji setiap modul di browser sebelum melanjutkan ke prompt berikutnya
- Simpan file hasil generate sebelum meminta revisi
