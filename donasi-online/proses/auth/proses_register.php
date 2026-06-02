<?php
session_start();
require '../../config/koneksi.php';
/** @var mysqli $conn */

$nama     = htmlspecialchars($_POST['nama']);
$email    = htmlspecialchars($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$no_hp    = htmlspecialchars($_POST['no_hp']);
$alamat   = htmlspecialchars($_POST['alamat']);
$role     = 'user';

$cekEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($cekEmail) > 0) {
    $_SESSION['error'] = "Email sudah terdaftar!";
    header("Location: ../../auth/register.php");
    exit;
}

$query = "INSERT INTO users (nama, email, password, no_hp, alamat, role)
          VALUES ('$nama', '$email', '$password', '$no_hp', '$alamat', '$role')";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Registrasi berhasil, silakan login.";
    header("Location: ../../auth/login.php");
} else {
    $_SESSION['error'] = "Registrasi gagal!";
    header("Location: ../../auth/register.php");
}
?>