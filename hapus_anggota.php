<?php
require_once 'koneksi.php';

// ambil id dari parameter URL
$idAnggota = $_GET['id'] ?? null;

// jalankan query hapus jika id ada
if ($idAnggota) {
    mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota='$idAnggota'");
}

// redirect kembali ke halaman anggota
header('Location: anggota.php');
exit;