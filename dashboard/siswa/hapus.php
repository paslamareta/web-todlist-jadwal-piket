<?php
session_start();
include "../../config/koneksi.php";

// cek apakah ada parameter id di URL
if (!isset($_GET['id'])) {
    // kalau tidak ada id, langsung balik ke halaman utama
    header("Location: index.php");
    exit;
}

// ambil id dari URL
$id = $_GET['id'];

// proses hapus data dari database
mysqli_query($koneksi, "DELETE FROM tugas WHERE id='$id'");

// kasih pesan sukses ke session
$_SESSION['success'] = "Tugas berhasil dihapus";

// redirect balik ke halaman utama
header("Location: index.php");
exit;