<?php
require_once 'koneksi.php';

// ambil id peminjaman dari URL
$idPinjam = $_GET['id'] ?? '';

// jalankan proses hapus jika id valid
if (!empty($idPinjam)) {
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_pinjam='$idPinjam'");
}

// redirect kembali ke halaman peminjaman
header('Location: peminjaman.php');
exit;