<?php
session_start();

// Debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';
include 'phpqrcode/qrlib.php'; // untuk generate QR kalau belum ada

// Fungsi generate QRCode
function generateQRCode($nip)
{
    $qrDir = "qrcode/";
    if (!file_exists($qrDir)) {
        mkdir($qrDir, 0777, true);
    }
    $qrFile = $qrDir . $nip . ".png";
    if (!file_exists($qrFile)) {
        QRcode::png($nip, $qrFile, QR_ECLEVEL_L, 5);
    }
    return $qrFile;
}

// Generate QR dari GET (jika diminta)
if (isset($_GET['generateqr'])) {
    $nip = $_GET['generateqr'];
    $file = generateQRCode($nip);
    header("Location: viewpegawai.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="container mt-5">
        <h2 class="mb-4">👥 Data Pegawai</h2>

        <div class="mb-3 d-flex justify-content-between">
            <a href="tambahpegawai.php" class="btn btn-success">+ Tambah Pegawai</a>
            <a href="cetakpegawai.php" target="_blank" class="btn btn-secondary">🖨 Cetak Data Pegawai</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>Golongan</th>
                        <th>Pendidikan</th>
                        <th>QR Code</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "
            SELECT p.nip, p.nama, p.tgllahir, g.keterangan AS keterangangol, d.keterangan AS keteranganpend
            FROM tbpegawai p
            JOIN tbgol g ON p.gol = g.gol
            JOIN tbpendidikan d ON p.pendidikan = d.pendidikan
            ORDER BY p.nip";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // QR Code link
                            $qrPath = "qrcode/" . $row['nip'] . ".png";
                            if (file_exists($qrPath)) {
                                $qrStatus = "<a href='$qrPath' target='_blank'>🔗 Lihat QR</a>";
                            } else {
                                $qrStatus = "<a href='viewpegawai.php?generateqr={$row['nip']}' class='btn btn-sm btn-primary'>Generate QR</a>";
                            }

                            // Format tanggal lahir
                            $tgl = $row['tgllahir'] ?? null;
                            if ($tgl && $tgl != '0000-00-00') {
                                $tglFormatted = date('d-m-Y', strtotime($tgl));
                            } else {
                                $tglFormatted = "-";
                            }

                            echo "<tr>
                        <td>{$row['nip']}</td>
                        <td>{$row['nama']}</td>
                        <td>{$tglFormatted}</td>
                        <td>{$row['keterangangol']}</td>
                        <td>{$row['keteranganpend']}</td>
                        <td>$qrStatus</td>
                        <td>
                            <a href='editpegawai.php?nip={$row['nip']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='hapuspegawai.php?nip={$row['nip']}' class='btn btn-danger btn-sm'
                               onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a>
                        </td>
                    </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Belum ada data pegawai</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>