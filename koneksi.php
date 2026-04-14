<?php
// konfigurasi database
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_perpus";

// buat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// cek koneksi
if (!$conn) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}