<?php
require_once 'koneksi.php';

// ambil id buku dari URL
$idBuku = $_GET['id'] ?? null;

// eksekusi hapus jika id tersedia
if ($idBuku !== null) {
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$idBuku'");
}

// kembali ke halaman buku
header('Location: buku.php');
exit;