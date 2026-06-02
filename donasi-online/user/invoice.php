<?php

session_start();

require '../vendor/autoload.php';
require '../config/koneksi.php';

/** @var mysqli $conn */

use Dompdf\Dompdf;

$id = $_GET['id'];

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT donasi.*, users.nama, kampanye.judul_kampanye
    FROM donasi
    JOIN users ON donasi.user_id = users.id
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    WHERE donasi.id_donasi = '$id'
    AND donasi.user_id = '$user_id'
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    die('Invoice tidak ditemukan');
}

$dompdf = new Dompdf();
$html = '
<h2 style="text-align:center;">
    Invoice Donasi
</h2>

<hr>

<h3>Donasi Online</h3>

<table cellpadding="8" width="100%">

<tr>
    <td><strong>Kode Transaksi</strong></td>
    <td>: '.$data['kode_transaksi'].'</td>
</tr>

<tr>
    <td><strong>Nama Donatur</strong></td>
    <td>: '.$data['nama'].'</td>
</tr>

<tr>
    <td><strong>Kampanye</strong></td>
    <td>: '.$data['judul_kampanye'].'</td>
</tr>

<tr>
    <td><strong>Nominal</strong></td>
    <td>: Rp '.number_format($data['nominal'],0,",",".").'</td>
</tr>

<tr>
    <td><strong>Metode Pembayaran</strong></td>
    <td>: '.$data['metode_pembayaran'].'</td>
</tr>

<tr>
    <td><strong>Status</strong></td>
    <td>: BERHASIL</td>
</tr>

<tr>
    <td><strong>Tanggal</strong></td>
    <td>: '.$data['tanggal_donasi'].'</td>
</tr>

<tr>
    <td><strong>Pesan / Doa</strong></td>
    <td>: '.$data['pesan'].'</td>
</tr>

</table>

<br><br>

<p>
Terima kasih telah berdonasi 
</p>
';
$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream(
    'invoice-donasi.pdf',
    ['Attachment' => false]
);