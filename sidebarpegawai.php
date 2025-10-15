<?php
// Ambil nama pegawai dari session nip
if (isset($_SESSION['nip'])) {
    $nip_sidebar = $_SESSION['nip'];
    $result_sidebar = mysqli_query($conn, "
        SELECT nama FROM tbpegawai WHERE nip = '$nip_sidebar' LIMIT 1
    ");
    $row_sidebar = mysqli_fetch_assoc($result_sidebar);
    $namaPegawai = $row_sidebar ? $row_sidebar['nama'] : 'Pegawai';
} else {
    $namaPegawai = 'Pegawai';
}
?>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 220px; height: 100vh; position: fixed;">
    <a href="dashboardpegawai.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-5"><?php echo "Login sebagai <br>".$namaPegawai."" ?></span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboardpegawai.php" class="nav-link text-white">🏠 Dashboard</a>
        </li>
        <li>
            <a href="profilpegawai.php" class="nav-link text-white">👤 Profil Saya</a>
        </li>
        <li>
            <a href="formpengajuan.php" class="nav-link text-white">📝 Pengajuan Izin/Sakit</a>
        </li>

        <!-- 🔽 Dropdown Riwayat -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="riwayatDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                📜 Riwayat
            </a>
            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="riwayatDropdown">
                <li><a class="dropdown-item" href="riwayatpresensi.php">🕒 Riwayat Presensi</a></li>
                <li><a class="dropdown-item" href="riwayatpengajuan.php">📝 Riwayat Pengajuan</a></li>
                <li><a class="dropdown-item" href="logpegawai.php">📂 Riwayat Data</a></li>
                <li><a class="dropdown-item" href="slipgajipegawai.php">💰 Slip Gaji</a></li>
            </ul>
        </li>

        <li>
            <a href="logout.php" class="nav-link text-danger">🚪 Logout</a>
        </li>
    </ul>
</div>
<div style="margin-left: 220px; padding: 20px;">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
