<?php
require_once 'koneksi.php';

// ambil data dari form
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp  = $_POST['no_hp'];

// simpan ke database
mysqli_query($conn, "INSERT INTO anggota (nama, alamat, no_hp) 
VALUES ('$nama', '$alamat', '$no_hp')");

// kembali ke halaman anggota
header('Location: anggota.php');
exit;