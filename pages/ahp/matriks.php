<?php
require_once '../../includes/auth.php';
checkRole(['superadmin', 'admin']);
require_once '../../config/db.php';

// Ambil kriteria
$stmt = $pdo->query("SELECT * FROM tb_kriteria ORDER BY id_kriteria ASC");
$kriteria = $stmt->fetchAll();
$n = count($kriteria);

// Ambil matriks sebelumnya jika ada
$stmt = $pdo->query("SELECT * FROM tb_matriks_ahp");
$matriks_lama = [];
while ($row = $stmt->fetch()) {
    $matriks_lama[$row['id_kriteria_baris']][$row['id_kriteria_kolom']] = $row['nilai'];
}

// Opsi skala Saaty
$skala = [
    '1' => '1 - Sama Penting',
    '2' => '2 - Mendekati Sedikit Lebih Penting',
    '3' => '3 - Sedikit Lebih Penting',
    '4' => '4 - Mendekati Lebih Penting',
    '5' => '5 - Lebih Penting',
    '6' => '6 - Mendekati Sangat Penting',
    '7' => '7 - Sangat Penting',
    '8' => '8 - Mendekati Mutlak Penting',
    '9' => '9 - Mutlak Penting',
    '1/2' => '1/2 - Mendekati Sedikit Kurang Penting',
    '1/3' => '1/3 - Sedikit Kurang Penting',
    '1/4' => '1/4 - Mendekati Kurang Penting',
    '1/5' => '1/5 - Kurang Penting',
    '1/6' => '1/6 - Mendekati Sangat Kurang Penting',
    '1/7' => '1/7 - Sangat Kurang Penting',
    '1/8' => '1/8 - Mendekati Mutlak Kurang Penting',
    '1/9' => '1/9 - Mutlak Kurang Penting'
];

function formatNilai($nilai) {
    if ($nilai == 1) return '1';
    if ($nilai > 1 && $nilai <= 9) return strval(round($nilai));
    if ($nilai < 1 && $nilai > 0) {
        $bawah = round(1 / $nilai);
        return "1/" . $bawah;
    }
    return '1';
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Matriks Perbandingan Berpasangan</h2>
</div>

<div class="alert alert-info">
    Silakan isi nilai perbandingan antara dua kriteria. Anda hanya perlu mengisi nilai segitiga atas (bagian kanan atas). Segitiga bawah akan terisi secara otomatis sebagai kebalikannya.
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="../../process/ahp_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle" id="matriksTable">
                    <thead class="table-light">
                        <tr>
                            <th>Kriteria</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th><?= htmlspecialchars($k['kode']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        for ($i = 0; $i < $n; $i++): 
                            $baris = $kriteria[$i];
                        ?>
                            <tr>
                                <th class="table-light text-start"><?= htmlspecialchars($baris['kode']) ?> - <?= htmlspecialchars($baris['nama_kriteria']) ?></th>
                                <?php 
                                for ($j = 0; $j < $n; $j++): 
                                    $kolom = $kriteria[$j];
                                    
                                    // Nilai default
                                    $val = 1;
                                    if (isset($matriks_lama[$baris['id_kriteria']][$kolom['id_kriteria']])) {
                                        $val = $matriks_lama[$baris['id_kriteria']][$kolom['id_kriteria']];
                                    }
                                    $str_val = formatNilai($val);

                                    if ($i == $j): 
                                        // Diagonal
                                ?>
                                        <td class="bg-light">
                                            <input type="hidden" name="matriks[<?= $baris['id_kriteria'] ?>][<?= $kolom['id_kriteria'] ?>]" value="1">
                                            <b>1</b>
                                        </td>
                                <?php 
                                    elseif ($i < $j): 
                                        // Segitiga Atas (Input)
                                ?>
                                        <td>
                                            <select name="matriks[<?= $baris['id_kriteria'] ?>][<?= $kolom['id_kriteria'] ?>]" class="form-select select-atas" data-baris="<?= $i ?>" data-kolom="<?= $j ?>">
                                                <?php foreach ($skala as $k_skala => $v_skala): ?>
                                                    <option value="<?= $k_skala ?>" <?= ($str_val === (string)$k_skala) ? 'selected' : '' ?>><?= $v_skala ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                <?php 
                                    else: 
                                        // Segitiga Bawah (Otomatis)
                                        $val_bawah = "1 / " . formatNilai(1/$val);
                                        // jika nilai atas pecahan
                                        if($val > 1) {
                                            $val_bawah = "1/" . formatNilai($val);
                                        } else {
                                            $val_bawah = formatNilai(1/$val);
                                        }
                                ?>
                                        <td class="bg-light text-muted" id="bawah_<?= $i ?>_<?= $j ?>">
                                            <?= $val_bawah ?>
                                        </td>
                                <?php 
                                    endif; 
                                endfor; 
                                ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-calculator"></i> Simpan & Hitung AHP</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('.select-atas').on('change', function() {
        let baris = $(this).data('baris');
        let kolom = $(this).data('kolom');
        let val = $(this).val();
        
        let inverse = '';
        if (val === '1') {
            inverse = '1';
        } else if (val.includes('/')) {
            inverse = val.split('/')[1];
        } else {
            inverse = '1/' + val;
        }
        
        $('#bawah_' + kolom + '_' + baris).text(inverse);
    });
});
</script>
