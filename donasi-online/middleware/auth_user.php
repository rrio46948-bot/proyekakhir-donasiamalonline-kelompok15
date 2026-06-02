<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /donasi-amal-online/auth/login.php");
    exit;
}
?>
