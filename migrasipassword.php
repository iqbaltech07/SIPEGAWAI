<?php
include 'koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pegawai = mysqli_query($conn, "SELECT nip, tgllahir FROM tbpegawai WHERE pass IS NULL OR pass = ''");
while ($row = mysqli_fetch_assoc($pegawai)) {
    $password = date("dmY", strtotime($row['tgllahir'])); // default ddmmyyyy
    $hashed   = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE tbpegawai SET pass='$hashed' WHERE nip='{$row['nip']}'");
}

echo "Migrasi password selesai!";
