<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */
$email = htmlspecialchars($_POST['email']);
$password = $_POST['password'];
$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);
if (mysqli_num_rows($query) === 1) {
    $user = mysqli_fetch_assoc($query);
    if ($user['status'] == 'blokir') {
        $_SESSION['error'] = 'Akun anda diblokir admin';
        header('Location: ../../auth/login.php');
        exit;
    }
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'admin') {
            header("Location: ../../index.php");
        } else {
            header("Location: ../../index.php");
        }
        exit;
    } else {
        $_SESSION['error'] = "Password salah!";
        header("Location: ../../auth/login.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Email tidak ditemukan!";
    header("Location: ../../auth/login.php");
    exit;
}
?>