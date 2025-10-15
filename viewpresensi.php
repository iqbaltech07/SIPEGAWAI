<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

// Default periode = bulan berjalan
$tgl_awal  = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-t');

// Default tanggal untuk Generate Alpha = kemarin
$tanggal_alpha = isset($_POST['tanggal_alpha']) ? $_POST['tanggal_alpha'] : date('Y-m-d', strtotime('-1 day'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Presensi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<!-- Konten -->
<div class="container mt-5">
    <h2 class="mb-4">📅 Data Presensi Pegawai</h2>

    <!-- Filter Periode -->
    <form method="POST" class="mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label><b>Dari Tanggal</b></label>
                <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label><b>Sampai Tanggal</b></label>
                <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="form-control">
            </div>
            <div class="col-md-2 align-self-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <label><b>Generate Alpha</b></label>
                <input type="date" name="tanggal_alpha" value="<?= $tanggal_alpha ?>" class="form-control">
            </div>
            <div class="col-md-2 align-self-end">
                <a href="autoalpha.php?tanggal=<?= $tanggal_alpha ?>" 
                   class="btn btn-danger w-100"
                   onclick="return confirm('Generate Alpha untuk tanggal <?= $tanggal_alpha ?>?')">
                   Generate Alpha
                </a>
            </div>
        </div>
    </form>

    <!-- Tabel Presensi -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = mysqli_query($conn, "SELECT pr.nip, pg.nama, pr.tanggal, pr.jam, pr.status
                                        FROM tbpresensi pr
                                        JOIN tbpegawai pg ON pr.nip = pg.nip
                                        WHERE pr.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
                                        ORDER BY pr.tanggal ASC, pr.nip ASC");

            if (mysqli_num_rows($sql) > 0) {
                while ($row = mysqli_fetch_assoc($sql)) {
                    // badge status biar lebih enak dibaca
                    $badge = "<span class='badge bg-secondary'>{$row['status']}</span>";
                    if ($row['status'] == 'Hadir') $badge = "<span class='badge bg-success'>Hadir</span>";
                    if ($row['status'] == 'Izin')  $badge = "<span class='badge bg-warning text-dark'>Izin</span>";
                    if ($row['status'] == 'Sakit') $badge = "<span class='badge bg-info text-dark'>Sakit</span>";
                    if ($row['status'] == 'Alpha') $badge = "<span class='badge bg-danger'>Alpha</span>";

                    echo "<tr>
                            <td>{$row['nip']}</td>
                            <td>{$row['nama']}</td>
                            <td>{$row['tanggal']}</td>
                            <td>{$row['jam']}</td>
                            <td>$badge</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>Belum ada presensi antara $tgl_awal s/d $tgl_akhir</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
