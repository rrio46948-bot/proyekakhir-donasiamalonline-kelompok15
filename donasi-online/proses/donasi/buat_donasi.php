<?php
session_start();
require '../../config/koneksi.php';

/** @var mysqli $conn */

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id_kampanye = $_POST['id_kampanye'];
$nominal = (int) $_POST['nominal'];
$pesan = htmlspecialchars($_POST['pesan']);
$slug = $_POST['slug'];

if ($nominal < 10000) {
    $_SESSION['error'] = "Minimal donasi adalah Rp10.000!";
    header("Location: ../../detail_kampanye.php?slug=$slug");
    exit;
}

$queryKampanye = mysqli_query($conn, "
    SELECT * FROM kampanye
    WHERE id_kampanye='$id_kampanye'
");

$kampanye = mysqli_fetch_assoc($queryKampanye);

if (!$kampanye) {
    $_SESSION['error'] = "Kampanye tidak ditemukan!";
    header("Location: ../../kampanye.php");
    exit;
}

if ($kampanye['status'] !== 'aktif') {
    $_SESSION['error'] = "Kampanye sedang tidak aktif!";
    header("Location: ../../detail_kampanye.php?slug=$slug");
    exit;
}

if (strtotime($kampanye['tanggal_berakhir']) < time()) {
    $_SESSION['error'] = "Kampanye telah berakhir!";
    header("Location: ../../detail_kampanye.php?slug=$slug");
    exit;
}

$kode_transaksi = 'DONASI-' . time() . rand(100, 999);

$query = "INSERT INTO donasi (
    user_id,
    id_kampanye,
    kode_transaksi,
    nominal,
    pesan,
    status,
    metode_pembayaran,
    tanggal_donasi,
    expired_at
)
VALUES (
    '$user_id',
    '$id_kampanye',
    '$kode_transaksi',
    '$nominal',
    '$pesan',
    'pending',
    'payment_gateway',
    NOW(),
    DATE_ADD(NOW(), INTERVAL 10 MINUTE)
)";

if (mysqli_query($conn, $query)) {
    $id_donasi = mysqli_insert_id($conn);

    header("Location: ../../pembayaran/proses_pembayaran.php?id=$id_donasi");
    exit;
} else {
    $_SESSION['error'] = "Donasi gagal dibuat!";
    header("Location: ../../detail_kampanye.php?slug=$slug");
    exit;
}
?>