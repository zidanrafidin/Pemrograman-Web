<?php
session_start();
session_unset(); // Menghapus semua variabel session
session_destroy(); // Menghancurkan session[cite: 1]
header("Location: login.php");
exit;
?>