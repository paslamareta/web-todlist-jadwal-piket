<?php
session_start();
include "../../config/koneksi.php";

// ambil data form
$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$status = $_POST['status'];

// ambil file lama dari database
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT attachment FROM tugas WHERE id='$id'"));
$file_lama = $data['attachment'];

// cek apakah user upload file baru
if(!empty($_FILES['file']['name'])){

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    // ekstensi yang diizinkan
    $allowed = ['jpg','jpeg','png','pdf','doc','docx','xls','xlsx'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // validasi file
    if(!in_array($ext, $allowed)){
        $_SESSION['error'] = "Format file tidak didukung!";
        header("Location: index.php");
        exit;
    }

    // rename file
    $nama_file = time().'_'.$file;

    // upload file baru
    move_uploaded_file($tmp, "../../assets/uploads/".$nama_file);

    // hapus file lama (biar nggak numpuk)
    if(!empty($file_lama) && file_exists("../../assets/uploads/".$file_lama)){
        unlink("../../assets/uploads/".$file_lama);
    }

} else {
    // kalau tidak upload file baru
    $nama_file = $file_lama;
}

// ambil status lama
$cek = mysqli_query($koneksi, "SELECT status FROM tugas WHERE id='$id'");
$data_lama = mysqli_fetch_assoc($cek);

// kalau sudah done → blok
if($data_lama['status'] == 'done'){
    $_SESSION['error'] = "Tugas sudah selesai, tidak bisa diedit!";
    header("Location: index.php");
    exit;
}

// update ke database
mysqli_query($koneksi, "
  UPDATE tugas 
  SET 
    title='$title',
    description='$description',
    status='$status',
    attachment='$nama_file'
  WHERE id='$id'
");

// pesan sukses
$_SESSION['success'] = "Tugas berhasil diupdate";

// redirect
header("Location: index.php");
exit;