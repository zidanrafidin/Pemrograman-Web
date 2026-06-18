<?php
if (isset($_POST['submit'])) {
    include 'library/opendb.php';
    
    $nama = $_POST['nama'];
    $nrp = $_POST['nrp'];
    $alamat = $_POST['alamat'];
    $ttl = $_POST['ttl'];
    $email = $_POST['email'];
    $nohp = $_POST['nohp'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO data_mahasiswa (nama, nrp, alamat, ttl, email, nohp, username, password) 
            VALUES ($1, $2, $3, $4, $5, $6, $7, $8)";
    
    $result = pg_query_params($conn, $sql, array($nama, $nrp, $alamat, $ttl, $email, $nohp, $username, $password));

    if ($result) {
        echo "<script>alert('Daftar Berhasil! Silahkan Login'); window.location='login.php';</script>";
    } else {
        $error = pg_last_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NRP</label>
                                <input type="text" name="nrp" class="form-control" placeholder="NRP" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input type="text" name="alamat" class="form-control" placeholder="Alamat">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempat dan Tanggal Lahir</label>
                                <input type="text" name="ttl" class="form-control" placeholder="TTL">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No HP</label>
                                <input type="text" name="nohp" class="form-control" placeholder="No HP">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">username</label>
                                <input type="text" name="username" class="form-control" placeholder="Username" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
