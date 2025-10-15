<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

$query = mysqli_query($conn, "
    SELECT * FROM log_tambah 
    ORDER BY waktu_tambah DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Log Penambahan Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4">Log Penambahan Data Pegawai</h3>

        <a href="viewpegawai.php" class="btn btn-secondary mb-3">← Kembali ke Data Pegawai</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Waktu Penambahan</th>
                        <th>NIP</th>
                        <th>Nama Pegawai</th>
                        <th>Ditambahkan Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?= $row['waktu_tambah'] ?></td>
                                <td><?= htmlspecialchars($row['nip']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['ditambahkan_oleh']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data penambahan pegawai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>