<?php
session_start();
if (!isset($_SESSION['user_is_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-custom { background-color: #222; }
        .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: white; }
        .sidebar { min-height: calc(100vh - 56px); background-color: white; border-right: 1px solid #dee2e6; }
        .sidebar a { color: #333; text-decoration: none; padding: 12px 20px; display: block; border-bottom: 1px solid #f1f1f1; }
        .sidebar a:hover, .sidebar a.active { background-color: #428bca; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Selamat Datang di Halaman Admin</a>
            <div class="d-flex ms-auto align-items-center">
                <input type="text" class="form-control form-control-sm me-3" placeholder="Search...">
                <a class="nav-link me-3" href="#">Dashboard</a>
                <a class="nav-link me-3" href="profile_user.php">Profile</a>
                <a class="nav-link" href="loguot.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="mt-2">
                    <a href="main_admin.php" class="active">Overview</a>
                    <a href="profile_user.php">Profile User</a>
                    <a href="data_mahasiswa.php">Data Mahasiswa</a>
                    <a href="#">Data Tugas</a>
                </div>
            </div>

            <div class="col-md-10 p-4">
                <h2 class="fw-normal">Selamat Datang di Halaman Admin, <?php echo htmlspecialchars($_SESSION['user_nama']); ?></h2>
            </div>
        </div>
    </div>

</body>
</html>
