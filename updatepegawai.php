<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi.php';

$nip        = $_POST['nip'];
$nama       = $_POST['nama'];
$tgllahir   = $_POST['tgllahir'];
$gol        = $_POST['gol'];
$pendidikan = $_POST['pendidikan'];

if (empty($nip) || empty($nama) || empty($tgllahir) || empty($gol) || empty($pendidikan)) {
    echo "<script>alert('Semua field wajib diisi!'); history.go(-1);</script>";
    exit;
}

// Ambil data lama dulu
$lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbpegawai WHERE nip = '$nip'"));

// Jika tanggal lahir berubah → generate ulang password default
if ($lama['tgllahir'] !== $tgllahir) {
    $password = date("dmY", strtotime($tgllahir)); // default ddmmyyyy
    $hashed   = password_hash($password, PASSWORD_DEFAULT);

    $query = "
        UPDATE tbpegawai 
        SET nama = '$nama', tgllahir = '$tgllahir', gol = '$gol', pendidikan = '$pendidikan', pass = '$hashed'
        WHERE nip = '$nip'
    ";
} else {
    $query = "
        UPDATE tbpegawai 
        SET nama = '$nama', tgllahir = '$tgllahir', gol = '$gol', pendidikan = '$pendidikan'
        WHERE nip = '$nip'
    ";
}

// Eksekusi update
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil diupdate'); window.location='viewpegawai.php';</script>";
} else {
    echo "<script>alert('Gagal mengupdate data: " . mysqli_error($conn) . "'); history.go(-1);</script>";
    exit;
}

// Simpan ke log perubahan
$log_query = "
    INSERT INTO log_pegawai 
    (nip, nama_awal, gol_awal, pendidikan_awal, tgllahir_awal, nama_baru, gol_baru, pendidikan_baru, tgllahir_baru, diubah_oleh, waktu_ubah)
    VALUES (
        '$nip',
        '".mysqli_real_escape_string($conn, $lama['nama'])."',
        '".$lama['gol']."',
        '".$lama['pendidikan']."',
        '".$lama['tgllahir']."',
        '".mysqli_real_escape_string($conn, $nama)."',
        '".$gol."',
        '".$pendidikan."',
        '".$tgllahir."',
        '".$_SESSION['username']."',
        NOW()
    )
";
mysqli_query($conn, $log_query);
?>
