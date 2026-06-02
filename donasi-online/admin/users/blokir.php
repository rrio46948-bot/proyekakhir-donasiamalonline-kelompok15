<?php

require '../../config/koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];
mysqli_query($conn, "
    UPDATE users
    SET status='blokir'
    WHERE id='$id'
");
$user = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT role FROM users WHERE id='$id'"
));
if($user['role'] == 'admin') {
    die('Admin tidak dapat diblokir');
}
header('Location: ../../admin/users/index.php');
exit;