<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

$id = $_GET['id'];

$query = "DELETE FROM kategori WHERE id_kategori='$id'";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kategori berhasil dihapus!";
} else {
    $_SESSION['error'] = "Kategori gagal dihapus!";
}

header("Location: ../../admin/kategori/index.php");
exit;
?>