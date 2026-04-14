<?php
session_start();
include "../../config/koneksi.php";

// ambil id user yang sedang login
$user_id = $_SESSION['user_id'];

// cek apakah form dikirim (ada title)
if(isset($_POST['title'])){

    // ambil data dari form
    $title = $_POST['title'];               
    $description = $_POST['description'];   
    $status = $_POST['status'];             

    // ambil file upload
    $file = $_FILES['file']['name'];        
    $tmp = $_FILES['file']['tmp_name'];     

    // validasi ekstensi file
    // hanya boleh jpg / jpeg / png
    $allowed = ['jpg','jpeg','png','pdf','doc','docx','xls','xlsx'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if(!in_array($ext, $allowed)){
    echo "<script>alert('File harus JPG, PNG, PDF, Word, atau Excel');window.location='index.php';</script>";
    exit;
}
    // rename file biar tidak bentrok=
    $nama_file = time().'_'.$file;

    // pindahkan file ke folder upload
    move_uploaded_file($tmp, "../../assets/uploads/".$nama_file);

    // ambil tanggal hari ini
    $tanggal = date('Y-m-d');

    // simpan data ke database
    mysqli_query($koneksi, "INSERT INTO tugas 
    (user_id, title, description, status, attachment, tanggal_tugas)
    VALUES ('$user_id','$title','$description','$status','$nama_file','$tanggal')");

    // kirim pesan sukses
    $_SESSION['success'] = "Tugas berhasil ditambahkan";

    // balik ke halaman utama
    header("Location: index.php");
    exit;
}