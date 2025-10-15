<?php
// slipgaji.php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$idgaji = isset($_GET['idgaji']) ? intval($_GET['idgaji']) : 0;
$query = "SELECT 
        g.idgaji, g.nip, g.tanggal,
        p.nama, tbgol.gajipokok, tbpendidikan.tunjangan_pendidikan
    FROM tbgaji g
    JOIN tbpegawai p ON g.nip = p.nip
    JOIN tbgol ON p.gol = tbgol.gol
    JOIN tbpendidikan ON p.pendidikan = tbpendidikan.pendidikan
    WHERE g.idgaji = $idgaji";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data gaji tidak ditemukan.'); window.close();</script>";
    exit;
}

// Hitung total gaji
$data['totalgaji'] = $data['gajipokok'] + $data['tunjangan_pendidikan'];

// Ubah tanggal ke format Bulan Tahun
$bulan_tahun = date('F Y', strtotime($data['tanggal']));
$nama_bulan = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];
foreach ($nama_bulan as $en => $id) {
    $bulan_tahun = str_replace($en, $id, $bulan_tahun);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Slip Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        .slip-box {
            border: 1px solid #333;
            padding: 20px;
            max-width: 500px;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <div class="slip-box mt-5">
        <h5 class="text-center mb-4">SLIP GAJI PEGAWAI</h5>
        <p><strong>Penggajian Bulan:</strong> <?= $bulan_tahun ?></p>
        <table class="table table-borderless">
            <tr>
                <th width="40%">Tanggal</th>
                <td>: <?= $data['tanggal'] ?></td>
            </tr>
            <tr>
                <th>NIP</th>
                <td>: <?= $data['nip'] ?></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>: <?= $data['nama'] ?></td>
            </tr>
            <tr>
                <th>Gaji Pokok</th>
                <td>: Rp <?= number_format($data['gajipokok'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th>Tunjangan</th>
                <td>: Rp <?= number_format($data['tunjangan_pendidikan'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th>Total Gaji</th>
                <td>: <strong>Rp <?= number_format($data['totalgaji'], 0, ',', '.') ?></strong></td>
            </tr>
        </table>
        <p class="mt-4">Tanda Tangan: ____________________</p>
        <div class="text-center no-print mt-3">
            <button onclick="window.print()" class="btn btn-primary">🖨 Cetak</button>
            <a href="viewgaji.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>

</html>