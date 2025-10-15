<!-- sidebar.php -->
<div class="sidebar">
    <h4 class="text-center mb-4">Sistem Kepegawaian</h4>

    <?php if (isset($_SESSION['username'])): ?>
        <div class="text-center mb-3" style="font-size: 14px;">
            👤 Login sebagai<br>
            <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
        </div>
    <?php endif; ?>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="viewpegawai.php">👥 Data Pegawai</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="viewpresensi.php">
                <i class="fas fa-calendar-check"></i>📅 View Presensi</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="viewpengajuan.php">📑 Pengajuan Izin/Sakit</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="viewgolongan.php">📂 Data Golongan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="viewpendidikan.php">🎓 Data Pendidikan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="viewgaji.php">💰 Data Gaji</a>
        </li>

        <!-- Dropdown Riwayat -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                📋 Riwayat
            </a>
            <ul class="dropdown-menu show-on-sidebar">
                <li><a class="dropdown-item" href="logtambahpegawai.php">Log Tambah Pegawai</a></li>
                <li><a class="dropdown-item" href="logeditpegawai.php">Log Edit Pegawai</a></li>
                <li><a class="dropdown-item" href="loghapuspegawai.php">Log Hapus Pegawai</a></li>
            </ul>
        </li>

        <hr class="bg-light">
        <li class="nav-item">
            <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>
        </li>
    </ul>
</div>

<!-- STYLE -->
<style>
    body {
        min-height: 100vh;
        display: flex;
        margin: 0;
    }

    .sidebar {
        width: 250px;
        background-color: #343a40;
        color: white;
        min-height: 100vh;
        padding-top: 30px;
    }

    .sidebar .nav-link {
        color: white;
        padding: 12px 20px;
    }

    .sidebar .nav-link:hover {
        background-color: #495057;
        color: white;
    }

    .sidebar .dropdown-menu.show-on-sidebar {
        position: static;
        float: none;
        background-color: #495057;
        border: none;
        box-shadow: none;
    }

    .sidebar .dropdown-item {
        color: white;
        padding-left: 40px;
    }

    .sidebar .dropdown-item:hover {
        background-color: #6c757d;
    }
</style>

<!-- JS BOOSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>