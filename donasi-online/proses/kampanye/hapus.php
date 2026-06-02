<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

$id = $_GET['id'];

$queryData = mysqli_query($conn, "SELECT gambar FROM kampanye WHERE id_kampanye='$id'");
$data      = mysqli_fetch_assoc($queryData);

if ($data) {
    $path = "../../assets/uploads/" . $data['gambar'];

    if (file_exists($path)) {
        unlink($path);
    }
}

$query = "DELETE FROM kampanye WHERE id_kampanye='$id'";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kampanye berhasil dihapus!";
} else {
    $_SESSION['error'] = "Kampanye gagal dihapus!";
}

header("Location: ../../admin/kampanye/index.php");
exit;
?>