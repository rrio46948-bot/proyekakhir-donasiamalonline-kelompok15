<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

$id_kategori   = $_POST['id_kategori'];
$nama_kategori = htmlspecialchars($_POST['nama_kategori']);
$deskripsi     = htmlspecialchars($_POST['deskripsi']);

$query = "UPDATE kategori 
          SET nama_kategori='$nama_kategori',
              deskripsi='$deskripsi'
          WHERE id_kategori='$id_kategori'";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kategori berhasil diperbarui!";
} else {
    $_SESSION['error'] = "Kategori gagal diperbarui!";
}

header("Location: ../../admin/kategori/index.php");
exit;
?>