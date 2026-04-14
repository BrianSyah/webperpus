<?php
require_once 'koneksi.php';

// ambil data dari form
$judul    = $_POST['judul'];
$penulis  = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun    = $_POST['tahun'];

// simpan ke database
mysqli_query($conn, "INSERT INTO buku (judul, penulis, penerbit, tahun) 
VALUES ('$judul', '$penulis', '$penerbit', '$tahun')");

// redirect kembali ke halaman buku
header('Location: buku.php');
exit;