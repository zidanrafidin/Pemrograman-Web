<?php
include 'config.php';
$conn_str = "host=$host port=$port dbname=$dbname user=$user password=$password";
$conn = pg_connect($conn_str);

if (!$conn) {
    die("Error connecting to PostgreSQL");
}
?>