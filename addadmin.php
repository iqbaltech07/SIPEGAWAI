<?php
include 'koneksi.php';

$username = 'hrd';
$password = 'hrd123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO tbadmin (username, password) VALUES ('$username', '$hashed')");

echo "akun hrd berhasil ditambahkan.";
