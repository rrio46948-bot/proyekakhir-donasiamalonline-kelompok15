<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /donasi-amal-online/auth/login.php");
    exit;
}
?>
