<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    if (password_verify($password, $data['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        header("Location: ../admin/dashboard.php");
        exit;
    } else {
        echo "<script>alert('Password salah');window.location='../index.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan');window.location='../index.php';</script>";
}
