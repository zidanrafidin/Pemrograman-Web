<?php
session_start();
include 'library/opendb.php';

if (isset($_POST['btnLogin'])) {
    $username = $_POST['txtUserId'];
    $password = $_POST['txtPassword'];

    // Cari user berdasarkan username
    $sql = "SELECT * FROM data_mahasiswa WHERE username = $1";
    $result = pg_query_params($conn, $sql, array($username));
    $user = pg_fetch_assoc($result);

    // Verifikasi password (menggantikan pengecekan manual MD5 di modul)
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_is_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        
        header('Location: main_admin.php');
        exit;
    } else {
        echo "<p style='color:red;'>User ID atau Password Salah!</p>";
    }
}
?>

<form method="POST">
    Username: <input type="text" name="txtUserId"><br>
    Password: <input type="password" name="txtPassword"><br>
    <input type="submit" name="btnLogin" value="Login">
    <p>Belum punya akun? <a href="formdaftar.php">Daftar di sini</a></p>
</form>