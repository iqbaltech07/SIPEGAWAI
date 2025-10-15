<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';

// Ambil summary data
$jml_pegawai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbpegawai"))['total'];
$jml_golongan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbgol"))['total'];
$jml_pendidikan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tbpendidikan"))['total'];

// Data untuk grafik: jumlah pegawai per golongan
$data_golongan = [];
$result = mysqli_query($conn, "
    SELECT g.keterangan AS golongan, COUNT(p.nip) AS jumlah 
    FROM tbgol g 
    LEFT JOIN tbpegawai p ON p.gol = g.gol 
    GROUP BY g.keterangan
");

while ($row = mysqli_fetch_assoc($result)) {
    $data_golongan[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kepegawaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'sidebar.php'; ?>

<!-- Konten -->
<div class="container mt-5">
    <h3 class="mb-4">Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>

    <!-- Summary Box -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h5>Total Pegawai</h5>
                    <h2><?= $jml_pegawai ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h5>Total Golongan</h5>
                    <h2><?= $jml_golongan ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h5>Total Pendidikan</h5>
                    <h2><?= $jml_pendidikan ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pegawai per Golongan -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Grafik Pegawai per Golongan</h5>
            <canvas id="grafikGolongan"></canvas>
        </div>
    </div>
</div>

<!-- Script Chart -->
<script>
const ctx = document.getElementById('grafikGolongan').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($data_golongan, 'golongan')) ?>,
        datasets: [{
            label: 'Jumlah Pegawai',
            data: <?= json_encode(array_column($data_golongan, 'jumlah')) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>

</body>
</html>
