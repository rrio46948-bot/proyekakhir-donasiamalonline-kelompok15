<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

$nama_kategori = htmlspecialchars($_POST['nama_kategori']);
$deskripsi     = htmlspecialchars($_POST['deskripsi']);
$_SESSION['old_nama_kategori'] = $nama_kategori;
$_SESSION['old_deskripsi'] = $deskripsi;

$nama_kategori = trim($_POST['nama_kategori']);

$cek = mysqli_query($conn,"
    SELECT *
    FROM kategori
    WHERE nama_kategori='$nama_kategori'
");

if(mysqli_num_rows($cek) > 0){
    $_SESSION['error'] = "Kategori sudah ada!";
    header("Location: ../../admin/kategori/tambah.php");
    exit;
}

$query = "INSERT INTO kategori (nama_kategori, deskripsi)
          VALUES ('$nama_kategori', '$deskripsi')";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kategori berhasil ditambahkan!";
} else {
    $_SESSION['error'] = "Kategori gagal ditambahkan!";
}

header("Location: ../../admin/kategori/index.php");
exit;
?>