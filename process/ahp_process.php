<?php
require_once '../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['matriks'])) {
    // Validasi CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Invalid CSRF Token!";
        header("Location: ../pages/ahp/matriks.php");
        exit();
    }

    $input_matriks = $_POST['matriks'];
    
    // Fungsi konversi string pecahan ("1/3") ke float
    function stringToFloat($str) {
        if (strpos($str, '/') !== false) {
            $parts = explode('/', $str);
            if(count($parts) == 2 && $parts[1] != 0) {
                return floatval($parts[0]) / floatval($parts[1]);
            }
        }
        return floatval($str);
    }

    try {
        $pdo->beginTransaction();

        // 1. Simpan ke db (Hapus lama, Insert baru)
        $pdo->exec("DELETE FROM tb_matriks_ahp");
        
        $matriks = []; // untuk perhitungan
        $stmt_insert = $pdo->prepare("INSERT INTO tb_matriks_ahp (id_kriteria_baris, id_kriteria_kolom, nilai) VALUES (?, ?, ?)");

        $kriteria_ids = array_keys($input_matriks);
        $n = count($kriteria_ids);

        foreach ($kriteria_ids as $id_baris) {
            foreach ($kriteria_ids as $id_kolom) {
                if ($id_baris == $id_kolom) {
                    $nilai = 1;
                } elseif (isset($input_matriks[$id_baris][$id_kolom])) {
                    // Segitiga Atas
                    $nilai = stringToFloat($input_matriks[$id_baris][$id_kolom]);
                } else {
                    // Segitiga Bawah
                    $nilai_atas = stringToFloat($input_matriks[$id_kolom][$id_baris]);
                    $nilai = 1 / $nilai_atas;
                }
                
                $matriks[$id_baris][$id_kolom] = $nilai;
                $stmt_insert->execute([$id_baris, $id_kolom, $nilai]);
            }
        }

        // 2. Perhitungan Normalisasi Matriks
        $jumlah_kolom = [];
        foreach ($kriteria_ids as $id_kolom) {
            $jumlah_kolom[$id_kolom] = 0;
            foreach ($kriteria_ids as $id_baris) {
                $jumlah_kolom[$id_kolom] += $matriks[$id_baris][$id_kolom];
            }
        }

        $matriks_normal = [];
        $bobot_prioritas = []; // (Priority Vector)

        foreach ($kriteria_ids as $id_baris) {
            $jumlah_baris_normal = 0;
            foreach ($kriteria_ids as $id_kolom) {
                $matriks_normal[$id_baris][$id_kolom] = $matriks[$id_baris][$id_kolom] / $jumlah_kolom[$id_kolom];
                $jumlah_baris_normal += $matriks_normal[$id_baris][$id_kolom];
            }
            $bobot_prioritas[$id_baris] = $jumlah_baris_normal / $n;
        }

        // 3. Simpan Bobot
        $pdo->exec("DELETE FROM tb_bobot");
        $stmt_bobot = $pdo->prepare("INSERT INTO tb_bobot (id_kriteria, bobot) VALUES (?, ?)");
        foreach ($bobot_prioritas as $id_kriteria => $bobot) {
            $stmt_bobot->execute([$id_kriteria, $bobot]);
        }

        // 4. Hitung Konsistensi (CR)
        // Weighted Sum Vector (WSV)
        $wsv = [];
        foreach ($kriteria_ids as $id_baris) {
            $wsv[$id_baris] = 0;
            foreach ($kriteria_ids as $id_kolom) {
                $wsv[$id_baris] += $matriks[$id_baris][$id_kolom] * $bobot_prioritas[$id_kolom];
            }
        }

        // Hitung nilai eigen (λ = WSV / Bobot)
        $lambda_max = 0;
        foreach ($kriteria_ids as $id_baris) {
            $lambda_max += $wsv[$id_baris] / $bobot_prioritas[$id_baris];
        }
        $lambda_max = $lambda_max / $n;

        // Hitung CI
        $ci = ($lambda_max - $n) / ($n - 1);

        // RI table
        $ri_table = [1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45];
        $ri = isset($ri_table[$n]) ? $ri_table[$n] : 1.49; // Default if n>9

        // Hitung CR
        $cr = ($ri > 0) ? ($ci / $ri) : 0;
        $status = ($cr <= 0.1) ? 'KONSISTEN' : 'TIDAK KONSISTEN';

        // Simpan Konsistensi
        $stmt_konsistensi = $pdo->prepare("INSERT INTO tb_konsistensi (lambda_max, ci, cr, status) VALUES (?, ?, ?, ?)");
        $stmt_konsistensi->execute([$lambda_max, $ci, $cr, $status]);

        $pdo->commit();
        
        $_SESSION['success_ahp'] = "Matriks berhasil disimpan dan perhitungan AHP selesai.";
        header("Location: ../pages/ahp/normalisasi.php");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
        header("Location: ../pages/ahp/matriks.php");
        exit();
    }
} else {
    header("Location: ../pages/ahp/matriks.php");
    exit();
}
?>
