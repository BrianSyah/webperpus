<?php
session_start();
require_once 'koneksi.php';

// validasi session login
if (empty($_SESSION['login'])) {
    header('Location: login.php');
    die();
}

// cek role admin
$isAdmin = ($_SESSION['level'] === 'admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>List Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">👥 Data Anggota</span>
        <a href="index.php" class="btn btn-light btn-sm">Dashboard</a>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-3">Daftar Data Anggota</h4>

            <?php if ($isAdmin): ?>
            <!-- FORM TAMBAH -->
            <form action="simpan_anggota.php" method="POST" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Anggota" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="alamat" class="form-control" placeholder="Alamat Lengkap" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="no_hp" class="form-control" placeholder="Nomor HP" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tambah</button>
                </div>
            </form>
            <?php endif; ?>

            <!-- TABEL DATA -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No wa</th>
                            <th>Nama saha</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <?php if ($isAdmin): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $noUrut = 1;
                        $queryAnggota = mysqli_query($conn, "SELECT * FROM anggota");

                        while ($row = mysqli_fetch_assoc($queryAnggota)) :
                        ?>
                        <tr>
                            <td><?= $noUrut++ ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['alamat'] ?></td>
                            <td><?= $row['no_hp'] ?></td>

                            <?php if ($isAdmin): ?>
                            <td>
                                <a href="edit_anggota.php?id=<?= $row['id_anggota'] ?>" 
                                   class="btn btn-warning btn-sm">Edit</a>

                                <a href="hapus_anggota.php?id=<?= $row['id_anggota'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Apakah data ingin dihapus?')">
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

</div>

</body>
</html>