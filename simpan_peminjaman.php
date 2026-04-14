<?php
require_once 'koneksi.php';

// ambil data dari form
$id_buku        = $_POST['id_buku'];
$id_anggota     = $_POST['id_anggota'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];

// default status
$status = 'dipinjam';

// simpan ke database
mysqli_query($conn, "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, status) 
VALUES ('$id_buku', '$id_anggota', '$tanggal_pinjam', '$status')");

// kembali ke halaman peminjaman
header('Location: peminjaman.php');
exit;