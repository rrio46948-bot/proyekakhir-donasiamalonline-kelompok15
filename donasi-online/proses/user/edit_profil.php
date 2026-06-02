<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

$id     = $_POST['id'];
$nama   = htmlspecialchars($_POST['nama']);
$email  = htmlspecialchars($_POST['email']);
$no_hp  = htmlspecialchars($_POST['no_hp']);
$alamat = htmlspecialchars($_POST['alamat']);

$cekEmail = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE email='$email' 
    AND id != '$id'
");

if (mysqli_num_rows($cekEmail) > 0) {
    $_SESSION['error'] = "Email sudah digunakan akun lain!";
    header("Location: ../../user/profil.php");
    exit;
}

$query = "UPDATE users SET
            nama='$nama',
            email='$email',
            no_hp='$no_hp',
            alamat='$alamat'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    $_SESSION['nama']  = $nama;
    $_SESSION['email'] = $email;

    $_SESSION['success'] = "Profil berhasil diperbarui!";
} else {
    $_SESSION['error'] = "Profil gagal diperbarui!";
}

header("Location: ../../user/profil.php");
exit;
?>