<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

//mengambil nip yang akan dihapus
if (!isset($_GET['nip'])) {
    echo "<script>alert('NIP tidak ditemukan!'); window.location='viewpegawai.php';</script>";
    exit;
}

$nip = $_GET['nip'];

// Ambil data sebelum dihapus
$cek = mysqli_query($conn, "SELECT * FROM tb_pegawai WHERE nip = '$nip'");
if (mysqli_num_rows($cek) === 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='viewpegawai.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($cek);
$nama = $data['nama'];
$gol = $data['gol'];
$pendidikan = $data['pendidikan'];
$user = $_SESSION['username'];
$waktu = date('Y-m-d H:i:s');

// Simpan log penghapusan
mysqli_query($conn, "
    INSERT INTO log_hapus (nip, nama, gol, pendidikan, dihapus_oleh, waktu_hapus)
    VALUES ('$nip', '$nama', '$gol', '$pendidikan', '$user', '$waktu')
");

// Hapus data pegawai
$hapus = mysqli_query($conn, "DELETE FROM tb_pegawai WHERE nip = '$nip'");

if ($hapus) {
    echo "<script>alert('Data pegawai berhasil dihapus!'); window.location='viewpegawai.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data.'); history.go(-1);</script>";
}
