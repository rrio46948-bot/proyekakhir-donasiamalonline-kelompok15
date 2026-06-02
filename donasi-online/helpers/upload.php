<?php
function uploadGambar($file) {
    $namaFile   = $file['name'];
    $tmpName    = $file['tmp_name'];
    $error      = $file['error'];
    $size       = $file['size'];
    if ($error === 4) {
        return false;
    }
    $extValid = ['jpg', 'jpeg', 'png', 'webp'];
    $extFile  = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($extFile, $extValid)) {
        return false;
    }
    if ($size > 5000000) { 
        return false;
    }
    $namaBaru = uniqid() . '.' . $extFile;
    $tujuan   = '../../assets/uploads/' . $namaBaru;
    move_uploaded_file($tmpName, $tujuan);
    return $namaBaru;
}
?>