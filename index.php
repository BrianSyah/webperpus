<?php
session_start();
require_once 'koneksi.php';

// validasi login
if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

// ambil jumlah data
$totalBuku    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$totalAnggota = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM anggota"));
$totalPinjam  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman"));

$username = $_SESSION['username'];
$level    = $_SESSION['level'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #dbeafe);
        }
        .dashboard-box {
            border-radius: 15px;
            padding: 20px;
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .menu-card {
            border-radius: 12px;
            transition: 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="container mt-4">
    <div class="dashboard-box d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-1">Halo, <?= $username ?> 👋</h4>
            <small class="text-muted">Role: <?= $level ?></small>
        </div>

        <div>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</div>

<!-- CONTENT -->
<div class="container mt-4">

    <div class="row g-4">

        <!-- BUKU -->
        <div class="col-md-3">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Buku</h6>
                    <h2><?= $totalBuku ?></h2>
                    <a href="buku.php" class="btn btn-primary btn-sm mt-2">Kelola</a>
                </div>
            </div>
        </div>

        <!-- ANGGOTA -->
        <div class="col-md-3">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Anggota</h6>
                    <h2><?= $totalAnggota ?></h2>
                    <a href="anggota.php" class="btn btn-success btn-sm mt-2">Kelola</a>
                </div>
            </div>
        </div>

        <!-- PEMINJAMAN -->
        <div class="col-md-3">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Peminjaman</h6>
                    <h2><?= $totalPinjam ?></h2>
                    <a href="peminjaman.php" class="btn btn-warning btn-sm mt-2">Kelola</a>
                </div>
            </div>
        </div>

        <!-- LAPORAN -->
        <div class="col-md-3">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Laporan cuy</h6>
                    <h2>📄</h2>
                    <a href="laporan.php" class="btn btn-danger btn-sm mt-2">Cetak</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>