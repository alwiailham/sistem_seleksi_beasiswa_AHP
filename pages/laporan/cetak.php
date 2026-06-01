<?php
require_once '../../includes/auth.php';
checkLogin();
require_once '../../config/db.php';

// Ambil hasil
$stmt = $pdo->query("
    SELECT h.*, m.nim, m.nama, m.prodi 
    FROM tb_hasil_seleksi h
    JOIN tb_mahasiswa m ON h.id_mhs = m.id_mhs
    ORDER BY h.ranking ASC
");
$hasil = $stmt->fetchAll();

if (count($hasil) == 0) {
    echo "Data hasil seleksi kosong!";
    exit();
}

$stmt_cr = $pdo->query("SELECT cr FROM tb_konsistensi ORDER BY id DESC LIMIT 1");
$cr = $stmt_cr->fetchColumn();

$tgl = date('d F Y', strtotime($hasil[0]['tgl_seleksi']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Seleksi Beasiswa</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #000; padding-bottom: 10px; }
        .header h2, .header h3 { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .text-left { text-align: left; }
        .footer-ttd { width: 100%; margin-top: 50px; }
        .footer-ttd td { border: none; text-align: right; padding-right: 50px; }
        .rekomendasi { background-color: #d1e7dd; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; padding: 10px; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 15px; font-size: 14px; cursor: pointer;">Cetak Laporan</button>
    </div>

    <div class="header">
        <h2>UNIVERSITAS PENDIDIKAN NUSANTARA</h2>
        <h3>LAPORAN HASIL SELEKSI PENERIMA BEASISWA</h3>
        <p>Tanggal Proses Seleksi: <?= $tgl ?></p>
    </div>

    <div>
        <p>Berdasarkan hasil perhitungan menggunakan metode <strong>Analytical Hierarchy Process (AHP)</strong> dengan tingkat konsistensi pembobotan (CR) sebesar <strong><?= number_format($cr, 4) ?></strong>, berikut adalah daftar rekomendasi penerima beasiswa:</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Program Studi</th>
                <th>R-K1</th>
                <th>R-K2</th>
                <th>R-K3</th>
                <th>R-K4</th>
                <th>R-K5</th>
                <th>Nilai Akhir</th>
                <th>Status Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hasil as $row): ?>
            <tr class="<?= $row['rekomendasi'] == 1 ? 'rekomendasi' : '' ?>">
                <td><?= $row['ranking'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td class="text-left"><?= $row['nama'] ?></td>
                <td><?= $row['prodi'] ?></td>
                <td><?= number_format($row['r_k1'], 4) ?></td>
                <td><?= number_format($row['r_k2'], 4) ?></td>
                <td><?= number_format($row['r_k3'], 4) ?></td>
                <td><?= number_format($row['r_k4'], 4) ?></td>
                <td><?= number_format($row['r_k5'], 4) ?></td>
                <td><strong><?= number_format($row['nilai_akhir'], 4) ?></strong></td>
                <td><?= $row['rekomendasi'] == 1 ? 'Direkomendasikan' : 'Tidak' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="footer-ttd">
        <tr>
            <td>
                Jakarta, <?= date('d F Y') ?><br><br><br><br><br>
                <strong>Ketua Panitia Seleksi Beasiswa</strong>
            </td>
        </tr>
    </table>
</body>
</html>
