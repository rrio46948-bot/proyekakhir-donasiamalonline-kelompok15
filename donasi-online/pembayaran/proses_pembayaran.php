<?php
session_start();
require '../config/koneksi.php';

/** @var mysqli $conn */

if (!isset($_GET['id'])) {
    die("ID donasi tidak ditemukan.");
}

$id_donasi = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT donasi.*, kampanye.judul_kampanye
    FROM donasi
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    WHERE donasi.id_donasi='$id_donasi'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data donasi tidak ditemukan.");
}

/*
|--------------------------------------------------------------------------
| SIMULASI PAYMENT GATEWAY
|--------------------------------------------------------------------------
| Nanti bagian ini bisa diganti dengan integrasi Midtrans/Xendit API
*/

$payment_url = "invoice.php?id=" . $id_donasi;

header("Location: $payment_url");
exit;
?>