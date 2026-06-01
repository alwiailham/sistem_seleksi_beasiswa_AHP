<?php
require_once '../../includes/auth.php';
checkLogin();
require_once '../../config/db.php';
require_once '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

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

ob_start();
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
        th, td { border: 1px solid #000; padding: 6px; text-align: center; font-size: 11pt;}
        th { background-color: #f2f2f2; }
        .text-left { text-align: left; }
        .footer-ttd { width: 100%; margin-top: 50px; }
        .footer-ttd td { border: none; text-align: right; padding-right: 50px; }
        .rekomendasi { background-color: #d1e7dd; }
    </style>
</head>
<body>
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
                <th>Prodi</th>
                <th>R-K1</th>
                <th>R-K2</th>
                <th>R-K3</th>
                <th>R-K4</th>
                <th>R-K5</th>
                <th>Nilai Akhir</th>
                <th>Rekomendasi</th>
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
                <td><?= $row['rekomendasi'] == 1 ? 'Ya' : 'Tidak' ?></td>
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
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$filename = "laporan_seleksi_beasiswa_" . date('Ymd_His') . ".pdf";
$dompdf->stream($filename, ["Attachment" => true]);
exit();
?>
