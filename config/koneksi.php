<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_todolist");

if (!$koneksi) {
  die("Koneksi gagal");
}
?>
