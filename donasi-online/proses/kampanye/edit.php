<?php
session_start();
require '../../config/koneksi.php';
require '../../helpers/slug.php';
require '../../helpers/upload.php';

/** @var mysqli $conn */

$id_kampanye      = $_POST['id_kampanye'];
$id_kategori      = $_POST['id_kategori'];
$judul_kampanye   = htmlspecialchars($_POST['judul_kampanye']);
$slug             = createSlug($judul_kampanye);
$deskripsi        = htmlspecialchars($_POST['deskripsi']);
$target_donasi    = $_POST['target_donasi'];
$tanggal_mulai    = $_POST['tanggal_mulai'];
$tanggal_berakhir = $_POST['tanggal_berakhir'];
$status           = $_POST['status'];
$gambar_lama      = $_POST['gambar_lama'];

if ($_FILES['gambar']['error'] === 4) {
    $gambar = $gambar_lama;
} else {
    $gambar = uploadGambar($_FILES['gambar']);

    if ($gambar) {
        $pathLama = "../../assets/uploads/" . $gambar_lama;
        if (file_exists($pathLama)) {
            unlink($pathLama);
        }
    } else {
        $_SESSION['error'] = "Upload gambar baru gagal!";
        header("Location: ../../admin/kampanye/edit.php?id=$id_kampanye");
        exit;
    }
}

$query = "UPDATE kampanye SET
            id_kategori='$id_kategori',
            judul_kampanye='$judul_kampanye',
            slug='$slug',
            deskripsi='$deskripsi',
            target_donasi='$target_donasi',
            gambar='$gambar',
            tanggal_mulai='$tanggal_mulai',
            tanggal_berakhir='$tanggal_berakhir',
            status='$status'
          WHERE id_kampanye='$id_kampanye'";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kampanye berhasil diperbarui!";
} else {
    $_SESSION['error'] = "Kampanye gagal diperbarui!";
}

header("Location: ../../admin/kampanye/index.php");
exit;
?>