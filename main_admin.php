<?php
session_start();
if (!isset($_SESSION['user_is_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>
<h1>Selamat Datang di Halaman Admin, <?php echo $_SESSION['user_nama']; ?></h1>
<a href="profile_user.php">Lihat Profil</a> | <a href="logout.php">Logout</a>