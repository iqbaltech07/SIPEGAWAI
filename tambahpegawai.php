<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

function generateNIP($conn)
{
    $query = mysqli_query($conn, "SELECT MAX(nip) AS max_nip FROM tbpegawai WHERE nip LIKE 'P%'");
    $data = mysqli_fetch_assoc($query);
    $lastNip = $data['max_nip'];

    if ($lastNip) {
        $number = (int)substr($lastNip, 1);
        $newNumber = $number + 1;
        return 'P' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    } else {
        return 'P001';
    }
}

$sukses = false;
$nip_auto = generateNIP($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama']);
    $tgllahir   = $_POST['tgllahir']; // tanggal lahir dari input
    $gol        = $_POST['gol'];
    $pendidikan = $_POST['pendidikan'];
    $nip        = generateNIP($conn);
    $user       = $_SESSION['username'];
    $waktu      = date('Y-m-d H:i:s');

    if ($nama == '' || $tgllahir == '' || $gol == '' || $pendidikan == '') {
        $error = "Semua kolom harus diisi.";
    } else {
        // generate password default dari tgl lahir
        $password = date("dmY", strtotime($tgllahir)); // ex: 24091990
        $hashed   = password_hash($password, PASSWORD_DEFAULT);

        // simpan ke kolom password
        $insert = mysqli_query($conn, "INSERT INTO tbpegawai (nip, nama, tgllahir, gol, pendidikan, pass) 
                     VALUES ('$nip', '$nama', '$tgllahir', '$gol', '$pendidikan', '$hashed')");
        if ($insert) {
            // Simpan ke log_tambah
            mysqli_query($conn, "
                INSERT INTO log_tambah (nip, nama, ditambahkan_oleh, waktu_tambah)
                VALUES ('$nip', '$nama', '$user', '$waktu')
            ");
            $sukses = true;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4">Tambah Pegawai</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label>NIP (Otomatis)</label>
                <input type="text" class="form-control" value="<?= $nip_auto ?>" disabled>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tgllahir" class="form-control" required>
                <div class="form-text">Format password awal: ddmmyyyy dari tanggal lahir</div>
            </div>
            <div class="mb-3">
                <label>Golongan</label>
                <select name="gol" class="form-control" required>
                    <option value="">-- Pilih Golongan --</option>
                    <?php
                    $golongan = mysqli_query($conn, "SELECT * FROM tbgol ORDER BY gol");
                    while ($g = mysqli_fetch_assoc($golongan)) {
                        echo "<option value='{$g['gol']}'>{$g['keterangan']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Pendidikan</label>
                <select name="pendidikan" class="form-control" required>
                    <option value="">-- Pilih Pendidikan --</option>
                    <?php
                    $pendidikan = mysqli_query($conn, "SELECT * FROM tbpendidikan ORDER BY pendidikan");
                    while ($p = mysqli_fetch_assoc($pendidikan)) {
                        echo "<option value='{$p['pendidikan']}'>{$p['keterangan']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="viewpegawai.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <?php if ($sukses): ?>
        <script>
            Swal.fire({
                title: 'Sukses!',
                text: 'Data pegawai berhasil ditambahkan!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'viewpegawai.php';
                }
            });
        </script>
    <?php endif; ?>

</body>

</html>