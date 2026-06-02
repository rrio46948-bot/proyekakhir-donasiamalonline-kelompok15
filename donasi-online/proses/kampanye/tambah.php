<?php
session_start();
require '../../config/koneksi.php';
require '../../helpers/slug.php';
require '../../helpers/upload.php';

/** @var mysqli $conn */

$id_kategori      = $_POST['id_kategori'];
$judul_kampanye   = htmlspecialchars($_POST['judul_kampanye']);
$slug             = createSlug($judul_kampanye);
$deskripsi        = htmlspecialchars($_POST['deskripsi']);
$target_donasi    = $_POST['target_donasi'];
$tanggal_mulai    = $_POST['tanggal_mulai'];
$tanggal_berakhir = $_POST['tanggal_berakhir'];
$status           = $_POST['status'];

$gambar = uploadGambar($_FILES['gambar']);

if (!$gambar) {
    $_SESSION['error'] = "Upload gambar gagal! Pastikan format benar.";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if (empty($id_kategori)) {
    $_SESSION['error'] = "Kategori wajib dipilih!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if (empty($judul_kampanye)) {
    $_SESSION['error'] = "Judul kampanye wajib diisi!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if (empty($deskripsi)) {
    $_SESSION['error'] = "Deskripsi wajib diisi!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if ($target_donasi <= 0) {
    $_SESSION['error'] = "Target donasi harus lebih dari 0!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if (empty($tanggal_mulai) || empty($tanggal_berakhir)) {
    $_SESSION['error'] = "Tanggal wajib diisi!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if ($tanggal_berakhir < $tanggal_mulai) {
    $_SESSION['error'] = "Tanggal berakhir tidak boleh sebelum tanggal mulai!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

if (!in_array($status, ['aktif', 'nonaktif'])) {
    $_SESSION['error'] = "Status tidak valid!";
    header("Location: ../../admin/kampanye/tambah.php");
    exit;
}

$query = "INSERT INTO kampanye (
            id_kategori,
            judul_kampanye,
            slug,
            deskripsi,
            target_donasi,
            dana_terkumpul,
            gambar,
            tanggal_mulai,
            tanggal_berakhir,
            status
          ) VALUES (
            '$id_kategori',
            '$judul_kampanye',
            '$slug',
            '$deskripsi',
            '$target_donasi',
            '0',
            '$gambar',
            '$tanggal_mulai',
            '$tanggal_berakhir',
            '$status'
          )";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Kampanye berhasil ditambahkan!";
} else {
    $_SESSION['error'] = "Kampanye gagal ditambahkan!";
}

header("Location: ../../admin/kampanye/index.php");
exit;
?>