<?php
// Debugging
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['nip']) || $_SESSION['role'] !== 'pegawai') {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$nip = $_SESSION['nip'];

// Ambil data pegawai + golongan + pendidikan
$query = "
    SELECT p.nip, p.nama, p.tgllahir, g.keterangan AS golongan, pd.keterangan AS pendidikan
    FROM tbpegawai p
    JOIN tbgol g ON p.gol = g.gol
    JOIN tbpendidikan pd ON p.pendidikan = pd.pendidikan
    WHERE p.nip = '$nip'
";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Data pegawai tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);

// Format tanggal lahir
$tglFormatted = "-";
if (!empty($data['tgllahir']) && $data['tgllahir'] != '0000-00-00') {
    $tglFormatted = date("d-m-Y", strtotime($data['tgllahir']));
}

// Cek QR Code
$qrFile = "qrcode/" . $data['nip'] . ".png";
$qrLink = file_exists($qrFile) ? $qrFile : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebarpegawai.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4">Profil Saya</h3>
        <table class="table table-bordered w-50">
            <tr>
                <th style="width: 200px;">NIP</th>
                <td><?= $data['nip'] ?></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td><?= $data['nama'] ?></td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td><?= $tglFormatted ?></td>
            </tr>
            <tr>
                <th>Golongan</th>
                <td><?= $data['golongan'] ?></td>
            </tr>
            <tr>
                <th>Pendidikan</th>
                <td><?= $data['pendidikan'] ?></td>
            </tr>
            <tr>
                <th>QR Code</th>
                <td>
                    <?php if ($qrLink): ?>
                        <a href="<?= $qrLink ?>" download class="btn btn-success btn-sm">Download QR Code</a>
                        <br><img src="<?= $qrLink ?>" alt="QR Code" width="120" class="mt-2">
                    <?php else: ?>
                        <span class="badge bg-danger">Belum tersedia</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
