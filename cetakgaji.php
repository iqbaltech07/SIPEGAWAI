<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : date('m');
$tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

$bulanNama = date('F', mktime(0, 0, 0, $bulan, 1));
$where = "WHERE MONTH(g.tanggal) = $bulan AND YEAR(g.tanggal) = $tahun";

$sql = "SELECT g.*, p.nama FROM tb_gaji g JOIN tb_pegawai p ON g.nip = p.nip $where ORDER BY g.tanggal";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Cetak Gaji Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h4 class="text-center mb-4">LAPORAN GAJI PEGAWAI<br>Periode: <?= $bulanNama . ' ' . $tahun ?></h4>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Total Gaji</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $totalSeluruh = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['tanggal']}</td>
                    <td>{$row['nip']}</td>
                    <td>{$row['nama']}</td>
                    <td>Rp " . number_format($row['total_gaji'], 0, ',', '.') . "</td>
                </tr>";
                    $totalSeluruh += $row['total_gaji'];
                    $no++;
                }
                ?>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total Keseluruhan</td>
                    <td>Rp <?= number_format($totalSeluruh, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-center no-print">
            <button onclick="window.print()" class="btn btn-primary">🖨 Cetak</button>
            <a href="viewgaji.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>

</html>