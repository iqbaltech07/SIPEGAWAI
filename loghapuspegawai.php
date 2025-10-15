<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM log_hapus ORDER BY waktu_hapus DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log Penghapusan Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="mb-4">Log Penghapusan Pegawai</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Golongan</th>
                    <th>Pendidikan</th>
                    <th>Dihapus Oleh</th>
                    <th>Waktu Hapus</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($query) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $row['nip'] ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= $row['gol'] ?></td>
                        <td><?= $row['pendidikan'] ?></td>
                        <td><?= htmlspecialchars($row['dihapus_oleh']) ?></td>
                        <td><?= $row['waktu_hapus'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Belum ada data penghapusan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
