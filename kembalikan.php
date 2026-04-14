<?php
require_once 'koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

// ubah status jadi selesai
mysqli_query($conn, "UPDATE peminjaman 
SET status='selesai' 
WHERE id_pinjam='$id'");

// kembali ke halaman peminjaman
header("Location: peminjaman.php");
exit;