<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Pendidikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar.php'; ?>


    <!-- Konten -->
    <div class="container mt-5">
        <h2 class="mb-4">Data Pendidikan</h2>

        <div class="mb-3 d-flex justify-content-between">
            <a href="tambahpegawai.php" class="btn btn-success">+ Tambah Pendidikan</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Pendidikan</th>
                    <th>Keterangan</th>
                    <th>Tunjungan Pendidikan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
            SELECT * FROM tb_pendidikan";

                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                <td>{$row['pendidikan']}</td>
                <td>{$row['keterangan']}</td>
                <td>{$row['tunjangan_pendidikan']}</td>
                <td>
                    <a href='editpegawai.php?nip={$row['pendidikan']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='hapuspegawai.php?nip={$row['pendidikan']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a>
                </td>
            </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>