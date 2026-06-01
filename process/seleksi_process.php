<?php
require_once '../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Invalid CSRF Token!";
        header("Location: ../pages/seleksi/proses.php");
        exit();
    }

    try {
        $pdo->beginTransaction();

        // 1. Ambil data mahasiswa
        $stmt_mhs = $pdo->query("SELECT * FROM tb_mahasiswa");
        $mahasiswa = $stmt_mhs->fetchAll();

        if (count($mahasiswa) == 0) {
            $_SESSION['error'] = "Data mahasiswa kosong!";
            header("Location: ../pages/seleksi/proses.php");
            exit();
        }

        // 2. Ambil bobot
        $stmt_bobot = $pdo->query("SELECT b.bobot, k.kode, k.tipe FROM tb_bobot b JOIN tb_kriteria k ON b.id_kriteria = k.id_kriteria ORDER BY k.kode ASC");
        $bobot_data = $stmt_bobot->fetchAll();
        
        $bobot = [];
        $tipe = [];
        foreach ($bobot_data as $b) {
            $bobot[$b['kode']] = $b['bobot'];
            $tipe[$b['kode']] = $b['tipe'];
        }

        // 3. Cari Nilai MAX dan MIN untuk normalisasi
        $stmt_maxmin = $pdo->query("SELECT 
            MAX(k1_un) as max_k1,
            MIN(k2_pekerjaan) as min_k2,
            MIN(k3_penghasilan) as min_k3,
            MIN(k4_saudara) as min_k4,
            MIN(k5_listrik) as min_k5
        FROM tb_mahasiswa");
        $batas = $stmt_maxmin->fetch();

        // Bersihkan hasil seleksi lama
        $pdo->exec("DELETE FROM tb_hasil_seleksi");

        $hasil_seleksi = [];

        // 4. Hitung Normalisasi & Nilai Akhir
        foreach ($mahasiswa as $m) {
            // Normalisasi K1 (Benefit): Nilai / MAX
            $r_k1 = $batas['max_k1'] != 0 ? $m['k1_un'] / $batas['max_k1'] : 0;
            
            // Normalisasi K2-K5 (Cost): MIN / Nilai
            $r_k2 = $m['k2_pekerjaan'] != 0 ? $batas['min_k2'] / $m['k2_pekerjaan'] : 0;
            $r_k3 = $m['k3_penghasilan'] != 0 ? $batas['min_k3'] / $m['k3_penghasilan'] : 0;
            $r_k4 = $m['k4_saudara'] != 0 ? $batas['min_k4'] / $m['k4_saudara'] : 0;
            $r_k5 = $m['k5_listrik'] != 0 ? $batas['min_k5'] / $m['k5_listrik'] : 0;

            // Nilai Akhir (Vi)
            $nilai_akhir = ($bobot['K1'] * $r_k1) + 
                           ($bobot['K2'] * $r_k2) + 
                           ($bobot['K3'] * $r_k3) + 
                           ($bobot['K4'] * $r_k4) + 
                           ($bobot['K5'] * $r_k5);

            $hasil_seleksi[] = [
                'id_mhs' => $m['id_mhs'],
                'r_k1' => $r_k1,
                'r_k2' => $r_k2,
                'r_k3' => $r_k3,
                'r_k4' => $r_k4,
                'r_k5' => $r_k5,
                'nilai_akhir' => $nilai_akhir
            ];
        }

        // 5. Urutkan berdasarkan nilai akhir DESC (Ranking)
        usort($hasil_seleksi, function($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        // 6. Simpan ke database dengan Ranking dan Rekomendasi
        $stmt_insert = $pdo->prepare("INSERT INTO tb_hasil_seleksi 
            (id_mhs, r_k1, r_k2, r_k3, r_k4, r_k5, nilai_akhir, ranking, rekomendasi) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $ranking = 1;
        $standar_rekomendasi = 0.7; // Standar nilai untuk direkomendasikan

        foreach ($hasil_seleksi as $h) {
            $rekomendasi = ($h['nilai_akhir'] >= $standar_rekomendasi) ? 1 : 0;
            
            $stmt_insert->execute([
                $h['id_mhs'], $h['r_k1'], $h['r_k2'], $h['r_k3'], 
                $h['r_k4'], $h['r_k5'], $h['nilai_akhir'], $ranking, $rekomendasi
            ]);
            $ranking++;
        }

        $pdo->commit();
        $_SESSION['success_seleksi'] = "Proses seleksi berhasil dijalankan!";
        header("Location: ../pages/seleksi/hasil.php");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Terjadi kesalahan saat proses: " . $e->getMessage();
        header("Location: ../pages/seleksi/proses.php");
        exit();
    }
} else {
    header("Location: ../pages/seleksi/proses.php");
    exit();
}
?>
