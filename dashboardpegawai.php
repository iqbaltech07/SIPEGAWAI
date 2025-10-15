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

// Ambil data singkat pegawai
$query = "
    SELECT p.nip, p.nama, g.keterangan AS golongan, pd.keterangan AS pendidikan
    FROM tbpegawai p
    JOIN tbgol g ON p.gol = g.gol
    JOIN tbpendidikan pd ON p.pendidikan = pd.pendidikan
    WHERE p.nip = '$nip'
";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebarpegawai.php'; ?>

    <div>
        <h3 class="mb-4">Dashboard Pegawai</h3>
        <div class="card p-3 mb-4 shadow-sm w-50">
            <h5>Selamat datang, <?= $data['nama'] ?> 👋</h5>
            <p class="mb-1">NIP: <strong><?= $data['nip'] ?></strong></p>
            <p class="mb-1">Golongan: <?= $data['golongan'] ?></p>
            <p class="mb-1">Pendidikan: <?= $data['pendidikan'] ?></p>
        </div>

        
    </div>
</body>
</html>
