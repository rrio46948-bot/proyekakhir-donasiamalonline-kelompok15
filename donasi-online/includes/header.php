<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/donasi-amal-online/assets/css/style.css">
</head>
<body>

<?php
if (isset($_SESSION['success'])) {
    echo "<div class='container mt-3'>
            <div class='alert alert-success alert-dismissible fade show'>
                {$_SESSION['success']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>
          </div>";
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo "<div class='container mt-3'>
            <div class='alert alert-danger alert-dismissible fade show'>
                {$_SESSION['error']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>
          </div>";
    unset($_SESSION['error']);
}
?>
