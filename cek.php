<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// cek apakah user sudah login
if (!isset($_SESSION['log'])) {
    header('location:login.php');
    exit();
}
?>