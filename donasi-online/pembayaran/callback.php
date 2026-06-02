<?php
session_start();
require '../config/koneksi.php';

/** @var mysqli $conn */

$id_donasi = $_GET['id'];
$status = $_GET['status'];
$metode = isset($_GET['metode']) ? $_GET['metode'] : 'Tidak Diketahui';
$queryDonasi = mysqli_query($conn, "
    SELECT * FROM donasi
    WHERE id_donasi='$id_donasi'
");
$donasi = mysqli_fetch_assoc($queryDonasi);
if (!$donasi) {
    die("Data donasi tidak ditemukan.");
}
if (
    $donasi['status'] == 'pending' &&
    strtotime($donasi['expired_at']) <= time()
) {
    mysqli_query($conn,"
        UPDATE donasi
        SET status='gagal'
        WHERE id_donasi='$id_donasi'
    ");
    $_SESSION['error'] =
        "Pembayaran sudah kedaluwarsa.";
    header("Location: ../user/riwayat_donasi.php");
    exit;
}
if ($donasi['status'] != 'pending') {
    $_SESSION['error'] = "Transaksi ini sudah diproses dan tidak dapat diubah lagi.";
    header("Location: ../user/riwayat_donasi.php");
    exit;
}
$transaction_id = 'TRX-' . time() . rand(100, 999);
if ($status === 'berhasil') {
    mysqli_query($conn, "
        UPDATE donasi 
        SET status='berhasil',
            metode_pembayaran='$metode'
        WHERE id_donasi='$id_donasi'
    ");
    mysqli_query($conn, "
        UPDATE kampanye
        SET dana_terkumpul = dana_terkumpul + {$donasi['nominal']}
        WHERE id_kampanye='{$donasi['id_kampanye']}'
    ");
    $_SESSION['success'] = "Pembayaran berhasil melalui $metode!";
} else {
    mysqli_query($conn, "
        UPDATE donasi
        SET status='gagal',
            metode_pembayaran='$metode'
        WHERE id_donasi='$id_donasi'
    ");
    $_SESSION['error'] = "Pembayaran gagal melalui $metode!";
}
header("Location: ../user/riwayat_donasi.php");
exit;
?>