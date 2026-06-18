<?php
session_start();
include 'library/opendb.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$pesan = '';

// Proses jika tombol Upload ditekan
if (isset($_POST['btnUpload'])) {
    $uploadDir = 'uploads/'; // Direktori penyimpanan file
    $fileName = $_FILES['foto']['name']; // Mengambil nama file
    $tmpName  = $_FILES['foto']['tmp_name']; // Sumber file sementara di serve
    $fileType = $_FILES['foto']['type']; // Tipe file
    $fileSize = $_FILES['foto']['size']; // Ukuran file

    // Batasi jenis file yang boleh diupload (hanya gambar) 
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

    if (in_array($fileType, $allowedTypes)) {
        // Buat nama file unik agar tidak tertimpa jika ada file bernama sama
        $newFileName = time() . '_' . $fileName; 
        $filePath = $uploadDir . $newFileName;

        // Pindahkan file ke folder tujuan
        if (move_uploaded_file($tmpName, $filePath)) {
            // Update data ke database PostgreSQL
            $sql = "UPDATE data_mahasiswa SET foto = $1 WHERE id = $2";
            $result = pg_query_params($conn, $sql, array($newFileName, $userId));

            if ($result) {
                $pesan = "<div class='alert alert-success'>Berhasil mengupload " . htmlspecialchars($fileName) . "</div>";
            } else {
                $pesan = "<div class='alert alert-danger'>Error menyimpan ke database.</div>";
            }
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal memindahkan file ke direktori.</div>";
        }
    } else {
        $pesan = "<div class='alert alert-warning'>Tipe file ditolak! Hanya boleh mengupload gambar (JPG, PNG, GIF).</div>";
    }
}

// Ambil data user untuk ditampilkan di profil
$sqlUser = "SELECT * FROM data_mahasiswa WHERE id = $1";
$resultUser = pg_query_params($conn, $sqlUser, array($userId));
$userData = pg_fetch_assoc($resultUser);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-custom { background-color: #222; }
        .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: white; }
        .sidebar { min-height: calc(100vh - 56px); background-color: white; border-right: 1px solid #dee2e6; }
        .sidebar a { color: #333; text-decoration: none; padding: 12px 20px; display: block; border-bottom: 1px solid #f1f1f1; }
        .sidebar a:hover, .sidebar a.active { background-color: #428bca; color: white; }
        .profile-img { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid #ddd; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Selamat Datang di Halaman Admin</a>
            <div class="d-flex ms-auto align-items-center">
                <a class="nav-link me-3" href="main_admin.php">Dashboard</a>
                <a class="nav-link me-3" href="profile_user.php">Profile</a>
                <a class="nav-link" href="loguot.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="mt-2">
                    <a href="main_admin.php">Overview</a>
                    <a href="profile_user.php" class="active">Profile User</a>
                    <a href="#">Data Mahasiswa</a>
                    <a href="#">Data Tugas</a>
                </div>
            </div>

            <div class="col-md-10 p-4">
                <h3 class="mb-4">Profile Mahasiswa</h3>
                <?php echo $pesan; ?>
                
                <div class="card shadow-sm">
                    <div class="card-body d-flex">
                        <div class="flex-grow-1 pe-4">
                            <table class="table table-borderless">
                                <tr><th width="200">NRP</th><td>: <?php echo htmlspecialchars($userData['nrp']); ?></td></tr>
                                <tr><th>Nama</th><td>: <?php echo htmlspecialchars($userData['nama']); ?></td></tr>
                                <tr><th>Alamat</th><td>: <?php echo htmlspecialchars($userData['alamat']); ?></td></tr>
                                <tr><th>Tempat dan Tanggal Lahir</th><td>: <?php echo htmlspecialchars($userData['ttl']); ?></td></tr>
                                <tr><th>No HP</th><td>: <?php echo htmlspecialchars($userData['nohp']); ?></td></tr>
                                <tr><th>Email</th><td>: <?php echo htmlspecialchars($userData['email']); ?></td></tr>
                            </table>
                        </div>
                        
                        <div class="text-center" style="width: 250px; border-left: 1px solid #ddd; padding-left: 20px;">
                            <?php if(!empty($userData['foto']) && file_exists('uploads/' . $userData['foto'])): ?>
                                <img src="uploads/<?php echo $userData['foto']; ?>" alt="Foto Profil" class="profile-img mb-3">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/150" alt="Placeholder" class="profile-img mb-3">
                            <?php endif; ?>
                            
                            <form action="" method="post" enctype="multipart/form-data"> <div class="mb-2">
                                    <input type="file" name="foto" class="form-control form-control-sm" required> </div>
                                <button type="submit" name="btnUpload" class="btn btn-primary btn-sm w-100">Upload Foto</button> </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>