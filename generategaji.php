<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

$bulan = isset($_POST['bulan']) ? $_POST['bulan'] : '';
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : '';

// Validasi input
if (!$bulan || !$tahun) {
    echo "<script>alert('Bulan dan tahun harus dipilih.'); history.back();</script>";
    exit;
}

// Ambil daftar pegawai yang BELUM digaji di bulan & tahun yang dipilih
$queryPegawai = "
    SELECT p.nip, g.gajipokok, d.tunjangan_pendidikan
    FROM tb_pegawai p
    JOIN tb_gol g ON p.gol = g.gol
    JOIN tb_pendidikan d ON p.pendidikan = d.pendidikan
    WHERE p.nip NOT IN (
        SELECT nip FROM tb_gaji WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'
    )
";
$result = mysqli_query($conn, $queryPegawai);

// Jika semua pegawai sudah digaji
if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Semua pegawai sudah digaji untuk periode ini.'); window.location='viewgaji.php';</script>";
    exit;
}

// Proses generate gaji
$tanggalSekarang = date("$tahun-$bulan-01");
$sukses = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $nip = $row['nip'];
    $gajiPokok = $row['gajipokok'];
    $tunjangan = $row['tunjangan_pendidikan'];
    $total = $gajiPokok + $tunjangan;

    // Insert ke tabel gaji
    $insert = "
        INSERT INTO tb_gaji (nip, tanggal, total_gaji)
        VALUES ('$nip', '$tanggalSekarang', '$total')
    ";
    if (mysqli_query($conn, $insert)) {
        $sukses++;
    }
}

// Notifikasi
if ($sukses > 0) {
    echo "<script>alert('Gaji berhasil digenerate untuk $sukses pegawai.'); window.location='viewgaji.php';</script>";
} else {
    echo "<script>alert('Gagal generate gaji.'); history.back();</script>";
}
?>
