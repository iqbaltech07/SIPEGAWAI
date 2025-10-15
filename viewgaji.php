<?php
// viewgaji.php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function updateGaji() {
            const select = document.getElementById('nip');
            const option = select.options[select.selectedIndex];
            const gajipokok = parseInt(option.getAttribute('data-gaji')) || 0;
            const tunjangan = parseInt(option.getAttribute('data-tunjangan')) || 0;
            const total = gajipokok + tunjangan;
            document.getElementById('totalgaji').value = total;
        }
    </script>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="container mt-5">
        <h3 class="mb-4">💰 Data Gaji Pegawai</h3>
        <div class="d-flex justify-content-between mb-3">
            <a href="tambahgaji.php" class="btn btn-success">+ Tambah Gaji</a>
            <form class="d-flex" method="get" action="">
                <select name="bulan" class="form-select me-2" required>
                    <option value="">Bulan</option>
                    <?php
                    for ($i = 1; $i <= 12; $i++) {
                        $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $i) ? 'selected' : '';
                        echo "<option value='$i' $selected>" . date('F', mktime(0, 0, 0, $i, 1)) . "</option>";
                    }
                    ?>
                </select>
                <select name="tahun" class="form-select me-2" required>
                    <option value="">Tahun</option>
                    <?php
                    $currentYear = date('Y');
                    for ($y = $currentYear; $y >= $currentYear - 5; $y--) {
                        $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $y) ? 'selected' : '';
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="cetakgaji.php?bulan=<?= isset($_GET['bulan']) ? $_GET['bulan'] : '' ?>&tahun=<?= isset($_GET['tahun']) ? $_GET['tahun'] : '' ?>" target="_blank" class="btn btn-secondary ms-2">Cetak</a>
            </form>
        </div>
        <!-- Form Generate Gaji -->
        <form class="row row-cols-lg-auto g-3 align-items-center mb-4" method="POST" action="generategaji.php">
            <div class="col-12">
                <label for="bulan" class="form-label">Bulan</label>
                <select name="bulan" id="bulan" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    <?php
                    $bulanList = [
                        '01' => 'Januari',
                        '02' => 'Februari',
                        '03' => 'Maret',
                        '04' => 'April',
                        '05' => 'Mei',
                        '06' => 'Juni',
                        '07' => 'Juli',
                        '08' => 'Agustus',
                        '09' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember'
                    ];
                    foreach ($bulanList as $val => $nama) {
                        echo "<option value=\"$val\">$nama</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-12">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select" required>
                    <?php
                    $tahunNow = date('Y');
                    for ($i = $tahunNow - 1; $i <= $tahunNow + 1; $i++) {
                        echo "<option value=\"$i\">$i</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">⚙ Generate Gaji</button>
            </div>
        </form>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Total Gaji</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $where = "";
                if (isset($_GET['bulan']) && isset($_GET['tahun'])) {
                    $bulan = intval($_GET['bulan']);
                    $tahun = intval($_GET['tahun']);
                    $where = "WHERE MONTH(g.tanggal) = $bulan AND YEAR(g.tanggal) = $tahun";
                }

                $sql = "SELECT g.*, p.nama FROM tbgaji g JOIN tbpegawai p ON g.nip = p.nip $where ORDER BY g.tanggal DESC";
                $result = mysqli_query($conn, $sql);
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                <td>{$no}</td>
                <td>{$row['tanggal']}</td>
                <td>{$row['nip']}</td>
                <td>{$row['nama']}</td>
                <td>Rp " . number_format($row['totalgaji'], 0, ',', '.') . "</td>
                <td>
                    <a href='slipgaji.php?idgaji={$row['idgaji']}' target='_blank' class='btn btn-primary btn-sm'>📄 Slip</a>
                </td>
            </tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>