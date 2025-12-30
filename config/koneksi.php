<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "spk_butik_tarum";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
