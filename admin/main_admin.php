<?php
session_start();
// Cek apakah session login ada
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<h1>Selamat Datang, <?php echo $_SESSION['user_nama']; ?></h1>
<a href="logout.php">Logout</a>