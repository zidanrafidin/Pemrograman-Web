<?php
if (isset($_POST['submit'])) {
    include 'library/opendb.php';
    
    // Ambil data dari form
    $nama = $_POST['nama'];
    $nrp = $_POST['nrp'];
    $alamat = $_POST['alamat'];
    $ttl = $_POST['ttl'];
    $email = $_POST['email'];
    $nohp = $_POST['nohp'];
    $username = $_POST['username'];
    // Gunakan password_hash agar aman, PostgreSQL akan menyimpan string panjang
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO data_mahasiswa (nama, nrp, alamat, ttl, email, nohp, username, password) 
            VALUES ($1, $2, $3, $4, $5, $6, $7, $8)";
    
    $result = pg_query_params($conn, $sql, array($nama, $nrp, $alamat, $ttl, $email, $nohp, $username, $password));

    if ($result) {
        echo "<script>alert('Daftar Berhasil! Silahkan Login'); window.location='login.php';</script>";
    } else {
        echo "Error: " . pg_last_error($conn);
    }
}
?>

<h2>Form Pendaftaran Mahasiswa</h2>
<form method="POST">
    Nama: <input type="text" name="nama" required><br>
    NRP: <input type="text" name="nrp" required><br>
    Alamat: <input type="text" name="alamat"><br>
    TTL: <input type="text" name="ttl"><br>
    Email: <input type="email" name="email"><br>
    No HP: <input type="text" name="nohp"><br>
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="submit">Daftar Sekarang</button>
</form>