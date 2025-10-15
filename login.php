<?php
session_start();
include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    // Cek admin dulu
    $resultAdmin = mysqli_query($conn, "SELECT * FROM tbadmin WHERE username='$user'");
    if ($resultAdmin && mysqli_num_rows($resultAdmin) > 0) {
        $data = mysqli_fetch_assoc($resultAdmin);
        if (password_verify($pass, $data['password'])) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = 'admin';
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        // Kalau bukan admin, cek pegawai (pakai NIP)
        $resultPegawai = mysqli_query($conn, "SELECT * FROM tbpegawai WHERE nip='$user'");
        if ($resultPegawai && mysqli_num_rows($resultPegawai) > 0) {
            $_SESSION['nip'] = $user;
            $_SESSION['role'] = 'pegawai';
            header("Location: dashboardpegawai.php");
            exit;
        } else {
            $error = "User tidak ditemukan.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Kepegawaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 shadow">
                <h4 class="mb-3">Login</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Username / NIP</label>
                        <input type="text" name="user" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="pass" class="form-control">
                        
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
        <p class="mt-3 text-center">
            <a href="presensipegawai.php" class="text-decoration-none">📷 Presensi QRCode</a>
        </p>
    </div>
</div>
</body>
</html>
