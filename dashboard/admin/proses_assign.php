<?php
session_start();
include "../../config/koneksi.php";

// PROSES ASSIGN JADWAL PIKET
if(isset($_POST['assign'])){

  // ambil data dari form
  $user_id = $_POST['user_id'];        
  $hari = $_POST['hari_piket'];        

  // update data user di database
 $update = mysqli_query($koneksi, " UPDATE users SET hari_piket = '$hari', status_assign = IF(role_id = 1, NULL, 'sudah') WHERE id = '$user_id' ");

  // kalau update berhasil
  if($update){
    $_SESSION['success'] = "Jadwal berhasil disimpan!";
  } 
  // kalau gagal update
  else {
    $_SESSION['error'] = "Gagal menyimpan jadwal!";
  }

  // balik ke halaman utama setelah proses selesai
  header("Location: index.php");
  exit;
}

// PROSES HAPUS DATA (opsional)
if(isset($_GET['hapus'])){

  // ambil id data yang mau dihapus
  $id = $_GET['hapus'];

  // hapus data dari tabel tugas
  $hapus = mysqli_query($koneksi, "DELETE FROM tugas WHERE id='$id'");

  // kalau berhasil hapus
  if($hapus){
    $_SESSION['success'] = "Data berhasil dihapus!";
  } 
  // kalau gagal hapus
  else {
    $_SESSION['error'] = "Gagal menghapus data!";
  }

  // balik ke halaman utama
  header("Location: index.php");
  exit;
}