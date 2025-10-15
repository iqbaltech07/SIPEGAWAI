<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';


// Ambil data log berdasarkan NIP
$query = mysqli_query($conn, "
    SELECT * FROM log_pegawai 
    ORDER BY waktu_ubah DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log Perubahan Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="mb-4">Log Perubahan Data Pegawai</h3>

    <a href="viewpegawai.php" class="btn btn-secondary mb-3">← Kembali ke Data Pegawai</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Waktu Perubahan</th>
                    <th>Nama Awal</th>
                    <th>Nama Baru</th>
                    <th>Golongan Awal</th>
                    <th>Golongan Baru</th>
                    <th>Pendidikan Awal</th>
                    <th>Pendidikan Baru</th>
                    <th>Diubah Oleh</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $row['waktu_ubah'] ?></td>
                            <td><?= htmlspecialchars($row['nama_awal']) ?></td>
                            <td><?= htmlspecialchars($row['nama_baru']) ?></td>
                            <td><?= $row['gol_awal'] ?></td>
                            <td><?= $row['gol_baru'] ?></td>
                            <td><?= $row['pendidikan_awal'] ?></td>
                            <td><?= $row['pendidikan_baru'] ?></td>
                            <td><?= htmlspecialchars($row['diubah_oleh']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Belum ada riwayat perubahan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
