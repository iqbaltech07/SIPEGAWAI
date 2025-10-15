<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';

// Ambil NIP dari URL
if (!isset($_GET['nip'])) {
    echo "NIP tidak ditemukan!";
    exit;
}

$nip = $_GET['nip'];

// Ambil data pegawai
$query = mysqli_query($conn, "SELECT * FROM tbpegawai WHERE nip = '$nip'");
$data = mysqli_fetch_assoc($query);

// Ambil data golongan & pendidikan buat select option
$golongan   = mysqli_query($conn, "SELECT * FROM tbgol");
$pendidikan = mysqli_query($conn, "SELECT * FROM tbpendidikan");

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content p-4" style="flex-grow:1; background-color:#f8f9fa;">
    <h3>Edit Data Pegawai</h3>
    <form action="updatepegawai.php" method="POST">
        <input type="hidden" name="nip" value="<?= $data['nip'] ?>">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" 
                   value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgllahir" class="form-control" 
                   value="<?= $data['tgllahir'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Golongan</label>
            <select name="gol" class="form-select" required>
                <?php while ($g = mysqli_fetch_assoc($golongan)) : ?>
                    <option value="<?= $g['gol'] ?>" 
                        <?= $g['gol'] == $data['gol'] ? 'selected' : '' ?>>
                        <?= $g['keterangan'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Pendidikan</label>
            <select name="pendidikan" class="form-select" required>
                <?php while ($p = mysqli_fetch_assoc($pendidikan)) : ?>
                    <option value="<?= $p['pendidikan'] ?>" 
                        <?= $p['pendidikan'] == $data['pendidikan'] ? 'selected' : '' ?>>
                        <?= $p['keterangan'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="viewpegawai.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
