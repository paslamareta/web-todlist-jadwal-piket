<?php
session_start();
include "../config/koneksi.php";

// cek apakah ada parameter id di URL
if (!isset($_GET['id'])) {
    // kalau tidak ada id, langsung balik ke dashboard admin
    header("Location:../dashboard/admin/index.php");
    exit;
}

// ambil id dari URL
$id = $_GET['id'];

// hapus data dari tabel tugas
mysqli_query($koneksi, "DELETE FROM tugas WHERE id='$id'");

// simpan pesan sukses ke session
$_SESSION['success'] = "Data Berhasil Dihapus!";

// redirect balik ke dashboard admin
header("Location:../dashboard/admin/index.php");
exit;