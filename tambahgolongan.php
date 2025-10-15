<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gol = trim($_POST['gol']);
    $keterangan = trim($_POST['keterangan']);
    $gajipokok = trim($_POST['gajipokok']);

    if ($gol == '' || $keterangan == '' || $gajipokok == '') {
        $error = "Semua kolom harus diisi.";
    } else {
        $insert = mysqli_query($conn, "
            INSERT INTO tb_gol (gol, keterangan, gajipokok)
            VALUES ('$gol', '$keterangan', '$gajipokok')
        ");
        if ($insert) {
            $sukses = true;
        } else {
            $error = "Gagal menyimpan data golongan.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Golongan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4">Tambah Golongan</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label>Golongan</label>
                <input type="text" name="gol" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <input type="text" name="keterangan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gajipokok" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="viewgolongan.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <?php if ($sukses): ?>
        <script>
            Swal.fire({
                title: 'Sukses!',
                text: 'Data golongan berhasil ditambahkan!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'viewgolongan.php'; 
                }
            });
        </script>
    <?php endif; ?>

</body>

</html>
