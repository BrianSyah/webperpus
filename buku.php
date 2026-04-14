<?php
session_start();
require_once 'koneksi.php';

// validasi user login
if (empty($_SESSION['login'])) {
    header('Location: login.php');
    die();
}

// cek apakah admin
$roleAdmin = ($_SESSION['level'] === 'admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f6;
        }
        .box-card {
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <div class="card box-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">📘 Data Buku Perpustakaan</h3>
            <a href="index.php" class="btn btn-primary">Dashboard</a>
        </div>

        <?php if ($roleAdmin): ?>
        <!-- FORM INPUT -->
        <form action="simpan_buku.php" method="POST" class="row g-3 align-items-end mb-3">

            <div class="col-md-3">
                <input type="text" name="judul" class="form-control" placeholder="Judul Buku" required>
            </div>

            <div class="col-md-3">
                <input type="text" name="penulis" class="form-control" placeholder="Nama Penulis" required>
            </div>

            <div class="col-md-2">
                <input type="text" name="penerbit" class="form-control" placeholder="Penerbit">
            </div>

            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun Terbit">
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>

        </form>
        <?php endif; ?>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <?php if ($roleAdmin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $noUrut = 1;
                    $resultBuku = mysqli_query($conn, "SELECT * FROM buku");

                    while ($item = mysqli_fetch_assoc($resultBuku)) :
                    ?>
                    <tr>
                        <td><?= $noUrut++ ?></td>
                        <td><?= $item['judul'] ?></td>
                        <td><?= $item['penulis'] ?></td>
                        <td><?= $item['penerbit'] ?></td>
                        <td><?= $item['tahun'] ?></td>

                        <?php if ($roleAdmin): ?>
                        <td>
                            <a href="edit_buku.php?id=<?= $item['id_buku'] ?>" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <a href="hapus_buku.php?id=<?= $item['id_buku'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data ini?')">
                               Hapus
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>