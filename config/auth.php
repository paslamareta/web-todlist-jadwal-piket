<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// anti cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// cek login
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>