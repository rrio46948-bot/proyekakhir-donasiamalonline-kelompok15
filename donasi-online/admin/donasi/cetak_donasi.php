<?php

require '../../vendor/autoload.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$query = mysqli_query($conn, "
    SELECT donasi.*, users.nama, kampanye.judul_kampanye
    FROM donasi
    JOIN users ON donasi.user_id = users.id
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    ORDER BY donasi.created_at DESC
");
$html = '

<h2 style="text-align:center;">
    Laporan Donasi
</h2>

<hr>

<table border="1"
    cellspacing="0"
    cellpadding="6"
    width="100%">

<tr>

    <th>Kode</th>

    <th>Donatur</th>

    <th>Kampanye</th>

    <th>Nominal</th>

    <th>Pesan</th>

    <th>Status</th>

    <th>Metode</th>

    <th>Tanggal</th>

</tr>
';
while($row = mysqli_fetch_assoc($query)) {

    $html .= '

    <tr>

        <td>
            '.$row['kode_transaksi'].'
        </td>

        <td>
            '.$row['nama'].'
        </td>

        <td>
            '.$row['judul_kampanye'].'
        </td>

        <td>
            Rp '.number_format($row['nominal'],0,",",".").'
        </td>

        <td>
            '.mb_strimwidth($row['pesan'],0,40,"...").'
        </td>

        <td>
            '.$row['status'].'
        </td>

        <td>
            '.$row['metode_pembayaran'].'
        </td>

        <td>
            '.$row['tanggal_donasi'].'
        </td>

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

$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

$dompdf->stream(
    'laporan-donasi.pdf',
    ['Attachment' => false]
);