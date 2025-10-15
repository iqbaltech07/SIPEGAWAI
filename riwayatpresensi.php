<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek session login
if (!isset($_SESSION['nip']) || $_SESSION['role'] !== 'pegawai') {
    echo "<script>alert('Session berakhir, silakan login ulang.'); window.location='login.php';</script>";
    exit;
}

include 'koneksi.php';

$nip = $_SESSION['nip'];

// Default periode = bulan berjalan
$tgl_awal  = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-t');

// Ambil data presensi pegawai
$query = "SELECT tanggal, jam, status 
          FROM tbpresensi 
          WHERE nip='$nip' AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
          ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'sidebarpegawai.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">📜 Riwayat Presensi</h2>

    <!-- Filter Periode -->
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
            <label><b>Dari Tanggal</b></label>
            <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label><b>Sampai Tanggal</b></label>
            <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="form-control">
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- Tabel Riwayat -->
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // Badge status
                $badge = "<span class='badge bg-secondary'>{$row['status']}</span>";
                if ($row['status'] == 'Hadir') $badge = "<span class='badge bg-success'>Hadir</span>";
                if ($row['status'] == 'Izin')  $badge = "<span class='badge bg-warning text-dark'>Izin</span>";
                if ($row['status'] == 'Sakit') $badge = "<span class='badge bg-info text-dark'>Sakit</span>";
                if ($row['status'] == 'Alpha') $badge = "<span class='badge bg-danger'>Alpha</span>";

                echo "<tr>
                        <td>{$row['tanggal']}</td>
                        <td>{$row['jam']}</td>
                        <td>$badge</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>Belum ada riwayat presensi antara $tgl_awal s/d $tgl_akhir</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
