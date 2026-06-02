<?php

require '../../config/koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];
mysqli_query($conn, "
    UPDATE users
    SET status='aktif'
    WHERE id='$id'
");
header('Location: ../../admin/users/index.php');
exit;