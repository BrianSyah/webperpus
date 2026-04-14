<?php
session_start();
require_once 'koneksi.php';

// validasi login user
if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

// ambil parameter id
$idBuku = $_GET['id'] ?? '';

// ambil data dari database
$result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$idBuku'");
$buku = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">📖 Edit Buku</span>
    </div>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-3 text-center">Ubah Data Buku</h4>

                    <form action="update_buku.php" method="POST">

                        <input type="hidden" name="id" value="<?= $buku['id_buku'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" 
                                   value="<?= $buku['judul'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="penulis" class="form-control" 
                                   value="<?= $buku['penulis'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" 
                                   value="<?= $buku['penerbit'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-control" 
                                   value="<?= $buku['tahun'] ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="buku.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Update Data</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>