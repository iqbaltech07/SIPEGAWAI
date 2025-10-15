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
    <title>Cetak Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        h3 {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <h3>Laporan Data Pegawai</h3>
        <hr>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Golongan</th>
                    <th>Pendidikan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
            SELECT 
                p.nip,
                p.nama,
                g.keterangan AS keterangangol,
                d.keterangan AS keteranganpend
            FROM tb_pegawai p
            JOIN tb_gol g ON p.gol = g.gol
            JOIN tb_pendidikan d ON p.pendidikan = d.pendidikan
            ORDER BY p.nip
        ";

                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                <td>{$row['nip']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['keterangangol']}</td>
                <td>{$row['keteranganpend']}</td>
            </tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="no-print text-end mt-4">
            <button onclick="window.print()" class="btn btn-primary">🖨 Print</button>
            <a href="view_pegawai.php" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

</body>

</html>