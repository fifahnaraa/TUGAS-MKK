<?php
$servername = "localhost";
$username = "root";
$password = ""; // kosong kalau kamu tidak atur
$dbname = "resepsionis";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
