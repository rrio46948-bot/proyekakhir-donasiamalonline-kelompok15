<?php

require '../../vendor/autoload.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$totalDonasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM donasi
"));

$totalDana = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(nominal) as total
    FROM donasi
    WHERE status='berhasil'
"));

$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM users
    WHERE role='user'
"));

$totalKampanye = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM kampanye
"));

$query = mysqli_query($conn, "
    SELECT donasi.*, users.nama, kampanye.judul_kampanye
    FROM donasi
    JOIN users ON donasi.user_id = users.id
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    ORDER BY donasi.created_at DESC
");
$html = '

<h2 style="text-align:center;">
    Laporan Sistem Donasi
</h2>

<hr>

<h3>Ringkasan Statistik</h3>

<table cellpadding="8" width="100%" border="1" cellspacing="0">

<tr>
    <td>Total Donasi</td>
    <td>'.$totalDonasi['total'].'</td>
</tr>

<tr>
    <td>Total Dana Berhasil</td>
    <td>Rp '.number_format($totalDana['total'],0,",",".").'</td>
</tr>

<tr>
    <td>Total User</td>
    <td>'.$totalUser['total'].'</td>
</tr>

<tr>
    <td>Total Kampanye</td>
    <td>'.$totalKampanye['total'].'</td>
</tr>

</table>

<br><br>

<h3>Data Transaksi Donasi</h3>

<table border="1" cellspacing="0" cellpadding="6" width="100%">

<tr>
    <th>No</th>
    <th>Donatur</th>
    <th>Kampanye</th>
    <th>Nominal</th>
    <th>Status</th>
    <th>Tanggal</th>
</tr>
';
$no = 1;

while($row = mysqli_fetch_assoc($query)) {

    $html .= '

    <tr>

        <td>'.$no++.'</td>

        <td>'.$row['nama'].'</td>

        <td>'.$row['judul_kampanye'].'</td>

        <td>
            Rp '.number_format($row['nominal'],0,",",".").'
        </td>

        <td>'.$row['status'].'</td>

        <td>'.$row['tanggal_donasi'].'</td>

    </tr>
    ';
}
$html .= '
</table>

<br><br>

<p>
Laporan dicetak pada:
'.date('d-m-Y H:i:s').'
</p>
';
$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream(
    'laporan-donasi.pdf',
    ['Attachment' => false]
);