<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip = $_POST['nip'];
    $tanggal = $_POST['tanggal'];
    $totalgaji = $_POST['totalgaji'];

    // Cek apakah pegawai sudah digaji bulan ini
    $cek = mysqli_query($conn, "
        SELECT * FROM tbgaji 
        WHERE nip = '$nip' 
        AND MONTH(tanggal) = MONTH('$tanggal') 
        AND YEAR(tanggal) = YEAR('$tanggal')
    ");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Pegawai ini sudah digaji pada bulan ini!');</script>";
    } else {
        $insert = mysqli_query($conn, "
            INSERT INTO tbgaji (nip, tanggal, totalgaji)
            VALUES ('$nip', '$tanggal', '$totalgaji')
        ");
        if ($insert) {
            echo "<script>alert('Gaji berhasil ditambahkan'); window.location='viewgaji.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan data');</script>";
        }
    }
}

// Ambil pegawai yang belum digaji bulan ini
$today = date('Y-m-d');
$bulan = date('m', strtotime($today));
$tahun = date('Y', strtotime($today));

$sql = "
    SELECT p.nip, p.nama, g.gajipokok, d.tunjangan_pendidikan
    FROM tbpegawai p
    JOIN tbgol g ON p.gol = g.gol
    JOIN tbpendidikan d ON p.pendidikan = d.pendidikan
    WHERE p.nip NOT IN (
        SELECT nip FROM tbgaji 
        WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'
    )
    ORDER BY p.nip
";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Gaji Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function updateTotal() {
            const select = document.getElementById('nip');
            const option = select.options[select.selectedIndex];
            const gaji = parseInt(option.getAttribute('data-gaji')) || 0;
            const tunjangan = parseInt(option.getAttribute('data-tunjangan')) || 0;
            document.getElementById('totalgaji').value = gaji + tunjangan;
        }
    </script>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <div class="container mt-5">
        <h3 class="mb-4">+ Tambah Gaji Pegawai</h3>
        <form action="" method="post">
            <div class="mb-3">
                <label for="nip" class="form-label">Pilih Pegawai</label>
                <select name="nip" id="nip" class="form-select" onchange="updateTotal()" required>
                    <option value="">-- Pilih --</option>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <option value="<?= $row['nip'] ?>"
                            data-gaji="<?= $row['gajipokok'] ?>"
                            data-tunjangan="<?= $row['tunjangan_pendidikan'] ?>">
                            <?= $row['nip'] . " - " . $row['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="mb-3">
                <label for="totalgaji" class="form-label">Total Gaji</label>
                <input type="text" name="totalgaji" id="totalgaji" class="form-control" readonly required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="viewgaji.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>