<?php
session_start(); 
include "../config/koneksi.php";

// ambil data dari form (POST)
$id = $_POST['id'];                 
$username = $_POST['username'];     
$hari = $_POST['hari_piket'];       

// proses update data user di database
$update = mysqli_query($koneksi, "
  UPDATE users 
  SET 
    username='$username',   
    hari_piket='$hari'      
  WHERE id='$id'            
");

// cek hasil update
if($update){
  // kalau berhasil update
  $_SESSION['success'] = "Data berhasil diupdate!";
} else {
  // kalau gagal update
  $_SESSION['error'] = "Gagal update data!";
}

// balik ke halaman admin
header("Location: ../dashboard/admin/index.php");
exit;